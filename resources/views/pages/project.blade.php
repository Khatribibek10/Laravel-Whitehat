<!--Project-->
<!--image card layout start-->
<section id="project-section">
    <div class="project-container">
        <h2 class="text-center">Our Project</h2>
        <h1 class="line"></h1>
        <!--image row start-->
        <div class="project-row">
            @forelse($portfolios ?? [] as $portfolio)
                <div class="image">
                    <img src="{{ asset('upload/portfolio/' . $portfolio->portfolio_logo) }}" alt="">
                    <div class="details">
                        <h2>{{ $portfolio->portfolio_name }}</h2>
                        <div class="btn-live">
                            <a href="{{ route('google.login') }}" class="go-live">See <span>Projects</span></a>
                            <div class="icon-links">
                                <a href="{{ route('google.login') }}"><i class="fas fa-eye"></i></a>
                            </div>
                        </div>
                    </div>
                </div>
            @empty
                <div class="swiper-slide" style="color:crimson">No Projects Found</div>
            @endforelse
        </div>
        <!--View Button-->
        <div class="btn-container">
            <a href="{{ route('google.login') }}">  <button class="btn-see mb-4">View All</button></a>
        </div>
        <!--image row end-->
    </div>
</section>
<!--image card layout end-->
<!--Project End-->
