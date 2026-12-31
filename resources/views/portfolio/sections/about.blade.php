@php
    $profile = $p['profile'];
@endphp
<section class="section" id="about" data-section="about">
    <div class="wrap">
        <header class="section-head reveal">
            <p class="eyebrow">{{ __('ui.about.eyebrow') }}</p>
            <h2 class="section-title">{{ __('ui.about.heading') }}</h2>
        </header>

        <div class="about-grid">
            <div class="about-text reveal">
                @foreach($profile['about'] as $paragraph)
                    <p class="{{ $loop->first ? 'about-lead' : '' }}">{{ $paragraph }}</p>
                @endforeach
            </div>

            <dl class="facts-list reveal" style="--reveal-delay: 100ms">
                @foreach($profile['facts'] as $fact)
                    <div>
                        <dt>{{ $fact['label'] }}</dt>
                        <dd>{{ $fact['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>

<section class="section section-paper" id="skills" data-section="skills">
    <div class="wrap">
        <header class="section-head reveal">
            <p class="eyebrow">{{ __('ui.skills.eyebrow') }}</p>
            <h2 class="section-title">{{ __('ui.skills.heading') }}</h2>
            <p class="section-lead">{{ __('ui.skills.lead') }}</p>
        </header>

        <ul class="stack-grid">
            @foreach($p['stack'] as $item)
                <li class="stack-item reveal" style="--reveal-delay: {{ ($loop->index % 3) * 60 }}ms">
                    <span class="stack-logo">
                        <img src="{{ asset($item['logo']) }}" alt="" width="28" height="28" loading="lazy">
                    </span>
                    <span class="stack-body">
                        <strong class="stack-name">{{ $item['name'] }}</strong>
                        <span class="stack-note">{{ $item['note'] }}</span>
                    </span>
                </li>
            @endforeach
        </ul>
    </div>
</section>

<section class="section" id="journey" data-section="journey">
    <div class="wrap">
        <header class="section-head reveal">
            <p class="eyebrow">{{ __('ui.journey.eyebrow') }}</p>
            <h2 class="section-title">{{ __('ui.journey.heading') }}</h2>
            <p class="section-lead">{{ __('ui.journey.lead') }}</p>
        </header>

        <ol class="timeline">
            @foreach($p['journey'] as $step)
                <li class="timeline-item reveal {{ $loop->last ? 'is-current' : '' }}" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                    <span class="timeline-year">{{ $step['year'] }}</span>
                    <span class="timeline-node" aria-hidden="true"></span>
                    <div class="timeline-body">
                        <h3 class="timeline-title">{{ $step['title'] }}</h3>
                        <p class="timeline-text">{{ $step['text'] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>

        <div class="journey-foot reveal">
            <p class="journey-prev"><span>{{ __('ui.journey.previous') }}</span> {{ $p['previous_schools'] }}</p>
            <a class="journey-cert" href="#projects" data-open-filter="certificates">{{ __('ui.journey.cert_link') }} →</a>
        </div>
    </div>
</section>
