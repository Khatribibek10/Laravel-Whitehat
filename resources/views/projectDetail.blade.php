@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

<section class="project-detail-section">
    <div class="container">
        <div class="project-detail-header">
            <div class="row">
                <div class="col-lg-8">
                    <span class="portfolio-label">Portfolio</span>
                    <h1 class="portfolio-title">{{ $portfolio->portfolio_name }}</h1>
                    @if($portfolio->portfolio_details)
                        <p class="portfolio-description">{!! strip_tags($portfolio->portfolio_details) !!}</p>
                    @elseif($portfolio->portfolio_excerpt)
                        <p class="portfolio-description">{{ $portfolio->portfolio_excerpt }}</p>
                    @endif
                </div>
                <div class="col-lg-4">
                    <div class="portfolio-meta">
                        <div class="meta-item">
                            <span class="meta-label">Total Projects</span>
                            <span class="meta-value">{{ $projects->count() }}</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <div class="projects-grid">
            @forelse($projects as $project)
                <div class="project-item">
                    <div class="project-item__media">
                        @if($project->project_category == 'image')
                            <img src="{{ asset('upload/' . (str_contains($project->img_name, '/') ? $project->img_name : 'project/' . $project->img_name)) }}" alt="{{ $project->project_title }}">
                        @else
                            <div class="video-container">
                                <iframe width="100%" height="100%" src="{{ $project->video_link }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                        @endif
                        <div class="project-item__overlay">
                            <a
                                href="{{ $project->project_link ?: route('singleProject', $project->slug) }}"
                                class="btn-expand"
                                @if($project->project_link)
                                    target="_blank"
                                    rel="noopener noreferrer"
                                @endif
                            >
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="15 3 21 3 21 9"></polyline><polyline points="9 21 3 21 3 15"></polyline><line x1="21" y1="3" x2="14" y2="10"></line><line x1="3" y1="21" x2="10" y2="14"></line></svg>
                            </a>
                        </div>
                    </div>
                    <div class="project-item__info">
                        <h3>{{ $project->project_title }}</h3>
                        @if($project->project_details)
                            <p>{{ Str::limit($project->project_details, 100) }}</p>
                        @endif
                        <div class="project-item__footer">
                            <span class="project-category">{{ $project->project_category === 'image' ? 'Photography' : 'Videography' }}</span>
                            @if($project->project_link)
                                <a href="{{ $project->project_link }}" class="project-link-button" target="_blank" rel="noopener noreferrer">
                                    Visit Project
                                </a>
                            @endif
                        </div>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="empty-state">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><path d="M14.5 4h-5L7 7H4a2 2 0 0 0-2 2v9a2 2 0 0 0 2 2h16a2 2 0 0 0 2-2V9a2 2 0 0 0-2-2h-3l-2.5-3z"></path><line x1="3" y1="12" x2="21" y2="12"></line></svg>
                        <h3>No projects available</h3>
                        <p>This portfolio is empty</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

@include('pages.workBanner')

@endsection
