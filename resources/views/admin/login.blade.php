@extends('layout.admin-auth')
@section('title', 'Admin login · AvianEdu')
@section('content')
<div class="auth-page">
    <div class="container auth-card">
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <div class="auth-brand">
            <a href="{{ route('home') }}" aria-label="AvianEdu home">@include('partials.logo', ['class' => 'auth-logo'])</a>
        </div>
        <h1>AvianEdu admin</h1>
        <p class="auth-sub">Sign in to manage the active homepage, content, and users.</p>
        <form method="post" action="{{ route('admin.login.submit') }}" class="auth-form">@csrf
            <div class="field full">
                <label>Email address</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="admin@avianedu.in">
            </div>
            <div class="field full">
                <label>Password</label>
                <input type="password" name="password" required placeholder="••••••••">
            </div>
            <div class="field full auth-remember" style="display:flex;align-items:center;gap:10px;">
                <input type="checkbox" name="remember" value="1" id="remember" {{ old('remember') ? 'checked' : '' }}>
                <label for="remember" style="margin:0;font-weight:500;font-size:.92rem;">Remember me</label>
            </div>
            @if($errors->has('email'))
                <p class="field err" style="margin-top:6px;">{{ $errors->first('email') }}</p>
            @endif
            <button class="btn btn-primary btn-lg full" type="submit">Sign in</button>
        </form>
        <p class="auth-footer">
            Not an admin?
            <a href="{{ route('home') }}" class="link-arrow">Go back to home</a>
        </p>
    </div>
</div>
@endsection
