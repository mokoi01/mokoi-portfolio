@php
    $filters = [
        'all' => __('ui.projects.filter_all'),
        'website' => __('ui.projects.filter_website'),
        'certificates' => __('ui.projects.filter_certificates'),
    ];
    $projects = $p['projects'] ?? [];
    $certificates = $p['certificates'] ?? [];
    $totalProjects = count($projects);
    $totalCerts = count($certificates);
@endphp
<section class="section section-plain" id="projects" data-section="projects">
    <div class="wrap">
        <header class="section-head reveal">
            <p class="eyebrow"><span>04</span> {{ __('ui.projects.title') }}</p>
            <h2 class="section-title">{{ __('ui.projects.heading') }}</h2>
            <p class="section-lead">{{ __('ui.projects.lead') }}</p>
        </header>

        <div class="filter-bar reveal">
            <span class="filter-label" id="filter-label">{{ __('ui.projects.filter_label') }}</span>
            <div class="filter-switch" role="group" aria-labelledby="filter-label">
                @foreach($filters as $key => $label)
                    <button
                        class="filter-btn {{ $key === 'all' ? 'is-active' : '' }}"
                        type="button"
                        data-filter="{{ $key }}"
                        aria-pressed="{{ $key === 'all' ? 'true' : 'false' }}"
                        aria-controls="filter-panel"
                    >
                        {{ $label }}
                        <span class="filter-count" aria-hidden="true">
                            @if($key === 'all')
                                {{ $totalProjects }}
                            @elseif($key === 'certificates')
                                {{ $totalCerts }}
                            @else
                                {{ count(array_filter($projects, fn ($project) => in_array($key, $project['cats'] ?? [], true))) }}
                            @endif
                        </span>
                    </button>
                @endforeach
            </div>
        </div>

        <div id="filter-panel">
            <ul class="projects-list" data-project-list>
                @foreach($projects as $project)
                    <li class="project reveal" data-cats="{{ implode(' ', $project['cats'] ?? []) }}" style="--reveal-delay: {{ min($loop->index, 4) * 55 }}ms">
                        <div class="project-index" aria-hidden="true">{{ str_pad($loop->index + 1, 2, '0', STR_PAD_LEFT) }}</div>
                        <div class="project-main">
                            <div class="project-top">
                                <span class="project-year">{{ $project['year'] }}</span>
                                <span class="project-chips">
                                    @foreach($project['stack'] as $tech)
                                        <span class="chip">{{ $tech }}</span>
                                    @endforeach
                                </span>
                            </div>
                            <h3 class="project-title">{{ $project['title'] }}</h3>
                            <p class="project-summary">{{ $project['summary'] }}</p>
                        </div>

                        <details class="project-more">
                            <summary>
                                <span class="project-more-open">{{ __('ui.projects.learn_more') }}</span>
                                <span class="project-more-close">{{ __('ui.projects.show_less') }}</span>
                                <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                            </summary>
                            <div class="project-more-body">
                                <p>{{ $project['details'] }}</p>
                                <div class="project-links">
                                    @if(!empty($project['link']))
                                        <a href="{{ $project['link'] }}" target="_blank" rel="noopener noreferrer">{{ __('ui.projects.view_web') }} ↗</a>
                                    @else
                                        <span class="link-pending">{{ __('ui.projects.link_pending') }}</span>
                                    @endif
                                </div>
                            </div>
                        </details>
                    </li>
                @endforeach
            </ul>

            <ol class="certificates-list" data-certificate-list hidden>
                @foreach($certificates as $cert)
                    <li class="certificate reveal {{ $cert['type'] === 'programme' ? 'is-programme' : '' }}" data-type="{{ $cert['type'] }}" style="--reveal-delay: {{ min($loop->index, 5) * 45 }}ms">
                        <div class="certificate-date">
                            @if($cert['type'] === 'programme')
                                <span class="certificate-range">{{ $cert['date'] }}</span>
                            @else
                                <span class="certificate-day">{{ \Illuminate\Support\Carbon::parse($cert['sort'])->format('d') }}</span>
                                <span class="certificate-month">{{ \Illuminate\Support\Carbon::parse($cert['sort'])->format('M Y') }}</span>
                            @endif
                        </div>
                        <div class="certificate-body">
                            <p class="certificate-kind">{{ $cert['type'] === 'programme' ? __('ui.projects.kind_programme') : __('ui.projects.kind_certificate') }} &middot; {{ $cert['issuer'] }}</p>
                            <h3 class="certificate-title">{{ $cert['title'] }}</h3>
                            <p class="certificate-desc">{{ $cert['description'] }}</p>
                        </div>
                        <div class="certificate-action">
                            @if(!empty($cert['link']))
                                <a class="certificate-link" href="{{ $cert['link'] }}" target="_blank" rel="noopener noreferrer">{{ __('ui.journey.verify') }} ↗</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ol>
        </div>

        <p class="filter-empty" data-filter-empty hidden>{{ __('ui.projects.empty') }}</p>
    </div>
</section>
