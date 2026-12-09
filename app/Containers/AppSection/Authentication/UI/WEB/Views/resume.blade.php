@extends('appSection@authentication::portfolio-layout')

@section('title', ($profile?->name ? $profile->name . ' — ' : '') . 'Resume')
@section('meta_description', 'Education, technical skills, and selected projects for ' . ($profile?->name ?? 'the portfolio owner') . '.')

@section('content')
<section class="section resume-page" aria-labelledby="resume-title">
    <div class="section-heading">
        <div><span class="eyebrow">BACKGROUND &amp; SELECTED WORK</span><h1 id="resume-title">{{ $profile?->name ?? 'Resume' }}</h1>
        @if($profile?->headline)<p class="section-intro">{{ $profile->headline }}</p>@endif</div>
        <a class="button button-light" href="{{ route('portfolio.resume.pdf') }}">Download CV <span aria-hidden="true">↓</span></a>
    </div>
    @include('appSection@authentication::resume-document', ['format' => 'web'])
    @if(!$profile && $items->isEmpty() && $projects->isEmpty())
        <div class="empty-state"><span class="eyebrow">RESUME IN PROGRESS</span><h2>Details coming soon.</h2><p>Resume information will appear here when it has been added to the portfolio.</p><a class="text-link" href="/#contact">Get in touch <span aria-hidden="true">↗</span></a></div>
    @endif
</section>
@endsection
