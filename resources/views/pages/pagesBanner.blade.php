@php
    $currentMenu = \App\Models\Menu::where('url', request()->path())->first();
    $bgImage = $currentMenu && $currentMenu->image ? asset('upload/menu/' . $currentMenu->image) : asset('assets/images/placeholder.jpg');
    $title = $currentMenu ? $currentMenu->title : $pageTitle ?? 'Page';
@endphp
<section class="pages-banner"
    style="width: 100%;height: 50vh;display: flex;justify-content: center;align-items: center;background-image: linear-gradient(rgba(0, 0, 0, 0.3), rgba(0, 0, 0, 0.3)), url('{{ $bgImage }}');background-repeat: no-repeat;  background-size: cover;">
 
    <div class="row">
        <div class="col-12">
            <div class="banner-content">
                <h3>{{ $title }}</h3>
            </div>
        </div>
    </div>
</section>
