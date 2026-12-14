@extends('front.layouts.cinematic')


@section('content')

    {{-- ══ PAGE HERO ══ --}}
    <section class="cin-page-hero">
        <div class="container" style="display:flex;flex-direction:column;align-items:center;">
            <span class="cin-section-label">{{ $project->category ?? 'Project' }}</span>
            <h1 class="cin-page-hero__title text-gradient">{{ $project->title }}</h1>
            <div class="cin-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <a href="{{ route('portfolio') }}">Portfolio</a>
                <span>/</span>
                <span>{{ $project->title }}</span>
            </div>
        </div>
    </section>

    {{-- ══ PROJECT DETAIL ══ --}}
    <section class="cin-page-section">
        <div class="container" style="max-width:900px;margin:0 auto;">
            <div class="form-glass" style="border-radius:24px;">

                {{-- Project Meta --}}
                <div class="cin-project-detail__meta">
                    @if($project->client_name)
                        <span><strong>Client:</strong> {{ $project->client_name }}</span>
                    @endif
                    @if($project->category)
                        <span><strong>Category:</strong> {{ $project->category }}</span>
                    @endif
                    @if($project->project_date)
                        <span><strong>Date:</strong> {{ \Carbon\Carbon::parse($project->project_date)->format('F d, Y') }}</span>
                    @endif
                    @if($project->location)
                        <span><strong>Location:</strong> {{ $project->location }}</span>
                    @endif
                </div>

                {{-- Project Image --}}
                @if($project->image)
                    <div style="margin-bottom:2rem;border-radius:16px;overflow:hidden;">
                        <img src="{{ asset('storage/'.$project->image) }}"
                             alt="{{ $project->title }} – {{ $project->category }} project screenshot"
                             style="width:100%;height:320px;object-fit:cover;display:block;">
                    </div>
                @endif

                {{-- Project Description --}}
                <div style="color:var(--text-muted);font-size:1.05rem;line-height:1.9;">
                    {!! $project->description !!}
                </div>

                @if($project->slug === 'postzy-modern-blog-news-platform')
                    <div style="margin-top:2rem;">
                        <a href="{{ route('portfolio.case-study', $project->slug) }}">Read the Postzy social publishing case study</a>
                        <span aria-hidden="true"> · </span>
                        <a href="{{ $project->website_url }}" rel="noopener noreferrer" target="_blank">Visit Postzy</a>
                    </div>
                @endif

                {{-- CTA --}}
                <div style="margin-top:3rem;text-align:center;">
                    <a href="{{ route('contact') }}" class="btn btn-primary">
                        Start a Similar Project <i class="fa fa-arrow-right" style="margin-left:0.5rem;"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>

@endsection
