<footer class="footer-bw">
    <div class="container-fluid-custom">
        <div class="footer-bw__grid">
            <!-- Brand Column -->
            <div class="footer-bw__brand">
                <img src="{{ filled($siteSettings?->site_logo) ? asset('upload/' . $siteSettings->site_logo) : asset('assets/images/whevents and photography.png') }}" alt="{{ $siteSettings->site_name ?? 'WhiteHat' }}">
                <p>Capturing moments, creating memories. Professional events and photography services that bring your vision to life.</p>
                <div class="footer-bw__social">
                    <a href="https://instagram.com" target="_blank" rel="noopener" aria-label="Instagram">
                        <i class="fab fa-instagram"></i>
                    </a>
                    <a href="https://facebook.com" target="_blank" rel="noopener" aria-label="Facebook">
                        <i class="fab fa-facebook-f"></i>
                    </a>
                    <a href="https://twitter.com" target="_blank" rel="noopener" aria-label="Twitter">
                        <i class="fab fa-twitter"></i>
                    </a>
                    <a href="https://linkedin.com" target="_blank" rel="noopener" aria-label="LinkedIn">
                        <i class="fab fa-linkedin-in"></i>
                    </a>
                </div>
            </div>

            <!-- Quick Links -->
            <div>
                <h4 class="footer-bw__heading">Quick Links</h4>
                <ul class="footer-bw__links">
                    @foreach($menus as $menu)
                        <li>
                            <a href="{{ url($menu->url) }}">{{ $menu->title }}</a>
                        </li>
                    @endforeach
                </ul>
            </div>

            <!-- Contact Info -->
            <div>
                <h4 class="footer-bw__heading">Contact Us</h4>
                <div class="footer-bw__contact-item">
                    <i class="bi bi-geo-alt"></i>
                    <span>{{ $siteSettings->location ?? 'Jyoti Bhawan, Kanti Path, Kathmandu 44600' }}</span>
                </div>
                <div class="footer-bw__contact-item">
                    <i class="bi bi-envelope"></i>
                    <span>{{ $siteSettings->contact_email ?? 'whitehateventsandphotography@gmail.com' }}</span>
                </div>
                @if(filled($siteSettings?->contact_phone))
                    <div class="footer-bw__contact-item">
                        <i class="bi bi-telephone"></i>
                        <span>{{ $siteSettings->contact_phone }}</span>
                    </div>
                @endif
            </div>

            <!-- Contact Form -->
            <div>
                <h4 class="footer-bw__heading">Send a Message</h4>
                @if(session('success'))
                    <div class="alert-bw alert-bw--success">{{ session('success') }}</div>
                @endif
                <form name="contact_form_footer" method="post" action="{{ route('contact.submit') }}" class="footer-bw__form">
                    @csrf
                    <div class="form-group">
                        <input type="text" name="fullName" placeholder="Your Name" required>
                    </div>
                    <div class="form-group">
                        <input type="email" name="email" placeholder="Your Email" required>
                    </div>
                    <div class="form-group">
                        <textarea name="message" placeholder="Your Message" required></textarea>
                    </div>
                    <button type="submit" class="btn-bw btn-bw--primary btn-bw--sm">Send Message</button>
                </form>
            </div>
        </div>

        <!-- Copyright -->
        <div class="footer-bw__copyright">
            <p>&#169; {{ date('Y') }} {{ $siteSettings->site_name ?? 'WhiteHat Events and Photography' }}. All Rights Reserved.</p>
        </div>
    </div>
</footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

<script>
    if(document.querySelector('.myClient')) {
        var swiper = new Swiper(".myClient", {
            effect: "coverflow",
            grabCursor: true,
            centeredSlides: true,
            slidesPerView: "auto",
            coverflowEffect: {
                rotate: 0,
                stretch: -35,
                depth: 140,
                modifier: 1.2,
                scale: 0.9,
                slideShadows: false,
            },
            navigation: {
                nextEl: ".swiper-button-next",
                prevEl: ".swiper-button-prev",
            },
            autoplay: {
                delay: 6000,
                disableOnInteraction: false,
            },
            breakpoints: {
                0: { spaceBetween: 12 },
                768: { spaceBetween: 24 },
            },
            loop: true,
        });
    }

    if(document.querySelector('.mySponsor')) {
        var sponsor = new Swiper(".mySponsor", {
            slidesPerView: 4,
            spaceBetween: 20,
            freeMode: true,
            autoplay: {
                delay: 500,
                disableOnInteraction: false,
            },
            loop: true,
        });
    }
</script>
