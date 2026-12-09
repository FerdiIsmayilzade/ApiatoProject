@php
    $education = $items->whereIn('type', ['education', 'certification']);
    $skills = $items->where('type', 'skill');
    $experience = $items->where('type', 'experience');
@endphp
<div class="resume-document {{ ($format ?? 'web') === 'pdf' ? 'resume-document-pdf' : '' }}">
    <section class="resume-section resume-contact" aria-label="Contact information">
        <div><span class="eyebrow">{{ $profile?->headline ?? 'Developer' }}</span><h2>{{ $profile?->name ?? 'Portfolio' }}</h2></div>
        <div class="resume-personal-facts">
            @if($profile?->location)<span>{{ $profile->location }}</span>@endif
            @if($profile?->email)<a href="mailto:{{ $profile->email }}">{{ $profile->email }}</a>@endif
        </div>
    </section>

    @if($profile?->bio)
        <section class="resume-section"><span class="eyebrow">PROFILE</span><div class="resume-section-content"><p class="resume-summary">{{ $profile->bio }}</p></div></section>
    @endif

    @if($experience->isNotEmpty())
        <section class="resume-section"><span class="eyebrow">EXPERIENCE</span><div class="resume-section-content resume-list">
            @foreach($experience as $item)
                <article class="resume-entry"><div class="resume-entry-heading"><h3>{{ $item->title }}</h3><span>{{ $item->organization }}</span></div><p class="resume-dates">{{ $item->start_date?->format('M Y') ?? '—' }} — {{ $item->is_current ? 'Present' : ($item->end_date?->format('M Y') ?? '—') }}</p>@if($item->description)<p>{{ $item->description }}</p>@endif</article>
            @endforeach
        </div></section>
    @endif

    @if($education->isNotEmpty())
        <section class="resume-section"><span class="eyebrow">EDUCATION &amp; CERTIFICATES</span><div class="resume-section-content resume-list">
            @foreach($education as $item)
                <article class="resume-entry"><div class="resume-entry-heading"><h3>{{ $item->title }}</h3>@if($item->organization)<span>{{ $item->organization }}</span>@endif</div>@if($item->start_date || $item->end_date || $item->is_current)<p class="resume-dates">{{ $item->start_date?->format('M Y') ?? '—' }} — {{ $item->is_current ? 'Present' : ($item->end_date?->format('M Y') ?? '—') }}</p>@endif @if($item->description)<p>{{ $item->description }}</p>@endif</article>
            @endforeach
        </div></section>
    @endif

    @if($skills->isNotEmpty())
        <section class="resume-section"><span class="eyebrow">TECHNICAL SKILLS</span><div class="resume-section-content resume-skills-grid">
            @foreach($skills as $item)
                <div class="resume-skill-group"><h3>{{ $item->title }}</h3><p>{{ $item->description }}</p></div>
            @endforeach
        </div></section>
    @endif

    @if($projects->isNotEmpty())
        <section class="resume-section"><span class="eyebrow">SELECTED PROJECTS</span><div class="resume-section-content resume-list">
            @foreach($projects as $project)
                <article class="resume-entry resume-project-entry"><div class="resume-entry-heading"><h3>{{ $project->title }}</h3>@if($project->role)<span>{{ $project->role }}</span>@endif</div>@if($project->summary)<p>{{ $project->summary }}</p>@elseif($project->description)<p>{{ \Illuminate\Support\Str::limit(strip_tags($project->description), 240) }}</p>@endif @if($project->tech_stack)<p class="resume-project-tech">{{ $project->tech_stack }}</p>@endif</article>
            @endforeach
        </div></section>
    @endif
</div>
