@php
    $projects = $p['projects'] ?? [];
    $certificates = $p['certificates'] ?? [];
    $totalCerts = count($certificates);
    $certLimit = 4;

    // Screenshot-less projects get a coloured tile with a monogram instead of
    // a broken image.
    $tones = ['sky', 'ink', 'sand', 'mint', 'rose', 'violet', 'amber', 'teal', 'slate'];
@endphp
<section class="section section-paper" id="projects" data-section="projects">
    <div class="wrap">
        <header class="section-head reveal">
            <p class="eyebrow">{{ __('ui.projects.eyebrow') }}</p>
            <h2 class="section-title">{{ __('ui.projects.heading') }}</h2>
            <p class="section-lead">{{ __('ui.projects.lead') }}</p>
        </header>

        <div class="tabs reveal" role="tablist" aria-label="{{ __('ui.projects.tab_label') }}">
            <button
                class="tab is-active"
                type="button"
                role="tab"
                id="tab-web"
                data-tab="web"
                aria-selected="true"
                aria-controls="panel-web"
            >{{ __('ui.projects.tab_web') }} <span class="tab-count">{{ count($projects) }}</span></button>
            <button
                class="tab"
                type="button"
                role="tab"
                id="tab-certificates"
                data-tab="certificates"
                aria-selected="false"
                aria-controls="panel-certificates"
                tabindex="-1"
            >{{ __('ui.projects.tab_certificates') }} <span class="tab-count">{{ $totalCerts }}</span></button>
        </div>

        <div class="tab-panel" id="panel-web" role="tabpanel" aria-labelledby="tab-web" data-panel="web">
            <ul class="projects-list">
                @foreach($projects as $project)
                    <li class="project reveal" style="--reveal-delay: 40ms">
                        <div class="project-visual{{ !empty($project['image']) ? '' : ' tone-'.$tones[$loop->index % count($tones)] }}">
                            @if(!empty($project['image']))
                                <img src="{{ asset($project['image']) }}" alt="{{ $project['image_alt'] ?? $project['title'] }}" width="640" height="420" loading="lazy">
                            @else
                                <span class="project-monogram" aria-hidden="true">{{ mb_strtoupper(mb_substr($project['title'], 0, 1)) }}</span>
                                <span class="project-visual-note">{{ __('ui.projects.preview_missing') }}</span>
                            @endif
                        </div>

                        <div class="project-body">
                            <div class="project-head">
                                <h3 class="project-title">{{ $project['title'] }}</h3>
                                <span class="project-year">{{ $project['year'] }}</span>
                            </div>

                            <div class="project-points">
                                <div class="project-point">
                                    <span class="project-label">{{ __('ui.projects.problem') }}</span>
                                    <p>{{ $project['problem'] }}</p>
                                </div>
                                <div class="project-point">
                                    <span class="project-label">{{ __('ui.projects.solution') }}</span>
                                    <p>{{ $project['solution'] }}</p>
                                </div>
                            </div>

                            <dl class="project-meta">
                                <div>
                                    <dt>{{ __('ui.projects.role') }}</dt>
                                    <dd>{{ $project['role'] }}</dd>
                                </div>
                                <div>
                                    <dt>{{ __('ui.projects.stack') }}</dt>
                                    <dd class="chips">
                                        @foreach($project['stack'] as $tech)
                                            <span class="chip">{{ $tech }}</span>
                                        @endforeach
                                    </dd>
                                </div>
                            </dl>

                            <div class="project-actions">
                                @if(!empty($project['demo']))
                                    <a class="btn btn-primary btn-sm" href="{{ $project['demo'] }}" target="_blank" rel="noopener noreferrer">{{ __('ui.projects.demo') }} ↗</a>
                                @else
                                    <span class="btn btn-sm btn-pending" aria-disabled="true">{{ __('ui.projects.demo_soon') }}</span>
                                @endif
                                @if(!empty($project['link']))
                                    <a class="btn btn-secondary btn-sm" href="{{ $project['link'] }}" target="_blank" rel="noopener noreferrer">
                                        <svg class="icon" viewBox="0 0 24 24" aria-hidden="true"><path d="M9 19c-4 1.5-4-2.5-6-3m12 6v-3.5c0-1 .1-1.4-.5-2 2.8-.3 5.5-1.4 5.5-6a4.6 4.6 0 0 0-1.3-3.2 4.2 4.2 0 0 0-.1-3.2s-1.1-.3-3.5 1.3a12.3 12.3 0 0 0-6.2 0C6.5 2.8 5.4 3.1 5.4 3.1a4.2 4.2 0 0 0-.1 3.2A4.6 4.6 0 0 0 4 9.5c0 4.6 2.7 5.7 5.5 6-.5.5-.5 1-.5 2V21" fill="none" stroke="currentColor" stroke-width="1.8" stroke-linecap="round" stroke-linejoin="round"/></svg>
                                        {{ __('ui.projects.github') }} ↗
                                    </a>
                                @else
                                    <span class="btn btn-sm btn-pending" aria-disabled="true">{{ __('ui.projects.repo_soon') }}</span>
                                @endif
                            </div>
                        </div>
                    </li>
                @endforeach
            </ul>
        </div>

        <div class="tab-panel" id="panel-certificates" role="tabpanel" aria-labelledby="tab-certificates" data-panel="certificates" hidden>
            <ul class="certs-grid" data-certs-grid>
                @foreach($certificates as $cert)
                    <li class="cert-card reveal" data-extra="{{ $loop->index >= $certLimit ? 'true' : 'false' }}" @if($loop->index >= $certLimit) hidden @endif style="--reveal-delay: {{ min($loop->index, 3) * 70 }}ms">
                        <div class="cert-cover">
                            <img src="{{ asset($cert['cover']) }}" alt="{{ $cert['title'] }} certificate cover" width="440" height="249" loading="lazy">
                        </div>
                        <div class="cert-info">
                            <span class="cert-kind">{{ $cert['type'] === 'programme' ? __('ui.projects.kind_programme') : __('ui.projects.kind_certificate') }} &middot; {{ $cert['date'] }}</span>
                            <h3 class="cert-title">{{ $cert['title'] }}</h3>
                            <p class="cert-issuer">{{ $cert['issuer'] }}</p>
                            @if(!empty($cert['link']))
                                <a class="cert-link" href="{{ $cert['link'] }}" target="_blank" rel="noopener noreferrer">{{ __('ui.projects.verify') }} ↗</a>
                            @endif
                        </div>
                    </li>
                @endforeach
            </ul>

            @if($totalCerts > $certLimit)
                <div class="certs-more">
                    <button class="btn btn-secondary" type="button" data-certs-toggle aria-expanded="false">
                        <span data-certs-toggle-open>{{ __('ui.projects.see_all') }} ({{ $totalCerts }})</span>
                        <span data-certs-toggle-close hidden>{{ __('ui.projects.show_less') }}</span>
                    </button>
                </div>
            @endif
        </div>
    </div>
</section>
