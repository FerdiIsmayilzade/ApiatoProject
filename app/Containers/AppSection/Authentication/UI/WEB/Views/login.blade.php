<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101720">
    <title>Admin sign in — Folio</title>
    <link rel="stylesheet" href="{{ asset('portfolio.css') }}">
</head>
<body class="login-body">
    <main class="login-shell">
        <a class="brand login-brand" href="/" aria-label="Back to portfolio"><span class="brand-mark">f</span><span>folio<span class="brand-dot">.</span></span></a>
        <section class="login-card" aria-labelledby="login-title">
            <span class="eyebrow">ADMIN WORKSPACE</span>
            <h1 id="login-title">Welcome back.</h1>
            <p>Sign in to manage your portfolio.</p>
            <form action="{{ route('login') }}" method="post">
                @csrf
                <label for="email">Email address</label>
                <input id="email" type="email" name="email" autocomplete="username" required value="{{ old('email') }}" autofocus>
                @error('email')<p class="login-error">{{ $message }}</p>@enderror
                <label for="password">Password</label>
                <input id="password" type="password" name="password" autocomplete="current-password" required>
                @error('password')<p class="login-error">{{ $message }}</p>@enderror
                <label class="login-remember"><input type="checkbox" name="remember" value="1"> Keep me signed in</label>
                <button class="button button-light" type="submit">Sign in <span aria-hidden="true">↗</span></button>
            </form>
            <a class="login-back" href="/">← Back to portfolio</a>
        </section>
    </main>
</body>
</html>
