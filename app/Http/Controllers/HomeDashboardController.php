<?php

namespace App\Http\Controllers;

use App\Models\{ActiveCustomerProcess, Attendance, CheckIn, Complaint, Customers, EmployeeDetail, Expenses, Lead, LeadOpportunity, Leave, Tasks, User};
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;

/**
 * Home dashboard: Leads, Customers, Employees, Complaints and Process Management.
 * index() renders the shell, data() returns every tab's numbers as JSON for the chosen period.
 */
class HomeDashboardController extends Controller
{
    /** Roles that see company-wide customers / complaints / processes. */
    private const ADMIN_ROLES = ['superadmin', 'Admin', 'Sales Admin', 'MIS_ADMIN', 'CRM', 'Service Admin', 'HR_Admin'];

    private const EMPTY_TREND = ['labels' => [], 'data' => []];

    private array $users = [];
    private bool $isAdmin = false;
    private array $custIds = [];
    private Carbon $from;
    private Carbon $to;
    private string $f;
    private string $t;
    private string $pf;
    private string $pt;
    private string $today;

    public function index()
    {
        return view('dashboard.home');
    }

    /* ------------------------------------------------------------------ helpers */

    /** Run one widget query; on failure log and return the fallback so one bad widget never breaks the page. */
    private function safe(string $key, callable $fn, $fallback = 0)
    {
        try {
            return $fn();
        } catch (\Throwable $e) {
            Log::warning("HomeDashboard [$key] failed: " . $e->getMessage());
            return $fallback;
        }
    }

    private function growth($current, $previous): ?float
    {
        return $previous > 0 ? round((($current - $previous) / $previous) * 100, 1) : null;
    }

    /** Resolve MTD / YTD / CUSTOM into the current and previous (comparison) period. */
    private function resolvePeriod(Request $request): string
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
                $prevTo = $from->copy()->subDay();
                $prevFrom = $prevTo->copy()->subDays($from->diffInDays($to));
                $label = $from->format('d M y') . ' – ' . $to->format('d M y');
                break;
            default: // MTD
                $from = $today->copy()->startOfMonth();
                $to = $today->copy();
                $prevFrom = $from->copy()->subMonthNoOverflow();
                $prevTo = $prevFrom->copy()->addDays(min($from->diffInDays($to), $prevFrom->daysInMonth - 1));
                $label = $from->format('F Y') . ' (MTD)';
        }

        $this->from = $from;
        $this->to = $to;
        $this->f = $from->toDateString();
        $this->t = $to->toDateString();
        $this->pf = $prevFrom->toDateString();
        $this->pt = $prevTo->toDateString();
        $this->today = $today->toDateString();

        return $label;
    }

    /** Date axis for trends: daily up to ~2 months, otherwise monthly. */
    private function axis(): array
    {
        $daily = $this->from->diffInDays($this->to) <= 62;
        $keys = $labels = [];
        $cursor = $daily ? $this->from->copy() : $this->from->copy()->startOfMonth();
        while ($cursor->lte($this->to)) {
            $keys[] = $cursor->format($daily ? 'Y-m-d' : 'Y-m');
            $labels[] = $cursor->format($daily ? 'd M' : 'M y');
            $daily ? $cursor->addDay() : $cursor->addMonthNoOverflow();
        }
        return [$daily ? '%Y-%m-%d' : '%Y-%m', $keys, $labels];
    }

    /** Group a (period-filtered) query by date bucket, filling gaps with 0. */
    private function trend($query, string $dateCol, string $aggregate = 'COUNT(*)'): array
    {
        [$fmt, $keys, $labels] = $this->axis();
        $rows = (clone $query)->selectRaw("DATE_FORMAT($dateCol, '$fmt') k, $aggregate v")
            ->groupBy('k')->pluck('v', 'k')->toArray();
        return ['labels' => $labels, 'data' => array_map(fn ($k) => round((float) ($rows[$k] ?? 0), 2), $keys)];
    }

    /** Between on a datetime column using DATE() so the end day is included. */
    private function inRange($query, string $col, ?string $from = null, ?string $to = null)
    {
        return $query->whereBetween(DB::raw("DATE($col)"), [$from ?? $this->f, $to ?? $this->t]);
    }

    /** Customers visible to the logged in user. */
    private function customers()
    {
        $q = Customers::query();
        if (!$this->isAdmin) {
            $users = $this->users;
            $ids = $this->custIds;
            $q->where(function ($w) use ($users, $ids) {
                $w->whereIn('customers.created_by', $users)
                    ->orWhereIn('customers.executive_id', $users)
                    ->orWhereIn('customers.id', $ids);
            });
        }
        return $q;
    }

    private function complaints()
    {
        $q = Complaint::query();
        if (!$this->isAdmin) {
            $q->whereIn('complaints.created_by', $this->users);
        }
        return $q;
    }

    /** Active customer processes visible to the user (same rule as the Active Process screen). */
    private function processes()
    {
        $q = ActiveCustomerProcess::query();
        if (!$this->isAdmin) {
            $q->whereIn('active_customer_processes.customer_id', $this->custIds);
        }
        return $q;
    }

    /* ------------------------------------------------------------------ endpoint */

    public function data(Request $request)
    {
        $user = Auth::user();
        $this->users = $this->safe('users', fn () => getUsersReportingToAuth(), [$user->id]);
        $this->isAdmin = $this->safe('roles', fn () => $user->hasAnyRole(self::ADMIN_ROLES), false);
        $this->custIds = $this->isAdmin ? [] : $this->safe('custids', fn () => EmployeeDetail::whereIn('user_id', $this->users)
            ->pluck('customer_id')->filter()->unique()->values()->all(), []);
        $label = $this->resolvePeriod($request);

        $leads = $this->leads();
        $customers = $this->customersData();
        $employees = $this->employees();
        $complaints = $this->complaintsData();
        $process = $this->process();

        return response()->json([
            'period' => ['label' => $label, 'from' => $this->f, 'to' => $this->t],
            'overview' => $this->overview($leads, $customers, $employees, $complaints, $process),
            'leads' => $leads,
            'customers' => $customers,
            'employees' => $employees,
            'complaints' => $complaints,
            'process' => $process,
        ]);
    }

    /* ------------------------------------------------------------------ OVERVIEW */

    private function overview($leads, $customers, $employees, $complaints, $process): array
    {
        $labels = $leads['trend']['labels'] ?: ($customers['trend']['labels'] ?: $complaints['trend']['labels']);

        $alerts = array_values(array_filter([
            ['icon' => 'ti-alert-triangle', 'tone' => 'red', 'value' => $complaints['open'], 'label' => 'Complaints open / pending', 'link' => url('complaints')],
            ['icon' => 'ti-hourglass-high', 'tone' => 'amber', 'value' => $process['overdue'], 'label' => 'Processes running for 30+ days', 'link' => url('active_customer_process')],
            ['icon' => 'ti-user-x', 'tone' => 'purple', 'value' => $employees['absent'], 'label' => 'Employees not punched in today', 'link' => url('attendances')],
            ['icon' => 'ti-receipt', 'tone' => 'amber', 'value' => $employees['expenses']['pending_count'], 'label' => 'Expense claims pending approval', 'link' => url('expenses')],
            ['icon' => 'ti-shield-x', 'tone' => 'cyan', 'value' => $customers['warranty_30'], 'label' => 'Customer warranties expiring in 30 days', 'link' => url('customers')],
            ['icon' => 'ti-list-check', 'tone' => 'blue', 'value' => $employees['tasks_open'], 'label' => 'Open tasks', 'link' => url('tasks')],
        ], fn ($a) => $a['value'] > 0));

        return [
            'activity' => [
                'labels' => $labels,
                'leads' => $leads['trend']['data'],
                'customers' => $customers['trend']['data'],
                'complaints' => $complaints['trend']['data'],
            ],
            'alerts' => $alerts,
        ];
    }

    /* ------------------------------------------------------------------ LEADS */

    private function leads(): array
    {
        $users = $this->users;
        $leads = fn () => Lead::whereIn('leads.assign_to', $users);
        $inPeriod = fn () => $this->inRange($leads(), 'leads.created_at');

        $new = $this->safe('lead.new', fn () => $inPeriod()->count());
        $prev = $this->safe('lead.prev', fn () => $this->inRange($leads(), 'leads.created_at', $this->pf, $this->pt)->count());
        $converted = $this->safe('lead.conv', fn () => $this->inRange($leads()->whereNotNull('leads.conversion_date'), 'leads.conversion_date')->count());
        $opp = fn () => $this->inRange(LeadOpportunity::whereIn('assigned_to', $users), 'created_at');

        return [
            'new' => $new,
            'prev' => $prev,
            'growth' => $this->growth($new, $prev),
            'total' => $this->safe('lead.total', fn () => $leads()->count()),
            'converted' => $converted,
            'conversion' => $new > 0 ? round($converted / $new * 100, 1) : 0,
            'opp_count' => $this->safe('opp.count', fn () => $opp()->count()),
            'opp_value' => (float) $this->safe('opp.value', fn () => $opp()->sum('amount')),
            'trend' => $this->safe('lead.trend', fn () => $this->trend($inPeriod(), 'leads.created_at'), self::EMPTY_TREND),
            'by_status' => $this->safe('lead.status', fn () => $leads()->leftJoin('statuses', 'statuses.id', '=', 'leads.status')
                ->selectRaw("COALESCE(NULLIF(statuses.display_name,''), statuses.status_name, 'Unassigned') name, COUNT(*) value")
                ->groupBy('name')->orderByDesc('value')->get(), []),
            'by_source' => $this->safe('lead.source', fn () => $inPeriod()->selectRaw("COALESCE(NULLIF(leads.lead_source,''),'Direct') name, COUNT(*) value")
                ->groupBy('name')->orderByDesc('value')->limit(8)->get(), []),
            'owners' => $this->safe('lead.owners', fn () => $inPeriod()->join('users', 'users.id', '=', 'leads.assign_to')
                ->selectRaw('users.name, COUNT(leads.id) value, SUM(CASE WHEN leads.conversion_date IS NOT NULL THEN 1 ELSE 0 END) meta')
                ->groupBy('users.id', 'users.name')->orderByDesc('value')->limit(10)->get(), []),
            'recent' => $this->safe('lead.recent', fn () => $leads()->latest('leads.created_at')->limit(8)
                ->get(['leads.id', 'leads.company_name', 'leads.lead_source', 'leads.created_at'])
                ->map(fn ($l) => ['name' => $l->company_name ?: 'Unnamed lead', 'meta' => ($l->lead_source ?: 'Direct') . ' · ' . optional($l->created_at)->diffForHumans()]), []),
        ];
    }

    /* ------------------------------------------------------------------ CUSTOMERS */

    private function customersData(): array
    {
        $inPeriod = fn () => $this->inRange($this->customers(), 'customers.created_at');
        $new = $this->safe('cust.new', fn () => $inPeriod()->count());
        $prev = $this->safe('cust.prev', fn () => $this->inRange($this->customers(), 'customers.created_at', $this->pf, $this->pt)->count());
        $total = $this->safe('cust.total', fn () => $this->customers()->count());
        $active = $this->safe('cust.active', fn () => $this->customers()->where('customers.active', 'Y')->count());
        $in30 = Carbon::today()->addDays(30)->toDateString();

        return [
            'total' => $total,
            'active' => $active,
            'inactive' => max(0, $total - $active),
            'active_pct' => $total > 0 ? round($active / $total * 100) : 0,
            'new' => $new,
            'prev' => $prev,
            'growth' => $this->growth($new, $prev),
            'warranty_30' => $this->safe('cust.warranty', fn () => $this->customers()->whereNotNull('customers.warranty_end_date')
                ->whereBetween('customers.warranty_end_date', [$this->today, $in30])->count()),
            'trend' => $this->safe('cust.trend', fn () => $this->trend($inPeriod(), 'customers.created_at'), self::EMPTY_TREND),
            'by_type' => $this->safe('cust.type', fn () => $this->customers()
                ->leftJoin('customer_types', 'customer_types.id', '=', 'customers.customertype')
                ->selectRaw("COALESCE(customer_types.customertype_name, 'Other') name, COUNT(*) value")
                ->groupBy('name')->orderByDesc('value')->limit(8)->get(), []),
            'by_state' => $this->safe('cust.state', fn () => $this->customers()
                ->join('addresses', 'addresses.customer_id', '=', 'customers.id')
                ->leftJoin('states', 'states.id', '=', 'addresses.state_id')
                ->selectRaw("COALESCE(states.state_name, 'Unknown') name, COUNT(DISTINCT customers.id) value")
                ->groupBy('name')->orderByDesc('value')->limit(10)->get(), []),
            'creators' => $this->safe('cust.creators', fn () => $inPeriod()->join('users', 'users.id', '=', 'customers.created_by')
                ->selectRaw('users.name, COUNT(customers.id) value')
                ->groupBy('users.id', 'users.name')->orderByDesc('value')->limit(10)->get(), []),
            'warranty_list' => $this->safe('cust.wlist', fn () => $this->customers()->whereNotNull('customers.warranty_end_date')
                ->whereBetween('customers.warranty_end_date', [$this->today, $in30])
                ->orderBy('customers.warranty_end_date')->limit(8)->get(['customers.name', 'customers.mobile', 'customers.warranty_end_date'])
                ->map(fn ($c) => ['name' => $c->name ?: 'Customer', 'meta' => 'Expires ' . Carbon::parse($c->warranty_end_date)->format('d M Y') . ($c->mobile ? ' · ' . $c->mobile : '')]), []),
            'recent' => $this->safe('cust.recent', fn () => $this->customers()->latest('customers.created_at')->limit(8)
                ->get(['customers.name', 'customers.mobile', 'customers.created_at'])
                ->map(fn ($c) => ['name' => $c->name ?: 'Customer', 'meta' => ($c->mobile ? $c->mobile . ' · ' : '') . optional($c->created_at)->diffForHumans()]), []),
        ];
    }

    /* ------------------------------------------------------------------ EMPLOYEES */

    private function employees(): array
    {
        $users = $this->users;
        $team = fn () => User::whereIn('users.id', $users)->where('users.active', 'Y');
        $size = $this->safe('emp.size', fn () => $team()->count());
        $presentIds = $this->safe('emp.present', fn () => Attendance::whereIn('user_id', $users)->whereDate('punchin_date', $this->today)
            ->distinct()->pluck('user_id')->all(), []);
        $leaveIds = $this->safe('emp.leave', fn () => Leave::whereIn('user_id', $users)->whereDate('from_date', '<=', $this->today)
            ->whereDate('to_date', '>=', $this->today)->distinct()->pluck('user_id')->all(), []);
        $present = count($presentIds);
        $onLeave = count(array_diff($leaveIds, $presentIds));

        $att = fn () => Attendance::whereIn('user_id', $users)->whereBetween('punchin_date', [$this->f, $this->t]);
        $chk = fn () => CheckIn::whereIn('check_in.user_id', $users)->whereBetween('check_in.checkin_date', [$this->f, $this->t]);
        $exp = fn () => Expenses::whereIn('user_id', $users)->whereBetween('date', [$this->f, $this->t]);

        $attTrend = $this->safe('emp.atttrend', fn () => $this->trend($att(), 'punchin_date', 'COUNT(DISTINCT user_id)'), self::EMPTY_TREND);
        $workDays = count(array_filter($attTrend['data'], fn ($v) => $v > 0));

        $expStatus = $this->safe('exp.status', fn () => $exp()->selectRaw('checker_status s, COUNT(*) c, SUM(claim_amount) a')
            ->groupBy('s')->get()->keyBy('s'), collect());
        $expNames = ['0' => 'Pending', '1' => 'Approved', '2' => 'Rejected', '3' => 'Checked'];

        return [
            'size' => $size,
            'present' => $present,
            'on_leave' => $onLeave,
            'absent' => max(0, $size - $present - $onLeave),
            'present_pct' => $size > 0 ? min(100, round($present / $size * 100)) : 0,
            'avg_present' => $workDays > 0 ? round(array_sum($attTrend['data']) / $workDays) : 0,
            'checkins' => $this->safe('chk.count', fn () => $chk()->count()),
            'checkins_today' => $this->safe('chk.today', fn () => CheckIn::whereIn('user_id', $users)->whereDate('checkin_date', $this->today)->count()),
            'tasks_open' => $this->safe('task.open', fn () => Tasks::whereIn('user_id', $users)->whereIn('task_status', ['Pending', 'Open', 'In progress', 'Reopen'])->count()),
            'tasks_done' => $this->safe('task.done', fn () => $this->inRange(Tasks::whereIn('user_id', $users)->whereNotNull('completed_at'), 'completed_at')->count()),
            'tasks_by_status' => $this->safe('task.status', fn () => Tasks::whereIn('user_id', $users)
                ->selectRaw("COALESCE(NULLIF(task_status,''),'Pending') name, COUNT(*) value")->groupBy('name')->orderByDesc('value')->get(), []),
            'att_trend' => $attTrend,
            'chk_trend' => $this->safe('chk.trend', fn () => $this->trend($chk(), 'check_in.checkin_date'), self::EMPTY_TREND),
            'visitors' => $this->safe('chk.leader', fn () => $chk()->join('users', 'users.id', '=', 'check_in.user_id')
                ->selectRaw('users.name, COUNT(check_in.id) value, COUNT(DISTINCT check_in.customer_id) meta')
                ->groupBy('users.id', 'users.name')->orderByDesc('value')->limit(10)->get(), []),
            'by_designation' => $this->safe('emp.desig', fn () => $team()->leftJoin('designations', 'designations.id', '=', 'users.designation_id')
                ->selectRaw("COALESCE(designations.designation_name, 'Other') name, COUNT(*) value")
                ->groupBy('name')->orderByDesc('value')->limit(8)->get(), []),
            'not_punched' => $this->safe('emp.notpunched', fn () => $team()->whereNotIn('users.id', array_merge($presentIds, $leaveIds))
                ->leftJoin('designations', 'designations.id', '=', 'users.designation_id')
                ->orderBy('users.name')->limit(10)->get(['users.name', 'users.mobile', 'designations.designation_name'])
                ->map(fn ($u) => ['name' => $u->name, 'meta' => trim(($u->designation_name ?: '') . ($u->mobile ? ' · ' . $u->mobile : ''), ' ·')]), []),
            'expenses' => [
                'claimed' => (float) $expStatus->sum('a'),
                'pending' => (float) optional($expStatus->get('0'))->a,
                'pending_count' => (int) optional($expStatus->get('0'))->c,
                'approved' => (float) optional($expStatus->get('1'))->a,
                'by_status' => collect($expNames)->map(fn ($n, $k) => ['name' => $n, 'value' => (float) optional($expStatus->get($k))->a])->values(),
            ],
        ];
    }

    /* ------------------------------------------------------------------ COMPLAINTS */

    private function complaintsData(): array
    {
        $inPeriod = fn () => $this->inRange($this->complaints(), 'complaints.created_at');
        $names = ['0' => 'Open', '1' => 'Pending', '2' => 'Work Done', '3' => 'Completed', '4' => 'Closed', '5' => 'Canceled'];

        $all = $this->safe('cmp.all', fn () => $this->complaints()->selectRaw('complaints.complaint_status s, COUNT(*) c')->groupBy('s')->pluck('c', 's')->toArray(), []);
        $period = $this->safe('cmp.period', fn () => $inPeriod()->selectRaw('complaints.complaint_status s, COUNT(*) c')->groupBy('s')->pluck('c', 's')->toArray(), []);
        $new = array_sum($period);
        $prev = $this->safe('cmp.prev', fn () => $this->inRange($this->complaints(), 'complaints.created_at', $this->pf, $this->pt)->count());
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
            'trend' => $this->safe('cmp.trend', fn () => $this->trend($inPeriod(), 'complaints.created_at'), self::EMPTY_TREND),
            'by_division' => $this->safe('cmp.div', fn () => $inPeriod()->leftJoin('divisions', 'divisions.id', '=', 'complaints.division')
                ->selectRaw("COALESCE(divisions.division_name,'Other') name, COUNT(*) value")
                ->groupBy('name')->orderByDesc('value')->limit(8)->get(), []),
            'by_type' => $this->safe('cmp.type', fn () => $inPeriod()->selectRaw("COALESCE(NULLIF(complaints.service_type,''),'Other') name, COUNT(*) value")
                ->groupBy('name')->orderByDesc('value')->limit(8)->get(), []),
            'centers' => $this->safe('cmp.centers', fn () => $inPeriod()->join('customers', 'customers.id', '=', 'complaints.assign_user')
                ->selectRaw("customers.name, COUNT(complaints.id) value, SUM(CASE WHEN complaints.complaint_status IN ('2','3','4') THEN 1 ELSE 0 END) meta")
                ->groupBy('customers.id', 'customers.name')->orderByDesc('value')->limit(10)->get(), []),
        ];
    }

    /* ------------------------------------------------------------------ PROCESS MANAGEMENT */

    private function process(): array
    {
        $byStatus = $this->safe('proc.status', fn () => $this->processes()->selectRaw('status s, COUNT(*) c')->groupBy('s')->pluck('c', 's')->toArray(), []);
        $running = (int) (($byStatus['pending'] ?? 0) + ($byStatus['in_progress'] ?? 0));
        $started = $this->safe('proc.started', fn () => $this->inRange($this->processes(), 'active_customer_processes.created_at')->count());
        $prevStarted = $this->safe('proc.prev', fn () => $this->inRange($this->processes(), 'active_customer_processes.created_at', $this->pf, $this->pt)->count());
        $completedQ = fn () => $this->inRange($this->processes()->where('active_customer_processes.status', 'completed')
            ->whereNotNull('active_customer_processes.completed_at'), 'active_customer_processes.completed_at');
        $completed = $this->safe('proc.completed', fn () => $completedQ()->count());
        $runningQ = fn () => $this->processes()->whereIn('active_customer_processes.status', ['pending', 'in_progress']);
        $overdueDate = Carbon::today()->subDays(30)->toDateString();

        // Running processes with progress (completed steps / total steps)
        $progressSub = DB::table('active_customer_process_steps')
            ->selectRaw("active_customer_process_id, COUNT(*) total, SUM(CASE WHEN status = 'completed' THEN 1 ELSE 0 END) done")
            ->groupBy('active_customer_process_id');

        // The step each running process is currently waiting on (lowest sort_order not yet completed)
        $currentStep = $this->safe('proc.stage', function () use ($runningQ) {
            $ids = $runningQ()->pluck('active_customer_processes.id');
            if ($ids->isEmpty()) {
                return [];
            }
            return DB::table('active_customer_process_steps as s')
                ->join('customer_process_steps as cps', 'cps.id', '=', 's.customer_process_step_id')
                ->join('active_customer_processes as a', 'a.id', '=', 's.active_customer_process_id')
                ->join('customer_processes as p', 'p.id', '=', 'a.process_id')
                ->whereIn('a.id', $ids)
                ->where('s.status', '!=', 'completed')
                ->whereRaw('cps.sort_order = (SELECT MIN(c2.sort_order) FROM active_customer_process_steps s2
                    JOIN customer_process_steps c2 ON c2.id = s2.customer_process_step_id
                    WHERE s2.active_customer_process_id = a.id AND s2.status != ?)', ['completed'])
                ->selectRaw("CONCAT(p.process_name, ' › ', cps.value) name, COUNT(DISTINCT a.id) value")
                ->groupBy('name')->orderByDesc('value')->limit(10)->get();
        }, []);

        return [
            'running' => $running,
            'pending' => (int) ($byStatus['pending'] ?? 0),
            'in_progress' => (int) ($byStatus['in_progress'] ?? 0),
            'completed_all' => (int) ($byStatus['completed'] ?? 0),
            'cancelled' => (int) ($byStatus['cancelled'] ?? 0),
            'total' => array_sum($byStatus),
            'started' => $started,
            'prev' => $prevStarted,
            'growth' => $this->growth($started, $prevStarted),
            'completed' => $completed,
            'completion_rate' => array_sum($byStatus) > 0 ? round(($byStatus['completed'] ?? 0) / array_sum($byStatus) * 100) : 0,
            'avg_days' => (float) $this->safe('proc.avgdays', fn () => round((float) $completedQ()
                ->selectRaw('AVG(DATEDIFF(active_customer_processes.completed_at, COALESCE(active_customer_processes.started_at, active_customer_processes.created_at))) d')
                ->value('d'), 1)),
            'overdue' => $this->safe('proc.overdue', fn () => $runningQ()->whereDate('active_customer_processes.created_at', '<', $overdueDate)->count()),
            'by_status' => [
                ['name' => 'Pending', 'value' => (int) ($byStatus['pending'] ?? 0)],
                ['name' => 'In progress', 'value' => (int) ($byStatus['in_progress'] ?? 0)],
                ['name' => 'Completed', 'value' => (int) ($byStatus['completed'] ?? 0)],
                ['name' => 'Cancelled', 'value' => (int) ($byStatus['cancelled'] ?? 0)],
            ],
            'started_trend' => $this->safe('proc.strend', fn () => $this->trend($this->inRange($this->processes(), 'active_customer_processes.created_at'), 'active_customer_processes.created_at'), self::EMPTY_TREND),
            'completed_trend' => $this->safe('proc.ctrend', fn () => $this->trend($completedQ(), 'active_customer_processes.completed_at'), self::EMPTY_TREND),
            'by_process' => $this->safe('proc.byproc', fn () => $this->processes()
                ->join('customer_processes', 'customer_processes.id', '=', 'active_customer_processes.process_id')
                ->selectRaw("customer_processes.process_name name,
                    SUM(CASE WHEN active_customer_processes.status IN ('pending','in_progress') THEN 1 ELSE 0 END) running,
                    SUM(CASE WHEN active_customer_processes.status = 'completed' THEN 1 ELSE 0 END) completed")
                ->groupBy('customer_processes.id', 'customer_processes.process_name')
                ->orderByRaw('COUNT(*) DESC')->limit(10)->get(), []),
            'stages' => $currentStep,
            'performers' => $this->safe('proc.perf', function () {
                $q = DB::table('active_customer_process_steps as s')
                    ->join('users', 'users.id', '=', 's.completed_by')
                    ->where('s.status', 'completed')
                    ->whereBetween(DB::raw('DATE(s.completed_at)'), [$this->f, $this->t]);
                if (!$this->isAdmin) {
                    $q->join('active_customer_processes as a', 'a.id', '=', 's.active_customer_process_id')
                        ->whereIn('a.customer_id', $this->custIds);
                }
                return $q->selectRaw('users.name, COUNT(s.id) value, COUNT(DISTINCT s.active_customer_process_id) meta')
                    ->groupBy('users.id', 'users.name')->orderByDesc('value')->limit(10)->get();
            }, []),
            'oldest' => $this->safe('proc.oldest', fn () => $runningQ()
                ->join('customers', 'customers.id', '=', 'active_customer_processes.customer_id')
                ->join('customer_processes', 'customer_processes.id', '=', 'active_customer_processes.process_id')
                ->leftJoinSub($progressSub, 'pg', 'pg.active_customer_process_id', '=', 'active_customer_processes.id')
                ->orderBy('active_customer_processes.created_at')->limit(8)
                ->get(['customers.name as customer', 'customer_processes.process_name as process', 'active_customer_processes.created_at', 'pg.total', 'pg.done'])
                ->map(fn ($r) => [
                    'name' => $r->customer ?: 'Customer',
                    'process' => $r->process,
                    'days' => Carbon::parse($r->created_at)->diffInDays(Carbon::today()),
                    'pct' => $r->total ? round($r->done / $r->total * 100) : 0,
                    'steps' => (int) $r->done . '/' . (int) $r->total,
                ]), []),
        ];
    }
}
