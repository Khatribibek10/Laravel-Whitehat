@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

<div class="service-page-section">
    <div class="container-custom">
        <div class="service-grid">
            <div class="service-card">
                <div class="service-image">
                    <img src="{{ asset('assets/images/camera.jpg') }}" alt="Photography">
                </div>
                <div class="service-content">
                    <h3>Photography</h3>
                    <p>Something can be recorded so that we can keep it forever. Through photography, we can observe things that might otherwise go unnoticed. Using photography, you can make your ideas visible to others.</p>
                </div>
            </div>
            
            <div class="service-card">
                <div class="service-image">
                    <img src="{{ asset('assets/images/videography.jpg') }}" alt="Videography">
                </div>
                <div class="service-content">
                    <h3>Corporate Ads Creation and VideoGraphy</h3>
                    <p>It involves letting people know that you are available for business and that you are a real person. Your brand will have a voice thanks to video.</p>
                </div>
            </div>
            
            <div class="service-card">
                <div class="service-image">
                    <img src="{{ asset('assets/images/printing.jpg') }}" alt="Printing">
                </div>
                <div class="service-content">
                    <h3>Printing</h3>
                    <p>Custom printing is essential for the expansion of your company. Through more sales and improved brand recognition, it offers a practical way to advertise your company.</p>
                </div>
            </div>
            
            <div class="service-card">
                <div class="service-image">
                    <img src="{{ asset('assets/images/graphics_design.jpg') }}" alt="Graphics Design">
                </div>
                <div class="service-content">
                    <h3>Infographics and Graphics Designing</h3>
                    <p>Infographics are visual representations of data. An infographic provides a clear and accurate overview of a subject by combining text, photos, and charts.</p>
                </div>
            </div>
        </div>
        
        <div class="service-features">
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-camera"></i>
                </div>
                <div class="feature-content">
                    <h4>Photography</h4>
                    <ul>
                        <li>Auto Shoot</li>
                        <li>Product Shoot</li>
                        <li>Fashion Photography</li>
                        <li>Corporate event Photography</li>
                    </ul>
                </div>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-video"></i>
                </div>
                <div class="feature-content">
                    <h4>Corporate Ads & Videography</h4>
                    <ul>
                        <li>High-end conceptual ads</li>
                        <li>Working according to client demands</li>
                        <li>Videography services in corporate events</li>
                        <li>Product ads</li>
                    </ul>
                </div>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-print"></i>
                </div>
                <div class="feature-content">
                    <h4>Printing</h4>
                    <ul>
                        <li>One stop printing solution</li>
                        <li>High quality printing</li>
                        <li>Customizing to your needs</li>
                        <li>Wide network of printing companies</li>
                    </ul>
                </div>
            </div>
            
            <div class="feature-card">
                <div class="feature-icon">
                    <i class="fas fa-palette"></i>
                </div>
                <div class="feature-content">
                    <h4>Graphics Designing</h4>
                    <ul>
                        <li>2D, 3D motions and Infographics ad</li>
                        <li>Animation with characters and sound</li>
                        <li>Logo creation, creative post designing</li>
                        <li>Specialization in customized designing</li>
                    </ul>
                </div>
            </div>
        </div>
    </div>
</div>

@include('pages.workBanner')

@endsection