<!--Team Section -->
<section class="team-section">
    <div class="container-custom">
        <div class="section-header">
            <span class="section-label">Our Team</span>
            <h2>Meet The Team</h2>
        </div>
        <div class="team-grid">
            @forelse($team_members ?? [] as $member)
                <div class="team-card">
                    <div class="team-image">
                        <img src="{{ str_contains($member->image, '/') ? asset('upload/' . $member->image) : asset('upload/team/' . $member->image) }}" alt="{{ $member->name }}">
                    </div>
                    <div class="team-info">
                        <h3>{{ $member->name }}</h3>
                        <p>{{ $member->degisnation }}</p>
                        <div class="team-social">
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
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <p>No Team Members Found</p>
                </div>
            @endforelse
        </div>
        <div class="text-center mt-4">
            <a href="{{ route('team') }}" class="btn-link">View All Team</a>
        </div>
    </div>
</section>
<!--Team Section End-->
