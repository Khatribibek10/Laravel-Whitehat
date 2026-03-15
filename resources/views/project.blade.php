@extends('layouts.app')
@section('content')

@include('pages.pagesBanner')
@include('pages.sponsorSlide')

<h1 class="line"></h1>
<div class="project_container">
    @foreach($portfolios as $portfolio)
        <div class="card">
            <div class="imgBx">
                <img src="{{ asset('upload/portfolio/' . $portfolio->portfolio_logo) }}" alt="">
            </div>
            <div class="content">
                <div class="contentBx">
                    <h3>{{ $portfolio->portfolio_name }}</h3>
                </div>
                <a href="{{ route('projectDetail', $portfolio->id) }}">See Projects</a>
            </div>
        </div>
    @endforeach
</div>
<h1 class="line"></h1>

@include('pages.workBanner')

@endsection
