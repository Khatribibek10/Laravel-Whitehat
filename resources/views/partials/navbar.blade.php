<nav class="nav-bw" id="mainNav">
    <div class="container-fluid-custom">
        <div class="nav-bw__inner">
            <div class="nav-bw__logo">
                <a href="{{ route('home') }}">
                    <img src="{{ filled($siteSettings?->site_logo) ? asset('upload/' . $siteSettings->site_logo) : asset('assets/images/whevents and photography.png') }}" alt="{{ $siteSettings->site_name ?? 'WhiteHat' }}">
                </a>
            </div>
            <ul class="nav-bw__links" id="navLinks">
                @foreach($menus as $index => $menu)
                    <li style="--item-index: {{ $index }}">
                        <a href="{{ url($menu->url) }}" class="nav-bw__link {{ Request::is(ltrim($menu->url, '/')) ? 'nav-bw__link--active' : '' }}" onclick="closeMenu()">
                            <span class="nav-bw__link-text">{{ $menu->title }}</span>
                            <span class="nav-bw__link-pill"></span>
                        </a>
                    </li>
                @endforeach
                
                @if(session('access_token') || Auth::check())
                    <li class="nav-bw__logout-wrap" style="--item-index: {{ count($menus) }}">
                        <a href="{{ route('logout') }}" class="nav-bw__link nav-bw__logout" onclick="closeMenu()">
                            <span class="nav-bw__link-text">Logout</span>
                        </a>
                    </li>
                @endif
            </ul>
            <button class="nav-bw__toggle" id="navToggle" onclick="toggleMenu()" aria-label="Toggle menu" type="button">
                <span class="nav-bw__toggle-line"></span>
                <span class="nav-bw__toggle-line"></span>
                <span class="nav-bw__toggle-line"></span>
            </button>
        </div>
    </div>
    <div class="nav-bw__overlay" id="navOverlay" onclick="closeMenu()"></div>
</nav>

<script>
(function() {
    var navLinks = document.getElementById('navLinks');
    var navToggle = document.getElementById('navToggle');
    var navOverlay = document.getElementById('navOverlay');
    var isOpen = false;

    window.toggleMenu = function() {
        isOpen = !isOpen;
        if (isOpen) {
            navLinks.classList.add('nav-bw__links--active');
            navToggle.classList.add('nav-bw__toggle--active');
            navOverlay.classList.add('nav-bw__overlay--active');
            document.body.style.overflow = 'hidden';
        } else {
            closeMenu();
        }
    };

    window.closeMenu = function() {
        isOpen = false;
        navLinks.classList.remove('nav-bw__links--active');
        navToggle.classList.remove('nav-bw__toggle--active');
        navOverlay.classList.remove('nav-bw__overlay--active');
        document.body.style.overflow = '';
    };

    document.addEventListener('keydown', function(e) {
        if (e.key === 'Escape' && isOpen) {
            closeMenu();
        }
    });

    var nav = document.getElementById('mainNav');
    var lastScroll = 0;
    window.addEventListener('scroll', function() {
        var currentScroll = window.pageYOffset;
        if (currentScroll > 20) {
            nav.classList.add('nav-bw--scrolled');
        } else {
            nav.classList.remove('nav-bw--scrolled');
        }
        lastScroll = currentScroll;
    }, { passive: true });
})();
</script>
