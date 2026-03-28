@extends('layouts.app')
@section('page-title', 'Savings Goals')
@section('title', 'Savings Goals')

@section('content')

<div class="grid-2">
    {{-- Goals Grid --}}
    <div style="grid-column:span 1">
        @if($goals->isEmpty())
        <div class="card fade-up">
            <div class="empty-state" style="padding:60px 20px">
                <div class="empty-icon">🎯</div>
                <div class="empty-title">No savings goals yet</div>
                <p class="empty-text">Create your first savings goal to start tracking your progress.</p>
            </div>
        </div>
        @else
        <div style="display:flex;flex-direction:column;gap:16px">
            @foreach($goals as $goal)
            @php
                $pct = $goal->target_amount > 0 ? min(100, round(($goal->current_amount / $goal->target_amount) * 100, 1)) : 0;
                $remaining = max(0, $goal->target_amount - $goal->current_amount);
                $daysLeft = $goal->deadline ? now()->diffInDays($goal->deadline, false) : null;
            @endphp
            <div class="card fade-up" x-data="{ open: false }">
                <div style="padding:20px 24px">
                    <div style="display:flex;justify-content:space-between;align-items:flex-start;margin-bottom:16px">
                        <div style="display:flex;align-items:center;gap:12px">
                            <div style="width:46px;height:46px;border-radius:14px;display:grid;place-items:center;font-size:22px;background:{{ $goal->color }}20;color:{{ $goal->color }}">
                                🎯
                            </div>
                            <div>
                                <div style="font-family:'Syne',sans-serif;font-weight:700;font-size:17px">{{ $goal->name }}</div>
                                @if($goal->deadline)
                                <div class="text-muted text-sm">
                                    @if($daysLeft > 0) {{ $daysLeft }} days left · {{ $goal->deadline->format('d M Y') }}
                                    @elseif($daysLeft === 0) Due today!
                                    @else <span style="color:var(--red)">Overdue by {{ abs($daysLeft) }} days</span>
                                    @endif
                                </div>
                                @endif
                            </div>
                        </div>
                        @if($goal->completed)
                        <span class="badge badge-income">✓ Completed!</span>
                        @else
                        <span style="font-family:'Syne',sans-serif;font-weight:800;font-size:22px;color:{{ $goal->color }}">{{ $pct }}%</span>
                        @endif
                    </div>

                    <div class="progress-bar" style="height:12px;margin-bottom:12px;border-radius:99px">
                        <div class="progress-fill" style="width:{{ $pct }}%;background:linear-gradient(90deg, {{ $goal->color }}, {{ $goal->color }}cc);border-radius:99px"></div>
                    </div>

                    <div style="display:flex;justify-content:space-between;font-size:13px;margin-bottom:16px">
                        <div>
                            <span class="text-muted">Saved</span>
                            <div style="font-weight:700;font-size:16px;color:var(--green)">KES {{ number_format($goal->current_amount, 0) }}</div>
                        </div>
                        <div style="text-align:center">
                            <span class="text-muted">Remaining</span>
                            <div style="font-weight:700;font-size:16px">KES {{ number_format($remaining, 0) }}</div>
                        </div>
                        <div style="text-align:right">
                            <span class="text-muted">Target</span>
                            <div style="font-weight:700;font-size:16px">KES {{ number_format($goal->target_amount, 0) }}</div>
                        </div>
                    </div>

                    @if(!$goal->completed)
                    <div x-show="!open" style="display:flex;gap:8px">
                        <button x-on:click="open = true" class="btn btn-primary btn-sm" style="flex:1">+ Add Savings</button>
                        <form method="POST" action="{{ route('goals.destroy', $goal) }}" onsubmit="return confirm('Delete this goal?')">
                            @csrf @method('DELETE')
                            <button type="submit" class="btn btn-danger btn-sm">Delete</button>
                        </form>
                    </div>
                    <div x-show="open" x-cloak>
                        <form method="POST" action="{{ route('goals.update', $goal) }}" style="display:flex;gap:8px;align-items:flex-end">
                            @csrf @method('PATCH')
                            <div style="flex:1">
                                <label class="form-label">Amount to add (KES)</label>
                                <input type="number" name="add_amount" class="form-control" placeholder="Enter amount..." min="1" step="1" required>
                            </div>
                            <button type="submit" class="btn btn-primary">Add</button>
                            <button type="button" x-on:click="open = false" class="btn btn-ghost">Cancel</button>
                        </form>
                    </div>
                    @else
                    <div style="background:var(--green-light);color:var(--green);border-radius:10px;padding:12px;text-align:center;font-weight:600;font-size:14px">
                        🎉 Goal achieved! Amazing work!
                    </div>
                    @endif
                </div>
            </div>
            @endforeach
        </div>
        @endif
    </div>

    {{-- Create Goal Form --}}
    <div class="card fade-up" style="align-self:start">
        <div class="card-header">
            <span class="card-title">Create New Goal</span>
        </div>
        <div class="card-body">
            <form method="POST" action="{{ route('goals.store') }}">
                @csrf

                <div class="form-group">
                    <label class="form-label">Goal Name</label>
                    <input type="text" name="name" class="form-control" placeholder="e.g. Emergency Fund, New Laptop..." required value="{{ old('name') }}">
                    @error('name')<span style="color:var(--red);font-size:12px">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Target Amount (KES)</label>
                    <div style="position:relative">
                        <span style="position:absolute;left:14px;top:50%;transform:translateY(-50%);font-weight:700;color:var(--text-muted)">KES</span>
                        <input type="number" name="target_amount" class="form-control" style="padding-left:54px;font-family:'Syne',sans-serif;font-weight:700;font-size:18px" placeholder="0" min="1" required value="{{ old('target_amount') }}">
                    </div>
                    @error('target_amount')<span style="color:var(--red);font-size:12px">{{ $message }}</span>@enderror
                </div>

                <div class="form-group">
                    <label class="form-label">Already Saved (KES)</label>
                    <input type="number" name="current_amount" class="form-control" placeholder="0" min="0" step="0.01" value="{{ old('current_amount', 0) }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Target Date <span class="text-muted">(optional)</span></label>
                    <input type="date" name="deadline" class="form-control" value="{{ old('deadline') }}">
                </div>

                <div class="form-group">
                    <label class="form-label">Color</label>
                    <div style="display:flex;gap:10px;flex-wrap:wrap">
                        @foreach(['#4f6ef7','#10b981','#f59e0b','#ef4444','#8b5cf6','#06b6d4','#f97316','#ec4899'] as $color)
                        <label style="cursor:pointer">
                            <input type="radio" name="color" value="{{ $color }}" style="display:none" {{ old('color', '#4f6ef7') === $color ? 'checked' : '' }}>
                            <div style="width:30px;height:30px;border-radius:50%;background:{{ $color }};border:3px solid transparent;transition:border-color 0.15s"
                                onclick="this.parentElement.querySelector('input').checked=true;document.querySelectorAll('.color-opt').forEach(e=>e.style.borderColor='transparent');this.style.borderColor='white'"
                                class="color-opt">
                            </div>
                        </label>
                        @endforeach
                    </div>
                </div>

                <button type="submit" class="btn btn-primary" style="width:100%">Create Goal</button>
            </form>
        </div>
    </div>
</div>
@endsection
