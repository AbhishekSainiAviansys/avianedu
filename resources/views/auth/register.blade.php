@extends('layout.app')
@section('title', 'Create account | AvianEdu')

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

            <h1>Create your account</h1>
            <p class="nf-sub">Register to preview and purchase digital study resources.</p>

            @if(session('status'))
                <p class="nf-status" role="status">{{ session('status') }}</p>
            @endif
            @if($errors->any() && !$errors->hasAny(['name', 'email', 'password', 'password_confirmation']))
                <p class="nf-error" role="alert">{{ $errors->first() }}</p>
            @endif

            <form method="POST" action="{{ route('register.submit') }}" id="register-form">
                @csrf

                <label for="name">Full name</label>
                <input type="text" id="name" name="name" value="{{ old('name') }}"
                       placeholder="Ravi Sharma" autocomplete="name" required
                       @error('name') aria-invalid="true" @enderror>
                @error('name') <p class="nf-error" role="alert">{{ $message }}</p> @enderror

                <label for="email">Email address</label>
                <input type="email" id="email" name="email" value="{{ old('email') }}"
                       placeholder="you@example.com" autocomplete="email" required
                       @error('email') aria-invalid="true" @enderror>
                @error('email') <p class="nf-error" role="alert">{{ $message }}</p> @enderror

                <label for="password">Password</label>
                <div class="nf-password">
                    <input type="password" id="password" name="password" minlength="8"
                           placeholder="At least 8 characters" autocomplete="new-password" required
                           @error('password') aria-invalid="true" @enderror>
                    <button type="button" data-target="password" aria-label="Show password">Show</button>
                </div>
                @error('password') <p class="nf-error" role="alert">{{ $message }}</p> @enderror

                <label for="password_confirmation">Confirm password</label>
                <div class="nf-password">
                    <input type="password" id="password_confirmation" name="password_confirmation" minlength="8"
                           placeholder="Re-enter your password" autocomplete="new-password" required
                           @error('password_confirmation') aria-invalid="true" @enderror>
                    <button type="button" data-target="password_confirmation" aria-label="Show confirm password">Show</button>
                </div>
                @error('password_confirmation') <p class="nf-error" role="alert">{{ $message }}</p> @enderror

                <button class="nf-submit" type="submit" id="register-submit">Register</button>
            </form>

            <p class="nf-back">Already have an account? <a href="{{ route('login') }}">Sign in</a></p>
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
                <h2>Ready for take-off?</h2>
                <p>Create your account and start preparing.</p>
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
    .nf-form { padding: 24px 12%; }
    .nf-logo { display: block; margin-bottom: 16px; }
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
    .nf-form h1 { margin: 12px 0 4px; font-size: 1.6rem; color: #10262b; }
    .nf-sub { margin: 0 0 8px; color: #5d7176; }
    .nf-form form > label { display: block; margin: 12px 0 5px; font-size: .9rem; font-weight: 600; }
    .nf-form input {
        width: 100%; padding: 11px 14px; font: inherit;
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
    .nf-submit {
        width: 100%; margin-top: 20px; padding: 13px; border: 0; border-radius: 12px; cursor: pointer;
        background: var(--primary); color: #ffffff; font: inherit; font-weight: 700;
    }
    .nf-submit:hover { background: #f5a52a; }
    .nf-submit:disabled { opacity: .7; cursor: wait; }
    .nf-status { padding: 10px 12px; border-radius: 8px; background: #e6f6ec; color: #17623a; }
    .nf-error { margin: 6px 0 0; color: #b42318; font-size: .85rem; }
    .nf-back { margin: 16px 0 0; font-size: .9rem; }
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
        .nf-card { grid-template-columns: 1fr; width: 92%; max-width: 440px; min-width: 0; }
        .nf-sky { order: -1; min-height: 130px; padding: 20px; }
        .nf-message h2 { font-size: 1.3rem; }
        .nf-form { padding: 20px 12px 12px; }
    }
</style>

<script>
(function () {
    const form = document.getElementById('register-form');
    const password = document.getElementById('password');
    const confirmation = document.getElementById('password_confirmation');
    const submit = document.getElementById('register-submit');

    form.querySelectorAll('button[data-target]').forEach(function (button) {
        button.addEventListener('click', function () {
            const input = document.getElementById(button.dataset.target);
            const show = input.type === 'password';
            input.type = show ? 'text' : 'password';
            button.textContent = show ? 'Hide' : 'Show';
            button.setAttribute('aria-label', (show ? 'Hide ' : 'Show ') +
                (input === password ? 'password' : 'confirm password'));
        });
    });

    function checkMatch() {
        confirmation.setCustomValidity(
            confirmation.value && confirmation.value !== password.value ? 'Passwords do not match.' : ''
        );
    }
    password.addEventListener('input', checkMatch);
    confirmation.addEventListener('input', checkMatch);

    form.addEventListener('submit', function () {
        submit.disabled = true;
        submit.textContent = 'Creating account…';
    });

    window.addEventListener('pageshow', function () {
        submit.disabled = false;
        submit.textContent = 'Register';
    });
})();
</script>
@endsection