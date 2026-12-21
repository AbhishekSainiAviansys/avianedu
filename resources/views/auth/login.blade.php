@extends('layout.app')
@section('title', 'Login | AvianEdu')

@section('content')
<div class="nf-page">
    <main class="nf-card">
        <section class="nf-form">
            <a class="nf-logo" href="{{ route('home') }}" aria-label="AvianEdu home">
                @include('partials.logo', ['class' => 'auth-logo'])
            </a>

            <span class="nf-badge" tabindex="0" aria-describedby="portal-tip">
                Student Portal
                <span class="nf-tooltip" role="tooltip" id="portal-tip">For AvianEdu students</span>
            </span>

            <h1>Welcome back</h1>
            <p class="nf-sub">Log in to preview and purchase study material and mock papers.</p>

            @if(session('status'))
                <p class="nf-status" role="status">{{ session('status') }}</p>
            @endif
            @if($errors->any() && !$errors->has('email') && !$errors->has('password'))
                <p class="nf-error" role="alert">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('login.submit') }}" id="login-form">
                @csrf

                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="you@example.com" autocomplete="username" required
                       @error('email') aria-invalid="true" aria-describedby="email-error" @enderror>
                @error('email')
                    <p class="nf-error" id="email-error" role="alert">{{ $message }}</p>
                @enderror

                <label for="password">Password</label>
                <div class="nf-password">
                    <input type="password" id="password" name="password"
                           placeholder="Your password" autocomplete="current-password" required
                           @error('password') aria-invalid="true" aria-describedby="password-error" @enderror>
                    <button type="button" id="toggle-password" aria-label="Show password">Show</button>
                </div>
                @error('password')
                    <p class="nf-error" id="password-error" role="alert">{{ $message }}</p>
                @enderror

                <label class="nf-remember">
                    <input type="checkbox" name="remember" value="1" @checked(old('remember'))>
                    Remember me
                </label>

                <button class="nf-submit" type="submit" id="login-submit">Log in</button>
            </form>

            <p class="nf-back">Don't have an account? <a href="{{ route('register') }}">Create your student account</a></p>
        </section>

        <aside class="nf-sky">
            <svg viewBox="0 0 400 500" preserveAspectRatio="xMidYMid slice" aria-hidden="true">
                <g fill="none" stroke="#fff" stroke-opacity=".3" stroke-width="2" stroke-dasharray="3 9" stroke-linecap="round">
                    <path d="M-20 410C90 390 150 250 420 170"/>
                    <path d="M-20 470C160 460 260 360 420 330"/>
                    <path d="M40 -20C80 90 220 130 420 70"/>
                </g>
                <g fill="#ffb547">
                    <circle cx="208" cy="266" r="5"/>
                    <circle cx="305" cy="373" r="4"/>
                    <circle cx="160" cy="87" r="3"/>
                </g>
            </svg>
            <div class="nf-message">
                <h2>Your next milestone starts here.</h2>
                <p>Study material and mock papers in one place.</p>
            </div>
        </aside>
    </main>

    <footer class="nf-footer">Powered by Aviansys Technologies</footer>
</div>

<style>
    .nf-page, .nf-page * { box-sizing: border-box; }
    .nf-page {
        position: fixed; inset: 0; height: 100vh; height: 100dvh; z-index: 1000; overflow-y: auto;
        display: flex; flex-direction: column; align-items: center;
        background: var(--surface-2); color: #10262b;
    }
    .nf-page::before { content: ""; flex: 0 0 52px; }
    .nf-card {
        display: grid; grid-template-columns: 1fr 1fr; flex-shrink: 0;
        width: 70%; min-width: 720px; margin: auto 0; padding: 12px;
        background: #fff; border-radius: 28px;
        box-shadow: 0 24px 60px rgba(16, 38, 43, .12);
    }
    .nf-form { padding: 36px 12%; }
    .nf-logo { display: block; margin-bottom: 24px; }
    .nf-logo img, .nf-logo svg { max-width: 180px; max-height: 48px; }
    .nf-badge {
        position: relative; display: inline-block; padding: 5px 12px; cursor: help;
        border-radius: 999px; background: #fff1d6; color: #7a4b00;
        font-size: .8rem; font-weight: 700;
    }
    .nf-tooltip {
        position: absolute; left: 0; bottom: calc(100% + 8px); white-space: nowrap;
        padding: 6px 10px; border-radius: 6px; background: #10262b; color: #fff;
        font-weight: 400; visibility: hidden; opacity: 0; transition: opacity .15s;
    }
    .nf-badge:hover .nf-tooltip, .nf-badge:focus .nf-tooltip { visibility: visible; opacity: 1; }
    .nf-form h1 { margin: 16px 0 4px; font-size: 1.8rem; color: #10262b; }
    .nf-sub { margin: 0 0 24px; color: #5d7176; }
    .nf-form form > label { display: block; margin: 16px 0 6px; font-size: .9rem; font-weight: 600; }
    .nf-form input:not([type="checkbox"]) {
        width: 100%; padding: 13px 14px; font: inherit;
        border: 1px solid #d5dfe0; border-radius: 12px; background: #fafcfc;
    }
    .nf-form input:focus { outline: 3px solid #ffd48a; border-color: #0d5c63; }
    .nf-form input[aria-invalid="true"] { border-color: #b42318; }
    .nf-password { position: relative; }
    .nf-password input { padding-right: 70px !important; }
    .nf-password button {
        position: absolute; right: 10px; top: 50%; transform: translateY(-50%);
        border: 0; background: none; cursor: pointer; color: #0d5c63; font-weight: 700;
    }
    .nf-form form > .nf-remember { display: flex; align-items: center; gap: 8px; margin: 16px 0 20px; font-weight: 500; }
    .nf-submit {
        width: 100%; padding: 14px; border: 0; border-radius: 12px; cursor: pointer;
        background: var(--primary); color: #ffffff; font: inherit; font-weight: 700;
    }
    .nf-submit:hover { background: #f5a52a; }
    .nf-submit:disabled { opacity: .7; cursor: wait; }
    .nf-status { padding: 10px 12px; border-radius: 8px; background: #e6f6ec; color: #17623a; }
    .nf-error { margin: 6px 0; color: #b42318; font-size: .85rem; }
    .nf-back { margin: 20px 0 0; font-size: .9rem; }
    .nf-back a { color: #0d5c63; font-weight: 600; }
    .nf-sky {
        position: relative; overflow: hidden; border-radius: 20px; color: #fff;
        display: flex; align-items: flex-end; padding: 40px;
        background: radial-gradient(circle at 80% 10%, #16818a, #0a3a42 70%);
    }
    .nf-sky svg { position: absolute; inset: 0; width: 100%; height: 100%; }
    .nf-message { position: relative; }
    .nf-message h2 { margin: 0 0 8px; font-size: 1.9rem; color: #fff; }
    .nf-message p { margin: 0; opacity: .8; }
    .nf-footer { flex: 0 0 52px; margin: 0; line-height: 52px; color: #5d7176; font-size: .85rem; }

    @media (max-width: 900px) {
        .nf-card { grid-template-columns: 1fr; width: 92%; max-width: 440px; min-width: 0; margin: auto 0; }
        .nf-sky { order: -1; min-height: 150px; padding: 20px; }
        .nf-message h2 { font-size: 1.3rem; }
        .nf-form { padding: 24px 12px 12px; }
    }
</style>

<script>
(function () {
    const password = document.getElementById('password');
    const toggle = document.getElementById('toggle-password');
    const submit = document.getElementById('login-submit');

    toggle.addEventListener('click', function () {
        const show = password.type === 'password';
        password.type = show ? 'text' : 'password';
        toggle.textContent = show ? 'Hide' : 'Show';
        toggle.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
    });

    document.getElementById('login-form').addEventListener('submit', function () {
        submit.disabled = true;
        submit.textContent = 'Signing in…';
    });

    window.addEventListener('pageshow', function () {
        submit.disabled = false;
        submit.textContent = 'Log in';
    });
})();
</script>
@endsection