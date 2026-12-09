@extends('appSection@authentication::portfolio-layout')

@section('title', $project->title . ' — Selected work')

@section('content')
    <article class="article project-detail">
        <a class="read-link" href="{{ route('portfolio.projects') }}">← Selected work</a>
        <span class="eyebrow">SELECTED PROJECT</span>
        <h1>{{ $project->title }}</h1>
        @if($project->category || $project->role)
            <p class="project-detail-classification">@if($project->category)<span>{{ $project->category }}</span>@endif @if($project->role)<span>{{ $project->role }}</span>@endif</p>
        @endif
        @if($project->summary)<p class="lead">{{ $project->summary }}</p>@endif
        @if($project->image_url)<img class="article-cover" src="{{ $project->image_url }}" alt="{{ $project->title }}">@else<div class="article-image-placeholder" role="img" aria-label="No project image"><span>✳</span>Project image</div>@endif
        @if($project->description)<div class="article-body">{!! nl2br(e($project->description)) !!}</div>@endif
        @if($project->tech_stack)
            <div class="project-detail-tech"><span class="eyebrow">TOOLS &amp; TECHNOLOGIES</span><div class="skill-pills">@foreach(explode(',', $project->tech_stack) as $technology)<span>{{ trim($technology) }}</span>@endforeach</div></div>
        @endif
        @if($project->project_url)<a class="button button-light project-detail-link" href="{{ $project->project_url }}" target="_blank" rel="noopener noreferrer">Visit project <span aria-hidden="true">↗</span></a>@endif
    </article>
@endsection
