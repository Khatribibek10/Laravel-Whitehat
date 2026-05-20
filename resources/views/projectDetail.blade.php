@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

<section class="project-detail-bw section">
    <div class="container-fluid-custom">
        <!-- Portfolio Header -->
        <div class="project-detail-bw__header reveal">
            <div class="row">
                <div>
                    <span class="project-detail-bw__label">Portfolio</span>
                    <h1 class="project-detail-bw__title">{{ $portfolio->portfolio_name }}</h1>
                    @if($portfolio->portfolio_details)
                        <p class="project-detail-bw__description">{!! $portfolio->portfolio_details !!}</p>
                    @elseif($portfolio->portfolio_excerpt)
                        <p class="project-detail-bw__description">{{ $portfolio->portfolio_excerpt }}</p>
                    @endif
                </div>
                <div>
                    <div class="project-detail-bw__meta">
                        <div class="project-detail-bw__meta-value">{{ $projects->count() }}</div>
                        <div class="project-detail-bw__meta-label">Total Projects</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Projects Grid -->
        <div class="project-detail-bw__grid">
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

                <div class="project-detail-bw__item reveal">
                    <!-- Media -->
                    <div class="project-detail-bw__item-media">
                        @if($isImage)
                            <img src="{{ asset('upload/' . $imagePath) }}" alt="{{ $project->project_title }}" loading="lazy">
                        @elseif($embedUrl)
                            <div class="video-container">
                                <iframe src="{{ $embedUrl }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen loading="lazy"></iframe>
                            </div>
                        @endif

                        <!-- Hover overlay with expand button -->
                        <div class="project-detail-bw__item-overlay">
                            @if($isImage)
                                <a href="{{ route('singleProject', $project->slug) }}" class="project-detail-bw__item-expand" title="View full gallery">
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                                </a>
                            @else
                                <a href="{{ $project->project_link ?: route('singleProject', $project->slug) }}" class="project-detail-bw__item-expand" title="Watch video" @if($project->project_link) target="_blank" rel="noopener noreferrer" @endif>
                                    <svg width="22" height="22" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                                </a>
                            @endif
                        </div>
                    </div>

                    <!-- Info -->
                    <div class="project-detail-bw__item-info">
                        <h3 class="project-detail-bw__item-title">{{ $project->project_title }}</h3>
                        @if($project->project_details)
                            <p class="project-detail-bw__item-text">{{ Str::limit(strip_tags($project->project_details), 100) }}</p>
                        @endif

                        <!-- Footer with badges and action buttons -->
                        <div class="project-detail-bw__item-footer">
                            <span class="badge-bw badge-bw--light">
                                @if($isImage)
                                    <i class="fas fa-camera" style="margin-right: 3px;"></i> Photography
                                @else
                                    <i class="fas fa-video" style="margin-right: 3px;"></i> Videography
                                @endif
                            </span>

                            @if($isImage && $hasDriveLink)
                                <a href="{{ $project->project_link }}" class="btn-bw btn-bw--secondary btn-bw--sm" target="_blank" rel="noopener noreferrer">
                                    <i class="fab fa-google-drive" style="margin-right: 4px;"></i> View on Drive
                                </a>
                            @elseif($isImage)
                                <a href="{{ route('singleProject', $project->slug) }}" class="btn-bw btn-bw--ghost btn-bw--sm">
                                    View Gallery
                                    <svg class="btn-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                                </a>
                            @elseif($hasVideoLink)
                                <a href="{{ $project->project_link }}" class="btn-bw btn-bw--secondary btn-bw--sm" target="_blank" rel="noopener noreferrer">
                                    <i class="fab fa-youtube" style="margin-right: 4px;"></i> Watch on YouTube
                                </a>
                            @else
                                <a href="{{ route('singleProject', $project->slug) }}" class="btn-bw btn-bw--ghost btn-bw--sm">
                                    Watch Video
                                    <svg class="btn-arrow" width="12" height="12" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polygon points="5 3 19 12 5 21 5 3"></polygon></svg>
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12">
                    <div class="empty-state-bw reveal">
                        <svg class="empty-state-bw__icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"></path><line x1="3" y1="12" x2="21" y2="12"></line></svg>
                        <h3 class="empty-state-bw__title">No projects available</h3>
                        <p class="empty-state-bw__text">This portfolio is empty</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

@include('pages.workBanner')

@endsection
