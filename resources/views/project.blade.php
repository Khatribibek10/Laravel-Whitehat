@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

<section class="project-page-section">
    <div class="container">
        <div class="section-header text-center">
            <span class="section-subtitle">Our Work</span>
            <h2 class="section-title">Project Collection</h2>
            <div class="section-divider"></div>
        </div>

        <div class="project-filters" data-project-filters>
            <button type="button" class="project-filter is-active" data-filter="all">All</button>
            <button type="button" class="project-filter" data-filter="image">Image</button>
            <button type="button" class="project-filter" data-filter="video">Video</button>
        </div>
        
        <div class="project-grid">
            @forelse($projects as $project)
                <div class="project-card" data-category="{{ $project->project_category }}">
                    <div class="project-card__media">
                        @if($project->project_category === 'image')
                            <img src="{{ asset('upload/' . (str_contains($project->img_name, '/') ? $project->img_name : 'project/' . $project->img_name)) }}" alt="{{ $project->project_title }}">
                        @else
                            <div class="video-container">
                                <iframe width="100%" height="100%" src="{{ $project->video_link }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                            </div>
                        @endif
                    </div>
                    <div class="project-card__info">
                        <div class="project-card__meta">
                            <span class="project-count">{{ $project->project_category === 'image' ? 'Image' : 'Video' }}</span>
                            @if($project->portfolio)
                                <span class="project-card__portfolio">{{ $project->portfolio->portfolio_name }}</span>
                            @endif
                        </div>
                        <h3 title="{{ $project->project_title }}">{{ $project->project_title }}</h3>
                        <p title="{{ strip_tags($project->project_details ?: 'Protected project collection available after Google authentication.') }}">
                            {{ strip_tags($project->project_details ?: 'Protected project collection available after Google authentication.') }}
                        </p>
                        <a
                            href="{{ $project->project_link ?: route('singleProject', $project->slug) }}"
                            class="btn-view-project"
                            @if($project->project_link)
                                target="_blank"
                                rel="noopener noreferrer"
                            @endif
                        >
                            View Project
                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"></line><polyline points="12 5 19 12 12 19"></polyline></svg>
                        </a>
                    </div>
                </div>
            @empty
                <div class="col-12 text-center">
                    <div class="empty-state">
                        <svg xmlns="http://www.w3.org/2000/svg" width="64" height="64" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1" stroke-linecap="round" stroke-linejoin="round"><rect x="3" y="3" width="18" height="18" rx="2" ry="2"></rect><circle cx="8.5" cy="8.5" r="1.5"></circle><polyline points="21 15 16 10 5 21"></polyline></svg>
                        <h3>No Project Found</h3>
                        <p>Check back soon for new projects</p>
                    </div>
                </div>
            @endforelse
        </div>
    </div>
</section>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const filterWrap = document.querySelector('[data-project-filters]');

        if (! filterWrap) {
            return;
        }

        const cards = Array.from(document.querySelectorAll('.project-card[data-category]'));
        const filters = Array.from(filterWrap.querySelectorAll('.project-filter'));

        filters.forEach((button) => {
            button.addEventListener('click', () => {
                const filter = button.dataset.filter;

                filters.forEach((item) => item.classList.toggle('is-active', item === button));

                cards.forEach((card) => {
                    const matches = filter === 'all' || card.dataset.category === filter;
                    card.hidden = ! matches;
                });
            });
        });
    });
</script>

@include('pages.workBanner')

@endsection
