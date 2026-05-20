@php
    $workBannerImage = filled($siteSettings?->work_banner_image)
        ? asset('upload/' . $siteSettings->work_banner_image)
        : asset('assets/images/b.jpg');
@endphp

<section class="cta-bw">
    <div class="cta-bw__bg" style="background-image: url('{{ $workBannerImage }}');"></div>
    <div class="cta-bw__overlay"></div>
    <div class="container-fluid-custom">
        <div class="cta-bw__content reveal">
            <h2 class="cta-bw__title">Work With Us!</h2>
            <a href="{{ route('about') }}" class="btn-bw btn-bw--outline btn-bw--lg">
                Explore Us
                <svg class="btn-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
            </a>
        </div>
    </div>
</section>
