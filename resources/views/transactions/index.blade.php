@extends('layouts.app')
@section('page-title', 'Transactions')
@section('title', 'Transactions')

@section('content')

{{-- SUMMARY STRIP --}}
<div class="grid-3 mb-6">
    <div class="stat-card green fade-up fade-up-1">
        <div class="stat-icon green" style="width:36px;height:36px;border-radius:10px;margin-bottom:12px">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 6 13.5 15.5 8.5 10.5 1 18"/><polyline points="17 6 23 6 23 12"/></svg>
        </div>
        <div class="stat-label">Total Income</div>
        <div class="stat-value text-green" style="font-size:22px">KES {{ number_format($totalIncome, 2) }}</div>
    </div>
    <div class="stat-card red fade-up fade-up-2">
        <div class="stat-icon red" style="width:36px;height:36px;border-radius:10px;margin-bottom:12px">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><polyline points="23 18 13.5 8.5 8.5 13.5 1 6"/><polyline points="17 18 23 18 23 12"/></svg>
        </div>
        <div class="stat-label">Total Expenses</div>
        <div class="stat-value text-red" style="font-size:22px">KES {{ number_format($totalExpenses, 2) }}</div>
    </div>
    <div class="stat-card blue fade-up fade-up-3">
        <div class="stat-icon blue" style="width:36px;height:36px;border-radius:10px;margin-bottom:12px">
            <svg width="17" height="17" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><rect x="2" y="5" width="20" height="14" rx="2"/><line x1="2" y1="10" x2="22" y2="10"/></svg>
        </div>
        <div class="stat-label">Net Balance</div>
        @php $net = $totalIncome - $totalExpenses; @endphp
        <div class="stat-value {{ $net >= 0 ? 'text-green' : 'text-red' }}" style="font-size:22px">KES {{ number_format($net, 2) }}</div>
    </div>
</div>

{{-- FILTERS --}}
<div class="card mb-6 fade-up">
    <div class="card-body" style="padding:18px 24px">
        <form method="GET" action="{{ route('transactions.index') }}">
            <div style="display:grid;grid-template-columns:2fr 1fr 1fr 1fr 1fr auto;gap:12px;align-items:end">
                <div>
                    <label class="form-label">Search</label>
                    <input type="text" name="search" class="form-control" placeholder="Search description..." value="{{ request('search') }}">
                </div>
                <div>
                    <label class="form-label">Type</label>
                    <select name="type" class="form-control">
                        <option value="">All types</option>
                        <option value="income" {{ request('type') === 'income' ? 'selected' : '' }}>Income</option>
                        <option value="expense" {{ request('type') === 'expense' ? 'selected' : '' }}>Expense</option>
                    </select>
                </div>
                <div>
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control">
                        <option value="">All categories</option>
                        @foreach($categories as $cat)
                        <option value="{{ $cat->id }}" {{ request('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                        @endforeach
                    </select>
                </div>
                <div>
                    <label class="form-label">Month</label>
                    <select name="month" class="form-control">
                        <option value="">Any month</option>
                        @for($m = 1; $m <= 12; $m++)
                        <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>{{ date('F', mktime(0,0,0,$m,1)) }}</option>
                        @endfor
                    </select>
                </div>
                <div>
                    <label class="form-label">Year</label>
                    <select name="year" class="form-control">
                        <option value="">Any year</option>
                        @for($y = now()->year; $y >= now()->year - 3; $y--)
                        <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>{{ $y }}</option>
                        @endfor
                    </select>
                </div>
                <div style="display:flex;gap:8px">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-ghost">Clear</a>
                </div>
            </div>
        </form>
    </div>
</div>

{{-- TABLE --}}
<div class="card fade-up">
    <div class="card-header">
        <span class="card-title">All Transactions <span class="text-muted" style="font-weight:400;font-size:14px">({{ $transactions->total() }})</span></span>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary btn-sm">+ Add New</a>
    </div>

    @if($transactions->isEmpty())
    <div class="empty-state">
        <div class="empty-icon">📊</div>
        <div class="empty-title">No transactions found</div>
        <p class="empty-text">Try adjusting the filters or add your first transaction.</p>
        <a href="{{ route('transactions.create') }}" class="btn btn-primary" style="margin-top:16px">Add Transaction</a>
    </div>
    @else
    <div class="table-wrapper">
        <table>
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Description</th>
                    <th>Category</th>
                    <th>Type</th>
                    <th style="text-align:right">Amount</th>
                    <th style="text-align:center">Actions</th>
                </tr>
            </thead>
            <tbody>
                @foreach($transactions as $tx)
                <tr>
                    <td>
                        <div style="font-weight:600;font-size:13px">{{ $tx->date->format('d M') }}</div>
                        <div class="text-muted text-sm">{{ $tx->date->format('Y') }}</div>
                    </td>
                    <td>
                        <div style="font-weight:500">{{ $tx->description ?: '—' }}</div>
                        @if($tx->note)
                        <div class="text-muted text-sm">{{ Str::limit($tx->note, 40) }}</div>
                        @endif
                    </td>
                    <td>
                        <div class="cat-badge">
                            <div class="cat-dot" style="background:{{ $tx->category->color ?? 'var(--accent)' }}"></div>
                            {{ $tx->category->name }}
                        </div>
                    </td>
                    <td>
                        <span class="badge {{ $tx->type === 'income' ? 'badge-income' : 'badge-expense' }}">
                            {{ ucfirst($tx->type) }}
                        </span>
                    </td>
                    <td style="text-align:right">
                        <span style="font-family:'Syne',sans-serif;font-weight:700;font-size:15px;color:{{ $tx->type === 'income' ? 'var(--green)' : 'var(--red)' }}">
                            {{ $tx->type === 'income' ? '+' : '-' }} KES {{ number_format($tx->amount, 2) }}
                        </span>
                    </td>
                    <td style="text-align:center">
                        <div style="display:flex;align-items:center;justify-content:center;gap:6px">
                            <a href="{{ route('transactions.edit', $tx) }}" class="btn btn-ghost btn-xs">Edit</a>
                            <form method="POST" action="{{ route('transactions.destroy', $tx) }}" onsubmit="return confirm('Delete this transaction?')">
                                @csrf @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                            </form>
                        </div>
                    </td>
                </tr>
                @endforeach
            </tbody>
        </table>
    </div>

    @if($transactions->hasPages())
    <div style="padding:16px 24px;border-top:1px solid var(--border);display:flex;justify-content:center">
        {{ $transactions->links() }}
    </div>
    @endif
    @endif
</div>

<style>
.pagination { display:flex;gap:6px;list-style:none }
.pagination li span, .pagination li a {
    display:flex;align-items:center;justify-content:center;
    width:36px;height:36px;border-radius:9px;font-size:13px;font-weight:600;
    border:1px solid var(--border);background:var(--surface);color:var(--text-muted);text-decoration:none;
    transition:all 0.15s;
}
.pagination li a:hover { background:var(--accent-light);color:var(--accent);border-color:var(--accent); }
.pagination li span[aria-current] { background:var(--accent);color:white;border-color:var(--accent); }
</style>
@endsection
