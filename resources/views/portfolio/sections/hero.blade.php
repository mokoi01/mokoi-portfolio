@php
    $profile = $p['profile'];
@endphp
<section class="hero" id="home" data-section="home">
    <div class="wrap hero-grid">
        <div class="hero-text">
            <p class="hero-greeting reveal" style="--reveal-delay: 40ms">{{ __('ui.hero.greeting') }}</p>

            <h1 class="hero-name reveal" style="--reveal-delay: 100ms">
                <span class="hero-name-line">{{ $profile['first'] }}</span>
                <span class="hero-name-line hero-name-accent">{{ $profile['last'] }}</span>
            </h1>

            <p class="hero-role reveal" style="--reveal-delay: 180ms">{{ $profile['role'] }}</p>
            <p class="hero-desc reveal" style="--reveal-delay: 240ms">{{ $profile['tagline'] }}</p>

            <div class="hero-actions reveal" style="--reveal-delay: 300ms">
                <a class="btn btn-primary" href="{{ route('cv.download') }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v11m0 0 4-4m-4 4-4-4M5 19h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    {{ __('ui.hero.download_cv') }}
                </a>
                <a class="btn btn-secondary" href="#contact">{{ __('ui.hero.contact_me') }}</a>
            </div>
        </div>

        <figure class="hero-figure reveal" style="--reveal-delay: 160ms">
            <div class="hero-figure-frame">
                <span class="hero-figure-blob" aria-hidden="true"></span>
                <span class="hero-figure-ring" aria-hidden="true"></span>
                <img src="{{ asset($profile['photo']) }}" alt="{{ __('ui.hero.photo_alt') }}" width="354" height="438" fetchpriority="high">
            </div>
        </figure>
    </div>
</section>
