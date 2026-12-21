<x-app-layout>
<style>
    .hd-wrap { --hd-primary:#3b4a8f; --hd-ink:#1f2a44; --hd-muted:#6b7590; --hd-card:#fff; --hd-line:#e7eaf3;
        font-family: inherit; color: var(--hd-ink); padding: 6px 4px 30px; }
    .hd-hero { position: relative; overflow: hidden; border-radius: 18px; padding: 26px 30px; color: #fff;
        background: linear-gradient(120deg, #2d3a78, #3b4a8f 45%, #4f7fd9); box-shadow: 0 10px 30px rgba(59,74,143,.25); }
    .hd-hero h2 { margin: 0; font-weight: 700; font-size: 26px; color: #fff; }
    .hd-hero p { margin: 6px 0 0; opacity: .85; font-size: 14px; }
    .hd-hero .hd-date { position: absolute; right: 30px; top: 50%; transform: translateY(-50%); text-align: right; }
    .hd-hero .hd-date b { display: block; font-size: 28px; line-height: 1; }
    .hd-bubble { position: absolute; border-radius: 50%; background: rgba(255,255,255,.08); animation: hdFloat 9s ease-in-out infinite; }
    .hd-bubble.b1 { width: 180px; height: 180px; right: 18%; top: -70px; }
    .hd-bubble.b2 { width: 110px; height: 110px; right: 32%; bottom: -50px; animation-delay: -3s; }
    .hd-bubble.b3 { width: 60px; height: 60px; right: 8%; bottom: 10px; animation-delay: -6s; }
    @keyframes hdFloat { 0%,100% { transform: translateY(0) } 50% { transform: translateY(-14px) } }

    .hd-grid { display: grid; gap: 18px; margin-top: 20px; }
    .hd-kpis { grid-template-columns: repeat(auto-fill, minmax(220px, 1fr)); }
    .hd-row2 { grid-template-columns: 2fr 1fr; }
    .hd-row3 { grid-template-columns: repeat(3, 1fr); }
    @media (max-width: 1100px) { .hd-row2, .hd-row3 { grid-template-columns: 1fr; } .hd-hero .hd-date { display: none; } }

    .hd-card { background: var(--hd-card); border: 1px solid var(--hd-line); border-radius: 16px; padding: 18px 20px;
        box-shadow: 0 2px 10px rgba(31,42,68,.05); transition: transform .25s ease, box-shadow .25s ease;
        opacity: 0; transform: translateY(18px); animation: hdUp .6s cubic-bezier(.2,.7,.3,1) forwards; }
    .hd-card:hover { transform: translateY(-4px); box-shadow: 0 12px 26px rgba(31,42,68,.12); }
    @keyframes hdUp { to { opacity: 1; transform: translateY(0); } }

    .hd-kpi { display: flex; align-items: center; gap: 14px; position: relative; overflow: hidden; }
    .hd-kpi::after { content: ""; position: absolute; inset: 0; background: linear-gradient(110deg, transparent 30%, rgba(255,255,255,.6) 50%, transparent 70%);
        transform: translateX(-100%); }
    .hd-kpi:hover::after { animation: hdShine .9s ease; }
    @keyframes hdShine { to { transform: translateX(100%); } }
    .hd-ic { width: 52px; height: 52px; border-radius: 14px; display: grid; place-items: center; flex-shrink: 0; color: #fff; }
    .hd-ic i { font-size: 26px; }
    .hd-kpi .hd-val { font-size: 24px; font-weight: 700; line-height: 1.1; }
    .hd-kpi .hd-lbl { font-size: 13px; color: var(--hd-muted); margin-top: 2px; }
    .hd-kpi .hd-sub { font-size: 12px; margin-top: 4px; color: var(--hd-muted); }
    .hd-up { color: #16a34a; font-weight: 600; } .hd-down { color: #dc2626; font-weight: 600; }
    .c1 { background: linear-gradient(135deg,#4f7fd9,#3b4a8f); } .c2 { background: linear-gradient(135deg,#22c55e,#15803d); }
    .c3 { background: linear-gradient(135deg,#f59e0b,#d97706); } .c4 { background: linear-gradient(135deg,#a855f7,#7c3aed); }
    .c5 { background: linear-gradient(135deg,#06b6d4,#0e7490); } .c6 { background: linear-gradient(135deg,#f43f5e,#be123c); }
    .c7 { background: linear-gradient(135deg,#64748b,#334155); } .c8 { background: linear-gradient(135deg,#14b8a6,#0f766e); }

    .hd-progress { height: 6px; background: #eef1f8; border-radius: 6px; margin-top: 8px; overflow: hidden; }
    .hd-progress span { display: block; height: 100%; width: 0; border-radius: 6px; background: linear-gradient(90deg,#22c55e,#16a34a); transition: width 1.4s cubic-bezier(.2,.7,.3,1); }

    .hd-title { display: flex; align-items: center; justify-content: space-between; margin-bottom: 12px; }
    .hd-title h4 { margin: 0; font-size: 16px; font-weight: 700; color: var(--hd-ink); }
    .hd-title small { color: var(--hd-muted); }
    .hd-chart { position: relative; height: 280px; }
    .hd-chart.sm { height: 240px; }
    .hd-empty { position: absolute; inset: 0; display: grid; place-items: center; color: var(--hd-muted); font-size: 13px; }

    .hd-list { list-style: none; margin: 0; padding: 0; }
    .hd-list li { display: flex; align-items: center; gap: 12px; padding: 10px 0; border-bottom: 1px dashed var(--hd-line); }
    .hd-list li:last-child { border-bottom: 0; }
    .hd-av { width: 36px; height: 36px; border-radius: 50%; display: grid; place-items: center; font-weight: 700; color: #fff; font-size: 14px; flex-shrink: 0; }
    .hd-list .hd-main { flex: 1; min-width: 0; }
    .hd-list .hd-main b { display: block; font-size: 14px; white-space: nowrap; overflow: hidden; text-overflow: ellipsis; }
    .hd-list .hd-main small { color: var(--hd-muted); }
    .hd-list .hd-amt { font-weight: 700; font-size: 14px; white-space: nowrap; }
    .hd-rank { font-size: 18px; width: 24px; text-align: center; }
    .hd-none { color: var(--hd-muted); font-size: 13px; padding: 20px 0; text-align: center; }
    .hd-pulse { display: inline-block; width: 8px; height: 8px; border-radius: 50%; background: #22c55e; margin-right: 6px;
        box-shadow: 0 0 0 0 rgba(34,197,94,.6); animation: hdPulse 1.8s infinite; }
    @keyframes hdPulse { 70% { box-shadow: 0 0 0 10px rgba(34,197,94,0); } 100% { box-shadow: 0 0 0 0 rgba(34,197,94,0); } }
</style>

@php
    $presentPct = $kpi['team_size'] > 0 ? min(100, round($kpi['present_today'] / $kpi['team_size'] * 100)) : 0;
    $hour = now()->hour;
    $greet = $hour < 12 ? 'Good Morning' : ($hour < 17 ? 'Good Afternoon' : 'Good Evening');
    $cards = [
        ['ic' => 'payments',        'c' => 'c1', 'val' => $kpi['orders_value'], 'money' => true, 'lbl' => 'Order Value (This Month)',
         'sub' => $kpi['orders_growth'] === null ? $kpi['orders_count'].' orders' :
                  '<span class="'.($kpi['orders_growth'] >= 0 ? 'hd-up' : 'hd-down').'">'.($kpi['orders_growth'] >= 0 ? '▲' : '▼').' '.abs($kpi['orders_growth']).'%</span> vs last month · '.$kpi['orders_count'].' orders'],
        ['ic' => 'groups',          'c' => 'c2', 'val' => $kpi['customers'],   'lbl' => 'Total Customers', 'sub' => '+'.$kpi['new_customers'].' new this month'],
        ['ic' => 'leaderboard',     'c' => 'c3', 'val' => $kpi['leads_month'], 'lbl' => 'Leads (This Month)', 'sub' => number_format($kpi['leads_total']).' total leads'],
        ['ic' => 'how_to_reg',      'c' => 'c4', 'val' => $kpi['present_today'], 'lbl' => 'Present Today', 'sub' => 'of '.$kpi['team_size'].' team members', 'progress' => $presentPct],
        ['ic' => 'where_to_vote',   'c' => 'c5', 'val' => $kpi['checkins_today'], 'lbl' => 'Check-ins Today', 'sub' => '<span class="hd-pulse"></span>Live field activity'],
        ['ic' => 'task_alt',        'c' => 'c8', 'val' => $kpi['open_tasks'],  'lbl' => 'Open Tasks', 'sub' => 'Pending / In progress / Reopen'],
        ['ic' => 'support_agent',   'c' => 'c6', 'val' => $kpi['open_complaints'], 'lbl' => 'Open Complaints', 'sub' => 'Open + Pending'],
        ['ic' => 'receipt_long',    'c' => 'c7', 'val' => $kpi['pending_expense'], 'money' => true, 'lbl' => 'Expenses Pending Approval', 'sub' => 'Awaiting checker'],
    ];
    $avColors = ['#4f7fd9','#22c55e','#f59e0b','#a855f7','#06b6d4','#f43f5e'];
@endphp

<div class="hd-wrap">
    <div class="hd-hero">
        <span class="hd-bubble b1"></span><span class="hd-bubble b2"></span><span class="hd-bubble b3"></span>
        <h2>{{ $greet }}, {{ Auth::user()->name }} 👋</h2>
        <p>Here's what's happening across your team today.</p>
        <div class="hd-date"><b>{{ now()->format('d') }}</b>{{ now()->format('F Y, l') }}</div>
    </div>

    {{-- KPI cards --}}
    <div class="hd-grid hd-kpis">
        @foreach($cards as $i => $c)
            <div class="hd-card hd-kpi" style="animation-delay: {{ 0.05 * $i }}s">
                <div class="hd-ic {{ $c['c'] }}"><i class="material-icons">{{ $c['ic'] }}</i></div>
                <div style="flex:1;min-width:0">
                    <div class="hd-val" data-count="{{ $c['val'] }}" data-money="{{ !empty($c['money']) ? 1 : 0 }}">0</div>
                    <div class="hd-lbl">{{ $c['lbl'] }}</div>
                    <div class="hd-sub">{!! $c['sub'] !!}</div>
                    @isset($c['progress'])
                        <div class="hd-progress"><span data-width="{{ $c['progress'] }}"></span></div>
                    @endisset
                </div>
            </div>
        @endforeach
    </div>

    {{-- Orders trend + Leads status --}}
    <div class="hd-grid hd-row2">
        <div class="hd-card" style="animation-delay:.4s">
            <div class="hd-title"><h4>Order Value Trend</h4><small>Last 12 months</small></div>
            <div class="hd-chart"><canvas id="hdOrders"></canvas></div>
        </div>
        <div class="hd-card" style="animation-delay:.45s">
            <div class="hd-title"><h4>Leads by Status</h4><small>All time</small></div>
            <div class="hd-chart"><canvas id="hdLeads"></canvas></div>
        </div>
    </div>

    {{-- Attendance / Complaints / Tasks --}}
    <div class="hd-grid hd-row3">
        <div class="hd-card" style="animation-delay:.5s">
            <div class="hd-title"><h4>Attendance</h4><small>Last 7 days</small></div>
            <div class="hd-chart sm"><canvas id="hdAttendance"></canvas></div>
        </div>
        <div class="hd-card" style="animation-delay:.55s">
            <div class="hd-title"><h4>Complaints</h4><small>By status</small></div>
            <div class="hd-chart sm"><canvas id="hdComplaints"></canvas></div>
        </div>
        <div class="hd-card" style="animation-delay:.6s">
            <div class="hd-title"><h4>Tasks</h4><small>By status</small></div>
            <div class="hd-chart sm"><canvas id="hdTasks"></canvas></div>
        </div>
    </div>

    {{-- Lists --}}
    <div class="hd-grid hd-row3">
        <div class="hd-card" style="animation-delay:.65s">
            <div class="hd-title"><h4>🏆 Top Performers</h4><small>This month</small></div>
            <ul class="hd-list">
                @forelse($topPerformers as $i => $p)
                    <li>
                        <span class="hd-rank">{{ ['🥇','🥈','🥉'][$i] ?? ($i + 1) }}</span>
                        <span class="hd-av" style="background:{{ $avColors[$i % 6] }}">{{ strtoupper(mb_substr($p->name, 0, 1)) }}</span>
                        <div class="hd-main"><b>{{ $p->name }}</b><small>{{ $p->orders }} orders</small></div>
                        <span class="hd-amt">₹{{ number_format($p->total, 0) }}</span>
                    </li>
                @empty
                    <li class="hd-none">No orders this month yet</li>
                @endforelse
            </ul>
        </div>
        <div class="hd-card" style="animation-delay:.7s">
            <div class="hd-title"><h4>Recent Orders</h4><a href="{{ url('orders') }}"><small>View all →</small></a></div>
            <ul class="hd-list">
                @forelse($recentOrders as $i => $o)
                    <li>
                        <span class="hd-av" style="background:{{ $avColors[($i + 2) % 6] }}"><i class="material-icons" style="font-size:18px">shopping_bag</i></span>
                        <div class="hd-main"><b>{{ optional($o->buyers)->name ?? 'Customer' }}</b>
                            <small>#{{ $o->orderno ?? $o->id }} · {{ $o->order_date ? \Carbon\Carbon::parse($o->order_date)->format('d M Y') : '' }}</small></div>
                        <span class="hd-amt">₹{{ number_format((float) $o->grand_total, 0) }}</span>
                    </li>
                @empty
                    <li class="hd-none">No orders yet</li>
                @endforelse
            </ul>
        </div>
        <div class="hd-card" style="animation-delay:.75s">
            <div class="hd-title"><h4>Latest Leads</h4><a href="{{ url('leads') }}"><small>View all →</small></a></div>
            <ul class="hd-list">
                @forelse($recentLeads as $i => $l)
                    <li>
                        <span class="hd-av" style="background:{{ $avColors[($i + 4) % 6] }}">{{ strtoupper(mb_substr($l->company_name ?: 'L', 0, 1)) }}</span>
                        <div class="hd-main"><b>{{ $l->company_name ?: 'Unnamed lead' }}</b>
                            <small>{{ $l->lead_source ?: 'Direct' }} · {{ optional($l->created_at)->diffForHumans() }}</small></div>
                    </li>
                @empty
                    <li class="hd-none">No leads yet</li>
                @endforelse
            </ul>
        </div>
    </div>

    {{-- Customers by type --}}
    <div class="hd-grid" style="grid-template-columns:1fr">
        <div class="hd-card" style="animation-delay:.8s">
            <div class="hd-title"><h4>Customers by Type</h4><small>Your network</small></div>
            <div class="hd-chart sm"><canvas id="hdCustomers"></canvas></div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/chart.js@4.4.1/dist/chart.umd.min.js"></script>
<script>
(function () {
    // ---- Indian number formatting ----
    function inr(n, money) {
        n = Number(n) || 0;
        if (money) {
            if (n >= 1e7) return '₹' + (n / 1e7).toFixed(2) + ' Cr';
            if (n >= 1e5) return '₹' + (n / 1e5).toFixed(2) + ' L';
            return '₹' + Math.round(n).toLocaleString('en-IN');
        }
        return Math.round(n).toLocaleString('en-IN');
    }

    // ---- Count-up animation for KPI values ----
    document.querySelectorAll('.hd-val[data-count]').forEach(function (el, i) {
        var target = parseFloat(el.dataset.count) || 0, money = el.dataset.money === '1';
        var dur = 1400, start = null, delay = 150 + i * 60;
        setTimeout(function () {
            function step(ts) {
                if (!start) start = ts;
                var p = Math.min((ts - start) / dur, 1), eased = 1 - Math.pow(1 - p, 3);
                el.textContent = inr(target * eased, money);
                if (p < 1) requestAnimationFrame(step);
            }
            requestAnimationFrame(step);
        }, delay);
    });
    setTimeout(function () {
        document.querySelectorAll('.hd-progress span').forEach(function (s) { s.style.width = s.dataset.width + '%'; });
    }, 500);

    if (typeof Chart === 'undefined') return;

    var charts = @json($charts);
    var palette = ['#4f7fd9', '#22c55e', '#f59e0b', '#a855f7', '#06b6d4', '#f43f5e', '#14b8a6', '#64748b'];
    Chart.defaults.font.family = getComputedStyle(document.body).fontFamily;
    Chart.defaults.color = '#6b7590';
    Chart.defaults.plugins.legend.labels.usePointStyle = true;
    Chart.defaults.animation.duration = 1400;

    function empty(id, d) {
        var total = (d.data || []).reduce(function (a, b) { return a + Number(b); }, 0);
        if (total > 0) return false;
        var c = document.getElementById(id).parentNode;
        c.insertAdjacentHTML('beforeend', '<div class="hd-empty">No data available</div>');
        return true;
    }
    var grid = { color: '#eef1f8' };

    // Orders trend (gradient area line)
    if (!empty('hdOrders', charts.orders)) {
        var ctx = document.getElementById('hdOrders').getContext('2d');
        var g = ctx.createLinearGradient(0, 0, 0, 280);
        g.addColorStop(0, 'rgba(79,127,217,.35)'); g.addColorStop(1, 'rgba(79,127,217,0)');
        new Chart(ctx, {
            type: 'line',
            data: { labels: charts.orders.labels, datasets: [{ label: 'Order Value', data: charts.orders.data,
                borderColor: '#3b4a8f', backgroundColor: g, fill: true, tension: .4, borderWidth: 3,
                pointBackgroundColor: '#fff', pointBorderColor: '#3b4a8f', pointBorderWidth: 2, pointRadius: 4, pointHoverRadius: 7 }] },
            options: { maintainAspectRatio: false, plugins: { legend: { display: false },
                    tooltip: { callbacks: { label: function (c) { return ' ' + inr(c.parsed.y, true); } } } },
                scales: { y: { grid: grid, ticks: { callback: function (v) { return inr(v, true); } } }, x: { grid: { display: false } } } }
        });
    }

    function doughnut(id, d) {
        if (empty(id, d)) return;
        new Chart(document.getElementById(id), {
            type: 'doughnut',
            data: { labels: d.labels, datasets: [{ data: d.data, backgroundColor: palette, borderWidth: 3, borderColor: '#fff', hoverOffset: 10 }] },
            options: { maintainAspectRatio: false, cutout: '65%', animation: { animateRotate: true, animateScale: true },
                plugins: { legend: { position: 'bottom' } } }
        });
    }
    function bar(id, d, color, horizontal) {
        if (empty(id, d)) return;
        new Chart(document.getElementById(id), {
            type: 'bar',
            data: { labels: d.labels, datasets: [{ data: d.data, backgroundColor: color || palette, borderRadius: 8, maxBarThickness: 34 }] },
            options: { maintainAspectRatio: false, indexAxis: horizontal ? 'y' : 'x', plugins: { legend: { display: false } },
                scales: { y: { grid: horizontal ? { display: false } : grid, beginAtZero: true, ticks: { precision: 0 } },
                          x: { grid: horizontal ? grid : { display: false }, beginAtZero: true, ticks: { precision: 0 } } } }
        });
    }

    doughnut('hdLeads', charts.leads);
    bar('hdAttendance', charts.attendance, '#a855f7');
    bar('hdComplaints', charts.complaints, ['#94a3b8', '#f59e0b', '#06b6d4', '#22c55e', '#3b4a8f', '#f43f5e']);
    doughnut('hdTasks', charts.tasks);
    bar('hdCustomers', charts.customers, palette, true);
})();
</script>
</x-app-layout>
