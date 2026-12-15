@extends('front.layouts.cinematic')


@section('content')
    {{-- ══ PAGE HERO ══ --}}
    <section class="cin-page-hero">
        <div class="container" style="display:flex;flex-direction:column;align-items:center;">
            <div class="cin-feature-icon" style="margin-bottom:1.25rem;width:64px;height:64px;min-width:64px;min-height:64px;">
                <x-icon :name="$service->slug" size="30" />
            </div>
            <span class="cin-section-label">Service Overview</span>
            <h1 class="cin-page-hero__title text-gradient">{{ config('seo.services.'.$service->slug.'.heading', $service->title) }}</h1>
            <div class="cin-page-hero__desc">{{ $service->short_description }}</div>
            <div class="cin-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <a href="{{ route('services') }}">Services</a>
                <span>/</span>
                <span>{{ $service->title }}</span>
            </div>
        </div>
    </section>

    {{-- ══ SERVICE DETAIL ══ --}}
    <section class="cin-page-section">
        <div class="container" style="max-width: 900px; margin: 0 auto;">
            <div class="form-glass" style="border-radius: 24px;">
                @if($service->image && is_file(public_path('storage/'.$service->image)))
                    <div style="margin-bottom: 2rem; border-radius: 16px; overflow: hidden;">
                        <img src="{{ asset('storage/'.$service->image) }}" alt="{{ $service->title }}" style="width: 100%; height: 320px; object-fit: cover; display: block;">
                    </div>
                @endif
                <div style="color: var(--text-muted); font-size: 1.05rem; line-height: 1.9;">
                    {!! $service->description !!}
                </div>
                @php($serviceContent = config('seo.services.'.$service->slug))
                @if($serviceContent)
                    <section style="margin-top:2rem;line-height:1.8;">
                        <h2 style="font-family:var(--font-heading);color:#fff;font-size:1.4rem;margin-top:2rem;margin-bottom:0.75rem;">{{ $serviceContent['intro_heading'] }}</h2>
                        <p style="color:var(--text-muted);">{{ $serviceContent['intro'] }}</p>
                        <h2 style="font-family:var(--font-heading);color:#fff;font-size:1.4rem;margin-top:2rem;margin-bottom:0.75rem;">{{ $serviceContent['details_heading'] }}</h2>
                        <ul style="padding-left:1.5rem;color:var(--text-muted);">
                            @foreach($serviceContent['details'] as $detail)
                                <li style="margin-bottom:0.4rem;">{{ $detail }}</li>
                            @endforeach
                        </ul>
                        @isset($serviceContent['brief_heading'], $serviceContent['brief'])
                            <h2 style="font-family:var(--font-heading);color:#fff;font-size:1.4rem;margin:2rem 0 0.75rem;">{{ $serviceContent['brief_heading'] }}</h2>
                            <p style="color:var(--text-muted);">{{ $serviceContent['brief'] }}</p>
                        @endisset
                        @if($serviceGuides)
                            <h2 style="font-family:var(--font-heading);color:#fff;font-size:1.4rem;margin:2rem 0 0.75rem;">Related guides</h2>
                            <ul style="padding-left:1.5rem;color:var(--text-muted);">
                                @foreach($serviceGuides as $slug => $label)
                                    <li><a href="{{ route('blog.show', $slug) }}" style="color:var(--secondary);">{{ $label }}</a></li>
                                @endforeach
                            </ul>
                        @endif
                        <p style="margin-top:1.5rem;color:var(--text-muted);">See our <a href="{{ route('portfolio') }}" style="color:var(--secondary);text-decoration:none;">website development portfolio</a>,
                            read <a href="{{ route('faqs') }}" style="color:var(--secondary);text-decoration:none;">answers about pricing and project timelines</a>,
                            or explore <a href="{{ route('services') }}" style="color:var(--secondary);text-decoration:none;">all Webzy services</a>.</p>
                    </section>
                @endif
                <div style="margin-top: 3rem; text-align: center;">
                    <a href="{{ route('contact') }}" class="btn btn-primary">
                        {{ $serviceContent['cta'] ?? 'Start Your Project' }} <i class="fa fa-arrow-right" style="margin-left: 0.5rem;"></i>
                    </a>
                </div>
            </div>
        </div>
    </section>
@endsection
