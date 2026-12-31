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

        <div class="about-sub" id="skills">
            <header class="sub-head reveal">
                <h3 class="sub-title">{{ __('ui.skills.heading') }}</h3>
                <p class="sub-lead">{{ __('ui.skills.lead') }}</p>
            </header>

            <ul class="stack-grid">
                @foreach($p['stack'] as $item)
                    <li class="reveal" style="--reveal-delay: {{ ($loop->index % 3) * 60 }}ms">
                        <a class="stack-item" href="{{ $item['url'] }}" target="_blank" rel="noopener noreferrer">
                            <span class="stack-logo">
                                <img src="{{ asset($item['logo']) }}" alt="" width="28" height="28" loading="lazy">
                            </span>
                            <span class="stack-body">
                                <strong class="stack-name">{{ $item['name'] }} <span class="stack-arrow" aria-hidden="true">↗</span></strong>
                                <span class="stack-note">{{ $item['note'] }}</span>
                            </span>
                        </a>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="about-sub" id="journey">
            <header class="sub-head reveal">
                <h3 class="sub-title">{{ __('ui.journey.heading') }}</h3>
                <p class="sub-lead">{{ __('ui.journey.lead') }}</p>
            </header>

            <ol class="timeline">
                @foreach($p['journey'] as $step)
                    <li class="timeline-item reveal {{ !empty($step['current']) ? 'is-current' : '' }}" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                        <span class="timeline-year">{{ $step['year'] }}</span>
                        <span class="timeline-node" aria-hidden="true"></span>
                        <div class="timeline-body">
                            <h4 class="timeline-title">{{ $step['title'] }}</h4>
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
    </div>
</section>
