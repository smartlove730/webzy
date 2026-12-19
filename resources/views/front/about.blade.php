@extends('front.layouts.cinematic')


@section('content')

    {{-- ══ PAGE HERO ══ --}}
    <section class="cin-page-hero">
        <div class="container" style="display:flex;flex-direction:column;align-items:center;">
            <span class="cin-section-label">Who We Are</span>
            <h1 class="cin-page-hero__title text-gradient">About Webzy</h1>
            <p class="cin-page-hero__desc">
                We are a web design and development agency in India, bringing together
                custom website development, ecommerce, mobile apps and UI/UX design.
            </p>
            <div class="cin-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>About Us</span>
            </div>
        </div>
    </section>

    {{-- ══ STORY SECTION ══ --}}
    <section class="cin-page-section">
        <div class="container">
            <div class="cin-two-col">
                <div class="cin-reveal-left">
                    <span class="cin-section-label">Our Story</span>
                    <h2 class="cin-section-title text-gradient" style="text-align:left;">
                        Born from a Vision.<br>Driven by Innovation.
                    </h2>
                    <div style="color:var(--text-muted);line-height:1.9;margin-top:1.5rem;">
                        @if($page->content)
                            {!! $page->content !!}
                        @else
                            <p>We started with a simple belief: technology should inspire.
                            Every project we undertake is a chance to push boundaries,
                            challenge conventions, and create something truly extraordinary.</p>
                        @endif
                    </div>
                </div>
                <div class="cin-reveal-right">
                    <div class="cin-glass-panel" style="padding:clamp(1.5rem, 5vw, 3rem);">
                        <span class="cin-section-label">What We Build</span>
                        <h2 class="cin-feature-title">See what we built with Postzy</h2>
                        <p class="cin-feature-text">
                            Webzy builds business websites, online stores and custom web applications.
                            Postzy is our own tool for planning and scheduling social posts.
                        </p>
                        <p style="margin-top:1.25rem;">
                            <a href="{{ route('portfolio.case-study', ['slug' => 'postzy-modern-blog-news-platform']) }}" class="btn">
                                Read the Postzy case study
                            </a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- ══ VALUES ══ --}}
    <section class="cin-page-section cin-page-section--alt">
        <div class="container">
            <div class="cin-section-header cin-reveal">
                <span class="cin-section-label">What We Stand For</span>
                <h2 class="cin-section-title text-gradient">Our Core Values</h2>
                <div class="cin-divider"></div>
            </div>

            <div class="cin-values-grid">
                <div class="cin-glass-panel cin-tilt-card cin-reveal">
                    <div class="cin-feature-icon">
                        <x-icon name="precision" size="26" />
                    </div>
                    <h3 class="cin-feature-title">Precision</h3>
                    <p class="cin-feature-text">
                        Every pixel matters. We obsess over the details that make
                        the difference between good and extraordinary.
                    </p>
                </div>
                <div class="cin-glass-panel cin-tilt-card cin-reveal">
                    <div class="cin-feature-icon">
                        <x-icon name="innovation" size="26" />
                    </div>
                    <h3 class="cin-feature-title">Innovation</h3>
                    <p class="cin-feature-text">
                        We embrace emerging technologies and push boundaries
                        to create solutions that don't exist yet.
                    </p>
                </div>
                <div class="cin-glass-panel cin-tilt-card cin-reveal">
                    <div class="cin-feature-icon">
                        <x-icon name="partnership" size="26" />
                    </div>
                    <h3 class="cin-feature-title">Partnership</h3>
                    <p class="cin-feature-text">
                        Your success is our success. We work as an extension
                        of your team, not just a vendor.
                    </p>
                </div>
                <div class="cin-glass-panel cin-tilt-card cin-reveal">
                    <div class="cin-feature-icon">
                        <x-icon name="performance" size="26" />
                    </div>
                    <h3 class="cin-feature-title">Performance</h3>
                    <p class="cin-feature-text">
                        Fast, accessible, and optimized. We engineer experiences
                        that perform flawlessly at scale.
                    </p>
                </div>
            </div>
        </div>
    </section>

    {{-- ══ CTA ══ --}}
    <section class="cin-page-section">
        <div class="cin-glass-panel cin-cta cin-reveal-scale" style="max-width:900px;margin:0 auto;">
            <span class="cin-section-label">Join Forces</span>
            <h2 class="cin-cta__title text-gradient">Let's Build the Future Together</h2>
            <p class="cin-cta__text">
                Ready to transform your digital presence? Let's talk about
                what extraordinary looks like for your brand.
            </p>
            <div class="cin-hero__actions">
                <a href="{{ route('contact') }}" class="btn btn-primary">Get in Touch →</a>
                <a href="{{ route('services') }}" class="btn">Explore Services</a>
            </div>
        </div>
    </section>

@endsection