@php
    $currentPath = '/'.ltrim(request()->path(), '/');
    $currentMenu = \App\Models\Menu::where('url', $currentPath)->first();
    $bgImage = $currentMenu && $currentMenu->image
        ? asset('upload/' . (str_contains($currentMenu->image, '/') ? $currentMenu->image : 'menu/' . $currentMenu->image))
        : asset('assets/images/placeholder.jpg');
    $title = $currentMenu?->banner_title ?: ($currentMenu ? $currentMenu->title : $pageTitle ?? 'Page');
    $description = $currentMenu ? $currentMenu->description : 'Clear structure, polished presentation, and a responsive experience across every screen size.';
@endphp
<section class="page-banner-bw">
    <div class="page-banner-bw__bg" style="background-image: url('{{ $bgImage }}');"></div>
    <div class="page-banner-bw__overlay"></div>
    <div class="page-banner-bw__content">
        <span class="page-banner-bw__eyebrow reveal">{{ $siteSettings->site_name ?? 'WhiteHat' }}</span>
        <h1 class="page-banner-bw__title reveal reveal-delay-1">{{ $title }}</h1>
        <p class="page-banner-bw__description reveal reveal-delay-2">{{ $description }}</p>
    </div>
</section>
