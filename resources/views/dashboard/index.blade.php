@extends('layouts.app')
@section('page-title', 'Dashboard')
@section('title', 'Dashboard')

@section('content')
<div class="mb-6 fade-up">
    <p class="text-muted text-sm">Welcome back, <strong>{{ Auth::user()->name }}</strong> — here's your financial overview for {{ now()->format('F Y') }}.</p>
</div>

{{-- STAT CARDS --}}
<div class="grid-4 mb-6">
    <div class="stat-card blue fade-up fade-up-1">
        <div class="stat-icon blue">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/>
            </svg>
        </div>
        <div class="stat-label">Total Balance</div>
        <div class="stat-value {{ $totalBalance >= 0 ? 'text-green' : 'text-red' }}">
            KES {{ number_format($totalBalance, 2) }}
        </div>
        <div class="stat-sub">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/>
            </svg>
            All time balance
        </div>
    </div>

    <div class="stat-card green fade-up fade-up-2">
        <div class="stat-icon green">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/>
            </svg>
        </div>
        <div class="stat-label">Monthly Income</div>
        <div class="stat-value text-green">KES {{ number_format($monthlyIncome, 2) }}</div>
        <div class="stat-sub">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
            </svg>
            {{ now()->format('F Y') }}
        </div>
    </div>

    <div class="stat-card red fade-up fade-up-3">
        <div class="stat-icon red">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/>
            </svg>
        </div>
        <div class="stat-label">Monthly Expenses</div>
        <div class="stat-value text-red">KES {{ number_format($monthlyExpenses, 2) }}</div>
        <div class="stat-sub">
            <svg width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <rect x="3" y="4" width="18" height="18" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/>
            </svg>
            {{ now()->format('F Y') }}
        </div>
    </div>

    <div class="stat-card amber fade-up fade-up-4">
        <div class="stat-icon amber">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2">
                <circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/>
            </svg>
        </div>
        <div class="stat-label">Savings Rate</div>
        <div class="stat-value" style="color: var(--amber)">{{ $savingsRate }}%</div>
        <div class="stat-sub">% of monthly income saved</div>
    </div>
</div>

{{-- CHARTS ROW --}}
<div class="grid-2 mb-6">
    {{-- Spending by Category --}}
    <div class="card fade-up">
        <div class="card-header">
            <span class="card-title">Spending by Category</span>
            <span class="badge badge-blue">{{ now()->format('M Y') }}</span>
        </div>
        <div class="card-body" style="display:flex;align-items:center;gap:32px">
            <div style="flex:0 0 200px;height:200px;position:relative">
                <canvas id="donutChart"></canvas>
                <div style="position:absolute;inset:0;display:flex;flex-direction:column;align-items:center;justify-content:center;pointer-events:none">
                    <div class="text-muted text-sm">Total</div>
                    <div style="font-family:'Syne',sans-serif;font-weight:800;font-size:20px">KES {{ number_format($monthlyExpenses, 0) }}</div>
                </div>
            </div>
            <div style="flex:1">
                @forelse($spendingByCategory->take(6) as $cat => $amount)
                <div style="display:flex;justify-content:space-between;align-items:center;padding:6px 0;border-bottom:1px solid var(--border)">
                    <div style="display:flex;align-items:center;gap:8px;font-size:13px">
                        <div style="width:8px;height:8px;border-radius:50%;background:hsl({{ ($loop->index * 45) }},75%,55%)"></div>
                        {{ $cat }}
                    </div>
                    <div style="font-weight:600;font-size:13px">KES {{ number_format($amount, 0) }}</div>
                </div>
                @empty
                <div class="text-muted text-sm" style="text-align:center;padding:20px">No expenses this month</div>
                @endforelse
            </div>
        </div>
    </div>

    {{-- Monthly Overview --}}
    <div class="card fade-up">
        <div class="card-header">
            <span class="card-title">Monthly Overview</span>
            <span class="badge badge-blue">Last 6 months</span>
        </div>
        <div class="card-body" style="height:240px;padding-top:12px">
            <canvas id="barChart"></canvas>
        </div>
    </div>
</div>

{{-- BOTTOM ROW --}}
<div class="grid-2">
    {{-- Recent Transactions --}}
    <div class="card fade-up" style="grid-column: span 1">
        <div class="card-header">
            <span class="card-title">Recent Transactions</span>
            <a href="{{ route('transactions.index') }}" class="btn btn-ghost btn-xs">View all →</a>
        </div>
        @forelse($recentTransactions as $tx)
        <div style="display:flex;align-items:center;gap:12px;padding:14px 20px;border-bottom:1px solid var(--border)">
            <div style="width:38px;height:38px;border-radius:10px;display:grid;place-items:center;font-size:16px;flex-shrink:0;background:{{ $tx->type === 'income' ? 'var(--green-light)' : 'var(--red-light)' }}">
                {{ $tx->type === 'income' ? '↑' : '↓' }}
            </div>
            <div style="flex:1;min-width:0">
                <div style="font-weight:600;font-size:14px;white-space:nowrap;overflow:hidden;text-overflow:ellipsis">
                    {{ $tx->description ?: $tx->category->name }}
                </div>
                <div class="text-muted text-sm">{{ $tx->category->name }} · {{ $tx->date->format('d M') }}</div>
            </div>
            <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:15px;color:{{ $tx->type === 'income' ? 'var(--green)' : 'var(--red)' }};flex-shrink:0">
                {{ $tx->type === 'income' ? '+' : '-' }} KES {{ number_format($tx->amount, 0) }}
            </div>
        </div>
        @empty
        <div class="empty-state">
            <div class="empty-icon">💳</div>
            <div class="empty-title">No transactions yet</div>
            <p class="empty-text">Start by adding your first transaction.</p>
        </div>
        @endforelse
    </div>

    {{-- Budget Progress + Goals --}}
    <div style="display:flex;flex-direction:column;gap:20px">
        {{-- Budget Overview --}}
        <div class="card fade-up">
            <div class="card-header">
                <span class="card-title">Budget Status</span>
                <a href="{{ route('budgets.index') }}" class="btn btn-ghost btn-xs">Manage →</a>
            </div>
            <div class="card-body" style="padding-top:12px">
                @forelse($budgets->take(4) as $budget)
                @php
                    $pct = $budget->amount > 0 ? min(100, round(($budget->spent / $budget->amount) * 100, 1)) : 0;
                    $color = $pct >= 90 ? 'var(--red)' : ($pct >= 70 ? 'var(--amber)' : 'var(--green)');
                @endphp
                <div style="margin-bottom:16px">
                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px">
                        <div style="display:flex;align-items:center;gap:6px">
                            <div class="cat-dot" style="background:{{ $budget->category->color ?? 'var(--accent)' }}"></div>
                            <span style="font-weight:600">{{ $budget->category->name }}</span>
                        </div>
                        <span class="text-muted">KES {{ number_format($budget->spent, 0) }} / {{ number_format($budget->amount, 0) }}</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width:{{ $pct }}%;background:{{ $color }}"></div>
                    </div>
                </div>
                @empty
                <div class="text-muted text-sm" style="text-align:center;padding:16px">No budgets set for this month. <a href="{{ route('budgets.index') }}" style="color:var(--accent)">Set budgets →</a></div>
                @endforelse
            </div>
        </div>

        {{-- Savings Goals --}}
        <div class="card fade-up">
            <div class="card-header">
                <span class="card-title">Savings Goals</span>
                <a href="{{ route('goals.index') }}" class="btn btn-ghost btn-xs">View all →</a>
            </div>
            <div class="card-body" style="padding-top:12px">
                @forelse($savingsGoals as $goal)
                @php $pct = $goal->target_amount > 0 ? min(100, round(($goal->current_amount / $goal->target_amount) * 100, 1)) : 0; @endphp
                <div style="margin-bottom:16px">
                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:6px">
                        <span style="font-weight:600">{{ $goal->name }}</span>
                        <span style="color:var(--accent);font-weight:700">{{ $pct }}%</span>
                    </div>
                    <div class="progress-bar">
                        <div class="progress-fill" style="width:{{ $pct }}%;background:{{ $goal->color ?? 'var(--accent)' }}"></div>
                    </div>
                    <div class="text-muted text-sm" style="margin-top:4px">
                        KES {{ number_format($goal->current_amount, 0) }} of KES {{ number_format($goal->target_amount, 0) }}
                        @if($goal->deadline) · Due {{ $goal->deadline->format('d M Y') }} @endif
                    </div>
                </div>
                @empty
                <div class="text-muted text-sm" style="text-align:center;padding:16px">No goals yet. <a href="{{ route('goals.index') }}" style="color:var(--accent)">Create one →</a></div>
                @endforelse
            </div>
        </div>
    </div>
</div>
@endsection

@push('scripts')
<script>
// Donut Chart
const donutCtx = document.getElementById('donutChart').getContext('2d');
const categoryData = @json($spendingByCategory);
const labels = Object.keys(categoryData);
const values = Object.values(categoryData);
const colors = labels.map((_, i) => `hsl(${i * 45}, 75%, 55%)`);

new Chart(donutCtx, {
    type: 'doughnut',
    data: {
        labels,
        datasets: [{ data: values, backgroundColor: colors, borderWidth: 0, hoverOffset: 6 }]
    },
    options: {
        cutout: '70%',
        plugins: { legend: { display: false }, tooltip: {
            callbacks: { label: ctx => ` KES ${ctx.raw.toLocaleString()}` }
        }},
        animation: { animateRotate: true, duration: 900, easing: 'easeInOutQuart' }
    }
});

// Bar Chart
const barCtx = document.getElementById('barChart').getContext('2d');
const overview = @json($monthlyOverview);
const isDark = document.documentElement.classList.contains('dark');
const gridColor = isDark ? 'rgba(255,255,255,0.07)' : 'rgba(0,0,0,0.06)';

new Chart(barCtx, {
    type: 'bar',
    data: {
        labels: overview.map(d => d.month),
        datasets: [
            { label: 'Income', data: overview.map(d => d.income), backgroundColor: 'rgba(16,185,129,0.85)', borderRadius: 6, borderSkipped: false },
            { label: 'Expenses', data: overview.map(d => d.expenses), backgroundColor: 'rgba(239,68,68,0.85)', borderRadius: 6, borderSkipped: false }
        ]
    },
    options: {
        responsive: true, maintainAspectRatio: false,
        plugins: {
            legend: { position: 'top', labels: { usePointStyle: true, pointStyle: 'circle', font: { family: 'DM Sans', size: 12 }, color: isDark ? '#8b949e' : '#6b7280', padding: 16 } },
            tooltip: { callbacks: { label: ctx => ` KES ${ctx.raw.toLocaleString()}` } }
        },
        scales: {
            x: { grid: { display: false }, ticks: { color: isDark ? '#8b949e' : '#6b7280', font: { family: 'DM Sans', size: 12 } } },
            y: { grid: { color: gridColor }, ticks: { color: isDark ? '#8b949e' : '#6b7280', font: { family: 'DM Sans', size: 12 }, callback: v => `KES ${(v/1000).toFixed(0)}k` } }
        },
        animation: { duration: 900, easing: 'easeInOutQuart' }
    }
});
</script>
@endpush
