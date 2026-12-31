@php
    $profile = $p['profile'];
    $cvReady = filled($profile['cv_file'] ?? null) && file_exists(public_path($profile['cv_file']));
@endphp
<section class="hero" id="home" data-section="home">
    <div class="wrap hero-grid">
        <div class="hero-text">
            <p class="hero-eyebrow reveal" style="--reveal-delay: 60ms">
                <span class="hero-dot" aria-hidden="true"></span>{{ $profile['role'] }} · {{ __('ui.hero.student_note') }}
            </p>
            <h1 class="hero-name reveal" style="--reveal-delay: 140ms">{{ $profile['name'] }}</h1>
            <p class="hero-tagline reveal" style="--reveal-delay: 220ms">{{ $profile['tagline'] }}</p>
            <p class="hero-desc reveal" style="--reveal-delay: 300ms">{{ $profile['hero_description'] }}</p>

            <div class="hero-actions reveal" style="--reveal-delay: 380ms">
                <a class="btn btn-primary" href="{{ route('cv.download') }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v11m0 0 4-4m-4 4-4-4M5 19h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    {{ __('ui.hero.download_cv') }}
                </a>
                <a class="btn btn-secondary" href="#contact">{{ __('ui.hero.contact_me') }}</a>
            </div>
        </div>

        <figure class="hero-photo reveal" style="--reveal-delay: 260ms">
            <span class="hero-photo-accent" aria-hidden="true"></span>
            <img src="{{ asset($profile['photo']) }}" alt="{{ $profile['photo_alt'] }}" width="354" height="438" fetchpriority="high">
        </figure>
    </div>
</section>
