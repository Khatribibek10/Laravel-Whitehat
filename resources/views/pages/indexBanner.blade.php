@php
    $homeMenu = $menus->firstWhere('url', '/');
    $homeBannerTitle = $homeMenu?->banner_title ?: "We'll be the ones to bring out the best in you.";
    $homeBannerImage = filled($homeMenu?->image)
        ? asset('upload/' . (str_contains($homeMenu->image, '/') ? $homeMenu->image : 'menu/' . $homeMenu->image))
        : asset('assets/images/homeimage.jpg');
@endphp
<section class="hero-bw">
    <div class="hero-bw__bg" style="background-image: url('{{ $homeBannerImage }}');"></div>
    <div class="hero-bw__overlay"></div>
    <div class="hero-bw__content">
        <span class="hero-bw__eyebrow reveal">WhiteHat Events & Photography</span>
        <h1 class="hero-bw__title reveal reveal-delay-1">{{ $homeBannerTitle }}</h1>
        <div class="hero-bw__actions reveal reveal-delay-2">
            <a href="{{ route('about') }}" class="btn-bw btn-bw--primary btn-bw--lg">
                Explore Us
            </a>
            <a href="{{ route('project') }}" class="btn-bw btn-bw--outline btn-bw--lg">
                View Projects
            </a>
        </div>
    </div>
    <div class="hero-bw__scroll">
        <span class="hero-bw__scroll-text">Scroll</span>
        <div class="hero-bw__scroll-line"></div>
    </div>
</section>
