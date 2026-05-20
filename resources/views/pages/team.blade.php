<!-- Team Section -->
<section class="section" style="background: var(--gray-50);">
    <div class="container-fluid-custom">
        <div class="section-header reveal">
            <span class="section-eyebrow">Our Team</span>
            <h2 class="section-title">Meet The Team</h2>
            <div class="section-divider"></div>
        </div>
        <div class="team-page-bw__grid">
            @forelse($team_members ?? [] as $member)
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
                <div class="col-12 text-center reveal">
                    <p style="color: var(--gray-400);">No Team Members Found</p>
                </div>
            @endforelse
        </div>
        @if(count($team_members ?? []) > 0)
            <div class="text-center mt-5 reveal">
                <a href="{{ route('team') }}" class="btn-bw btn-bw--primary">
                    View All Team
                    <svg class="btn-arrow" width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                </a>
            </div>
        @endif
    </div>
</section>
