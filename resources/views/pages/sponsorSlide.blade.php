<!-- Sponsor Slider-->
<section id="sponsor-section">
    <div class="swiper mySponsor">
        <div class="swiper-wrapper">
            @forelse($portfolios ?? [] as $portfolio)
                <div class="swiper-slide">
                    <img src="{{ asset('upload/portfolio/' . $portfolio->portfolio_logo) }}" alt="{{ $portfolio->portfolio_name }}" width="100px">
                </div>
            @empty
                <div class="swiper-slide" style="color:crimson">No Portfolio Found</div>
            @endforelse
        </div>
    </div>
</section>
<!--End of Sponsor SLide -->
