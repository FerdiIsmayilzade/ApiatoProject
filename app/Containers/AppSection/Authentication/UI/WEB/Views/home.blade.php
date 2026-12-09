@extends('appSection@authentication::portfolio-layout')
@section('title', ($profile?->name ?? 'Folio') . ' — Portfolio')

@section('content')
    @php
        $profileNameParts = preg_split('/\s+/', trim($profile?->name ?? 'F')) ?: ['F'];
        $profileInitials = collect($profileNameParts)->filter()->take(2)->map(fn ($part) => \Illuminate\Support\Str::upper(\Illuminate\Support\Str::substr($part, 0, 1)))->implode('') ?: 'F';
        $heroIntroduction = $profile?->bio ? (\Illuminate\Support\Str::before($profile->bio, '.') . (str_contains($profile->bio, '.') ? '.' : '')) : '';
    @endphp
    <section class="hero" id="top" aria-labelledby="hero-title">
        <div class="hero-grid" aria-hidden="true"></div>
        <div class="hero-copy">
            <span class="eyebrow hero-kicker"><span class="eyebrow-dot"></span> PERSONAL PORTFOLIO</span>
            <h1 id="hero-title">{{ $profile?->name ?? 'Folio' }}<span class="hero-period">.</span></h1>
            <p class="hero-role">{{ $profile?->headline ?? 'Independent Developer & Designer' }}</p>
            <p class="hero-intro">{{ $heroIntroduction ?: ($profile?->headline ?? '') }}</p>
            <div class="hero-actions">
                <a class="button button-light" href="#work">Explore my work <span aria-hidden="true">↓</span></a>
                <a class="text-link text-link-light" href="#contact">Get in touch <span aria-hidden="true">↗</span></a>
            </div>
            @if($profile?->location)
                <p class="hero-location"><span aria-hidden="true">⌖</span> {{ $profile->location }}</p>
            @endif
        </div>
        <div class="hero-art" aria-label="{{ $profileInitials }} profile avatar">
            @if($profile?->avatar_url)
                <img class="hero-avatar" src="{{ $profile->avatar_url }}" alt="">
            @else
                <div class="hero-monogram" aria-hidden="true">{{ $profileInitials }}</div>
            @endif
        </div>
        <div class="hero-bottom"><span>SCROLL TO EXPLORE</span><span class="hero-line"></span><span>01 / 04</span></div>
    </section>

    <section class="section work-section" id="work" aria-labelledby="work-title">
        <div class="section-heading">
            <div><span class="eyebrow">SELECTED WORK</span><h2 id="work-title">Ideas made tangible<span class="accent-dot">.</span></h2></div>
            <p>A selection of projects and experiments.<br>More will find their way here.</p>
        </div>
        @if($projects->isNotEmpty())
            <div class="project-grid">
                @foreach($projects as $project)
                    <article class="project-card">
                        <a class="project-art project-art-{{ $loop->iteration % 3 }}" href="{{ route('portfolio.project.show', ['slug' => $project->slug]) }}" aria-label="View {{ $project->title }} details">
                            @if($project->image_url)
                                <img src="{{ $project->image_url }}" alt="">
                            @else
                                <span class="project-art-mark">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span>
                                <span class="project-art-caption">{{ $project->featured ? 'FEATURED WORK' : 'SELECTED PROJECT' }}</span>
                                <span class="project-art-shape"></span>
                            @endif
                            <span class="project-art-arrow" aria-hidden="true">↗</span>
                        </a>
                        <div class="project-meta"><span class="eyebrow">{{ $project->category ?: ($project->featured ? 'FEATURED' : 'PROJECT') }}</span><span class="mono">{{ str_pad((string) $loop->iteration, 2, '0', STR_PAD_LEFT) }}</span></div>
                        <h3>{{ $project->title }}</h3>
                        @if($project->role)<p class="project-role">{{ $project->role }}</p>@endif
                        @if($project->summary)<p class="project-summary">{{ $project->summary }}</p>@endif
                        @if($project->tech_stack)
                            <div class="skill-pills">@foreach(array_slice(array_map('trim', explode(',', $project->tech_stack)), 0, 4) as $technology)<span>{{ $technology }}</span>@endforeach</div>
                        @endif
                        <a class="project-detail-link" href="{{ route('portfolio.project.show', ['slug' => $project->slug]) }}">View details <span aria-hidden="true">↗</span></a>
                    </article>
                @endforeach
            </div>
        @else
            <div class="empty-work"><span class="empty-index mono">01</span><div><h3>Your next project belongs here.</h3><p>Published projects will appear in this space. Add them from the admin panel when you’re ready.</p></div><span class="empty-spark" aria-hidden="true">✳</span></div>
        @endif
    </section>

    @php
        $resumeItems = $resume->getCollection();
        $skills = $resumeItems->where('type', 'skill')->pluck('title');
        $projectSkills = $projects->flatMap(fn ($project) => $project->tech_stack ? array_map('trim', explode(',', $project->tech_stack)) : []);
        $skillNames = $skills->merge($projectSkills)->filter()->unique()->take(12);
        $experienceItems = $resumeItems->whereIn('type', ['experience', 'education', 'certification']);
    @endphp
    <section class="section capabilities-section" id="capabilities" aria-labelledby="capabilities-title">
        <div class="section-heading">
            <div><span class="eyebrow">CAPABILITIES</span><h2 id="capabilities-title">How I work<span class="accent-dot">.</span></h2></div>
            <p>Skills and experience are drawn from<br>the profile and project content.</p>
        </div>
        <div class="capabilities-grid">
            <div class="capability-panel skills-panel">
                <div class="panel-topline"><span class="panel-index mono">01</span><span class="eyebrow">TOOLS &amp; SKILLS</span></div>
                <h3>Crafted with curiosity.</h3>
                @if($skillNames->isNotEmpty())
                    <div class="skill-list">@foreach($skillNames as $skill)<span>{{ $skill }}</span>@endforeach</div>
                @else
                    <p class="panel-placeholder">Add skills to your resume or list project technologies to show them here.</p>
                @endif
            </div>
            <div class="capability-panel experience-panel">
                <div class="panel-topline"><span class="panel-index mono">02</span><span class="eyebrow">EXPERIENCE</span></div>
                <h3>Built over time.</h3>
                @if($experienceItems->isNotEmpty())
                    <div class="experience-list">
                        @foreach($experienceItems as $item)
                            <article class="experience-item">
                                <span class="experience-type">{{ ucfirst($item->type) }}</span>
                                <div><h4>{{ $item->title }}</h4><p>{{ $item->organization }}@if($item->organization && $item->start_date) <span aria-hidden="true">·</span> @endif{{ optional($item->start_date)->format('Y') }}@if($item->start_date) — @endif{{ $item->is_current ? 'Present' : optional($item->end_date)->format('Y') }}</p></div>
                            </article>
                        @endforeach
                    </div>
                @else
                    <p class="panel-placeholder">Add experience, education, or certifications from the admin panel to build this timeline.</p>
                @endif
            </div>
        </div>
    </section>

    <section class="about-section" id="about" aria-labelledby="about-title">
        <div class="section about-grid">
            <div class="about-label"><span class="eyebrow">A LITTLE ABOUT ME</span><span class="about-index mono">03 / 04</span></div>
            <div class="about-copy"><h2 id="about-title">Good work starts with <em>good questions.</em></h2>
                @foreach(preg_split('/\r\n|\r|\n{2,}/', trim($profile?->bio ?? '')) ?: [] as $paragraph)
                    @if(trim($paragraph) !== '')<p>{{ trim($paragraph) }}</p>@endif
                @endforeach
                @if($profile?->email)<a class="text-link" href="mailto:{{ $profile->email }}">{{ $profile->email }} <span aria-hidden="true">↗</span></a>@endif
            </div>
        </div>
    </section>

    <section class="section writing-section" id="writing" aria-labelledby="writing-title">
        <div class="section-heading">
            <div><span class="eyebrow">FROM THE JOURNAL</span><h2 id="writing-title">Notes along the way<span class="accent-dot">.</span></h2></div>
            <a class="text-link" href="{{ route('portfolio.writing.index') }}">All writing <span aria-hidden="true">↗</span></a>
        </div>
        @if($posts->isNotEmpty())
            <div class="post-grid">
                @foreach($posts as $post)
                    <a class="post-card" href="{{ route('portfolio.writing.show', ['slug' => $post->slug]) }}">
                        <div class="post-art post-art-{{ $loop->iteration % 3 }}">
                            @if($post->cover_image)<img src="{{ $post->cover_image }}" alt="">@else<span class="post-art-symbol" aria-hidden="true">{{ ['✳', '◒', '⌘'][$loop->iteration % 3] }}</span>@endif
                        </div>
                        <div class="post-meta"><span class="eyebrow">JOURNAL</span><span class="mono">{{ optional($post->published_at)->format('M Y') }}</span></div>
                        <h3>{{ $post->title }}</h3><p>{{ $post->excerpt }}</p><span class="post-read">Read article <span aria-hidden="true">↗</span></span>
                    </a>
                @endforeach
            </div>
        @else
            <div class="empty-writing"><span class="empty-spark" aria-hidden="true">✳</span><p>New writing will appear here when you publish a post.</p><a class="text-link" href="{{ route('portfolio.writing.index') }}">Visit the journal <span aria-hidden="true">↗</span></a></div>
        @endif
    </section>

    <section class="contact-section" id="contact" aria-labelledby="contact-title">
        <div class="contact-glow" aria-hidden="true"></div>
        <div class="section contact-grid">
            <div class="contact-copy"><span class="eyebrow">HAVE SOMETHING IN MIND?</span><h2 id="contact-title">Let’s make<br><em>it happen.</em></h2><p>Share a little about what you’re working on. I’ll be in touch.</p><span class="contact-index mono">04 / 04</span></div>
            <form class="contact-form" id="contact-form">
                <label for="contact-name">Your name</label><input id="contact-name" name="name" autocomplete="name" required placeholder="Name">
                <label for="contact-email">Email address</label><input id="contact-email" type="email" name="email" autocomplete="email" required placeholder="you@example.com">
                <label for="contact-subject">Subject <span>(optional)</span></label><input id="contact-subject" name="subject" placeholder="What’s this about?">
                <label for="contact-message">A few details</label><textarea id="contact-message" name="message" required rows="4" placeholder="Tell me about your idea..."></textarea>
                <button class="button button-accent" type="submit">Send a message <span aria-hidden="true">↗</span></button>
                <p class="form-status" id="contact-status" aria-live="polite"></p>
            </form>
        </div>
    </section>
@endsection

@section('scripts')
<script>
    document.getElementById('contact-form')?.addEventListener('submit', async event => {
        event.preventDefault();
        const form = event.currentTarget;
        const status = document.getElementById('contact-status');
        const data = Object.fromEntries(new FormData(form));
        status.textContent = 'Sending…';
        try {
            const response = await fetch('{{ rtrim(config('apiato.api.url'), '/') }}/v1/contacts', {
                method: 'POST',
                headers: { 'Accept': 'application/json', 'Content-Type': 'application/json' },
                body: JSON.stringify(data)
            });
            const result = await response.json();
            if (!response.ok) throw new Error(result.message || 'Please check your details and try again.');
            status.textContent = 'Thanks — your message has been sent.';
            form.reset();
        } catch (error) {
            status.textContent = error.message || 'Could not send your message. Please try again.';
        }
    });
</script>
@endsection
