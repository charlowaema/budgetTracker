@extends('layouts.app')
@section('page-title', 'Budgets')
@section('title', 'Budgets')

@section('content')

{{-- Summary --}}
<div class="grid-3 mb-6">
    <div class="stat-card blue fade-up fade-up-1">
        <div class="stat-icon blue" style="width:36px;height:36px;border-radius:10px;margin-bottom:12px">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>
        </div>
        <div class="stat-label">Total Budgeted</div>
        <div class="stat-value text-accent" style="font-size:22px">KES {{ number_format($totalBudget, 2) }}</div>
        <div class="stat-sub">{{ now()->format('F Y') }}</div>
    </div>
    <div class="stat-card red fade-up fade-up-2">
        <div class="stat-icon red" style="width:36px;height:36px;border-radius:10px;margin-bottom:12px">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/></svg>
        </div>
        <div class="stat-label">Total Spent</div>
        <div class="stat-value text-red" style="font-size:22px">KES {{ number_format($totalSpent, 2) }}</div>
    </div>
    <div class="stat-card green fade-up fade-up-3">
        <div class="stat-icon green" style="width:36px;height:36px;border-radius:10px;margin-bottom:12px">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="9 11 12 14 22 4"/><path d="M21 12v7a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h11"/></svg>
        </div>
        <div class="stat-label">Remaining</div>
        <div class="stat-value text-green" style="font-size:22px">KES {{ number_format(max(0, $totalBudget - $totalSpent), 2) }}</div>
    </div>
</div>

<div class="grid-2">
    {{-- Budget List --}}
    <div class="card fade-up" style="grid-column:span 1">
        <div class="card-header">
            <span class="card-title">{{ now()->format('F Y') }} Budgets</span>
            <span class="badge badge-blue">{{ $budgets->count() }} categories</span>
        </div>
        <div class="card-body">
            @forelse($budgets as $budget)
            @php
                $pct = $budget->percentage ?? 0;
                $color = $pct >= 90 ? 'var(--red)' : ($pct >= 70 ? 'var(--amber)' : 'var(--green)');
                $bgColor = $pct >= 90 ? 'var(--red-light)' : ($pct >= 70 ? 'var(--amber-light)' : 'var(--green-light)');
            @endphp
            <div style="padding:16px;background:var(--surface2);border-radius:12px;margin-bottom:12px;border:1px solid var(--border)">
                <div style="display:flex;justify-content:space-between;align-items:center;margin-bottom:10px">
                    <div style="display:flex;align-items:center;gap:8px">
                        <div style="width:32px;height:32px;border-radius:8px;display:grid;place-items:center;background:{{ $budget->category->color ?? 'var(--accent)' }}20;color:{{ $budget->category->color ?? 'var(--accent)' }}">
                            <svg width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="12" r="10"/></svg>
                        </div>
                        <div>
                            <div style="font-weight:700;font-size:14px">{{ $budget->category->name }}</div>
                            <div class="text-muted text-sm">{{ $budget->period }}</div>
                        </div>
                    </div>
                    <div style="text-align:right">
                        <div style="font-family:'Syne',sans-serif;font-weight:800;font-size:16px;color:{{ $color }}">{{ $pct }}%</div>
                        <form method="POST" action="{{ route('budgets.destroy', $budget) }}" style="display:inline" onsubmit="return confirm('Delete budget?')">
                            @csrf @method('DELETE')
                            <button type="submit" style="background:none;border:none;cursor:pointer;color:var(--text-muted);font-size:11px;padding:0">Remove</button>
                        </form>
                    </div>
                </div>
                <div class="progress-bar" style="height:10px;margin-bottom:8px">
                    <div class="progress-fill" style="width:{{ $pct }}%;background:{{ $color }}"></div>
                </div>
                <div style="display:flex;justify-content:space-between;font-size:12px;color:var(--text-muted)">
                    <span>Spent: <strong style="color:var(--text)">KES {{ number_format($budget->spent, 0) }}</strong></span>
                    <span>Budget: <strong style="color:var(--text)">KES {{ number_format($budget->amount, 0) }}</strong></span>
                    <span style="padding:2px 8px;border-radius:20px;background:{{ $bgColor }};color:{{ $color }};font-weight:600">
                        @if($pct >= 100) Over budget!
                        @elseif($pct >= 90) Almost full
                        @else KES {{ number_format($budget->remaining, 0) }} left @endif
                    </span>
                </div>
            </div>
            @empty
            <div class="empty-state" style="padding:40px 20px">
                <div class="empty-icon">🎯</div>
                <div class="empty-title">No budgets set</div>
                <p class="empty-text">Create budgets to track your spending limits.</p>
            </div>
            @endforelse
        </div>
    </div>

    {{-- Add Budget Form --}}
    <div class="card fade-up">
        <div class="card-header">
            <span class="card-title">Set a Budget</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('budgets.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Choose expense category...</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}">{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>

                <div class="form-group">
                    <label class="form-label">Budget Amount (KES)</label>
                    <div style="position:relative">
                        <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-weight:700;color:var(--text-muted)">KES</span>
                        <input type="number" name="amount" step="1" min="1" class="form-control" style="padding-left:54px;font-family:'Syne',sans-serif;font-weight:700;font-size:18px" placeholder="0" required>
                    </div>
                </div>

                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Month</label>
                        <select name="month" class="form-control" required>
                            @for($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ $m == $month ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                            @endfor
                        </select>
                    </div>
                    <div class="form-group">
                        <label class="form-label">Year</label>
                        <select name="year" class="form-control" required>
                            @for($y = now()->year; $y >= now()->year - 2; $y--)
                            <option value="{{ $y }}" {{ $y == $year ? 'selected' : '' }}>{{ $y }}</option>
                            @endfor
                        </select>
                    </div>
                </div>

                <div style="background:var(--accent-light);border:1px solid var(--accent);border-radius:10px;padding:12px 14px;margin-bottom:18px;font-size:13px;color:var(--accent)">
                    💡 If a budget already exists for this category/month, it will be updated.
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%">Save Budget</button>
            </form>
        </div>
    </div>
</div>
@endsection
