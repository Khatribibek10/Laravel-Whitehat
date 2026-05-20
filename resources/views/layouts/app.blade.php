<!doctype html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    @php
        $siteTitle = 'Whitehat Events and Photography';
        $resolvedPageTitle = trim((string) ($pageTitle ?? ''));
        $documentTitle = filled($resolvedPageTitle)
            ? "{$resolvedPageTitle} - {$siteTitle}"
            : $siteTitle;
    @endphp
    <title>{{ $documentTitle }}</title>
    <!--external css-->
    <link rel="stylesheet" href="{{ asset('css/videography.css') }}">
    <link rel="stylesheet" href="{{ asset('css/banner.css') }}">
    <link rel="stylesheet" href="{{ asset('css/short-Banner.css') }}">
    <link rel="stylesheet" href="{{ asset('css/navbar.css') }}">
    <link rel="stylesheet" href="{{ asset('css/about.css') }}">
    <link rel="stylesheet" href="{{ asset('css/footer.css') }}">
    <link rel="stylesheet" href="{{ asset('css/client.css') }}">
    <link rel="stylesheet" href="{{ asset('css/project.css') }}">
    <link rel="stylesheet" href="{{ asset('css/sponsor.css') }}">
    <link rel="stylesheet" href="{{ asset('css/happyclient.css') }}">
    <link rel="stylesheet" href="{{ asset('css/line.css') }}">
    <link rel="stylesheet" href="{{ asset('css/team-section.css') }}">
    <link rel="stylesheet" href="{{ asset('css/whyus-section.css') }}">

    <link rel="stylesheet" href="{{ asset('css/pages/aboutpage.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/projectDetail.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/contactpage.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages/service.css') }}">
    <link rel="stylesheet" href="{{ asset('css/projects.css') }}">
    <link rel="stylesheet" href="{{ asset('css/page-banner.css') }}">
    <link rel="stylesheet" href="{{ asset('css/pages-container.css') }}">
    <link rel="stylesheet" href="{{ asset('css/site-redesign.css') }}">
    <!--external css-->

    <!--bootstrap-cdn-->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/css/bootstrap.min.css" rel="stylesheet" crossorigin="anonymous">
    <!--Swiper CDN-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.css" />
    <!--bootstrap-icons-->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.2/font/bootstrap-icons.css">
    <!-- FontAwesome CDN -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.14.0/css/all.min.css">
    <script src="https://cdnjs.cloudflare.com/ajax/libs/jquery/3.5.1/jquery.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/waypoints/4.0.1/jquery.waypoints.min.js"></script>
    <script src="https://cdnjs.cloudflare.com/ajax/libs/Counter-Up/1.0.0/jquery.counterup.min.js"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.2.1/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer" />
</head>
<body>
    @include('partials.navbar')
    
    @yield('content')
    
    @include('partials.footer')
</body>
</html>
