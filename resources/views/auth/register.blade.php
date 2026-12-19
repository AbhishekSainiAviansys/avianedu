@extends('layout.app')
@section('title', 'Create account | AvianEdu')
@section('content')
<div class="auth-page">
    <div class="container auth-card">
        @if(session('status'))
            <div class="alert alert-success">{{ session('status') }}</div>
        @endif
        @if($errors->any())
            <div class="alert alert-danger">{{ $errors->first() }}</div>
        @endif
        <div class="auth-brand">
            <a href="{{ route('home') }}" aria-label="AvianEdu home">@include('partials.logo', ['class' => 'auth-logo'])</a>
        </div>
        <h1>Create your student account</h1>
        <p class="auth-sub">Register to preview and purchase digital study resources.</p>
        <form method="post" action="{{ route('register.submit') }}" class="auth-form">@csrf
            <div class="field full">
                <label>Full name</label>
                <input type="text" name="name" value="{{ old('name') }}" required placeholder="Ravi Sharma">
            </div>
            <div class="field full">
                <label>Email address</label>
                <input type="email" name="email" value="{{ old('email') }}" required placeholder="you@example.com">
            </div>
            <div class="field full">
                <label>Password</label>
                <input type="password" name="password" required minlength="8" placeholder="••••••••">
            </div>
            <div class="field full">
                <label>Confirm password</label>
                <input type="password" name="password_confirmation" required minlength="8" placeholder="••••••••">
            </div>
            @if($errors->has('email') || $errors->has('password') || $errors->has('name') || $errors->has('password_confirmation'))
                <p class="field err" style="margin-top:8px;">{{ $errors->first() }}</p>
            @endif
            <button class="btn btn-primary btn-lg full" type="submit">Register</button>
        </form>
        <p class="auth-footer">
            Already have an account?
            <a href="{{ route('login') }}" class="link-arrow">Sign in</a>
        </p>
    </div>
</div>
@endsection
