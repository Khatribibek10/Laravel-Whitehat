<nav class="nav-bw" id="mainNav">
    <div class="container-fluid-custom">
        <div class="nav-bw__inner">
            <div class="nav-bw__logo">
                <a href="{{ route('home') }}">
                    <img src="{{ filled($siteSettings?->site_logo) ? asset('upload/' . $siteSettings->site_logo) : asset('assets/images/whevents and photography.png') }}" alt="{{ $siteSettings->site_name ?? 'WhiteHat' }}">
                </a>
            </div>
            <ul class="nav-bw__links" id="navLinks">
                @foreach($menus as $menu)
                    <li>
                        <a href="{{ url($menu->url) }}" class="nav-bw__link {{ Request::is(ltrim($menu->url, '/')) ? 'nav-bw__link--active' : '' }}" onclick="closeMenu()">
                            {{ $menu->title }}
                        </a>
                    </li>
                @endforeach
                
                @if(session('access_token') || Auth::check())
                    <li>
                        <a href="{{ route('logout') }}" class="nav-bw__link nav-bw__logout" onclick="closeMenu()">
                            Logout
                        </a>
                    </li>
                @endif
            </ul>
            <button class="nav-bw__toggle" id="navToggle" onclick="toggleMenu()" aria-label="Toggle menu">
                <span></span>
                <span></span>
                <span></span>
            </button>
        </div>
    </div>
</nav>

<script>
function toggleMenu() {
    var navLinks = document.getElementById('navLinks');
    var navToggle = document.getElementById('navToggle');
    navLinks.classList.toggle('nav-bw__links--active');
    navToggle.classList.toggle('nav-bw__toggle--active');
    document.body.style.overflow = navLinks.classList.contains('nav-bw__links--active') ? 'hidden' : '';
}

function closeMenu() {
    var navLinks = document.getElementById('navLinks');
    var navToggle = document.getElementById('navToggle');
    navLinks.classList.remove('nav-bw__links--active');
    navToggle.classList.remove('nav-bw__toggle--active');
    document.body.style.overflow = '';
}

(function() {
    var nav = document.getElementById('mainNav');
    var lastScroll = 0;
    
    window.addEventListener('scroll', function() {
        var currentScroll = window.pageYOffset;
        
        if (currentScroll > 40) {
            nav.classList.add('nav-bw--scrolled');
        } else {
            nav.classList.remove('nav-bw--scrolled');
        }
        
        lastScroll = currentScroll;
    }, { passive: true });
})();
</script>
