<!DOCTYPE html>
<html lang="{{ $locale }}" class="no-js">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#ffffff">
    <meta name="description" content="{{ __('ui.meta.description') }}">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>{{ __('ui.meta.title') }}</title>
    <link rel="icon" type="image/png" href="{{ asset('images/logo-mk-ink.png') }}">
    <link rel="preload" href="{{ asset('fonts/plus-jakarta-sans-latin.woff2') }}" as="font" type="font/woff2" crossorigin>
    <script>document.documentElement.classList.remove('no-js');document.documentElement.classList.add('js');</script>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body>
    <a class="skip-link" href="#main">{{ __('ui.common.skip') }}</a>

    <header class="site-header" data-site-header>
        <div class="wrap header-bar">
            <a class="brand" href="#home" aria-label="{{ __('ui.header.brand_aria') }}">
                <img class="brand-logo" src="{{ asset($p['profile']['logo']) }}" alt="" width="32" height="32">
                <span class="brand-text">mokoi</span>
                <span class="brand-meta">/ {{ __('ui.header.role') }}</span>
            </a>

            <nav class="primary-nav" aria-label="{{ __('ui.nav.label') }}">
                <a href="#home" data-nav-link>{{ __('ui.nav.home') }}</a>
                <a href="#about" data-nav-link>{{ __('ui.nav.about') }}</a>
                <a href="#skills" data-nav-link>{{ __('ui.nav.skills') }}</a>
                <a href="#journey" data-nav-link>{{ __('ui.nav.journey') }}</a>
                <a href="#projects" data-nav-link>{{ __('ui.nav.projects') }}</a>
                <a href="#contact" data-nav-link>{{ __('ui.nav.contact') }}</a>
            </nav>

            <div class="header-actions">
                <a
                    class="lang-link"
                    href="{{ route('locale.switch', $locale === 'en' ? 'id' : 'en') }}"
                    data-locale-link
                    lang="{{ $locale === 'en' ? 'id' : 'en' }}"
                    aria-label="{{ __('ui.header.language') }}: {{ $locale === 'en' ? 'Bahasa Indonesia' : 'English' }}"
                >{{ $locale === 'en' ? 'ID' : 'EN' }}</a>

                <button class="menu-btn" type="button" data-menu-toggle aria-expanded="false" aria-controls="mobile-menu" aria-label="{{ __('ui.common.menu_open') }}">
                    <span class="menu-bars" aria-hidden="true"><i></i><i></i><i></i></span>
                </button>
            </div>
        </div>

        <nav class="mobile-menu" id="mobile-menu" data-mobile-menu hidden aria-label="{{ __('ui.nav.label') }}">
            <div class="wrap mobile-menu-inner">
                <a href="#home" data-mobile-link>{{ __('ui.nav.home') }}</a>
                <a href="#about" data-mobile-link>{{ __('ui.nav.about') }}</a>
                <a href="#skills" data-mobile-link>{{ __('ui.nav.skills') }}</a>
                <a href="#journey" data-mobile-link>{{ __('ui.nav.journey') }}</a>
                <a href="#projects" data-mobile-link>{{ __('ui.nav.projects') }}</a>
                <a href="#contact" data-mobile-link>{{ __('ui.nav.contact') }}</a>
            </div>
        </nav>
    </header>

    <main id="main">
        @yield('content')
    </main>

    <footer class="site-footer">
        <div class="wrap footer-inner">
            <div class="footer-id">
                <img class="footer-logo" src="{{ asset($p['profile']['logo']) }}" alt="" width="28" height="28">
                <div>
                    <p class="footer-name">{{ $p['profile']['name'] }}</p>
                    <p class="footer-meta">{{ $p['profile']['role'] }} &middot; {{ $p['profile']['location'] }}</p>
                </div>
            </div>
            <div class="footer-links">
                <a href="mailto:{{ $p['contact']['email'] }}">{{ $p['contact']['email'] }}</a>
                <a href="{{ $p['contact']['github'] }}" target="_blank" rel="noopener noreferrer">{{ $p['contact']['github_label'] }} ↗</a>
            </div>
            <div class="footer-bottom">
                <p class="footer-copy">{{ __('ui.footer.rights', ['year' => date('Y')]) }} &middot; {{ __('ui.footer.built') }}</p>
                <a class="footer-top" href="#home">{{ __('ui.common.back_to_top') }} ↑</a>
            </div>
        </div>
    </footer>
</body>
</html>
