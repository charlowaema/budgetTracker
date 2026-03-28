@extends('layouts.auth')
@section('title', 'Sign In')

@section('content')
<h1>Welcome back 👋</h1>
<p class="auth-sub">Sign in to your FlowFunds account</p>

@if ($errors->any())
<div class="alert-error">
    @foreach ($errors->all() as $error)
    <div>{{ $error }}</div>
    @endforeach
</div>
@endif

<form method="POST" action="{{ route('login') }}">
    @csrf

    <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com"
               value="{{ old('email') }}" required autofocus autocomplete="email">
        @error('email')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label class="form-label" style="display:flex;justify-content:space-between;align-items:center">
            Password
            @if(Route::has('password.request'))
            <a href="{{ route('password.request') }}" style="color:#4f6ef7;font-size:12px;font-weight:500">Forgot password?</a>
            @endif
        </label>
        <input type="password" name="password" class="form-control" placeholder="••••••••" required autocomplete="current-password">
        @error('password')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <label class="remember" style="margin-bottom:4px">
        <input type="checkbox" name="remember"> Remember me for 30 days
    </label>

    <button type="submit" class="btn-submit">Sign In →</button>
</form>

<div class="auth-link">
    Don't have an account? <a href="{{ route('register') }}">Create one free</a>
</div>

<div class="divider">or try a demo</div>

<form method="POST" action="{{ route('login') }}">
    @csrf
    <input type="hidden" name="email" value="demo@budgettracker.com">
    <input type="hidden" name="password" value="password">
    <button type="submit" class="btn-submit" style="background:rgba(255,255,255,0.07);color:#c9d1d9;box-shadow:none;border:1px solid rgba(255,255,255,0.12)">
        Try Demo Account
    </button>
</form>
@endsection
