@php
    $marqueePortfolios = collect($portfolios ?? [])
        ->filter(fn ($portfolio) => filled($portfolio->portfolio_logo) && ($portfolio->projects_count ?? 0) > 0)
        ->values();
@endphp

<section class="sponsors-bw">
    <div class="container-fluid-custom">
        @if($marqueePortfolios->isNotEmpty())
            <div class="sponsors-bw__marquee reveal">
                <div class="sponsors-bw__track">
                    @foreach(range(1, 2) as $duplicate)
                        @foreach($marqueePortfolios as $portfolio)
                            @php
                                $logoPath = str_contains($portfolio->portfolio_logo, '/')
                                    ? $portfolio->portfolio_logo
                                    : 'portfolio/' . $portfolio->portfolio_logo;
                            @endphp
                            <div class="sponsors-bw__logo">
                                <img src="{{ asset('upload/' . $logoPath) }}" alt="{{ $portfolio->portfolio_name }}">
                            </div>
                        @endforeach
                    @endforeach
                </div>
            </div>
        @else
            <div class="text-center reveal">
                <p style="color: var(--gray-400);">No portfolio logos available.</p>
            </div>
        @endif
    </div>
</section>
