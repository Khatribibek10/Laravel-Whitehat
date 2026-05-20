@extends('layouts.app')

@section('content')
    @include('pages.pagesBanner')
    
    <div class="team-page-section">
        <div class="container-custom">
            <div class="section-header">
                <h2>Our Team</h2>
                <div class="header-line"></div>
            </div>
            
            <div class="team-grid">
                @forelse($team_members as $member)
                    <div class="team-card">
                        <div class="team-image">
                            <img src="{{ str_contains($member->image, '/') ? asset('upload/' . $member->image) : asset('upload/team/' . $member->image) }}" alt="{{ $member->name }}">
                        </div>
                        <div class="team-info">
                            <h3>{{ $member->name }}</h3>
                            <p>{{ $member->degisnation }}</p>
                            <div class="team-social">
                                @if($member->linkdin_link || $member->facebook_link || $member->twitter_link || $member->instagram_link)
                                    @if($member->facebook_link)
                                        <a href="{{ $member->facebook_link }}" target="_blank"><i class="fab fa-facebook-f"></i></a>
                                    @endif
                                    @if($member->twitter_link)
                                        <a href="{{ $member->twitter_link }}" target="_blank"><i class="fab fa-twitter"></i></a>
                                    @endif
                                    @if($member->instagram_link)
                                        <a href="{{ $member->instagram_link }}" target="_blank"><i class="fab fa-instagram"></i></a>
                                    @endif
                                    @if($member->linkdin_link)
                                        <a href="{{ $member->linkdin_link }}" target="_blank"><i class="fab fa-linkedin-in"></i></a>
                                    @endif
                                @endif
                            </div>
                        </div>
                    </div>
                @empty
                    <div class="empty-state">
                        <p>No Team Members Found</p>
                    </div>
                @endforelse
            </div>
            
            <div class="pagination-wrapper">
                {{ $team_members->links('pagination::bootstrap-5') }}
            </div>
        </div>
    </div>

    @include('pages.workBanner')
@endsection
