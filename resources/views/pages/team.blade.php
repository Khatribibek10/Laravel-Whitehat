<!--Team-->
<section class="team-section">
    <div class="team-container">
        <h2 class="text-center">Our Team</h2>
        <h1 class="line"></h1>
        <div class="team-row">
            @forelse($team_members ?? [] as $member)
                <div class="team-card">
                    <div class="card-img">
                        <img src="{{ asset('upload/team/' . $member->image) }}" width="100%" height="100%" alt="{{ $member->name }}">
                    </div>
                    <div class="card-info">
                        <h3>{{ $member->name }}</h3>
                        <p>{{ $member->degisnation }}</p>
                        <div class="social-icons">
                            @if($member->linkdin_link)
                                <a href="{{ $member->facebook_link }}"><img src="{{ asset('assets/icons/facebook.svg') }}" alt="facebook"></a>
                                <a href="{{ $member->twitter_link }}"><img src="{{ asset('assets/icons/twitter.svg') }}" alt="twitter"></a>
                                <a href="{{ $member->instagram_link }}"><img src="{{ asset('assets/icons/instagram.svg') }}" alt="instagram"></a>
                                <a href="{{ $member->linkdin_link }}"><img src="{{ asset('assets/icons/linkedin.svg') }}" alt="linkedin"></a>
                            @else
                                <div class="swiper-slide" style="color:crimson">No Social icons Found</div>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="swiper-slide" style="color:crimson">No Team Members Found</div>
            @endforelse
        </div>
        <div class="btn-container">
            <a href="{{ route('team') }}" class="text-decoration-none" style="margin-right: 65px;"><button class="btn-see mb-4">View All</button></a>
        </div>
    </div>
</section>
<!--Team Section End-->
