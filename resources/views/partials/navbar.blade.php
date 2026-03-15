<nav>
    <input id="nav-toggle" type="checkbox">
    <div class="logo"><img src="{{ asset('assets/images/whevents and photography.png') }}" alt="" width="220px"></div>
    <ul class="links">
        @foreach($menus as $menu)
            <li>
                <a href="{{ $menu->title == 'Projects' ? route('google.login') : url($menu->url) }}">
                    {{ $menu->title }}
                </a>
            </li>
        @endforeach
        
        @if(session('access_token') || Auth::check())
            <div class="logout-div">
                <a href="{{ route('logout') }}" class="text-decoration-none">
                    <button type="button" class="p-2 bg-white">Logout <i class="bi bi-box-arrow-left"></i></button>
                </a>
            </div>
        @endif
    </ul>
    <label for="nav-toggle" class="icon-burger">
        <div class="line"></div>
        <div class="line"></div>
        <div class="line"></div>
    </label>
</nav>
