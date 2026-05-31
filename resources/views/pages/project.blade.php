<!-- Portfolio Home Section -->
<section class="portfolio-bw section">
    <div class="container-fluid-custom">
        <div class="section-header reveal">
            <span class="section-eyebrow">Our Work</span>
            <h2 class="section-title">Featured Projects</h2>
            <div class="section-divider"></div>
        </div>
        <div class="portfolio-bw__grid">
            @php
                $visiblePortfolios = ($portfolios ?? collect())->filter(fn($p) => ($p->projects_count ?? 0) > 0);
            @endphp
            @forelse($visiblePortfolios as $portfolio)
                <a href="{{ route('projectDetail', $portfolio->slug) }}" class="portfolio-bw-card reveal">
                    <img src="{{ asset('upload/' . (str_contains($portfolio->portfolio_logo, '/') ? $portfolio->portfolio_logo : 'portfolio/' . $portfolio->portfolio_logo)) }}" alt="{{ $portfolio->portfolio_name }}" class="portfolio-bw-card__image">
                    <div class="portfolio-bw-card__overlay">
                        <h3 class="portfolio-bw-card__title">{{ $portfolio->portfolio_name }}</h3>
                        <span class="portfolio-bw-card__action">
                            {{ $portfolio->projects_count }} {{ Str::plural('Project', $portfolio->projects_count) }}
                            <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </span>
                    </div>
                </a>
            @empty
                <div class="col-12 text-center reveal">
                    <div class="empty-state-bw">
                        <svg class="empty-state-bw__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                        <h3 class="empty-state-bw__title">No Projects Found</h3>
                        <p class="empty-state-bw__text">Check back soon for new projects</p>
                    </div>
                </div>
            @endforelse
        </div>
        @if($visiblePortfolios->count() > 0)
            <div class="portfolio-bw__cta reveal">
                <a href="{{ route('project') }}" class="btn-bw btn-bw--primary">
                    View All Projects
                    <svg class="btn-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        @endif
    </div>
</section>
