@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

<section class="service-page-bw section">
    <div class="container-fluid-custom">
        <div class="section-header reveal">
            <span class="section-eyebrow">What We Do</span>
            <h2 class="section-title">Our Services</h2>
            <div class="section-divider"></div>
        </div>

        <!-- Service Cards -->
        <div class="service-page-bw__grid">
            <div class="service-page-bw-card reveal reveal-delay-1">
                <div class="service-page-bw-card__image">
                    <img src="{{ asset('assets/images/camera.jpg') }}" alt="Photography">
                </div>
                <div class="service-page-bw-card__content">
                    <h3 class="service-page-bw-card__title">Photography</h3>
                    <p class="service-page-bw-card__text">Something can be recorded so that we can keep it forever. Through photography, we can observe things that might otherwise go unnoticed.</p>
                </div>
            </div>
            
            <div class="service-page-bw-card reveal reveal-delay-2">
                <div class="service-page-bw-card__image">
                    <img src="{{ asset('assets/images/videography.jpg') }}" alt="Videography">
                </div>
                <div class="service-page-bw-card__content">
                    <h3 class="service-page-bw-card__title">Corporate Ads & Videography</h3>
                    <p class="service-page-bw-card__text">It involves letting people know that you are available for business and that you are a real person. Your brand will have a voice thanks to video.</p>
                </div>
            </div>
            
            <div class="service-page-bw-card reveal reveal-delay-3">
                <div class="service-page-bw-card__image">
                    <img src="{{ asset('assets/images/printing.jpg') }}" alt="Printing">
                </div>
                <div class="service-page-bw-card__content">
                    <h3 class="service-page-bw-card__title">Printing</h3>
                    <p class="service-page-bw-card__text">Custom printing is essential for the expansion of your company. Through more sales and improved brand recognition, it offers a practical way to advertise.</p>
                </div>
            </div>
            
            <div class="service-page-bw-card reveal reveal-delay-4">
                <div class="service-page-bw-card__image">
                    <img src="{{ asset('assets/images/graphics_design.jpg') }}" alt="Graphics Design">
                </div>
                <div class="service-page-bw-card__content">
                    <h3 class="service-page-bw-card__title">Infographics & Graphics Design</h3>
                    <p class="service-page-bw-card__text">Infographics are visual representations of data. An infographic provides a clear and accurate overview of a subject by combining text, photos, and charts.</p>
                </div>
            </div>
        </div>

        <!-- Feature Cards -->
        <div class="service-page-bw__features">
            <div class="service-page-bw__feature reveal reveal-delay-1">
                <div class="service-page-bw__feature-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <h4>Photography</h4>
                <ul>
                    <li>Auto Shoot</li>
                    <li>Product Shoot</li>
                    <li>Fashion Photography</li>
                    <li>Corporate Event Photography</li>
                </ul>
            </div>
            
            <div class="service-page-bw__feature reveal reveal-delay-2">
                <div class="service-page-bw__feature-icon">
                    <i class="fas fa-video"></i>
                </div>
                <h4>Corporate Ads & Videography</h4>
                <ul>
                    <li>High-end conceptual ads</li>
                    <li>Working according to client demands</li>
                    <li>Videography in corporate events</li>
                    <li>Product ads</li>
                </ul>
            </div>
            
            <div class="service-page-bw__feature reveal reveal-delay-3">
                <div class="service-page-bw__feature-icon">
                    <i class="fas fa-print"></i>
                </div>
                <h4>Printing</h4>
                <ul>
                    <li>One stop printing solution</li>
                    <li>High quality printing</li>
                    <li>Customizing to your needs</li>
                    <li>Wide network of printing companies</li>
                </ul>
            </div>
            
            <div class="service-page-bw__feature reveal reveal-delay-4">
                <div class="service-page-bw__feature-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <h4>Graphics Designing</h4>
                <ul>
                    <li>2D, 3D motions and Infographics</li>
                    <li>Animation with characters and sound</li>
                    <li>Logo creation, creative post designing</li>
                    <li>Specialization in customized designing</li>
                </ul>
            </div>
        </div>
    </div>
</section>

@include('pages.workBanner')

@endsection
