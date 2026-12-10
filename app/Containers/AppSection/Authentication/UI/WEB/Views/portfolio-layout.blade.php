<!doctype html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#101827">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="description" content="@yield('meta_description', 'Personal portfolio, selected work, and writing.')">
    <title>@yield('title', 'Folio — Personal Portfolio')</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=DM+Mono:wght@400;500&family=DM+Sans:wght@400;500;600;700&family=Manrope:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('portfolio.css') }}?v=resume-blog-20261203">
</head>
<body class="site-body">
    <a class="skip-link" href="#main-content">Skip to content</a>
    <header class="site-header">
        <div class="nav-shell">
            <a class="brand" href="/" aria-label="Folio home"><span class="brand-mark">f</span><span>folio<span class="brand-dot">.</span></span></a>
            <button class="nav-toggle" type="button" aria-expanded="false" aria-controls="site-links" aria-label="Open navigation">
                <span></span><span></span>
            </button>
            <nav class="site-links" id="site-links" aria-label="Main navigation">
                <a href="/#work">Work</a>
                <a href="/#capabilities">Capabilities</a>
            <a href="{{ route('portfolio.blog.index') }}">Blog</a>
                <a href="{{ route('portfolio.resume') }}">Resume</a>
                @auth('web')<a href="{{ route('chat.index') }}">Chat</a>@endauth
                <a href="/#about">About</a>
                <a class="nav-contact" href="/#contact">Let’s talk <span aria-hidden="true">↗</span></a>
            </nav>
        </div>
    </header>

    <main id="main-content">@yield('content')</main>

    <footer class="site-footer">
        <div class="footer-inner">
            <a class="brand footer-brand" href="/"><span class="brand-mark">f</span><span>folio<span class="brand-dot">.</span></span></a>
            <p>Thoughtful work. Built with care.</p>
            <a class="back-to-top" href="#top" onclick="window.scrollTo({top: 0, behavior: 'smooth'}); return false;">Back to top <span aria-hidden="true">↑</span></a>
        </div>
        <div class="footer-rule"><span>© {{ date('Y') }}</span><span>Personal portfolio</span></div>
    </footer>

    <script>
        (() => {
            const toggle = document.querySelector('.nav-toggle');
            const links = document.querySelector('.site-links');
            document.querySelectorAll('img').forEach(image => {
                const hideIfBroken = () => {
                    const fallback = document.createElement('span');
                    fallback.className = image.classList.contains('hero-avatar') ? 'hero-avatar-placeholder' : 'image-load-placeholder';
                    fallback.setAttribute('aria-label', 'Image unavailable');
                    fallback.textContent = image.classList.contains('hero-avatar') ? 'F' : 'Image unavailable';
                    image.replaceWith(fallback);
                };
                if (image.complete && image.naturalWidth === 0) hideIfBroken();
                else image.addEventListener('error', hideIfBroken, { once: true });
            });
            if (!toggle || !links) return;
            const closeMenu = () => {
                toggle.setAttribute('aria-expanded', 'false');
                toggle.setAttribute('aria-label', 'Open navigation');
                links.classList.remove('is-open');
            };
            toggle.addEventListener('click', () => {
                const isOpen = toggle.getAttribute('aria-expanded') === 'true';
                toggle.setAttribute('aria-expanded', String(!isOpen));
                toggle.setAttribute('aria-label', isOpen ? 'Open navigation' : 'Close navigation');
                links.classList.toggle('is-open', !isOpen);
            });
            links.querySelectorAll('a').forEach(link => link.addEventListener('click', closeMenu));
            document.addEventListener('keydown', event => { if (event.key === 'Escape') closeMenu(); });
        })();
    </script>
    @yield('scripts')
</body>
</html>
