@extends('front.layouts.cinematic')


@section('content')

    {{-- ══ PAGE HERO ══ --}}
    <section class="cin-page-hero">
        <div class="container" style="display:flex;flex-direction:column;align-items:center;">
            <span class="cin-section-label">Help Center</span>
            <h1 class="cin-page-hero__title text-gradient">Website Development FAQs</h1>
            <p class="cin-page-hero__desc">
                Everything you need to know about our services, process, and pricing.
            </p>
            <div class="cin-breadcrumb">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <span>FAQs</span>
            </div>
        </div>
    </section>

    {{-- ══ CONTENT SECTION ══ --}}
    <section class="cin-page-section">
        <div class="container">
            <div style="max-width: 800px; margin: 0 auto;">
                
                <div class="faq-accordion">
                    
                    <details class="faq-item cin-glass-panel" name="webzy-faq">
                        <summary class="faq-question">
                            <span style="font-weight: 600; font-size: 1.1rem; color: #fff;">How long does it take to build a website?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa fa-plus"></i></span>
                        </summary>
                        <div class="faq-answer">
                            <p>The timeline for building a website depends entirely on its complexity, the number of pages, and required features. A standard business website usually takes 2-4 weeks, while complex web applications, e-commerce stores, or custom 3D web experiences can take 2-4 months. We provide a detailed timeline during the proposal phase.</p>
                        </div>
                    </details>

                    <details class="faq-item cin-glass-panel" name="webzy-faq">
                        <summary class="faq-question">
                            <span style="font-weight: 600; font-size: 1.1rem; color: #fff;">Do you provide hosting and maintenance?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa fa-plus"></i></span>
                        </summary>
                        <div class="faq-answer">
                            <p>Yes! We offer premium, high-performance cloud hosting tailored for the websites we build. We also provide optional monthly maintenance retainers that cover security updates, uptime monitoring, backups, and minor content updates to keep your site running smoothly.</p>
                        </div>
                    </details>

                    <details class="faq-item cin-glass-panel" name="webzy-faq">
                        <summary class="faq-question">
                            <span style="font-weight: 600; font-size: 1.1rem; color: #fff;">What is your pricing structure?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa fa-plus"></i></span>
                        </summary>
                        <div class="faq-answer">
                            <p>Every project is unique, so we price based on the specific requirements, scope, and technical complexity of your build. We generally require a 50% deposit to commence work, with the remaining 50% due upon project completion and launch. Contact us for a custom quote.</p>
                        </div>
                    </details>

                    <details class="faq-item cin-glass-panel" name="webzy-faq">
                        <summary class="faq-question">
                            <span style="font-weight: 600; font-size: 1.1rem; color: #fff;">Will my website be mobile-friendly?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa fa-plus"></i></span>
                        </summary>
                        <div class="faq-answer">
                            <p>Absolutely. Mobile responsiveness is a core part of our development process. Every website we design is fully optimized to look and perform beautifully across all devices, including desktops, tablets, and smartphones.</p>
                        </div>
                    </details>

                    <details class="faq-item cin-glass-panel" name="webzy-faq">
                        <summary class="faq-question">
                            <span style="font-weight: 600; font-size: 1.1rem; color: #fff;">Do you build custom 3D WebGL experiences?</span>
                            <span class="faq-icon" aria-hidden="true"><i class="fa fa-plus"></i></span>
                        </summary>
                        <div class="faq-answer">
                            <p>Yes, we specialize in high-end, immersive web design using WebGL and Three.js. If you're looking for interactive 3D elements, particle systems, or scroll-driven cinematic animations, we have the engineering expertise to bring it to life.</p>
                        </div>
                    </details>

                </div>

                <div style="text-align: center; margin-top: 4rem;">
                    <p style="color: var(--text-muted); margin-bottom: 1.5rem;">Still have questions?</p>
                    <a href="{{ route('contact') }}" class="btn btn-primary">Contact Us</a>
                </div>

            </div>
        </div>
    </section>

    @push('styles')
    <style>
        .faq-accordion {
            display: flex;
            flex-direction: column;
            gap: 1.2rem;
        }
        .faq-item {
            padding: 0;
            overflow: hidden;
            transition: all 0.3s ease;
        }
        .faq-question {
            width: 100%;
            background: transparent;
            border: none;
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding: 1.8rem 2rem;
            cursor: pointer;
            text-align: left;
        }
        .faq-question::-webkit-details-marker { display: none; }
        .faq-question::marker { content: ""; }
        .faq-icon {
            color: var(--primary);
            font-size: 1.2rem;
            transition: transform 0.3s ease;
        }
        .faq-answer {
            padding: 0 2rem 1.8rem;
            color: var(--text-muted);
            line-height: 1.7;
        }
        .faq-item[open] .faq-icon {
            transform: rotate(45deg);
        }
    </style>
    @endpush

@endsection
