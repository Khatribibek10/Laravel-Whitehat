@php
    $workBannerImage = filled($siteSettings?->work_banner_image)
        ? asset('upload/' . $siteSettings->work_banner_image)
        : asset('assets/images/b.jpg');
@endphp

<section id="happyclient-section" class="work-banner-polish">
    <div class="counter-up" style="background-image: url('{{ $workBannerImage }}');">
        <div class="bg-text">
            <h1>Work With Us!</h1>
            <a href="{{ route('about') }}" class="text-decoration-none"><button class="btn-explore"> Explore Us </button></a>
        </div>
    </div>
</section>
