@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

<section class="single-project-section">
    <div class="container">
        <div class="single-project-header">
            <a href="{{ route('projectDetail', $project->portfolio->slug) }}" class="back-link">
                <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="19" y1="12" x2="5" y2="12"></line><polyline points="12 19 5 12 12 5"></polyline></svg>
                Back to Portfolio
            </a>
        </div>

        <div class="single-project-content">
            <div class="single-project-media">
                @if($project->project_category == 'image')
                    <img src="{{ asset('upload/' . (str_contains($project->img_name, '/') ? $project->img_name : 'project/' . $project->img_name)) }}" alt="{{ $project->project_title }}">
                @else
                    <div class="video-container">
                        <iframe width="100%" height="100%" src="{{ $project->video_link }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    </div>
                @endif
            </div>

            <div class="single-project-details">
                <div class="project-meta">
                    <span class="meta-tag">{{ $project->project_category === 'image' ? 'Photography' : 'Videography' }}</span>
                    <span class="meta-status status-{{ $project->project_status }}">{{ ucfirst($project->project_status) }}</span>
                </div>
                <h1>{{ $project->project_title }}</h1>
                @if($project->project_link)
                    <a href="{{ $project->project_link }}" class="project-external-link" target="_blank" rel="noopener noreferrer">
                        Open Project Link
                    </a>
                @endif
                @if($project->project_details)
                    <div class="project-description">
                        {!! $project->project_details !!}
                    </div>
                @endif
            </div>
        </div>
    </div>
</section>

@include('pages.workBanner')

@endsection
