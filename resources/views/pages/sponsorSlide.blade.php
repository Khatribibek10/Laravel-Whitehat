@php
    $marqueePortfolios = collect($portfolios ?? [])->filter(fn ($portfolio) => filled($portfolio->portfolio_logo))->values();
@endphp

<section id="sponsor-section" class="home-project-marquee">
    @if($marqueePortfolios->isNotEmpty())
        <div class="marquee-shell">
            <div class="marquee-track">
                @foreach(range(1, 2) as $duplicate)
                    @foreach($marqueePortfolios as $portfolio)
                        @php
                            $logoPath = str_contains($portfolio->portfolio_logo, '/')
                                ? $portfolio->portfolio_logo
                                : 'portfolio/' . $portfolio->portfolio_logo;
                        @endphp
                        <article class="marquee-logo" aria-label="{{ $portfolio->portfolio_name }}">
                            <div class="marquee-logo__image">
                                <img src="{{ asset('upload/' . $logoPath) }}" alt="{{ $portfolio->portfolio_name }}">
                            </div>
                        </article>
                    @endforeach
                @endforeach
            </div>
        </div>
    @else
        <div class="marquee-empty">No portfolio found.</div>
    @endif
</section>
