@php
    $currentPath = '/'.ltrim(request()->path(), '/');
    $currentMenu = \App\Models\Menu::where('url', $currentPath)->first();
    $bgImage = $currentMenu && $currentMenu->image
        ? asset('upload/' . (str_contains($currentMenu->image, '/') ? $currentMenu->image : 'menu/' . $currentMenu->image))
        : asset('assets/images/placeholder.jpg');
    $title = $currentMenu?->banner_title ?: ($currentMenu ? $currentMenu->title : $pageTitle ?? 'Page');
    $description = $currentMenu ? $currentMenu->description : 'Clear structure, polished presentation, and a responsive experience across every screen size.';
@endphp
<section class="page-hero" style="background-image: linear-gradient(135deg, rgba(0, 0, 0, 0.7), rgba(0, 0, 0, 0.5)), url('{{ $bgImage }}');">
    <div class="page-hero__inner">
        <span class="page-hero__eyebrow">{{ $siteSettings->site_name ?? 'WhiteHat' }}</span>
        <h1>{{ $title }}</h1>
        <p>{{ $description }}</p>
    </div>
</section>
