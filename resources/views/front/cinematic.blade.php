<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" href="{{ asset('images/homepage/favicon.png') }}">
    @include('front.partials.seo')
    <meta name="theme-color" content="#070b14">
    @vite(['resources/css/home-story.css', 'resources/js/home-story.js'])
</head>
<body class="home-story">
    @php
        $theme = \App\Models\ThemeSetting::first();
        // Use the optimized derivative only for the matching CMS logo.
        $homepageLogo = ($theme?->logo_path === 'theme/xyGReZk4YYLQQj3Ct6e4jInezWbeQLi2GAsBWVrD.png')
            ? asset('images/homepage/webzy-logo.webp') : null;
    @endphp
    <a class="story-skip" href="#story-content">Skip to content</a>
    @include('front.partials.header')
    <main id="story-content">
        <div class="story-world" id="story-world">
            @include('front.homepage.stage')
            <section class="story-scene story-hero" id="beginning" data-scene="beginning" aria-labelledby="hero-title">
                <div class="story-shell">
                    <div class="story-eyebrow"><span class="status-dot"></span> WEBZY / CREATIVE THINKING. DIGITAL CRAFT.</div>
                    <h1 id="hero-title">From an idea<br>to a digital<br><em>reality.</em></h1>
                    <div class="hero-bottom">
                        <p>Webzy is a web development agency in Mohali, India.<br>We build business websites, ecommerce stores,<br class="desktop-break"> and custom web applications.</p>
                        <a class="story-button" href="{{ route('contact') }}">Let’s build something <span aria-hidden="true">↗</span></a>
                    </div>
                    <a class="story-scroll" href="#idea"><span class="scroll-track" aria-hidden="true"></span> SCROLL TO BRING IT TO LIFE <span aria-hidden="true">↓</span></a>
                    <span class="hero-side-note" aria-hidden="true">AN IDEA IS ONLY THE BEGINNING.</span>
                </div>
            </section>

            <section class="story-scene" id="idea" data-scene="idea" aria-labelledby="idea-title">
                <div class="story-shell"><div class="scene-copy">
                    <p class="story-eyebrow"><span>01 / THE IDEA</span> <i></i> EVERYTHING STARTS HERE</p>
                    <h2 id="idea-title" data-heading>Big possibilities.<br>One <em>clear direction.</em></h2>
                    <p class="scene-description">Before a single pixel, there’s a question: what could your business become? We turn that possibility into a practical digital blueprint.</p>
                    <div class="scene-notes"><span>Understand your business</span><span>Map the experience</span><span>Define what comes next</span></div>
                    <a class="story-text-link" href="{{ route('about') }}">Meet the thinking behind Webzy <span aria-hidden="true">↗</span></a>
                </div></div>
            </section>

            <section class="story-scene" id="design" data-scene="design" aria-labelledby="design-title">
                <div class="story-shell"><div class="scene-copy">
                    <p class="story-eyebrow"><span>02 / THE DESIGN</span> <i></i> FORM MEETS FEELING</p>
                    <h2 id="design-title" data-heading>Made to work.<br>Designed to <em>feel.</em></h2>
                    <p class="scene-description">Structure becomes an experience. We give your brand a distinctive digital presence with intuitive journeys, expressive interfaces, and details that feel right on every screen.</p>
                    <div class="scene-notes"><span>UI / UX design</span><span>Responsive experiences</span><span>Visual systems</span></div>
                    <a class="story-text-link" href="{{ route('services.show', 'uiux-design') }}">Explore our design approach <span aria-hidden="true">↗</span></a>
                </div></div>
            </section>

            <section class="story-scene scene-development" id="development" data-scene="development" aria-labelledby="development-title">
                <div class="story-shell"><div class="scene-copy">
                    <p class="story-eyebrow"><span>03 / THE DEVELOPMENT</span> <i></i> BUILT FROM THE INSIDE OUT</p>
                    <h2 id="development-title" data-heading>Beautiful outside.<br><em>Powerful within.</em></h2>
                    <p class="scene-description">Behind every effortless experience is considered engineering. We connect design, data, and functionality to build digital products your business can depend on.</p>
                    <div class="build-capabilities"><span>Business websites</span><span>E-commerce</span><span>Custom software</span><span>Mobile applications</span><span>SaaS platforms</span><span>Content management</span></div>
                    <a class="story-text-link" href="{{ route('services.show', 'custom-website-development') }}">Explore custom website development <span aria-hidden="true">↗</span></a>
                </div></div>
            </section>

            <section class="story-scene" id="growth" data-scene="growth" aria-labelledby="growth-title">
                <div class="story-shell"><div class="scene-copy">
                    <p class="story-eyebrow"><span>04 / THE GROWTH</span> <i></i> CONNECTED FOR WHAT’S NEXT</p>
                    <h2 id="growth-title" data-heading>A launch is a start.<br><em>Growth is the goal.</em></h2>
                    <p class="scene-description">Your website is part of a bigger picture. Bring search, marketing, analytics, and automation together to reach the right people and make your next move clearer.</p>
                    <div class="scene-notes"><span>SEO & digital marketing</span><span>Analytics & insights</span><span>Connected workflows</span></div>
                    <a class="story-text-link" href="{{ route('services.show', 'seo-digital-marketing') }}">Build your digital presence <span aria-hidden="true">↗</span></a>
                </div></div>
            </section>

            @include('front.homepage.work')

            <section class="story-scene scene-finale" id="reality" data-scene="reality" aria-labelledby="reality-title">
                <div class="story-shell"><div class="scene-copy">
                    <p class="story-eyebrow"><span>06 / THE FINAL ASSEMBLY</span> <i></i> EVERYTHING, CONNECTED</p>
                    <h2 id="reality-title" data-heading>Your next chapter.<br><em>Let’s make it real.</em></h2>
                    <p class="scene-description">One team. From the first conversation to the next evolution of your business. Bring us your idea. We’ll help you build what comes next.</p>
                    <a class="story-button" href="{{ route('contact') }}">Start your project <span aria-hidden="true">↗</span></a>
                    <button type="button" class="story-chat" id="story-chat">Or start a conversation <span aria-hidden="true">↗</span></button>
                    <p id="chat-status" class="chat-status" role="status"></p>
                    <p class="final-note">WEB DESIGN & DEVELOPMENT IN INDIA. BUILT FOR YOUR AMBITION.</p>
                </div></div>
            </section>
        </div>
        <section class="story-services story-shell" aria-labelledby="services-title">
            <div><p class="story-eyebrow">THE COMPLETE PICTURE</p><h2 id="services-title">Different disciplines.<br>One connected team.</h2></div>
            <div class="service-directory">
                @foreach($services as $service)
                    <a href="{{ route('services.show', $service->slug) }}"><span>{{ $service->title }}</span><span aria-hidden="true">↗</span></a>
                @endforeach
            </div>
        </section>
        @include('front.homepage.instagram')
    </main>
    @include('front.partials.footer')
    <nav class="story-index" aria-label="Homepage chapters">
        @foreach(['beginning' => 'Beginning', 'idea' => 'Idea', 'design' => 'Design', 'development' => 'Development', 'growth' => 'Growth', 'work' => 'Our work', 'reality' => 'Reality'] as $id => $label)
            <a href="#{{ $id }}" aria-label="{{ $label }}" @if($loop->first) aria-current="step" @endif><span>{{ $label }}</span><i></i></a>
        @endforeach
    </nav>
    <div class="story-progress" aria-hidden="true"><span></span></div>
    @include('front.partials.clarity-consent')
</body>
</html>
