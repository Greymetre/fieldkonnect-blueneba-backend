<?php

namespace App\Http\Controllers;

use App\Models\{Attendance, CheckIn, Complaint, Customers, Expenses, Lead, LeadOpportunity, Order, PrimarySales, Tasks, User};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

class HomeDashboardController extends Controller
{
    /** Roles that see company-wide data (no team filter on primary sales / complaints). */
    private const ADMIN_ROLES = ['superadmin', 'Admin', 'Sales Admin', 'MIS_ADMIN', 'CRM', 'Service Admin'];

    public function index()
    {
        return view('dashboard.home');
    }

    /**
     * Run one widget query; on any failure log it and return the fallback so a
     * single bad table/column never breaks the whole dashboard.
     */
    private function safe(string $key, callable $fn, $fallback = 0)
    {
        try {
            return $fn();
        } catch (\Throwable $e) {
            Log::warning("HomeDashboard [$key] failed: " . $e->getMessage());
            return $fallback;
        }
    }

    /** Resolve the period filter into [from, to, prevFrom, prevTo, label]. */
    private function period(Request $request): array
    {
        $today = Carbon::today();
        $fyStart = Carbon::create($today->month >= 4 ? $today->year : $today->year - 1, 4, 1);

        switch ($request->input('period', 'MTD')) {
            case 'YTD':
                $from = $fyStart->copy();
                $to = $today->copy();
                $prevFrom = $from->copy()->subYear();
                $prevTo = $to->copy()->subYear();
                $label = 'FY ' . $from->format('y') . '-' . $from->copy()->addYear()->format('y') . ' (YTD)';
                break;
            case 'CUSTOM':
                $from = Carbon::parse($request->input('from', $today->copy()->startOfMonth()))->startOfDay();
                $to = Carbon::parse($request->input('to', $today))->startOfDay();
                if ($from->gt($to)) {
                    [$from, $to] = [$to, $from];
                }
                $days = $from->diffInDays($to) + 1;
                $prevTo = $from->copy()->subDay();
                $prevFrom = $prevTo->copy()->subDays($days - 1);
                $label = $from->format('d M y') . ' – ' . $to->format('d M y');
                break;
            default: // MTD
                $from = $today->copy()->startOfMonth();
                $to = $today->copy();
                $prevFrom = $from->copy()->subMonthNoOverflow();
                $prevTo = $prevFrom->copy()->addDays(min($from->diffInDays($to), $prevFrom->daysInMonth - 1));
                $label = $from->format('F Y') . ' (MTD)';
        }

        return [$from, $to, $prevFrom, $prevTo, $label];
    }

    /** Build an empty date axis (daily up to ~2 months, otherwise monthly). */
    private function axis(Carbon $from, Carbon $to): array
    {
        $daily = $from->diffInDays($to) <= 62;
        $keys = [];
        $labels = [];
        $cursor = $daily ? $from->copy() : $from->copy()->startOfMonth();
        while ($cursor->lte($to)) {
            $keys[] = $cursor->format($daily ? 'Y-m-d' : 'Y-m');
            $labels[] = $cursor->format($daily ? 'd M' : 'M y');
            $daily ? $cursor->addDay() : $cursor->addMonthNoOverflow();
        }
        return [$daily ? '%Y-%m-%d' : '%Y-%m', $keys, $labels];
    }

    /** Group a query by date bucket and fill gaps with 0. */
    private function trend($query, string $dateCol, string $aggregate, Carbon $from, Carbon $to): array
    {
        [$fmt, $keys, $labels] = $this->axis($from, $to);
        $rows = (clone $query)->selectRaw("DATE_FORMAT($dateCol, '$fmt') k, $aggregate v")
            ->groupBy('k')->pluck('v', 'k')->toArray();
        return [
            'labels' => $labels,
            'data' => array_map(fn ($k) => round((float) ($rows[$k] ?? 0), 2), $keys),
        ];
    }

    private function growth($current, $previous): ?float
    {
        return $previous > 0 ? round((($current - $previous) / $previous) * 100, 1) : null;
    }

    public function data(Request $request)
    {
        $user = Auth::user();
        $users = $this->safe('users', fn () => getUsersReportingToAuth(), [$user->id]);
        $isAdmin = $this->safe('roles', fn () => $user->hasAnyRole(self::ADMIN_ROLES), false);
        [$from, $to, $prevFrom, $prevTo, $label] = $this->period($request);
        $f = $from->toDateString();
        $t = $to->toDateString();
        $pf = $prevFrom->toDateString();
        $pt = $prevTo->toDateString();
        $today = Carbon::today()->toDateString();

        return response()->json([
            'period' => ['label' => $label, 'from' => $f, 'to' => $t],
            'sales' => $this->sales($users, $isAdmin, $from, $to, $f, $t, $pf, $pt),
            'leads' => $this->leads($users, $from, $to, $f, $t, $pf, $pt),
            'team' => $this->team($users, $from, $to, $f, $t, $today),
            'service' => $this->service($users, $isAdmin, $from, $to, $f, $t, $pf, $pt),
        ]);
    }

    /* ======================= SALES ======================= */
    private function sales($users, $isAdmin, $from, $to, $f, $t, $pf, $pt): array
    {
        // ---- Primary sales (invoice data) ----
        $empCodes = $isAdmin ? null : $this->safe('empcodes', fn () => User::whereIn('id', $users)
            ->whereNotNull('employee_codes')->pluck('employee_codes')->filter()->values()->all(), []);
        $ps = function () use ($empCodes) {
            $q = PrimarySales::query();
            if ($empCodes !== null) {
                $q->whereIn('emp_code', $empCodes);
            }
            return $q;
        };
        $psPeriod = fn () => $ps()->whereBetween('invoice_date', [$from->toDateString(), $to->toDateString()]);

        $pValue = (float) $this->safe('ps.value', fn () => $psPeriod()->sum('net_amount'));
        $pPrev = (float) $this->safe('ps.prev', fn () => $ps()->whereBetween('invoice_date', [$pf, $pt])->sum('net_amount'));

        $primary = [
            'value' => $pValue,
            'prev' => $pPrev,
            'growth' => $this->growth($pValue, $pPrev),
            'qty' => (float) $this->safe('ps.qty', fn () => $psPeriod()->sum('quantity')),
            'invoices' => $this->safe('ps.inv', fn () => $psPeriod()->distinct('invoiceno')->count('invoiceno')),
            'dealers' => $this->safe('ps.dealers', fn () => $psPeriod()->distinct('dealer')->count('dealer')),
            'trend' => $this->safe('ps.trend', fn () => $this->trend($psPeriod(), 'invoice_date', 'SUM(net_amount)', $from, $to), ['labels' => [], 'data' => []]),
            'divisions' => $this->safe('ps.div', fn () => $psPeriod()->selectRaw("COALESCE(NULLIF(division,''),'Other') name, SUM(net_amount) value")
                ->groupBy('name')->orderByDesc('value')->limit(8)->get(), []),
            'branches' => $this->safe('ps.branch', fn () => $psPeriod()->selectRaw("COALESCE(NULLIF(final_branch,''), NULLIF(branch,''), 'Other') name, SUM(net_amount) value")
                ->groupBy('name')->orderByDesc('value')->limit(10)->get(), []),
            'dealers_top' => $this->safe('ps.topdealers', fn () => $psPeriod()->selectRaw("dealer name, MAX(city) meta, SUM(net_amount) value")
                ->whereNotNull('dealer')->where('dealer', '!=', '')
                ->groupBy('dealer')->orderByDesc('value')->limit(10)->get(), []),
            'products_top' => $this->safe('ps.products', fn () => $psPeriod()->selectRaw("COALESCE(NULLIF(model_name,''), product_name) name, SUM(quantity) qty, SUM(net_amount) value")
                ->groupBy('name')->orderByDesc('value')->limit(10)->get(), []),
        ];

        // ---- Secondary orders (SFA app) ----
        $orders = fn () => Order::whereIn('orders.created_by', $users)->whereBetween('orders.order_date', [$f, $t]);
        $sValue = (float) $this->safe('so.value', fn () => $orders()->sum('grand_total'));
        $sPrev = (float) $this->safe('so.prev', fn () => Order::whereIn('created_by', $users)->whereBetween('order_date', [$pf, $pt])->sum('grand_total'));
        $sCount = $this->safe('so.count', fn () => $orders()->count());

        $secondary = [
            'value' => $sValue,
            'prev' => $sPrev,
            'growth' => $this->growth($sValue, $sPrev),
            'orders' => $sCount,
            'avg' => $sCount > 0 ? round($sValue / $sCount, 2) : 0,
            'buyers' => $this->safe('so.buyers', fn () => $orders()->distinct('buyer_id')->count('buyer_id')),
            'trend' => $this->safe('so.trend', fn () => $this->trend($orders(), 'orders.order_date', 'SUM(orders.grand_total)', $from, $to), ['labels' => [], 'data' => []]),
            'performers' => $this->safe('so.perf', fn () => $orders()->join('users', 'users.id', '=', 'orders.created_by')
                ->selectRaw('users.name, COUNT(orders.id) meta, SUM(orders.grand_total) value')
                ->groupBy('users.id', 'users.name')->orderByDesc('value')->limit(10)->get(), []),
        ];

        $customers = [
            'total' => $this->safe('cust.total', fn () => Customers::where(fn ($q) => $q->whereIn('created_by', $users)->orWhereIn('executive_id', $users))->count()),
            'new' => $this->safe('cust.new', fn () => Customers::where(fn ($q) => $q->whereIn('created_by', $users)->orWhereIn('executive_id', $users))
                ->whereBetween(DB::raw('DATE(created_at)'), [$f, $t])->count()),
            'by_type' => $this->safe('cust.type', fn () => Customers::where(fn ($q) => $q->whereIn('customers.created_by', $users)->orWhereIn('customers.executive_id', $users))
                ->leftJoin('customer_types', 'customer_types.id', '=', 'customers.customertype')
                ->selectRaw("COALESCE(customer_types.customertype_name, 'Other') name, COUNT(*) value")
                ->groupBy('name')->orderByDesc('value')->limit(8)->get(), []),
        ];

        return compact('primary', 'secondary', 'customers');
    }

    /* ======================= LEADS ======================= */
    private function leads($users, $from, $to, $f, $t, $pf, $pt): array
    {
        $leads = fn () => Lead::whereIn('leads.assign_to', $users);
        $inPeriod = fn () => $leads()->whereBetween(DB::raw('DATE(leads.created_at)'), [$f, $t]);

        $new = $this->safe('lead.new', fn () => $inPeriod()->count());
        $prev = $this->safe('lead.prev', fn () => $leads()->whereBetween(DB::raw('DATE(leads.created_at)'), [$pf, $pt])->count());
        $converted = $this->safe('lead.conv', fn () => $leads()->whereNotNull('conversion_date')
            ->whereBetween(DB::raw('DATE(conversion_date)'), [$f, $t])->count());

        $opp = fn () => LeadOpportunity::whereIn('assigned_to', $users)->whereBetween(DB::raw('DATE(created_at)'), [$f, $t]);

        return [
            'new' => $new,
            'prev' => $prev,
            'growth' => $this->growth($new, $prev),
            'total' => $this->safe('lead.total', fn () => $leads()->count()),
            'converted' => $converted,
            'conversion' => $new > 0 ? round($converted / $new * 100, 1) : 0,
            'opp_count' => $this->safe('opp.count', fn () => $opp()->count()),
            'opp_value' => (float) $this->safe('opp.value', fn () => $opp()->sum('amount')),
            'trend' => $this->safe('lead.trend', fn () => $this->trend($inPeriod(), 'leads.created_at', 'COUNT(*)', $from, $to), ['labels' => [], 'data' => []]),
            'by_status' => $this->safe('lead.status', fn () => $leads()->leftJoin('statuses', 'statuses.id', '=', 'leads.status')
                ->selectRaw("COALESCE(NULLIF(statuses.display_name,''), statuses.status_name, 'Unassigned') name, COUNT(*) value")
                ->groupBy('name')->orderByDesc('value')->get(), []),
            'by_source' => $this->safe('lead.source', fn () => $inPeriod()->selectRaw("COALESCE(NULLIF(lead_source,''),'Direct') name, COUNT(*) value")
                ->groupBy('name')->orderByDesc('value')->limit(8)->get(), []),
            'owners' => $this->safe('lead.owners', fn () => $inPeriod()->join('users', 'users.id', '=', 'leads.assign_to')
                ->selectRaw('users.name, COUNT(leads.id) value, SUM(CASE WHEN leads.conversion_date IS NOT NULL THEN 1 ELSE 0 END) meta')
                ->groupBy('users.id', 'users.name')->orderByDesc('value')->limit(10)->get(), []),
            'recent' => $this->safe('lead.recent', fn () => $leads()->latest('leads.created_at')->limit(8)
                ->get(['leads.id', 'leads.company_name', 'leads.lead_source', 'leads.created_at'])
                ->map(fn ($l) => ['name' => $l->company_name ?: 'Unnamed lead', 'meta' => ($l->lead_source ?: 'Direct') . ' · ' . optional($l->created_at)->diffForHumans()]), []),
        ];
    }

    /* ======================= TEAM ======================= */
    private function team($users, $from, $to, $f, $t, $today): array
    {
        $size = $this->safe('team.size', fn () => User::whereIn('id', $users)->where('active', 'Y')->count());
        $present = $this->safe('team.present', fn () => Attendance::whereIn('user_id', $users)->whereDate('punchin_date', $today)
            ->distinct('user_id')->count('user_id'));
        $att = fn () => Attendance::whereIn('user_id', $users)->whereBetween('punchin_date', [$f, $t]);
        $chk = fn () => CheckIn::whereIn('check_in.user_id', $users)->whereBetween('check_in.checkin_date', [$f, $t]);
        $exp = fn () => Expenses::whereIn('user_id', $users)->whereBetween('date', [$f, $t]);

        $attTrend = $this->safe('team.atttrend', fn () => $this->trend($att(), 'punchin_date', 'COUNT(DISTINCT user_id)', $from, $to), ['labels' => [], 'data' => []]);
        $workDays = count(array_filter($attTrend['data'] ?? [], fn ($v) => $v > 0));

        $expStatus = $this->safe('exp.status', fn () => $exp()->selectRaw('checker_status s, COUNT(*) c, SUM(claim_amount) a')
            ->groupBy('s')->get()->keyBy('s'), collect());
        $expNames = ['0' => 'Pending', '1' => 'Approved', '2' => 'Rejected', '3' => 'Checked'];

        return [
            'size' => $size,
            'present' => $present,
            'present_pct' => $size > 0 ? min(100, round($present / $size * 100)) : 0,
            'avg_present' => $workDays > 0 ? round(array_sum($attTrend['data']) / $workDays) : 0,
            'checkins' => $this->safe('chk.count', fn () => $chk()->count()),
            'checkins_today' => $this->safe('chk.today', fn () => CheckIn::whereIn('user_id', $users)->whereDate('checkin_date', $today)->count()),
            'tasks_open' => $this->safe('task.open', fn () => Tasks::whereIn('user_id', $users)->whereIn('task_status', ['Pending', 'Open', 'In progress', 'Reopen'])->count()),
            'tasks_done' => $this->safe('task.done', fn () => Tasks::whereIn('user_id', $users)->whereNotNull('completed_at')
                ->whereBetween(DB::raw('DATE(completed_at)'), [$f, $t])->count()),
            'tasks_by_status' => $this->safe('task.status', fn () => Tasks::whereIn('user_id', $users)
                ->selectRaw("COALESCE(NULLIF(task_status,''),'Pending') name, COUNT(*) value")->groupBy('name')->orderByDesc('value')->get(), []),
            'att_trend' => $attTrend,
            'chk_trend' => $this->safe('chk.trend', fn () => $this->trend($chk(), 'check_in.checkin_date', 'COUNT(*)', $from, $to), ['labels' => [], 'data' => []]),
            'visitors' => $this->safe('chk.leader', fn () => $chk()->join('users', 'users.id', '=', 'check_in.user_id')
                ->selectRaw('users.name, COUNT(check_in.id) value, COUNT(DISTINCT check_in.customer_id) meta')
                ->groupBy('users.id', 'users.name')->orderByDesc('value')->limit(10)->get(), []),
            'expenses' => [
                'claimed' => (float) $expStatus->sum('a'),
                'pending' => (float) optional($expStatus->get('0'))->a,
                'pending_count' => (int) optional($expStatus->get('0'))->c,
                'approved' => (float) optional($expStatus->get('1'))->a,
                'by_status' => collect($expNames)->map(fn ($n, $k) => ['name' => $n, 'value' => (float) optional($expStatus->get($k))->a])->values(),
            ],
        ];
    }

    /* ======================= SERVICE ======================= */
    private function service($users, $isAdmin, $from, $to, $f, $t, $pf, $pt): array
    {
        $base = function () use ($users, $isAdmin) {
            $q = Complaint::query();
            if (!$isAdmin) {
                $q->whereIn('complaints.created_by', $users);
            }
            return $q;
        };
        $inPeriod = fn () => $base()->whereBetween(DB::raw('DATE(complaints.created_at)'), [$f, $t]);
        $names = ['0' => 'Open', '1' => 'Pending', '2' => 'Work Done', '3' => 'Completed', '4' => 'Closed', '5' => 'Canceled'];

        $all = $this->safe('cmp.all', fn () => $base()->selectRaw('complaints.complaint_status s, COUNT(*) c')->groupBy('s')->pluck('c', 's')->toArray(), []);
        $period = $this->safe('cmp.period', fn () => $inPeriod()->selectRaw('complaints.complaint_status s, COUNT(*) c')->groupBy('s')->pluck('c', 's')->toArray(), []);
        $new = array_sum($period);
        $prev = $this->safe('cmp.prev', fn () => $base()->whereBetween(DB::raw('DATE(complaints.created_at)'), [$pf, $pt])->count());
        $resolved = ($period['2'] ?? 0) + ($period['3'] ?? 0) + ($period['4'] ?? 0);

        return [
            'new' => $new,
            'prev' => $prev,
            'growth' => $this->growth($new, $prev),
            'open' => (int) (($all['0'] ?? 0) + ($all['1'] ?? 0)),
            'resolved' => $resolved,
            'resolution' => $new > 0 ? round($resolved / $new * 100, 1) : 0,
            'total' => array_sum($all),
            'by_status' => collect($names)->map(fn ($n, $k) => ['name' => $n, 'value' => (int) ($period[$k] ?? 0)])->values(),
            'trend' => $this->safe('cmp.trend', fn () => $this->trend($inPeriod(), 'complaints.created_at', 'COUNT(*)', $from, $to), ['labels' => [], 'data' => []]),
            'by_division' => $this->safe('cmp.div', fn () => $inPeriod()->leftJoin('divisions', 'divisions.id', '=', 'complaints.division')
                ->selectRaw("COALESCE(divisions.division_name,'Other') name, COUNT(*) value")
                ->groupBy('name')->orderByDesc('value')->limit(8)->get(), []),
            'by_type' => $this->safe('cmp.type', fn () => $inPeriod()->selectRaw("COALESCE(NULLIF(service_type,''),'Other') name, COUNT(*) value")
                ->groupBy('name')->orderByDesc('value')->limit(8)->get(), []),
        ];
    }
}
