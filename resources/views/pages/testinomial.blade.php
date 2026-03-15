<!--Client Testinomial-->
<section id="clientSwiper">
    <!-- Swiper -->
    <div class="swiper myClient">
        <h2 class="text-center">Our Client Testinomials</h2>
        <h1 class="line"></h1>
        <div class="swiper-wrapper">
            @forelse($client_testinomials ?? [] as $client)
                <div class="swiper-slide">
                    <div class="testinomialBox">
                        <img src="{{ asset('assets/images/quote.png') }}" class="quote" alt="quote" style="width: 100px;">
                        <div class="content d-flex justify-content-between flex-column">
                            <p class="mt-2">{{ $client->client_say }}</p>
                            <div class="details">
                                <div class="imgBx">
                                    <img src="{{ asset('upload/client/' . $client->client_image) }}" alt="{{ $client->client_name }}" width="100%" height="100%">
                                </div>
                                <h3 style="font-size: 0.9em;">
                                    {{ $client->client_name }}<br><span style="font-size: 0.8em;">
                                        {{ $client->client_degisnation }}
                                    </span>
                                </h3>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="swiper-slide" style="color:crimson">No Client Testinomial Found</div>
            @endforelse
        </div>
        <div class="swiper-button-next"></div>
        <div class="swiper-button-prev"></div>
    </div>
</section>
<!--End of Client Testinomial-->
