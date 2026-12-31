@php
    $filters = [
        'web' => __('ui.projects.filter_web'),
        'certificates' => __('ui.projects.filter_certificates'),
    ];
    $projects = $p['projects'] ?? [];
    $certificates = $p['certificates'] ?? [];
    $totalProjects = count($projects);
    $totalCerts = count($certificates);

    $initials = static function (string $title): string {
        $words = preg_split('/\s+/', trim($title)) ?: [];
        $letters = '';
        foreach ($words as $word) {
            if ($word === '') {
                continue;
            }
            $letters .= mb_strtoupper(mb_substr($word, 0, 1));
            if (mb_strlen($letters) === 2) {
                break;
            }
        }
        return $letters !== '' ? $letters : mb_strtoupper(mb_substr($title, 0, 1));
    };
@endphp
<section class="section section-plain" id="projects" data-section="projects">
    <div class="wrap">
        <header class="section-head section-head-center reveal">
            <p class="eyebrow"><span>04</span> {{ __('ui.projects.title') }}</p>
            <h2 class="section-title">{{ __('ui.projects.heading') }}</h2>
            <p class="section-lead">{{ __('ui.projects.lead') }}</p>
        </header>

        <div class="showcase-toggle reveal" role="group" aria-label="{{ __('ui.projects.filter_label') }}">
            @foreach($filters as $key => $label)
                <button
                    class="showcase-toggle-btn {{ $key === 'web' ? 'is-active' : '' }}"
                    type="button"
                    data-filter="{{ $key }}"
                    aria-pressed="{{ $key === 'web' ? 'true' : 'false' }}"
                    aria-controls="filter-panel"
                >
                    {{ $label }}
                    <span class="showcase-toggle-count" aria-hidden="true">{{ $key === 'web' ? $totalProjects : $totalCerts }}</span>
                </button>
            @endforeach
        </div>

        <div id="filter-panel" class="showcase-panel">
            <ul class="showcase-grid" data-project-list>
                @foreach($projects as $project)
                    <li class="showcase-card reveal" data-cats="{{ implode(' ', $project['cats'] ?? []) }}" style="--reveal-delay: {{ min($loop->index, 5) * 55 }}ms">
                        <div class="showcase-media">
                            @if(!empty($project['image']))
                                <img src="{{ asset($project['image']) }}" alt="{{ $project['image_alt'] ?? $project['title'] }}" width="640" height="400" loading="lazy">
                            @else
                                <span class="showcase-monogram" aria-hidden="true">{{ $initials($project['title']) }}</span>
                            @endif
                        </div>
                        <div class="showcase-body">
                            <div class="showcase-meta">
                                <span class="showcase-year">{{ $project['year'] }}</span>
                                <span class="showcase-chips">
                                    @foreach($project['stack'] as $tech)
                                        <span class="chip">{{ $tech }}</span>
                                    @endforeach
                                </span>
                            </div>
                            <h3 class="showcase-title">{{ $project['title'] }}</h3>
                            <p class="showcase-desc">{{ $project['summary'] }}</p>

                            <details class="showcase-more">
                                <summary>
                                    <span class="showcase-more-open">{{ __('ui.projects.learn_more') }}</span>
                                    <span class="showcase-more-close">{{ __('ui.projects.show_less') }}</span>
                                    <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="m6 9 6 6 6-6" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                </summary>
                                <div class="showcase-more-body">
                                    <p>{{ $project['details'] }}</p>
                                    @if(!empty($project['link']))
                                        <a class="showcase-link" href="{{ $project['link'] }}" target="_blank" rel="noopener noreferrer">{{ __('ui.projects.view_github') }} ↗</a>
                                    @else
                                        <span class="link-pending">{{ __('ui.projects.link_pending') }}</span>
                                    @endif
                                </div>
                            </details>
                        </div>
                    </li>
                @endforeach
            </ul>

            <ul class="showcase-grid" data-certificate-list hidden>
                @foreach($certificates as $cert)
                    <li class="showcase-card showcase-cert reveal {{ $cert['type'] === 'programme' ? 'is-programme' : '' }}" data-type="{{ $cert['type'] }}" style="--reveal-delay: {{ min($loop->index, 5) * 55 }}ms">
                        <div class="showcase-media">
                            @if(!empty($cert['cover']))
                                <img src="{{ asset($cert['cover']) }}" alt="{{ $cert['title'] }}" width="440" height="249" loading="lazy">
                            @else
                                <span class="showcase-monogram" aria-hidden="true">{{ $initials($cert['title']) }}</span>
                            @endif
                        </div>
                        <div class="showcase-body">
                            <div class="showcase-meta">
                                <span class="showcase-year">{{ $cert['date'] }}</span>
                                <span class="showcase-kind">{{ $cert['type'] === 'programme' ? __('ui.projects.kind_programme') : __('ui.projects.kind_certificate') }}</span>
                            </div>
                            <h3 class="showcase-title">{{ $cert['title'] }}</h3>
                            <p class="showcase-issuer">{{ $cert['issuer'] }}</p>
                            <p class="showcase-desc">{{ $cert['description'] }}</p>

                            <div class="showcase-actions">
                                @if(!empty($cert['file']))
                                    <a class="showcase-link" href="{{ asset($cert['file']) }}" target="_blank" rel="noopener noreferrer">{{ __('ui.projects.open_pdf') }} ↗</a>
                                @endif
                                @if(!empty($cert['link']))
                                    <a class="showcase-link showcase-link-quiet" href="{{ $cert['link'] }}" target="_blank" rel="noopener noreferrer">{{ __('ui.journey.verify') }} ↗</a>
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
</section>
