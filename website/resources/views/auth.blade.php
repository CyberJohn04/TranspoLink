<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="theme-color" content="#edf8ff">
    <title>{{ $register ? 'Create account' : 'Sign in' }} · TranspoLink</title>
    <link rel="icon" type="image/png" sizes="32x32" href="/assets/smtc-favicon-v3.png">
<link rel="apple-touch-icon" sizes="180x180" href="/assets/smtc-apple-v3.png">
<link rel="manifest" href="/assets/transpolink-v3.webmanifest?v=5" crossorigin="use-credentials">
<link rel="stylesheet" href="/assets/auth-glass-v1.css">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/assets/register-clean.css?v=1">
@unless($register)
    <link rel="stylesheet" href="/assets/login-clean.css?v=1">
@endunless

<script>
/*
 * Runs early enough to identify Login <-> Register navigation.
 * Does not intercept links or delay navigation.
 * Does not hide any content.
 */
(() => {
    const root = document.documentElement;

    function path(url) {
        try {
            return new URL(url, location.href).pathname.replace(/\/+$/, '');
        } catch {
            return '';
        }
    }

    function setDirection(fromURL, toURL) {
        const from = path(fromURL);
        const to = path(toURL);

        if (
            from !== to &&
            ['/login', '/register'].includes(from) &&
            ['/login', '/register'].includes(to)
        ) {
            root.dataset.authSwap = to === '/register'
                ? 'register'
                : 'login';
        } else {
            delete root.dataset.authSwap;
        }
    }

    addEventListener('pagereveal', event => {
        const activation = window.navigation?.activation;

        if (event.viewTransition && activation?.from) {
            setDirection(activation.from.url, location.href);
        }
    });

    addEventListener('pageswap', event => {
        if (event.viewTransition && event.activation?.entry) {
            setDirection(location.href, event.activation.entry.url);
        }
    });
})();
</script>

<script src="/assets/auth-glass-v1.js" defer></script>
<style>
    /* Shared Login and Register logo sizing. */
    html body.register-clean .auth-brand .brand-emblem {
        display: block;
        width: 200px;
        max-width: 100%;
        height: auto;
        margin: 0;
        padding: 0;
        background: transparent;
        border: 0;
        border-radius: 0;
    }

    html body.register-clean .auth-brand .brand-emblem img {
        display: block;
        width: 100% !important;
        height: auto !important;
        max-width: 100%;
        object-fit: contain;
        filter: none !important;
    }

    html body.register-clean .journey .cooperative-mark {
        display: block;
        width: min(360px, 78%) !important;
        height: auto !important;
        max-width: 100% !important;
        object-fit: contain !important;
        background: transparent !important;
        border: 0 !important;
        border-radius: 0 !important;
        filter: none !important;
    }

    @media (max-width: 760px) {
        html body.register-clean .auth-brand .brand-emblem {
            width: 170px;
        }

        html body.register-clean .journey .cooperative-mark {
            width: min(260px, 80%) !important;
        }
    }
</style>
</head>

<body class="register-clean{{ $register ? '' : ' login-clean' }}">
<a class="skip-link" href="#auth-form">Skip to {{ $register ? 'registration' : 'sign in' }}</a>
<div class="auth-scene" aria-hidden="true"></div>
<div class="auth-page">
    <header class="auth-header">
        <a class="auth-brand" href="/" aria-label="SMTC home">
    <span class="brand-emblem">
        <img
            src="/assets/smtc-footer-logo.png?v=1"
            alt="SMTC — San Miguel Transport Cooperative"
            decoding="async"
        >
    </span>
</a>
        <nav aria-label="Guest navigation">
            <a href="/schedules"><svg class="calendar-icon" aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6M17 2v6M3 10h18M7 14h3M14 14h3M7 18h3"/></svg> View schedules</a>
           <a class="header-action"
   href="{{ $register ? '/login' : '/register' }}">
    <svg class="account-icon"
         aria-hidden="true"
         viewBox="0 0 24 24">
        <circle cx="12" cy="7" r="4"></circle>
        <path d="M4 21v-2a8 8 0 0 1 16 0v2Z"></path>
    </svg>
    {{ $register ? 'Sign in' : 'Create account' }}
</a>
        </nav>
    </header>
    <main class="auth-grid">
            <a class="register-home" href="/" aria-label="Back to home" title="Home">
                <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.7" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true"><path d="m3 10 9-8 9 8M5 9v12h14V9M9 21v-8h6v8"></path></svg>
            </a>
        <section class="journey" aria-label="Welcome to SMTC">
            <div class="journey-copy">
                <h1>Your next journey<br>starts here.</h1>
                <p>Book passenger slots and stay connected<br class="desktop-break"> with SMTC.</p>
            </div>
            <div class="route-pill"><span class="pin" aria-hidden="true"></span><span>San Miguel</span><span class="route-arrow" aria-hidden="true">↔</span><span class="pin" aria-hidden="true"></span><span>Robinsons Marasbaras</span></div>
            <img
    class="cooperative-mark"
    src="/assets/smtc-footer-logo.png?v=1"
    alt="SMTC — San Miguel Transport Cooperative"
    decoding="async"
>
            <img class="journey-bus" src="/assets/smtc-bus-v1.png" alt="White SMTC Foton minibus with blue and orange markings and an open passenger door" width="1000" height="650" fetchpriority="high">
            <p class="cooperative-caption">San Miguel Transport Cooperative</p>
        </section>
        <section class="glass-card" aria-labelledby="form-title">
            <h2 id="form-title">{{ $register ? 'Create your account' : 'Welcome back' }}</h2>
            <p class="form-intro">{{ $register ? 'Register to reserve your next journey.' : 'Sign in to manage your trips.' }}</p>
            @if(session('success'))<div class="form-notice success" role="status">{{ session('success') }}</div>@endif
            @if($errors->any())
                <div class="form-notice" role="alert"><strong>Please check your details.</strong><ul>@foreach($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul></div>
            @endif
            <form id="auth-form" method="post" action="{{ $register ? '/register' : '/login' }}">
                @csrf
                @if($register)
                    <div class="field"><label for="name">Full name</label><input id="name" name="name" value="{{ old('name') }}" required maxlength="255" autocomplete="name" @error('name') aria-invalid="true" @enderror></div>
                    <div class="field"><label for="contact-number">Mobile number</label><input id="contact-number" name="contact_number" value="{{ old('contact_number') }}" required pattern="09[0-9]{9}" maxlength="11" placeholder="09XXXXXXXXX" autocomplete="tel" inputmode="tel" @error('contact_number') aria-invalid="true" @enderror></div>
                @endif
                <div class="field"><label for="email">Email address</label><div class="input-shell"><svg aria-hidden="true" viewBox="0 0 24 24"><circle cx="12" cy="7" r="4"/><path d="M4 21v-2a8 8 0 0 1 16 0v2Z"/></svg><input id="email" type="email" name="email" value="{{ old('email') }}" placeholder="you@example.com" required maxlength="255" autocomplete="email" autocapitalize="none" spellcheck="false" @error('email') aria-invalid="true" @enderror></div></div>
                <div class="field"><label for="password">Password</label><div class="input-shell"><svg aria-hidden="true" viewBox="0 0 24 24"><rect x="5" y="10" width="14" height="11" rx="2"/><path d="M8 10V7a4 4 0 0 1 8 0v3M12 14v3"/></svg><input id="password" type="password" name="password" required @if($register) minlength="8" @endif maxlength="72" autocomplete="{{ $register ? 'new-password' : 'current-password' }}" @error('password') aria-invalid="true" @enderror><button class="password-toggle" type="button" data-password-target="password" aria-label="Show password" aria-pressed="false"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div>
                @if($register)
                    <p class="password-help">At least 8 characters, with letters and numbers.</p>
                    <div class="field"><label for="password-confirmation">Confirm password</label><div class="input-shell"><input id="password-confirmation" type="password" name="password_confirmation" required maxlength="72" autocomplete="new-password"><button class="password-toggle" type="button" data-password-target="password-confirmation" aria-label="Show confirm password" aria-pressed="false"><svg aria-hidden="true" viewBox="0 0 24 24"><path d="M2 12s3.5-7 10-7 10 7 10 7-3.5 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg></button></div></div>
                @else
                    <label class="remember"><input type="checkbox" name="remember" value="1" @checked(old('remember'))>Remember me</label>
                @endif
                <button class="submit-button" type="submit"><span data-button-label>{{ $register ? 'Create account' : 'Sign in' }}</span><span aria-hidden="true">→</span></button>
            </form>
            <p class="account-prompt">{{ $register ? 'Already registered?' : 'New to TranspoLink?' }} <a href="{{ $register ? '/login' : '/register' }}">{{ $register ? 'Sign in' : 'Create an account' }}</a></p>
            <a class="browse-link" href="/schedules"><svg class="calendar-icon" aria-hidden="true" viewBox="0 0 24 24"><rect x="3" y="5" width="18" height="16" rx="2"/><path d="M7 2v6M17 2v6M3 10h18M7 14h3M14 14h3M7 18h3"/></svg> Browse schedules</a>
        </section>
    </main>
    <footer class="auth-footer">San Miguel Transport Cooperative</footer>
</div>
<script>
(() => {
    document.addEventListener('click', (event) => {
        const button = event.target.closest('button.password-toggle[data-password-target]');
        if (!button) return;

        const input = document.getElementById(button.dataset.passwordTarget);
        if (!(input instanceof HTMLInputElement)) return;

        // Prevent the older handler from toggling the same field twice.
        event.stopPropagation();

        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';

        const label = input.labels?.[0]?.textContent.trim().toLowerCase() || 'password';
        button.setAttribute('aria-label', `${show ? 'Hide' : 'Show'} ${label}`);
        button.setAttribute('aria-pressed', String(show));

        syncEye(button, input);
    }, true);

    function syncEye(button, input) {
        const icon = button.querySelector('svg');
        if (!icon) return;

        icon.querySelector('[data-eye-slash]')?.remove();
        if (input.type !== 'password') return;

        const slash = document.createElementNS('http://www.w3.org/2000/svg', 'path');
        slash.setAttribute('data-eye-slash', '');
        slash.setAttribute('d', 'M3 3l18 18');
        slash.setAttribute('stroke', 'currentColor');
        slash.setAttribute('stroke-width', '2');
        slash.setAttribute('stroke-linecap', 'round');
        icon.appendChild(slash);
    }

    document.querySelectorAll('button.password-toggle[data-password-target]').forEach(button => {
        const input = document.getElementById(button.dataset.passwordTarget);
        if (input) syncEye(button, input);
    });
})();
</script>
</body>
</html>
