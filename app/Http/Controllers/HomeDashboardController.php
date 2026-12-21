<?php

namespace App\Http\Controllers;

use App\Models\{Attendance, CheckIn, Complaint, Customers, Expenses, Lead, Order, Tasks, User};
use Carbon\Carbon;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HomeDashboardController extends Controller
{
    /**
     * Run a dashboard query; on any failure return the fallback so one bad
     * widget never breaks the whole page.
     */
    private function safe(callable $fn, $fallback = 0)
    {
        try {
            return $fn();
        } catch (\Throwable $e) {
            Log::warning('HomeDashboard widget failed: ' . $e->getMessage());
            return $fallback;
        }
    }

    public function index()
    {
        $users      = $this->safe(fn () => getUsersReportingToAuth(), [Auth::id()]);
        $today      = Carbon::today()->toDateString();
        $monthStart = Carbon::now()->startOfMonth()->toDateString();
        $lastMonthStart = Carbon::now()->subMonthNoOverflow()->startOfMonth()->toDateString();
        $lastMonthEnd   = Carbon::now()->subMonthNoOverflow()->endOfMonth()->toDateString();

        // ---------- KPI cards ----------
        $kpi = [];

        $kpi['customers'] = $this->safe(fn () => Customers::where(function ($q) use ($users) {
            $q->whereIn('created_by', $users)->orWhereIn('executive_id', $users);
        })->count());

        $kpi['new_customers'] = $this->safe(fn () => Customers::where(function ($q) use ($users) {
            $q->whereIn('created_by', $users)->orWhereIn('executive_id', $users);
        })->whereDate('created_at', '>=', $monthStart)->count());

        $kpi['leads_month'] = $this->safe(fn () => Lead::whereIn('assign_to', $users)
            ->whereDate('created_at', '>=', $monthStart)->count());

        $kpi['leads_total'] = $this->safe(fn () => Lead::whereIn('assign_to', $users)->count());

        $kpi['orders_value'] = (float) $this->safe(fn () => Order::whereIn('created_by', $users)
            ->whereDate('order_date', '>=', $monthStart)->sum('grand_total'));

        $kpi['orders_count'] = $this->safe(fn () => Order::whereIn('created_by', $users)
            ->whereDate('order_date', '>=', $monthStart)->count());

        $lastMonthValue = (float) $this->safe(fn () => Order::whereIn('created_by', $users)
            ->whereBetween('order_date', [$lastMonthStart, $lastMonthEnd])->sum('grand_total'));
        $kpi['orders_growth'] = $lastMonthValue > 0
            ? round((($kpi['orders_value'] - $lastMonthValue) / $lastMonthValue) * 100, 1)
            : null;

        $kpi['team_size'] = $this->safe(fn () => User::whereIn('id', $users)->where('active', 'Y')->count());

        $kpi['present_today'] = $this->safe(fn () => Attendance::whereIn('user_id', $users)
            ->whereDate('punchin_date', $today)->distinct('user_id')->count('user_id'));

        $kpi['checkins_today'] = $this->safe(fn () => CheckIn::whereIn('user_id', $users)
            ->whereDate('checkin_date', $today)->count());

        $kpi['open_tasks'] = $this->safe(fn () => Tasks::whereIn('user_id', $users)
            ->whereIn('task_status', ['Pending', 'Open', 'In progress', 'Reopen'])->count());

        $kpi['open_complaints'] = $this->safe(fn () => Complaint::whereIn('complaint_status', ['0', '1'])->count());

        $kpi['pending_expense'] = (float) $this->safe(fn () => Expenses::whereIn('user_id', $users)
            ->where('checker_status', '0')->sum('claim_amount'));

        // ---------- Charts ----------
        $charts = [];

        // Order value - last 12 months
        $months = collect(range(11, 0))->map(fn ($i) => Carbon::now()->startOfMonth()->subMonthsNoOverflow($i));
        $orderByMonth = $this->safe(fn () => Order::whereIn('created_by', $users)
            ->whereDate('order_date', '>=', $months->first()->toDateString())
            ->selectRaw("DATE_FORMAT(order_date, '%Y-%m') ym, SUM(grand_total) total, COUNT(*) cnt")
            ->groupBy('ym')->pluck('total', 'ym')->toArray(), []);
        $charts['orders'] = [
            'labels' => $months->map(fn ($m) => $m->format('M y'))->values(),
            'data'   => $months->map(fn ($m) => round((float) ($orderByMonth[$m->format('Y-m')] ?? 0), 2))->values(),
        ];

        // Leads by status
        $leadStatus = $this->safe(fn () => Lead::whereIn('leads.assign_to', $users)
            ->leftJoin('statuses', 'statuses.id', '=', 'leads.status')
            ->selectRaw("COALESCE(statuses.display_name, statuses.status_name, 'Unknown') name, COUNT(*) cnt")
            ->groupBy('name')->orderByDesc('cnt')->pluck('cnt', 'name')->toArray(), []);
        $charts['leads'] = ['labels' => array_keys($leadStatus), 'data' => array_values($leadStatus)];

        // Attendance - last 7 days
        $days = collect(range(6, 0))->map(fn ($i) => Carbon::today()->subDays($i));
        $attByDay = $this->safe(fn () => Attendance::whereIn('user_id', $users)
            ->whereDate('punchin_date', '>=', $days->first()->toDateString())
            ->selectRaw('DATE(punchin_date) d, COUNT(DISTINCT user_id) cnt')
            ->groupBy('d')->pluck('cnt', 'd')->toArray(), []);
        $charts['attendance'] = [
            'labels' => $days->map(fn ($d) => $d->format('D d'))->values(),
            'data'   => $days->map(fn ($d) => (int) ($attByDay[$d->toDateString()] ?? 0))->values(),
        ];

        // Complaints by status
        $complaintNames = ['0' => 'Open', '1' => 'Pending', '2' => 'Work Done', '3' => 'Completed', '4' => 'Closed', '5' => 'Canceled'];
        $compByStatus = $this->safe(fn () => Complaint::selectRaw('complaint_status s, COUNT(*) cnt')
            ->groupBy('s')->pluck('cnt', 's')->toArray(), []);
        $charts['complaints'] = [
            'labels' => array_values($complaintNames),
            'data'   => array_map(fn ($k) => (int) ($compByStatus[$k] ?? 0), array_keys($complaintNames)),
        ];

        // Tasks by status
        $taskByStatus = $this->safe(fn () => Tasks::whereIn('user_id', $users)
            ->selectRaw("COALESCE(task_status, 'Pending') s, COUNT(*) cnt")
            ->groupBy('s')->pluck('cnt', 's')->toArray(), []);
        $charts['tasks'] = ['labels' => array_keys($taskByStatus), 'data' => array_values($taskByStatus)];

        // Customers by type
        $custByType = $this->safe(fn () => Customers::where(function ($q) use ($users) {
            $q->whereIn('customers.created_by', $users)->orWhereIn('customers.executive_id', $users);
        })->leftJoin('customer_types', 'customer_types.id', '=', 'customers.customertype')
            ->selectRaw("COALESCE(customer_types.customertype_name, 'Other') name, COUNT(*) cnt")
            ->groupBy('name')->orderByDesc('cnt')->limit(8)->pluck('cnt', 'name')->toArray(), []);
        $charts['customers'] = ['labels' => array_keys($custByType), 'data' => array_values($custByType)];

        // ---------- Lists ----------
        $topPerformers = $this->safe(fn () => Order::whereIn('orders.created_by', $users)
            ->whereDate('orders.order_date', '>=', $monthStart)
            ->join('users', 'users.id', '=', 'orders.created_by')
            ->selectRaw('users.name, COUNT(orders.id) orders, SUM(orders.grand_total) total')
            ->groupBy('users.id', 'users.name')->orderByDesc('total')->limit(5)->get(), collect());

        $recentLeads = $this->safe(fn () => Lead::whereIn('assign_to', $users)
            ->latest()->limit(6)->get(['id', 'company_name', 'lead_source', 'created_at']), collect());

        $recentOrders = $this->safe(fn () => Order::with(['buyers' => fn ($q) => $q->select('id', 'name')])
            ->whereIn('created_by', $users)->latest('order_date')->limit(6)
            ->get(['id', 'orderno', 'buyer_id', 'grand_total', 'order_date']), collect());

        return view('dashboard.home', compact('kpi', 'charts', 'topPerformers', 'recentLeads', 'recentOrders'));
    }
}
