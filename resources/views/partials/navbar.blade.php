<nav class="nav-polish">
    <div class="nav-container">
        <div class="logo">
            <a href="{{ route('home') }}">
                <img src="{{ filled($siteSettings?->site_logo) ? asset('upload/' . $siteSettings->site_logo) : asset('assets/images/whevents and photography.png') }}" alt="{{ $siteSettings->site_name ?? 'WhiteHat' }}">
            </a>
        </div>
        <ul class="links" id="navLinks">
            @foreach($menus as $menu)
                <li>
                    <a href="{{ url($menu->url) }}" class="{{ Request::is(ltrim($menu->url, '/')) ? 'active' : '' }}" onclick="closeMenu()">
                        {{ $menu->title }}
                    </a>
                </li>
            @endforeach
            
            @if(session('access_token') || Auth::check())
                <li>
                    <a href="{{ route('logout') }}" class="nav-logout" onclick="closeMenu()">
                        Logout
                    </a>
                </li>
            @endif
        </ul>
        <div class="mobile-toggle" onclick="toggleMenu()">
            <span></span>
            <span></span>
            <span></span>
        </div>
    </div>
</nav>

<script>
function toggleMenu() {
    document.body.classList.toggle('menu-open');
    document.getElementById('navLinks').classList.toggle('active');
}
function closeMenu() {
    document.body.classList.remove('menu-open');
    document.getElementById('navLinks').classList.remove('active');
}
</script>
