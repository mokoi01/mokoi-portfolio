@php
    $profile = $p['profile'];
@endphp
<section class="section" id="about" data-section="about">
    <div class="wrap">
        <header class="section-head reveal">
            <p class="eyebrow"><span>01</span> {{ __('ui.about.title') }}</p>
            <h2 class="section-title">{{ __('ui.about.heading') }}</h2>
        </header>

        <div class="about-grid">
            <div class="about-text reveal">
                @foreach($profile['about'] as $paragraph)
                    <p class="{{ $loop->first ? 'about-lead' : '' }}">{{ $paragraph }}</p>
                @endforeach
            </div>

            <dl class="facts-list reveal" style="--reveal-delay: 120ms">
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

<section class="section section-plain" id="skills" data-section="skills">
    <div class="wrap">
        <header class="section-head reveal">
            <p class="eyebrow"><span>02</span> {{ __('ui.skills.title') }}</p>
            <h2 class="section-title">{{ __('ui.skills.heading') }}</h2>
            <p class="section-lead">{{ __('ui.skills.lead') }}</p>
        </header>

        <ul class="stack-grid">
            @foreach($p['stack'] as $item)
                <li class="stack-item reveal" style="--reveal-delay: {{ $loop->index * 45 }}ms">
                    <span class="stack-logo">
                        <img src="{{ asset($item['logo']) }}" alt="" width="30" height="30" loading="lazy">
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
            <p class="eyebrow"><span>03</span> {{ __('ui.journey.title') }}</p>
            <h2 class="section-title">{{ __('ui.journey.heading') }}</h2>
            <p class="section-lead">{{ __('ui.journey.lead') }}</p>
        </header>

        <ol class="lifetime">
            @foreach($p['schooling'] as $school)
                @php $last = $loop->last; @endphp
                <li class="lifetime-item reveal {{ $last ? 'is-current' : '' }}" style="--reveal-delay: {{ $loop->index * 70 }}ms">
                    <div class="lifetime-years">
                        <span class="lifetime-year">{{ $school['start'] }}</span>
                        <span class="lifetime-dash" aria-hidden="true"></span>
                        <span class="lifetime-year">{{ $school['end'] }}</span>
                    </div>
                    <span class="lifetime-node" aria-hidden="true"></span>
                    <div class="lifetime-body">
                        <p class="lifetime-level">{{ $school['level'] }}@if(!empty($school['major'])) &middot; {{ $school['major'] }}@endif</p>
                        <h3 class="lifetime-name">{{ $school['name'] }}</h3>
                        @if(!empty($school['status']))
                            <p class="lifetime-status">{{ $school['status'] }}</p>
                        @endif
                    </div>
                </li>
            @endforeach
        </ol>

        <p class="journey-note reveal">
            {{ __('ui.journey.cert_note') }}
            <a href="#projects" data-open-filter="certificates">{{ __('ui.journey.cert_link') }}</a>
        </p>
    </div>
</section>
