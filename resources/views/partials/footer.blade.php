<!-- Footer -->
<div class="row justify-content-evenly bg-black pt-4 m-0 footer-polish">
    <div class="col-md-2 col-10">
        <img class="img-fluid footer-logo" src="{{ filled($siteSettings?->site_logo) ? asset('upload/' . $siteSettings->site_logo) : asset('assets/images/whevents and photography.png') }}" alt="{{ $siteSettings->site_name ?? 'logo' }}">
    </div>

    <div class="col-md-1 d-none d-lg-block">
        <h2 class="text-white" style="font-size: 1.5em;"> Links</h2>
        @foreach($menus as $menu)
            <a class="text-decoration-none text-white pb-2" href="{{ url($menu->url) }}">
                {{ $menu->title }}
            </a><br>
        @endforeach
    </div>

    <div class="visit-us col-md-3 col-10">
        <h2 class="text-white" style="font-size: 1.5em;"> Visit us</h2>
        <i class="bi bi-geo-alt text-white"></i>
        <span class="text-white" style="font-size: 0.9em;">{{ $siteSettings->location ?? 'Jyoti Bhawan, Kanti Path, Kathmandu 44600' }}</span><br>

        <i class="bi bi-envelope text-white"></i>
        <span class="text-white" style="font-size: 0.9em;">{{ $siteSettings->contact_email ?? 'whitehateventsandphotography@gmail.com' }}</span>
        @if(filled($siteSettings?->contact_phone))
            <br>
            <i class="bi bi-telephone text-white"></i>
            <span class="text-white" style="font-size: 0.9em;">{{ $siteSettings->contact_phone }}</span>
        @endif
    </div>

    <div class="col-md-3 d-none d-md-block">
        <div>
            <div class="float-start">
                <h2 class="text-white" style="font-size: 1.5em;"> Contact Us</h2>
            </div>
            <div class="social-icons float-end">
                <a class="text-decoration-none ms-3" href="#">
                    <i class="bi bi-instagram text-danger"></i>
                </a>
                <a class="text-decoration-none ms-3" href="#">
                    <i class="bi bi-facebook text-light"></i>
                </a>
                <a class="text-decoration-none ms-3" href="#">
                    <i class="bi bi-twitter text-primary"></i>
                </a>
            </div>
        </div>
        <div>
            @if(session('success'))
                <div class="alert alert-success">{{ session('success') }}</div>
            @endif
            <form name="contact_form_footer" method="post" action="{{ route('contact.submit') }}">
                @csrf
                <div class="form-group">
                    <input type="text" class="form-control mb-2" name="fullName" id="inputName" placeholder="Enter your name" required>
                </div>
                <div class="form-group">
                    <input type="email" class="form-control mb-2" name="email" id="inputEmail" placeholder="Email" required>
                </div>
                <div class="form-group">
                    <textarea class="form-control mb-2" name="message" placeholder="Enter Your Message Here" id="messageArea" required></textarea>
                </div>
                <button type="submit" class="btn btn-light float-end mb-3">Submit</button>
            </form>
        </div>
    </div>

    <div class="copyright-footer col-12">
        <p class="reserved-tag text-white text-center mt-2">&#169; {{ date('Y') }} | All Right Reserved</p>
    </div>
</div>
<!-- Footer End -->

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.2/dist/js/bootstrap.bundle.min.js" crossorigin="anonymous"></script>
<!-- Swiper JS -->
<script src="https://cdn.jsdelivr.net/npm/swiper/swiper-bundle.min.js"></script>

<script src="{{ asset('js/video.js') }}"></script>
<!-- Client Testinomial Slider Script -->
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
                0: {
                    spaceBetween: 12,
                },
                768: {
                    spaceBetween: 24,
                },
            },
            loop: true,
        });
    }
</script>
<!-- End of Client Testinomial Slider Script -->

<!--Sponsor Slider Script -->
<script>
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
<!-- End of Sponsor Slider Script -->
