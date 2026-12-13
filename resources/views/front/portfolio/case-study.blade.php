@extends('front.layouts.cinematic')


@section('content')

    {{-- ══ PAGE HERO ══ --}}
    <section class="cin-page-hero">
        <div class="container" style="display:flex;flex-direction:column;align-items:center;">
            <span class="cin-section-label">Case Study</span>
            <h1 class="cin-page-hero__title text-gradient">{{ $project->title }} Case Study</h1>
            <p class="cin-page-hero__desc">{{ $project->short_description }}</p>
            <div class="cin-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <a href="{{ route('portfolio') }}">Portfolio</a>
                <span>/</span>
                <span>{{ $project->title }}</span>
            </div>
        </div>
    </section>

    {{-- ══ CASE STUDY CONTENT ══ --}}
    <section class="cin-page-section">
        <div class="container" style="max-width:900px;margin:0 auto;">

            {{-- Project Hero Image --}}
            @if($project->image)
                <div class="cin-case-study__hero-image">
                    <img src="{{ asset('storage/'.$project->image) }}"
                         alt="{{ $project->title }} – {{ $project->category }} project screenshot"
                         width="900" height="500"
                         loading="eager">
                </div>
            @endif

            {{-- Project Overview Card --}}
            <div class="cin-case-study__meta-card">
                <div class="cin-case-study__meta-grid">
                    @if($project->client_name)
                        <div class="cin-case-study__meta-item">
                            <span class="cin-case-study__meta-label"><i class="fa-solid fa-building"></i> Client</span>
                            <span class="cin-case-study__meta-value">{{ $project->client_name }}</span>
                        </div>
                    @endif
                    @if($project->category)
                        <div class="cin-case-study__meta-item">
                            <span class="cin-case-study__meta-label"><i class="fa-solid fa-tag"></i> Category</span>
                            <span class="cin-case-study__meta-value">{{ $project->category }}</span>
                        </div>
                    @endif
                    @if($project->project_date)
                        <div class="cin-case-study__meta-item">
                            <span class="cin-case-study__meta-label"><i class="fa-solid fa-calendar"></i> Date</span>
                            <span class="cin-case-study__meta-value">{{ \Carbon\Carbon::parse($project->project_date)->format('F Y') }}</span>
                        </div>
                    @endif
                    @if($project->location)
                        <div class="cin-case-study__meta-item">
                            <span class="cin-case-study__meta-label"><i class="fa-solid fa-location-dot"></i> Location</span>
                            <span class="cin-case-study__meta-value">{{ $project->location }}</span>
                        </div>
                    @endif
                    @if($project->website_url)
                        <div class="cin-case-study__meta-item">
                            <span class="cin-case-study__meta-label"><i class="fa-solid fa-globe"></i> Website</span>
                            <a href="{{ $project->website_url }}" class="cin-case-study__meta-value cin-case-study__meta-link" target="_blank" rel="noopener noreferrer">
                                {{ parse_url($project->website_url, PHP_URL_HOST) }} <i class="fa-solid fa-arrow-up-right-from-square" style="font-size:0.75rem;"></i>
                            </a>
                        </div>
                    @endif
                </div>
            </div>

            {{-- Case Study Body --}}
            <article class="cin-case-study__body">
                {!! $project->description !!}
            </article>

            {{-- Technologies & Features --}}
            @if(!empty($technologies))
                <div class="cin-case-study__section">
                    <h2 class="cin-case-study__section-title">Technologies Used</h2>
                    <div class="cin-case-study__tech-grid">
                        @foreach($technologies as $tech)
                            <span class="cin-case-study__tech-tag">{{ $tech }}</span>
                        @endforeach
                    </div>
                </div>
            @endif

            @if(!empty($features))
                <div class="cin-case-study__section">
                    <h2 class="cin-case-study__section-title">Key Features Delivered</h2>
                    <div class="cin-case-study__features-grid">
                        @foreach($features as $feature)
                            <div class="cin-case-study__feature-item">
                                <i class="fa-solid fa-check-circle"></i>
                                <span>{{ $feature }}</span>
                            </div>
                        @endforeach
                    </div>
                </div>
            @endif

            {{-- Webzy's Role --}}
            @if(!empty($role))
                <div class="cin-case-study__section">
                    <h2 class="cin-case-study__section-title">Webzy's Role</h2>
                    <div class="cin-case-study__body">
                        <p>{{ $role }}</p>
                    </div>
                </div>
            @endif

            {{-- CTA --}}
            <div class="cin-case-study__cta">
                <p>Interested in a similar project?</p>
                <div style="display:flex;gap:1rem;flex-wrap:wrap;justify-content:center;">
                    <a href="{{ route('contact') }}" class="btn btn-primary">
                        Start Your Project <i class="fa fa-arrow-right" style="margin-left:0.5rem;"></i>
                    </a>
                    <a href="{{ route('services') }}" class="btn">
                        View Our Services <i class="fa fa-arrow-right" style="margin-left:0.5rem;"></i>
                    </a>
                </div>
            </div>

        </div>
    </section>

@endsection
