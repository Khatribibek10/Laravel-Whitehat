<!-- About Section -->
<section class="about-bw section">
    <div class="container-fluid-custom">
        <div class="about-bw__grid">
            <div class="about-bw__images reveal">
                <div class="about-bw__image about-bw__image--primary">
                    <img src="{{ asset('assets/images/aboutus2.jpg') }}" alt="WhiteHat Events">
                </div>
                <div class="about-bw__image about-bw__image--secondary">
                    <img src="{{ asset('assets/images/aboutus1.png') }}" alt="WhiteHat Photography">
                </div>
            </div>
            <div class="about-bw__content reveal reveal-delay-2">
                <span class="section-eyebrow">Welcome To WhiteHat</span>
                <h2 class="section-title">We create strategies and ideas that turn every problem into an opportunity.</h2>
                <p>White Hat Event & Photography has offered solutions that are specially crafted to meet the unique needs of each and every customer. We make care to comprehend the company as if it were our own.</p>
                <p>We ensure that we have a workable solution that is not just business-centric but also compliant with community standards through data-driven analysis and research.</p>
                <a href="{{ route('about') }}" class="btn-bw btn-bw--primary mt-3">
                    Know more about us
                    <svg class="btn-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Services Section -->
<section class="services-bw section">
    <div class="container-fluid-custom">
        <div class="section-header reveal">
            <span class="section-eyebrow">What We Provide</span>
            <h2 class="section-title">Services We Offer</h2>
            <div class="section-divider"></div>
        </div>
        <div class="services-bw__grid">
            <div class="service-bw-card reveal reveal-delay-1">
                <div class="service-bw-card__icon">
                    <i class="fas fa-camera"></i>
                </div>
                <h3 class="service-bw-card__title">Photography</h3>
                <p class="service-bw-card__text">Product shoot, event and fashion photography for businesses with guaranteed quality results.</p>
            </div>
            <div class="service-bw-card reveal reveal-delay-2">
                <div class="service-bw-card__icon">
                    <i class="fas fa-video"></i>
                </div>
                <h3 class="service-bw-card__title">Videography</h3>
                <p class="service-bw-card__text">Premium conceptual ads created in accordance with client demands and brand vision.</p>
            </div>
            <div class="service-bw-card reveal reveal-delay-3">
                <div class="service-bw-card__icon">
                    <i class="fas fa-print"></i>
                </div>
                <h3 class="service-bw-card__title">Printing</h3>
                <p class="service-bw-card__text">Complete printing solution with high-quality output at competitive prices for all needs.</p>
            </div>
            <div class="service-bw-card reveal reveal-delay-4">
                <div class="service-bw-card__icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h3 class="service-bw-card__title">Graphics Design</h3>
                <p class="service-bw-card__text">Animation with character and sound integrated with 2D, 3D motions for engaging content.</p>
            </div>
        </div>
    </div>
</section>

<!-- Stats Section -->
<section class="stats-bw">
    <div class="container-fluid-custom">
        <div class="stats-bw__grid">
            <div class="stats-bw__item reveal reveal-delay-1">
                <div class="stats-bw__number counter">{{ $siteSettings->working_teams_count ?? ($total_team ?? 0) }}</div>
                <div class="stats-bw__label">Working Teams</div>
            </div>
            <div class="stats-bw__item reveal reveal-delay-2">
                <div class="stats-bw__number counter">{{ $siteSettings->completed_projects_count ?? ($total_portfolio ?? 0) }}</div>
                <div class="stats-bw__label">Completed Projects</div>
            </div>
            <div class="stats-bw__item reveal reveal-delay-3">
                <div class="stats-bw__number counter">{{ $siteSettings->happy_clients_count ?? ($total_clients ?? 0) }}</div>
                <div class="stats-bw__label">Happy Clients</div>
            </div>
            <div class="stats-bw__item reveal reveal-delay-4">
                <div class="stats-bw__number counter">{{ $siteSettings->total_portfolio_count ?? ($total_portfolio ?? 0) }}</div>
                <div class="stats-bw__label">Total Portfolio</div>
            </div>
        </div>
    </div>
</section>
