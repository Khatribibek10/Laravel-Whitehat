<section class="about-section">
    <div class="container-custom">
        <div class="about-grid">
            <div class="about-images">
                <img src="{{ asset('assets/images/aboutus2.jpg') }}" alt="WhiteHat">
                <img src="{{ asset('assets/images/aboutus1.png') }}" alt="WhiteHat">
            </div>
            <div class="about-content">
                <span class="section-label">Welcome To WhiteHat</span>
                <h2>We create strategies and ideas that turn every problem to an opportunity.</h2>
                <p>White Hat Event & Photography has offered solutions that are specially crafted to meet the unique needs of each and every customer. We make care to comprehend the company as if it were our own. We ensure that the strategies we develop are safe and don't interfere with the operations of our clients.</p>
                <p>We ensure that we have a workable solution that is not just business-centric but also compliant with community standards through data-driven analysis and research.</p>
                <a href="{{ route('about') }}" class="btn-link">Know more about us</a>
            </div>
        </div>
    </div>
</section>

<section class="services-section">
    <div class="container-custom">
        <div class="section-header">
            <span class="section-label">What We Provide</span>
            <h2>Services We Offer</h2>
        </div>
        <div class="services-grid">
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <h3>Photography</h3>
                <p>Productshoot Event and Fashion photography for businesses includes with guarantee.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-video"></i>
                </div>
                <h3>Videography</h3>
                <p>We offer premium conceptual ads. Work in accordance with client requests.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-print"></i>
                </div>
                <h3>Printing</h3>
                <p>We offer complete printing solution with High-quality printing at competitive price.</p>
            </div>
            <div class="service-card">
                <div class="service-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h3>Graphics Design</h3>
                <p>We offer animation with character-and sound-integrated with 2D, 3D motions.</p>
            </div>
        </div>
    </div>
</section>

<section class="stats-section">
    <div class="container-custom">
        <div class="stats-grid">
            <div class="stat-item">
                <span class="stat-number">{{ $siteSettings->working_teams_count ?? ($total_team ?? 0) }}</span>
                <span class="stat-label">Working Teams</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $siteSettings->completed_projects_count ?? ($total_portfolio ?? 0) }}</span>
                <span class="stat-label">Completed Projects</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $siteSettings->happy_clients_count ?? ($total_clients ?? 0) }}</span>
                <span class="stat-label">Happy Clients</span>
            </div>
            <div class="stat-item">
                <span class="stat-number">{{ $siteSettings->total_portfolio_count ?? ($total_portfolio ?? 0) }}</span>
                <span class="stat-label">Total Portfolio</span>
            </div>
        </div>
    </div>
</section>
