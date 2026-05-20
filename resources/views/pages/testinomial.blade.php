<!--Client Testinomial-->
<section id="clientSwiper" class="testimonial-polish">
    <div class="swiper myClient">
        <div class="testimonial-heading">
            <h2>Our Client Testimonials</h2>
            <span class="testimonial-heading__line"></span>
        </div>
        <div class="swiper-wrapper">
            @forelse($client_testinomials ?? [] as $client)
                @php
                    $clientImagePath = str_contains($client->client_image ?? '', '/')
                        ? $client->client_image
                        : 'client/' . $client->client_image;
                @endphp
                <div class="swiper-slide">
                    <article class="testimonial-card">
                        <div class="testimonial-card__quote" aria-hidden="true">“</div>
                        <div class="testimonial-card__content">
                            <p>{{ $client->client_say }}</p>
                            <div class="testimonial-card__profile">
                                <div class="testimonial-card__avatar">
                                    <img src="{{ asset('upload/' . $clientImagePath) }}" alt="{{ $client->client_name }}">
                                </div>
                                <div class="testimonial-card__meta">
                                    <h3>{{ $client->client_name }}</h3>
                                    <span>{{ $client->client_degisnation }}</span>
                                </div>
                            </div>
                        </div>
                    </article>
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
