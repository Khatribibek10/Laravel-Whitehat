@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

@php
    $aboutPageImage = filled($siteSettings?->about_page_image)
        ? asset('upload/' . $siteSettings->about_page_image)
        : asset('assets/images/aboutuspage.png');
@endphp

<section class="about-page-section">
    <div class="container-custom">
        <div class="about-grid">
            <div class="about-image-col">
                <div class="about-image-stack">
                    <img src="{{ $aboutPageImage }}" alt="WhiteHat About">
                </div>
            </div>
            <div class="about-text-col">
                <span class="section-label">About Us</span>
                <h2>Know about WhiteHat</h2>
                
                <div class="about-details">
                    <div class="detail-item">
                        <h4>Reasons to pick us?</h4>
                        <p>White Hat Event & Photography has offered solutions that are specially crafted to meet the unique needs of each and every customer. We make care to comprehend the company as if it were our own. We recognize the difficulties and develop ideas and techniques that transform any difficulty into an opportunity. We ensure that the strategies we develop are safe and don't interfere with the operations of our clients.</p>
                    </div>
                    
                    <div class="detail-item">
                        <h4>What do we do with photography?</h4>
                        <p>We have been in the photography business for more than 3 years, and we have teams that are specifically trained to handle different types of photography projects, such as auto photography, product photography, or fashion photography. We also have a pool of experts and consultants who have advanced training in the field.</p>
                    </div>
                    
                    <div class="detail-item">
                        <h4>Who is your target audience?</h4>
                        <p>Since the audience is so crucial, we frequently discuss it. Many firms get concerned with their identities and core values. These issues are extremely important, but they must be presented in a manner that appeals to the target audience.</p>
                    </div>
                    
                    <div class="detail-item">
                        <h4>What is the purpose of videography?</h4>
                        <p>We talk to businesses that want to "produce a videography" all the time. Yes, creating advertisements for your business is crucial because videos can convey the most information in the least period of time.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="mission-section">
            <div class="mission-content">
                <h2>Our Mission</h2>
                <p>We at Whitehat Event and Photography produce videos that motivate people to take action. We inspire your audience to take action by communicating your purpose, vision, and services that reflect our shared values of impact, beauty, innovation, wholeness, and overcoming adversity.</p>
            </div>
            <div class="mission-image">
                <img src="{{ asset('assets/images/mission.png') }}" alt="Our Mission">
            </div>
        </div>
    </div>
</section>

@include('pages.workBanner')

@endsection
