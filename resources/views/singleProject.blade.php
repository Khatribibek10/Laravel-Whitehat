@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

<section class="single-project-bw section">
    <div class="container-fluid-custom">
        <a href="{{ route('projectDetail', $project->portfolio->slug) }}" class="single-project-bw__back reveal">
            <svg width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
            Back to {{ $project->portfolio->portfolio_name }}
        </a>

        <div class="single-project-bw__content">
            <!-- Media -->
            <div class="single-project-bw__media reveal">
                @if($project->project_category == 'image')
                    <img src="{{ asset('upload/' . (str_contains($project->img_name, '/') ? $project->img_name : 'project/' . $project->img_name)) }}" alt="{{ $project->project_title }}">
                @else
                    @php
                        $embedUrl = \App\Helpers\VideoEmbed::toEmbedUrl($project->video_link ?? $project->project_link);
                    @endphp
                    @if($embedUrl)
                        <div class="video-container">
                            <iframe src="{{ $embedUrl }}" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                        </div>
                    @endif
                @endif
            </div>

            <!-- Details -->
            <div class="single-project-bw__details reveal reveal-delay-2">
                <div class="single-project-bw__badges">
                    <span class="badge-bw badge-bw--dark">
                        @if($project->project_category === 'image')
                            <i class="fas fa-camera" style="margin-right: 4px;"></i> Photography
                        @else
                            <i class="fas fa-video" style="margin-right: 4px;"></i> Videography
                        @endif
                    </span>
                    <span class="badge-bw badge-bw--outline">{{ ucfirst($project->project_status) }}</span>
                </div>

                <h1 class="single-project-bw__title">{{ $project->project_title }}</h1>

                @if($project->project_category === 'image' && filled($project->project_link) && \App\Helpers\VideoEmbed::isDriveLink($project->project_link))
                    <a href="{{ $project->project_link }}" class="single-project-bw__link" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-google-drive" style="margin-right: 6px;"></i> View Full Album on Google Drive
                    </a>
                @elseif($project->project_category !== 'image' && filled($project->project_link) && \App\Helpers\VideoEmbed::isVideoUrl($project->project_link))
                    <a href="{{ $project->project_link }}" class="single-project-bw__link" target="_blank" rel="noopener noreferrer">
                        <i class="fab fa-youtube" style="margin-right: 6px;"></i> Watch on YouTube
                    </a>
                @elseif(filled($project->project_link))
                    <a href="{{ $project->project_link }}" class="single-project-bw__link" target="_blank" rel="noopener noreferrer">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><path d="M18 13v6a2 2 0 0 1-2 2H5a2 2 0 0 1-2-2V8a2 2 0 0 1 2-2h6"></path><polyline points="15 3 21 3 21 9"></polyline><line x1="10" y1="14" x2="21" y2="3"></line></svg>
                        Open Project Link
                    </a>
                @endif

                @if($project->project_details)
                    <div class="single-project-bw__description">
                        {!! $project->project_details !!}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@include('pages.workBanner')

@endsection
