<!-- Client Testimonials -->
<section class="testimonials-bw">
    <div class="container-fluid-custom">
        <div class="testimonials-bw__header reveal">
            <h2>Our Client Testimonials</h2>
            <div class="divider"></div>
        </div>
        <div class="swiper myClient reveal reveal-delay-2">
            <div class="swiper-wrapper">
                @forelse($client_testinomials ?? [] as $client)
                    @php
                        $clientImagePath = str_contains($client->client_image ?? '', '/')
                            ? $client->client_image
                            : 'client/' . $client->client_image;
                    @endphp
                    <div class="swiper-slide">
                        <article class="testimonial-bw-card">
                            <div class="testimonial-bw-card__quote" aria-hidden="true">"</div>
                            <p class="testimonial-bw-card__text">{{ $client->client_say }}</p>
                            <div class="testimonial-bw-card__author">
                                <div class="testimonial-bw-card__avatar">
                                    <img src="{{ asset('upload/' . $clientImagePath) }}" alt="{{ $client->client_name }}">
                                </div>
                                <div>
                                    <div class="testimonial-bw-card__name">{{ $client->client_name }}</div>
                                    <div class="testimonial-bw-card__role">{{ $client->client_degisnation }}</div>
                                </div>
                            </div>
                        </article>
                    </div>
                @empty
                    <div class="swiper-slide" style="display: flex; align-items: center; justify-content: center;">
                        <p style="color: var(--gray-400);">No Client Testimonials Found</p>
                    </div>
                @endforelse
            </div>
            <div class="swiper-button-next"></div>
            <div class="swiper-button-prev"></div>
        </div>
    </div>
</section>
