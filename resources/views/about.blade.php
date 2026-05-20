@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

@php
    $aboutPageImage = filled($siteSettings?->about_page_image)
        ? asset('upload/' . $siteSettings->about_page_image)
        : asset('assets/images/aboutuspage.png');
@endphp

<section class="about-page-bw section">
    <div class="container-fluid-custom">
        <div class="about-page-bw__grid">
            <div class="about-page-bw__image-wrapper reveal">
                <img src="{{ $aboutPageImage }}" alt="WhiteHat About">
            </div>
            <div class="about-page-bw__content reveal reveal-delay-2">
                <span class="section-eyebrow">About Us</span>
                <h2 class="section-title">Know about WhiteHat</h2>
                
                <div class="about-page-bw__details">
                    <div class="about-page-bw__detail">
                        <h4>Reasons to pick us?</h4>
                        <p>White Hat Event & Photography has offered solutions that are specially crafted to meet the unique needs of each and every customer. We make care to comprehend the company as if it were our own.</p>
                    </div>
                    
                    <div class="about-page-bw__detail">
                        <h4>What do we do with photography?</h4>
                        <p>We have been in the photography business for more than 3 years, and we have teams that are specifically trained to handle different types of photography projects.</p>
                    </div>
                    
                    <div class="about-page-bw__detail">
                        <h4>Who is your target audience?</h4>
                        <p>Since the audience is so crucial, we frequently discuss it. Many firms get concerned with their identities and core values. These issues are extremely important.</p>
                    </div>
                    
                    <div class="about-page-bw__detail">
                        <h4>What is the purpose of videography?</h4>
                        <p>We talk to businesses that want to "produce a videography" all the time. Creating advertisements for your business is crucial because videos convey the most information.</p>
                    </div>
                </div>
            </div>
        </div>
        
        <div class="about-page-bw__mission reveal">
            <div class="about-page-bw__mission-content">
                <h2>Our Mission</h2>
                <p>We at Whitehat Event and Photography produce videos that motivate people to take action. We inspire your audience to take action by communicating your purpose, vision, and services that reflect our shared values of impact, beauty, innovation, wholeness, and overcoming adversity.</p>
            </div>
            <div class="about-page-bw__mission-image">
                <img src="{{ asset('assets/images/mission.png') }}" alt="Our Mission">
            </div>
        </div>
    </div>
</section>

@include('pages.workBanner')

@endsection
