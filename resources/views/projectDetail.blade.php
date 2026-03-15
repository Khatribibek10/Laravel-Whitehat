@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')

<section id="projectDetail-section">
    <div class="row">
        @forelse($projects as $project)
            <div class="col-md-3 mt-3 col-6 img_box">
                <div class="img-zoom">
                    @if($project->project_category == 'image')
                        <img class="img-fluid" src="{{ asset('upload/project/' . $project->img_name) }}" alt="{{ $project->project_title }}">
                    @else
                        <iframe width="100%" height="200px" src="{{ $project->video_link }}" frameborder="0" allow="accelerometer; autoplay; clipboard-write; encrypted-media; gyroscope; picture-in-picture" allowfullscreen></iframe>
                    @endif
                </div>
            </div>
        @empty
            <div class="col-12"><p class="text-center text-danger">No projects available for this portfolio.</p></div>
        @endforelse
    </div>
</section>

@include('pages.workBanner')

@endsection
