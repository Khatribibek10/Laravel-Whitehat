@extends('layouts.app')

@section('content')
    @include('pages.pagesBanner')
    
    <div class="team-section-div">
        <!--Team-->
        <section class="team-section" id="team-member">
            <div class="team-container">
                <p class="text-center" style="font-size: 2rem;">Members</p>
                <h1 class="line"></h1>
                <div class="team-row">
                    @forelse($team_members as $member)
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
            </div>

            <h3 class="line2"></h3>
            
            <div aria-label="Page navigation example" class="d-flex justify-content-center">
                {{ $team_members->links('pagination::bootstrap-5') }}
            </div>
        </section>
    </div>

    @include('pages.workBanner')
@endsection
