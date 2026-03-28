@extends('layouts.auth')
@section('title', 'Create Account')

@section('content')
<h1>Create account ✨</h1>
<p class="auth-sub">Start tracking your finances today — it's free</p>

@if ($errors->any())
<div class="alert-error">
    @foreach ($errors->all() as $error)
    <div>{{ $error }}</div>
    @endforeach
</div>
@endif

<form method="POST" action="{{ route('register') }}">
    @csrf

    <div class="form-group">
        <label class="form-label">Full Name</label>
        <input type="text" name="name" class="form-control" placeholder="John Mwangi"
               value="{{ old('name') }}" required autofocus autocomplete="name">
        @error('name')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label class="form-label">Email Address</label>
        <input type="email" name="email" class="form-control" placeholder="you@example.com"
               value="{{ old('email') }}" required autocomplete="email">
        @error('email')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label class="form-label">Password</label>
        <input type="password" name="password" class="form-control" placeholder="Min. 8 characters" required autocomplete="new-password">
        @error('password')<span class="error-msg">{{ $message }}</span>@enderror
    </div>

    <div class="form-group">
        <label class="form-label">Confirm Password</label>
        <input type="password" name="password_confirmation" class="form-control" placeholder="Repeat password" required autocomplete="new-password">
    </div>

    <button type="submit" class="btn-submit">Create Account →</button>
</form>

<div class="auth-link">
    Already have an account? <a href="{{ route('login') }}">Sign in</a>
</div>
@endsection
