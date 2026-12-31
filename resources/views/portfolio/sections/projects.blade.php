<section class="section section-tint" id="projects" data-section="projects">
    <div class="wrap">
        <header class="section-head reveal">
            <p class="eyebrow">{{ __('ui.projects.eyebrow') }}</p>
            <h2 class="section-title">{{ __('ui.projects.title') }}</h2>
            <p class="section-lead">{{ __('ui.projects.lead') }}</p>
        </header>

        <ul class="projects-list">
            @foreach($p['projects'] as $project)
                <li class="project reveal" style="--reveal-delay: {{ min($loop->index, 4) * 60 }}ms">
                    <div class="project-main">
                        <div class="project-top">
                            <span class="tag">{{ $project['type'] }}</span>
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
    </div>
</section>
