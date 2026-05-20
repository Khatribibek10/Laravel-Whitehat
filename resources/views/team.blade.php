@extends('layouts.app')

@section('content')
    @include('pages.pagesBanner')
    
    <section class="team-page-bw section">
        <div class="container-fluid-custom">
            <div class="section-header reveal">
                <span class="section-eyebrow">Our People</span>
                <h2 class="section-title">Meet The Team</h2>
                <div class="section-divider"></div>
            </div>
            
            <div class="team-page-bw__grid">
                @forelse($team_members as $member)
                    <div class="team-bw-card reveal">
                        <div class="team-bw-card__image">
                            <img src="{{ str_contains($member->image, '/') ? asset('upload/' . $member->image) : asset('upload/team/' . $member->image) }}" alt="{{ $member->name }}">
                        </div>
                        <div class="team-bw-card__info">
                            <h3 class="team-bw-card__name">{{ $member->name }}</h3>
                            <p class="team-bw-card__role">{{ $member->degisnation }}</p>
                            <div class="team-bw-card__social">
                                @if($member->facebook_link)
                                    <a href="{{ $member->facebook_link }}" target="_blank" rel="noopener"><i class="fab fa-facebook-f"></i></a>
                                @endif
                                @if($member->twitter_link)
                                    <a href="{{ $member->twitter_link }}" target="_blank" rel="noopener"><i class="fab fa-twitter"></i></a>
                                @endif
                                @if($member->instagram_link)
                                    <a href="{{ $member->instagram_link }}" target="_blank" rel="noopener"><i class="fab fa-instagram"></i></a>
                                @endif
                                @if($member->linkdin_link)
                                    <a href="{{ $member->linkdin_link }}" target="_blank" rel="noopener"><i class="fab fa-linkedin-in"></i></a>
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="col-12">
                        <div class="empty-state-bw reveal">
                            <svg class="empty-state-bw__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M17 21v-2a4 4 0 0 0-4-4H5a4 4 0 0 0-4 4v2"></path><circle cx="9" cy="7" r="4"></circle><path d="M23 21v-2a4 4 0 0 0-3-3.87"></path><path d="M16 3.13a4 4 0 0 1 0 7.75"></path></svg>
                            <h3 class="empty-state-bw__title">No Team Members Found</h3>
                            <p class="empty-state-bw__text">Check back soon for team updates</p>
                        </div>
                    </div>
                @endforelse
            </div>
            
            <div class="pagination-bw">
                {{ $team_members->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </section>

    @include('pages.workBanner')
@endsection
