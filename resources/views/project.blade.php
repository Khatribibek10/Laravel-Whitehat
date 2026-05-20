@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

<section class="projects-page-bw section">
    <div class="container-fluid-custom">
        <div class="section-header reveal">
            <span class="section-eyebrow">Our Work</span>
            <h2 class="section-title">Project Collection</h2>
            <div class="section-divider"></div>
        </div>

        <div class="projects-page-bw__filters reveal reveal-delay-1" data-project-filters>
            <button type="button" class="projects-page-bw__filter projects-page-bw__filter--active" data-filter="all">All</button>
            <button type="button" class="projects-page-bw__filter" data-filter="image">Photography</button>
            <button type="button" class="projects-page-bw__filter" data-filter="video">Videography</button>
        </div>
        
        <div class="projects-page-bw__grid">
            @forelse($projects as $project)
                @php
                    $imagePath = str_contains($project->img_name, '/')
                        ? $project->img_name
                        : 'project/' . $project->img_name;
                    $isImage = $project->project_category === 'image';
                    $hasDriveLink = filled($project->project_link) && \App\Helpers\VideoEmbed::isDriveLink($project->project_link);
                    $hasVideoLink = filled($project->project_link) && \App\Helpers\VideoEmbed::isVideoUrl($project->project_link);
                    $embedUrl = $isImage ? null : \App\Helpers\VideoEmbed::toEmbedUrl($project->video_link ?? $project->project_link);
                @endphp

                <div class="project-bw-card reveal" data-category="{{ $project->project_category }}">
                    <!-- Media -->
                    <div class="project-bw-card__media">
                        @if($isImage)
                            <img src="{{ asset('upload/' . $imagePath) }}" alt="{{ $project->project_title }}" loading="lazy">
                        @elseif($embedUrl)
                            <div class="video-container">
                                <iframe src="{{ $embedUrl }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                            </div>
                        @endif
                        <div class="project-bw-card__badge">
                            <span class="badge-bw badge-bw--dark">
                                @if($isImage)
                                    <i class="fas fa-camera" style="margin-right: 4px;"></i> Photography
                                @else
                                    <i class="fas fa-video" style="margin-right: 4px;"></i> Videography
                                @endif
                            </span>
                        </div>
                    </div>

                    <!-- Content -->
                    <div class="project-bw-card__content">
                        @if($project->portfolio)
                            <div class="project-bw-card__category">{{ $project->portfolio->portfolio_name }}</div>
                        @endif
                        <h3 class="project-bw-card__title">{{ $project->project_title }}</h3>
                        @if($project->project_details)
                            <p class="project-bw-card__excerpt">{{ Str::limit(strip_tags($project->project_details), 120) }}</p>
                        @endif

                        <!-- Action Buttons -->
                        <div class="project-bw-card__footer">
                            @if($isImage && $hasDriveLink)
                                <a href="{{ $project->project_link }}" class="btn-bw btn-bw--secondary btn-bw--sm" target="_blank" rel="noopener noreferrer">
                                    <i class="fab fa-google-drive" style="margin-right: 4px;"></i> View on Drive
                                </a>
                            @elseif($isImage)
                                <a href="{{ route('singleProject', $project->slug) }}" class="btn-bw btn-bw--primary btn-bw--sm">
                                    View Photos
                                    <svg class="btn-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                </a>
                            @elseif($hasVideoLink)
                                <a href="{{ $project->project_link }}" class="btn-bw btn-bw--secondary btn-bw--sm" target="_blank" rel="noopener noreferrer">
                                    <i class="fab fa-youtube" style="margin-right: 4px;"></i> Watch on YouTube
                                </a>
                            @else
                                <a href="{{ route('singleProject', $project->slug) }}" class="btn-bw btn-bw--primary btn-bw--sm">
                                    Watch Video
                                    <svg class="btn-arrow" width="14" height="14" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state-bw reveal">
                        <svg class="empty-state-bw__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                        <h3 class="empty-state-bw__title">No Projects Found</h3>
                        <p class="empty-state-bw__text">Check back soon for new projects</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', function() {
        var filterWrap = document.querySelector('[data-project-filters]');
        if (!filterWrap) return;

        var cards = Array.from(document.querySelectorAll('.project-bw-card[data-category]'));
        var filters = Array.from(filterWrap.querySelectorAll('.projects-page-bw__filter'));

        filters.forEach(function(button) {
            button.addEventListener('click', function() {
                var filter = button.dataset.filter;
                filters.forEach(function(item) {
                    item.classList.toggle('projects-page-bw__filter--active', item === button);
                });
                cards.forEach(function(card) {
                    var matches = filter === 'all' || card.dataset.category === filter;
                    card.style.display = matches ? '' : 'none';
                });
            });
        });
    });
</script>

@include('pages.workBanner')

@endsection
