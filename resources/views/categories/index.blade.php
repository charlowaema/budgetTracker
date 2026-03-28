@extends('layouts.app')
@section('page-title', 'Categories')
@section('title', 'Categories')

@section('content')

<div class="grid-2">
    {{-- Categories List --}}
    <div class="card fade-up">
        <div class="card-header">
            <span class="card-title">All Categories</span>
            <span class="badge badge-blue">{{ $categories->count() }} total</span>
        </div>
        <div class="card-body" style="padding:0">
            @php
                $income = $categories->where('type', 'income');
                $expense = $categories->where('type', 'expense');
            @endphp

            @if($income->count())
            <div style="padding:14px 20px 8px;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);background:var(--surface2);border-bottom:1px solid var(--border)">
                Income Categories
            </div>
            @foreach($income as $cat)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid var(--border)">
                <div style="display:flex;align-items:center;gap:12px">
                    <div style="width:36px;height:36px;border-radius:10px;background:{{ $cat->color }}22;display:grid;place-items:center">
                        <div style="width:12px;height:12px;border-radius:50%;background:{{ $cat->color }}"></div>
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:14px">{{ $cat->name }}</div>
                        <div class="text-muted text-sm">{{ $cat->transactions_count }} transactions</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:8px">
                    <span class="badge badge-income">Income</span>
                    @if($cat->transactions_count === 0)
                    <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Delete category?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach
            @endif

            @if($expense->count())
            <div style="padding:14px 20px 8px;font-size:11px;font-weight:700;letter-spacing:1px;text-transform:uppercase;color:var(--text-muted);background:var(--surface2);border-bottom:1px solid var(--border)">
                Expense Categories
            </div>
            @foreach($expense as $cat)
            <div style="display:flex;align-items:center;justify-content:space-between;padding:14px 20px;border-bottom:1px solid var(--border)">
                <div style="display:flex;align-items:center;gap:12px">
                    <div style="width:36px;height:36px;border-radius:10px;background:{{ $cat->color }}22;display:grid;place-items:center">
                        <div style="width:12px;height:12px;border-radius:50%;background:{{ $cat->color }}"></div>
                    </div>
                    <div>
                        <div style="font-weight:600;font-size:14px">{{ $cat->name }}</div>
                        <div class="text-muted text-sm">{{ $cat->transactions_count }} transactions</div>
                    </div>
                </div>
                <div style="display:flex;align-items:center;gap:8px">
                    <span class="badge badge-expense">Expense</span>
                    @if($cat->transactions_count === 0)
                    <form method="POST" action="{{ route('categories.destroy', $cat) }}" onsubmit="return confirm('Delete category?')">
                        @csrf @method('DELETE')
                        <button type="submit" class="btn btn-danger btn-xs">Delete</button>
                    </form>
                    @endif
                </div>
            </div>
            @endforeach
            @endif

            @if($categories->isEmpty())
            <div class="empty-state"><div class="empty-icon">🏷️</div><div class="empty-title">No categories yet</div></div>
            @endif
        </div>
    </div>

    {{-- Create Category --}}
    <div class="card fade-up" style="align-self:start">
        <div class="card-header">
            <span class="card-title">Add Category</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('categories.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Category Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Groceries, Salary..." required value="{{ old('name') }}">
                    @error('name')<span style="color:var(--red);font-size:12px">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Type</label>
                    <div style="display:grid;grid-template-columns:1fr 1fr;gap:10px" x-data="{ type: '{{ old('type', 'expense') }}' }">
                        <label style="cursor:pointer">
                            <input type="radio" name="type" value="expense" x-model="type" style="display:none">
                            <div :style="type === 'expense' ? 'background:var(--red-light);color:var(--red);border-color:var(--red)' : 'background:var(--surface2);color:var(--text-muted);border-color:var(--border)'"
                                style="padding:12px;border:2px solid;border-radius:10px;text-align:center;transition:all 0.18s;font-weight:600;font-size:14px">
                                ↓ Expense
                            </div>
                        </label>
                        <label style="cursor:pointer">
                            <input type="radio" name="type" value="income" x-model="type" style="display:none">
                            <div :style="type === 'income' ? 'background:var(--green-light);color:var(--green);border-color:var(--green)' : 'background:var(--surface2);color:var(--text-muted);border-color:var(--border)'"
                                style="padding:12px;border:2px solid;border-radius:10px;text-align:center;transition:all 0.18s;font-weight:600;font-size:14px">
                                ↑ Income
                            </div>
                        </label>
                    </div>
                </div>

                <div class="form-group">
                    <label class="form-label">Color</label>
                    <div style="display:flex;gap:10px;flex-wrap:wrap;align-items:center">
                        @foreach(['#4f6ef7','#10b981','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#f97316','#ec4899','#84cc16','#14b8a6'] as $c)
                        <label style="cursor:pointer">
                            <input type="radio" name="color" value="{{ $c }}" style="display:none" {{ old('color', '#10b981') === $c ? 'checked' : '' }}>
                            <div style="width:28px;height:28px;border-radius:50%;background:{{ $c }};outline-offset:2px;transition:outline 0.15s"
                                onclick="document.querySelectorAll('.c-swatch').forEach(e=>e.style.outline='none');this.style.outline='3px solid {{ $c }}';"
                                class="c-swatch" style="{{ old('color', '#10b981') === $c ? 'outline:3px solid '.$c : '' }}">
                            </div>
                        </label>
                        @endforeach
                        <input type="color" name="color_custom" class="form-control" style="width:36px;height:36px;padding:2px;border-radius:8px;cursor:pointer" value="#4f6ef7" title="Custom color">
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%;margin-top:8px">Create Category</button>
            </form>
        </div>
    </div>
</div>
@endsection
