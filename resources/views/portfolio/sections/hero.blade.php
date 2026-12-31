@php
    $profile = $p['profile'];
    $firstSchool = $p['schooling'][0] ?? null;
    $currentSchool = $p['schooling'][count($p['schooling']) - 1] ?? null;
    $leaving = $currentSchool['end'] ?? null;
@endphp
<section class="hero" id="home" data-section="home">
    <div class="wrap hero-grid">
        <div class="hero-text">
            <p class="hero-kicker reveal" style="--reveal-delay: 40ms">
                <span class="hero-kicker-no">No. 01</span>
                <span class="hero-kicker-rule" aria-hidden="true"></span>
                <span>{{ $profile['role'] }} &middot; {{ $profile['location'] }}</span>
            </p>

            <h1 class="hero-name reveal" style="--reveal-delay: 120ms">
                <span class="hero-name-line">Kaka Kendra</span>
                <span class="hero-name-line hero-name-italic">Nugraha</span>
            </h1>

            <p class="hero-tagline reveal" style="--reveal-delay: 220ms">{{ $profile['tagline'] }}</p>
            <p class="hero-desc reveal" style="--reveal-delay: 300ms">{{ $profile['hero_description'] }}</p>

            <div class="hero-actions reveal" style="--reveal-delay: 380ms">
                <a class="btn btn-primary" href="{{ route('cv.download') }}">
                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M12 4v11m0 0 4-4m-4 4-4-4M5 19h14" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                    {{ __('ui.hero.download_cv') }}
                </a>
                <a class="btn btn-secondary" href="#contact">{{ __('ui.hero.contact_me') }}</a>
            </div>

            <dl class="hero-facts reveal" style="--reveal-delay: 460ms">
                <div>
                    <dt>{{ __('ui.hero.fact_school') }}</dt>
                    <dd>{{ $currentSchool['name'] ?? '' }} &middot; {{ __('ui.hero.fact_grade') }}</dd>
                </div>
                <div>
                    <dt>{{ __('ui.hero.fact_leaving') }}</dt>
                    <dd>{{ $leaving }}</dd>
                </div>
                <div>
                    <dt>{{ __('ui.hero.fact_focus') }}</dt>
                    <dd>{{ __('ui.hero.fact_focus_value') }}</dd>
                </div>
            </dl>
        </div>

        <figure class="hero-figure reveal" style="--reveal-delay: 260ms">
            <div class="hero-figure-frame">
                <img src="{{ asset($profile['photo']) }}" alt="{{ $profile['photo_alt'] }}" width="354" height="438" fetchpriority="high">
            </div>
            <figcaption class="hero-figure-cap">
                <span>{{ $profile['nickname'] }}</span>
                @if($firstSchool)
                    <span>{{ __('ui.hero.since', ['year' => $firstSchool['start']]) }}</span>
                @endif
            </figcaption>
        </figure>
    </div>
</section>
