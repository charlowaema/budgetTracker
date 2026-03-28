@extends('layouts.app')
@section('page-title', 'Add Transaction')
@section('title', 'Add Transaction')

@section('content')
<div style="max-width:600px;margin:0 auto">
    <div class="card fade-up">
        <div class="card-header">
            <span class="card-title">New Transaction</span>
            <a href="{{ route('transactions.index') }}" class="btn btn-ghost btn-sm">← Back</a>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('transactions.store') }}" x-data="{ type: 'expense' }">
                @csrf

                {{-- Type Toggle --}}
                <div class="form-group">
                    <label class="form-label">Transaction Type</label>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px">
                        <label style="cursor:pointer">
                            <input type="radio" name="type" value="expense" x-model="type" style="display:none">
                            <div :style="type === 'expense' ? 'background:var(--red-light);color:var(--red);border-color:var(--red)' : 'background:var(--surface2);color:var(--text-muted);border-color:var(--border)'"
                                style="padding:14px;border:2px solid;border-radius:12px;text-align:center;transition:all 0.18s;font-weight:600;font-size:14px">
                                ↓ Expense
                            </div>
                        </label>
                        <label style="cursor:pointer">
                            <input type="radio" name="type" value="income" x-model="type" style="display:none">
                            <div :style="type === 'income' ? 'background:var(--green-light);color:var(--green);border-color:var(--green)' : 'background:var(--surface2);color:var(--text-muted);border-color:var(--border)'"
                                style="padding:14px;border:2px solid;border-radius:12px;text-align:center;transition:all 0.18s;font-weight:600;font-size:14px">
                                ↑ Income
                            </div>
                        </label>
                    </div>
                    @error('type')<span style="color:var(--red);font-size:12px">{{ $message }}</span>@enderror
                </div>

                {{-- Amount --}}
                <div class="form-group">
                    <label class="form-label">Amount (KES)</label>
                    <div style="position:relative">
                        <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-weight:700;color:var(--text-muted)">KES</span>
                        <input type="number" name="amount" step="0.01" min="0.01"
                            class="form-control" style="padding-left:54px;font-family:'Syne',sans-serif;font-weight:700;font-size:20px"
                            placeholder="0.00" value="{{ old('amount') }}" required>
                    </div>
                    @error('amount')<span style="color:var(--red);font-size:12px">{{ $message }}</span>@enderror
                </div>

                {{-- Category --}}
                <div class="form-group">
                    <label class="form-label">Category</label>
                    <select name="category_id" class="form-control" required>
                        <option value="">Select category...</option>
                        <optgroup label="Expense Categories">
                            @foreach($categories->where('type', 'expense') as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </optgroup>
                        <optgroup label="Income Categories">
                            @foreach($categories->where('type', 'income') as $cat)
                            <option value="{{ $cat->id }}" {{ old('category_id') == $cat->id ? 'selected' : '' }}>{{ $cat->name }}</option>
                            @endforeach
                        </optgroup>
                    </select>
                    @error('category_id')<span style="color:var(--red);font-size:12px">{{ $message }}</span>@enderror
                </div>

                {{-- Description & Date --}}
                <div class="grid-2">
                    <div class="form-group">
                        <label class="form-label">Description</label>
                        <input type="text" name="description" class="form-control" placeholder="e.g. Grocery shopping" value="{{ old('description') }}">
                        @error('description')<span style="color:var(--red);font-size:12px">{{ $message }}</span>@enderror
                    </div>
                    <div class="form-group">
                        <label class="form-label">Date</label>
                        <input type="date" name="date" class="form-control" value="{{ old('date', now()->format('Y-m-d')) }}" required>
                        @error('date')<span style="color:var(--red);font-size:12px">{{ $message }}</span>@enderror
                    </div>
                </div>

                {{-- Note --}}
                <div class="form-group">
                    <label class="form-label">Note <span class="text-muted">(optional)</span></label>
                    <textarea name="note" class="form-control" rows="2" placeholder="Additional notes...">{{ old('note') }}</textarea>
                </div>

                <div style="display:flex;gap:10px;margin-top:8px">
                    <button type="submit" class="btn btn-primary" style="flex:1">Save Transaction</button>
                    <a href="{{ route('transactions.index') }}" class="btn btn-ghost">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
@endsection
