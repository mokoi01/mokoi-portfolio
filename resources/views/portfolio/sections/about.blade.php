<section class="section" id="about" data-section="about">
    <div class="wrap">
        <header class="section-head reveal">
            <p class="eyebrow">{{ __('ui.about.eyebrow') }}</p>
            <h2 class="section-title">{{ __('ui.about.title') }}</h2>
        </header>

        <div class="about-grid">
            <div class="about-text reveal">
                @foreach($p['profile']['about'] as $paragraph)
                    <p>{{ $paragraph }}</p>
                @endforeach
            </div>

            <dl class="facts-list reveal" style="--reveal-delay: 120ms">
                @foreach($p['profile']['facts'] as $fact)
                    <div>
                        <dt>{{ $fact['label'] }}</dt>
                        <dd>{{ $fact['value'] }}</dd>
                    </div>
                @endforeach
            </dl>
        </div>
    </div>
</section>

<section class="section section-tint" id="skills" data-section="skills">
    <div class="wrap">
        <header class="section-head reveal">
            <p class="eyebrow">{{ __('ui.skills.eyebrow') }}</p>
            <h2 class="section-title">{{ __('ui.skills.title') }}</h2>
            <p class="section-lead">{{ __('ui.skills.lead') }}</p>
        </header>

        <ul class="stack-grid">
            @foreach($p['stack'] as $item)
                <li class="stack-item reveal" style="--reveal-delay: {{ $loop->index * 50 }}ms">
                    <span class="stack-logo">
                        <img src="{{ asset($item['logo']) }}" alt="" width="32" height="32" loading="lazy">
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
            <h2 class="section-title">{{ __('ui.journey.title') }}</h2>
            <p class="section-lead">{{ __('ui.journey.lead') }}</p>
        </header>

        <ol class="timeline">
            @foreach($p['journey']['items'] as $item)
                <li class="timeline-item reveal" style="--reveal-delay: {{ min($loop->index, 4) * 60 }}ms">
                    <span class="timeline-node" aria-hidden="true"></span>
                    <div class="timeline-body">
                        <div class="timeline-top">
                            <span class="timeline-date">{{ $item['date'] }}</span>
                            <span class="tag">{{ $item['kind'] }}</span>
                        </div>
                        <h3 class="timeline-title">{{ $item['title'] }}</h3>
                        <p class="timeline-issuer">{{ $item['issuer'] }}</p>
                        <p class="timeline-desc">{{ $item['description'] }}</p>
                        @if(!empty($item['link']))
                            <a class="timeline-link" href="{{ $item['link'] }}" target="_blank" rel="noopener noreferrer">{{ __('ui.journey.verify') }} ↗</a>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>
    </div>
</section>
