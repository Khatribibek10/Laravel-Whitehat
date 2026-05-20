@php
    $homeMenu = $menus->firstWhere('url', '/');
    $homeBannerTitle = $homeMenu?->banner_title ?: "We'll be the ones to bring out the best in you.";
    $homeBannerImage = filled($homeMenu?->image)
        ? asset('upload/' . (str_contains($homeMenu->image, '/') ? $homeMenu->image : 'menu/' . $homeMenu->image))
        : asset('assets/images/homeimage.jpg');
@endphp
<section class="banner-section banner-polish">
    <style>
        .banner-section {
            background-image: linear-gradient(rgba(0, 0, 0, 0.527), rgba(0, 0, 0, 0.5)), url('{{ $homeBannerImage }}');
        }
    </style>
    <div class="row">
        <div class="col-12">
            <div class="banner-content">
                <h3 class="fw-bolder">{{ $homeBannerTitle }}</h3>
                <div class="mt-5">
                    <a href="{{ route('about') }}" class="btn">
                        Explore Us
                    </a>
                </div>
            </div>
        </div>
    </div>
</section>
