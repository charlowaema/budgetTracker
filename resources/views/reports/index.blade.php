@extends('layouts.app')
@section('page-title', 'Reports')
@section('title', 'Reports')

@section('content')

{{-- Filter Bar --}}
<div class="card mb-6 fade-up">
    <div class="card-body" style="padding:16px 24px">
        <form method="GET" action="{{ route('reports.index') }}">
            <div style="display:flex;align-items:end;gap:12px;flex-wrap:wrap">
                <div>
                    <label class="form-label">Month</label>
                    <select name="month" class="form-control">
                        @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ $month == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="form-label">Year</label>
                    <select name="year" class="form-control">
                        @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ $year == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <button type="submit" class="btn btn-primary">Generate Report</button>
                <a href="{{ route('reports.export', ['month' => $month, 'year' => $year]) }}" class="btn btn-ghost">
                    <svg width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                        <path d="M21 15v4a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2v-4"/><polyline points="7 10 12 15 17 10"/><line x1="12" y1="15" x2="12" y2="3"/>
                    </svg>
                    Export CSV
                </a>
            </div>
        </form>
    </div>
</div>

{{-- Summary Cards --}}
<div class="grid-4 mb-6">
    <div class="stat-card green fade-up fade-up-1">
        <div class="stat-icon green" style="width:36px;height:36px;border-radius:10px;margin-bottom:12px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/></svg>
        </div>
        <div class="stat-label">Income</div>
        <div class="stat-value text-green" style="font-size:20px">KES {{ number_format($totalIncome, 0) }}</div>
    </div>
    <div class="stat-card red fade-up fade-up-2">
        <div class="stat-icon red" style="width:36px;height:36px;border-radius:10px;margin-bottom:12px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/></svg>
        </div>
        <div class="stat-label">Expenses</div>
        <div class="stat-value text-red" style="font-size:20px">KES {{ number_format($totalExpenses, 0) }}</div>
    </div>
    <div class="stat-card blue fade-up fade-up-3">
        <div class="stat-icon blue" style="width:36px;height:36px;border-radius:10px;margin-bottom:12px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><line x1="12" y1="1" x2="12" y2="23"/><path d="M17 5H9.5a3.5 3.5 0 0 0 0 7h5a3.5 3.5 0 0 1 0 7H6"/></svg>
        </div>
        <div class="stat-label">Net Savings</div>
        <div class="stat-value {{ $netSavings >= 0 ? 'text-green' : 'text-red' }}" style="font-size:20px">KES {{ number_format($netSavings, 0) }}</div>
    </div>
    <div class="stat-card amber fade-up fade-up-4">
        <div class="stat-icon amber" style="width:36px;height:36px;border-radius:10px;margin-bottom:12px">
            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/></svg>
        </div>
        <div class="stat-label">Savings Rate</div>
        <div class="stat-value" style="font-size:20px;color:var(--amber)">{{ $savingsRate }}%</div>
    </div>
</div>

{{-- Charts --}}
<div class="grid-2 mb-6">
    <div class="card fade-up">
        <div class="card-header">
            <span class="card-title">Year Overview {{ $year }}</span>
        </div>
        <div class="card-body" style="height:260px;padding-top:8px">
            <canvas id="yearChart"></canvas>
        </div>
    </div>

    <div class="card fade-up">
        <div class="card-header">
            <span class="card-title">Spending by Category</span>
            <span class="badge badge-blue">{{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}</span>
        </div>
        <div class="card-body" style="height:260px;padding-top:8px">
            <canvas id="catChart"></canvas>
        </div>
    </div>
</div>

{{-- Category Breakdown & Top Expenses --}}
<div class="grid-2">
    <div class="card fade-up">
        <div class="card-header">
            <span class="card-title">Expense Breakdown</span>
        </div>
        <div class="card-body" style="padding-top:12px">
            @php $total = $categoryBreakdown->sum('total'); @endphp
            @forelse($categoryBreakdown as $cat => $data)
            @php $pct = $total > 0 ? round(($data['total'] / $total) * 100, 1) : 0; @endphp
            <div style="margin-bottom:14px">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:6px">
                    <div style="display:flex;align-items:center;gap:8px;font-size:13px">
                        <div style="width:8px;height:8px;border-radius:50%;background:{{ $data['color'] }}"></div>
                        <span style="font-weight:600">{{ $cat }}</span>
                        <span class="text-muted">({{ $data['count'] }} txns)</span>
                    </div>
                    <div style="display:flex;gap:12px;align-items:center">
                        <span class="text-muted text-sm">{{ $pct }}%</span>
                        <span style="font-weight:700;font-size:13px">KES {{ number_format($data['total'], 0) }}</span>
                    </div>
                </div>
                <div class="progress-bar" style="height:6px">
                    <div class="progress-fill" style="width:{{ $pct }}%;background:{{ $data['color'] }}"></div>
                </div>
            </div>
            @empty
            <div class="empty-state" style="padding:30px 20px">
                <div class="empty-icon">📊</div>
                <div class="empty-title">No expense data</div>
                <p class="empty-text">No expenses recorded for this period.</p>
            </div>
            @endforelse
        </div>
    </div>

    <div class="card fade-up">
        <div class="card-header">
            <span class="card-title">Top Expenses</span>
            <span class="badge badge-blue">{{ date('F', mktime(0,0,0,$month,1)) }} {{ $year }}</span>
        </div>
        <div class="table-wrapper">
            <table>
                <thead><tr><th>#</th><th>Description</th><th>Category</th><th style="text-align:right">Amount</th></tr></thead>
                <tbody>
                    @forelse($topExpenses as $i => $tx)
                    <tr>
                        <td><span style="font-family:'Syne',sans-serif;font-weight:700;color:var(--text-muted)">{{ $i + 1 }}</span></td>
                        <td>{{ $tx->description ?: '—' }}<br><span class="text-muted text-sm">{{ $tx->date->format('d M') }}</span></td>
                        <td><div class="cat-badge"><div class="cat-dot" style="background:{{ $tx->category->color ?? 'var(--accent)' }}"></div>{{ $tx->category->name }}</div></td>
                        <td style="text-align:right;font-family:'Syne',sans-serif;font-weight:700;color:var(--red)">KES {{ number_format($tx->amount, 0) }}</td>
                    </tr>
                    @empty
                    <tr><td colspan="4" style="text-align:center;padding:30px;color:var(--text-muted)">No expenses this period</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
const isDark = document.documentElement.classList.contains('dark');
const gridColor = isDark ? 'rgba(255,255,255,0.07)' : 'rgba(0,0,0,0.06)';
const tickColor = isDark ? '#8b949e' : '#6b7280';

// Year Chart
const yearCtx = document.getElementById('yearChart').getContext('2d');
const yearData = @json($yearlyData);
new Chart(yearCtx, {
    type: 'line',
    data: {
        labels: yearData.map(d => d.month),
        datasets: [
            {
                label: 'Income',
                data: yearData.map(d => d.income),
                borderColor: '#10b981', backgroundColor: 'rgba(16,185,129,0.1)',
                borderWidth: 2.5, pointRadius: 4, pointBackgroundColor: '#10b981',
                fill: true, tension: 0.4
            },
            {
                label: 'Expenses',
                data: yearData.map(d => d.expenses),
                borderColor: '#ef4444', backgroundColor: 'rgba(239,68,68,0.08)',
                borderWidth: 2.5, pointRadius: 4, pointBackgroundColor: '#ef4444',
                fill: true, tension: 0.4
            }
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: { legend: { position: 'top', labels: { usePointStyle: true, pointStyle: 'circle', font: { family: 'DM Sans', size: 12 }, color: tickColor, padding: 12 } } },
        scales: {
            x: { grid: { display: false }, ticks: { color: tickColor, font: { family: 'DM Sans', size: 11 } } },
            y: { grid: { color: gridColor }, ticks: { color: tickColor, font: { family: 'DM Sans', size: 11 }, callback: v => `${(v/1000).toFixed(0)}k` } }
        }
    }
});

// Category Donut
const catCtx = document.getElementById('catChart').getContext('2d');
const catData = @json($categoryBreakdown);
const catLabels = Object.keys(catData);
const catValues = catLabels.map(k => catData[k].total);
const catColors = catLabels.map(k => catData[k].color);
new Chart(catCtx, {
    type: 'doughnut',
    data: {
        labels: catLabels,
        datasets: [{ data: catValues, backgroundColor: catColors, borderWidth: 0, hoverOffset: 8 }]
    },
    options: {
        cutout: '65%',
        plugins: {
            legend: { position: 'right', labels: { usePointStyle: true, pointStyle: 'circle', font: { family: 'DM Sans', size: 12 }, color: tickColor, padding: 10 } },
            tooltip: { callbacks: { label: ctx => ` KES ${ctx.raw.toLocaleString()}` } }
        }
    }
});
</script>
@endpush
