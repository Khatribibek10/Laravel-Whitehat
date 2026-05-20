<!--Project-->
<!--image card layout start-->
<section id="project-section" class="project-home-polish">
    <div class="project-container">
        <h2 class="text-center">Our Project</h2>
        <h1 class="line"></h1>
        <!--image row start-->
        <div class="project-row">
            @forelse($portfolios ?? [] as $portfolio)
                <div class="image">
                    <img src="{{ asset('upload/' . (str_contains($portfolio->portfolio_logo, '/') ? $portfolio->portfolio_logo : 'portfolio/' . $portfolio->portfolio_logo)) }}" alt="{{ $portfolio->portfolio_name }}">
                    <div class="details">
                        <h2>{{ $portfolio->portfolio_name }}</h2>
                        <div class="btn-live">
                            <a href="{{ route('projectDetail', $portfolio->slug) }}" class="go-live">See <span>Projet</span></a>
                            <div class="icon-links">
                                <a href="{{ route('projectDetail', $portfolio->slug) }}"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="swiper-slide" style="color:crimson">No Project Found</div>
            @endforelse
        </div>
        <div class="btn-container">
            <a href="{{ route('project') }}">  <button class="btn-see mb-4">View All</button></a>
        </div>
    </div>
</section>
<!--image card layout end-->
<!--Project End-->
