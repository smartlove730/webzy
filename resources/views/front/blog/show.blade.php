@extends('front.layouts.cinematic')


@section('content')

    {{-- ══ READING PROGRESS BAR ══ --}}
    <div id="blog-progress-bar" aria-hidden="true"></div>

    {{-- ══ PAGE HERO ══ --}}
    <section class="cin-page-hero blog-show-hero">
        <div class="container blog-hero-inner">
            <div class="blog-hero-meta">
                @if(optional($post->category)->title)
                    <a href="{{ url('/blog?category='.$post->category->slug) }}" class="blog-cat-badge">
                        <i class="fa fa-folder-open"></i>
                        {{ $post->category->title }}
                    </a>
                @else
                    <span class="blog-cat-badge">
                        <i class="fa fa-newspaper"></i> Blog
                    </span>
                @endif
                <span class="blog-meta-dot"></span>
                <span class="blog-meta-item">
                    <i class="fa fa-calendar-alt"></i>
                    {{ $post->published_at->format('F d, Y') }}
                </span>
                @if($post->author?->name)
                    <span class="blog-meta-item">By {{ $post->author->name }}</span>
                @endif
                <span class="blog-meta-dot"></span>
                <span class="blog-meta-item" id="read-time-badge">
                    <i class="fa fa-clock"></i>
                    <span id="read-time-value">5</span> min read
                </span>
            </div>

            <h1 class="blog-show-title text-gradient">
                {{ $post->title }}
            </h1>

            @if($post->short_description)
                <p class="blog-show-excerpt">{{ $post->short_description }}</p>
            @endif

            <div class="cin-breadcrumb" style="margin-top:1.5rem;">
                <a href="{{ route('home') }}">Home</a>
                <span>/</span>
                <a href="{{ url('/blog') }}">Blog</a>
                <span>/</span>
                <span>{{ Str::limit($post->title, 40) }}</span>
            </div>
        </div>
    </section>

    {{-- ══ ARTICLE BODY ══ --}}
    <section class="cin-page-section" style="padding-top:0;">
        <div class="container" style="max-width:1260px;">
            <div class="cin-blog-show-layout">

                {{-- ── Main Article ── --}}
                <article id="blog-article">

                    {{-- Featured Image --}}
                    @if($post->featured_image)
                        <div class="blog-featured-img-wrap">
                            <img src="{{ asset('storage/'.$post->featured_image) }}"
                                 alt="{{ $post->title }}"
                                 class="blog-featured-img">
                            <div class="blog-featured-img-overlay"></div>
                        </div>
                    @endif

                    {{-- Article Content --}}
                    <div class="cin-glass-panel cin-blog-content" id="blog-content">
                        @php($nextStep = config('blog_next_steps.'.$post->slug))
                        @if(!empty($nextStep['disclosure']))
                            <p>{{ $nextStep['disclosure'] }}</p>
                        @endif
                        {!! $post->content !!}
                        <aside style="margin-top:2rem;">
                            @if($nextStep)
                                <h2>{{ $nextStep['heading'] }}</h2>
                                <p>{{ $nextStep['intro'] }}</p>
                                <p><a href="{{ route('services.show', $nextStep['service']) }}">{{ $nextStep['label'] }}</a>
                                    or <a href="{{ route('contact') }}">tell us about your project</a>.</p>
                            @else
                                <h2>Planning your next website project?</h2>
                                <p>Explore our <a href="{{ route('services') }}">web design and development services</a>,
                                    browse the <a href="{{ route('portfolio') }}">Webzy project portfolio</a>,
                                    or <a href="{{ route('contact') }}">discuss your requirements with our team</a>.</p>
                            @endif
                        </aside>
                    </div>

                    {{-- Tags --}}
                    @if($post->tags->count())
                        <div class="blog-tags-row">
                            <span class="blog-tags-label">
                                <i class="fa fa-tags"></i> Tags:
                            </span>
                            @foreach($post->tags as $tag)
                                <a href="{{ url('/blog?tag='.$tag->slug) }}" class="cin-tag">{{ $tag->name }}</a>
                            @endforeach
                        </div>
                    @endif

                    {{-- Share Section --}}
                    <div class="blog-share-section cin-glass-panel">
                        <div class="blog-share-label">
                            <div class="blog-share-icon-wrap">
                                <i class="fa fa-share-nodes"></i>
                            </div>
                            <div>
                                <div class="blog-share-title">Enjoyed this article?</div>
                                <div class="blog-share-sub">Share it with your network</div>
                            </div>
                        </div>
                        <div class="blog-share-btns">
                            <a href="https://www.facebook.com/sharer/sharer.php?u={{ urlencode(request()->fullUrl()) }}"
                               target="_blank" rel="noopener" class="blog-share-btn blog-share-btn--fb"
                               title="Share on Facebook">
                                <i class="fab fa-facebook-f"></i>
                                <span>Facebook</span>
                            </a>
                            <a href="https://twitter.com/intent/tweet?url={{ urlencode(request()->fullUrl()) }}&text={{ urlencode($post->title) }}"
                               target="_blank" rel="noopener" class="blog-share-btn blog-share-btn--tw"
                               title="Share on Twitter / X">
                                <i class="fab fa-x-twitter"></i>
                                <span>Twitter</span>
                            </a>
                            <a href="https://www.linkedin.com/shareArticle?url={{ urlencode(request()->fullUrl()) }}&title={{ urlencode($post->title) }}"
                               target="_blank" rel="noopener" class="blog-share-btn blog-share-btn--li"
                               title="Share on LinkedIn">
                                <i class="fab fa-linkedin-in"></i>
                                <span>LinkedIn</span>
                            </a>
                            <button class="blog-share-btn blog-share-btn--copy" id="copy-link-btn" title="Copy link">
                                <i class="fa fa-link"></i>
                                <span>Copy Link</span>
                            </button>
                        </div>
                    </div>

                    {{-- Back to Blog --}}
                    <div style="margin-top:2.5rem;display:flex;align-items:center;gap:1rem;">
                        <a href="{{ url('/blog') }}" class="cin-form-btn" style="display:inline-flex;gap:0.6rem;align-items:center;">
                            <i class="fa fa-arrow-left"></i> Back to Blog
                        </a>
                    </div>
                </article>

                {{-- ── Sidebar ── --}}
                <aside class="cin-sidebar blog-sidebar-sticky">

                    {{-- Article Meta Card --}}
                    <div class="cin-glass-panel cin-reveal blog-meta-card">
                        <div class="blog-meta-card__icon">
                            <div class="cin-feature-icon" style="width:48px;height:48px;min-width:48px;min-height:48px;margin-bottom:0;">
                                <x-icon name="article" size="22" />
                            </div>
                        </div>
                        <h4 class="blog-meta-card__title">Article Info</h4>
                        <ul class="blog-meta-list">
                            <li>
                                <span class="blog-meta-list__icon"><i class="fa fa-calendar-alt"></i></span>
                                <span>{{ $post->published_at->format('M d, Y') }}</span>
                            </li>
                            @if(optional($post->category)->title)
                                <li>
                                    <span class="blog-meta-list__icon"><i class="fa fa-folder-open"></i></span>
                                    <a href="{{ url('/blog?category='.$post->category->slug) }}">{{ $post->category->title }}</a>
                                </li>
                            @endif
                            <li>
                                <span class="blog-meta-list__icon"><i class="fa fa-clock"></i></span>
                                <span><span class="read-time-sidebar">5</span> min read</span>
                            </li>
                            @if($post->tags->count())
                                <li>
                                    <span class="blog-meta-list__icon"><i class="fa fa-tags"></i></span>
                                    <span>{{ $post->tags->count() }} tag{{ $post->tags->count() > 1 ? 's' : '' }}</span>
                                </li>
                            @endif
                        </ul>
                    </div>

                    {{-- Related Posts --}}
                    @if($related->count())
                        <div class="cin-glass-panel cin-reveal" style="margin-bottom:2rem;">
                            <h4 class="blog-sidebar-section-title">
                                <i class="fa fa-layer-group" style="color:var(--secondary);margin-right:0.5rem;font-size:0.85rem;"></i>
                                Related Posts
                            </h4>
                            <div class="blog-related-list">
                                @foreach($related as $r)
                                    <a href="{{ route('blog.show', $r->slug) }}" class="blog-related-item">
                                        @if($r->featured_image)
                                            <div class="blog-related-img-wrap">
                                                <img loading="lazy" decoding="async" src="{{ asset('storage/'.$r->featured_image) }}"
                                                     alt="{{ $r->title }}"
                                                     class="blog-related-img">
                                            </div>
                                        @else
                                            <div class="blog-related-img-placeholder">
                                                <i class="fa fa-newspaper"></i>
                                            </div>
                                        @endif
                                        <div class="blog-related-body">
                                            <span class="blog-related-cat">{{ optional($r->category)->title ?? 'Blog' }}</span>
                                            <span class="blog-related-title">{{ $r->title }}</span>
                                            <span class="blog-related-date">{{ $r->published_at->format('M d, Y') }}</span>
                                        </div>
                                    </a>
                                @endforeach
                            </div>
                        </div>
                    @endif

                    {{-- Newsletter CTA --}}
                    <div class="cin-glass-panel cin-reveal blog-newsletter-card">
                        <div class="blog-newsletter-icon">
                            <div class="cin-feature-icon" style="width:48px;height:48px;min-width:48px;min-height:48px;margin:0 auto;">
                                <x-icon name="newsletter" size="22" />
                            </div>
                        </div>
                        <h4 class="blog-sidebar-section-title" style="text-align:center;margin-bottom:0.5rem;">Stay Updated</h4>
                        <p class="blog-newsletter-text">
                            Get the latest insights delivered to your inbox.
                        </p>
                        <form action="{{ route('newsletter.subscribe') }}" method="POST" class="blog-newsletter-form">
                            @csrf
                            <input type="email" name="email" placeholder="your@email.com"
                                   class="cin-form-input" required>
                            <button type="submit" class="cin-form-btn blog-newsletter-btn">
                                <i class="fa fa-paper-plane"></i> Subscribe
                            </button>
                        </form>
                    </div>

                </aside>
            </div>
        </div>
    </section>

@endsection

@push('styles')
<style>
/* ══════════════════════════════════════════════════
   READING PROGRESS BAR
══════════════════════════════════════════════════ */
#blog-progress-bar {
    position: fixed;
    top: 0; left: 0;
    height: 3px;
    width: 0%;
    background: linear-gradient(90deg, var(--primary), var(--secondary));
    z-index: 9999;
    border-radius: 0 3px 3px 0;
    transition: width 0.1s linear;
    box-shadow: 0 0 12px rgba(6,182,212,0.5);
}

/* ══════════════════════════════════════════════════
   BLOG HERO
══════════════════════════════════════════════════ */
.blog-show-hero {
    padding-bottom: 3rem !important;
}
.blog-hero-inner {
    display: flex;
    flex-direction: column;
    align-items: center;
    text-align: center;
    max-width: 860px;
}
.blog-hero-meta {
    display: flex;
    align-items: center;
    flex-wrap: wrap;
    gap: 0.75rem;
    justify-content: center;
    margin-bottom: 1.75rem;
}
.blog-cat-badge {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    padding: 0.4rem 1rem;
    border-radius: 100px;
    background: rgba(6,182,212,0.08);
    border: 1px solid rgba(6,182,212,0.2);
    color: var(--secondary);
    font-size: 0.75rem;
    font-weight: 700;
    text-transform: uppercase;
    letter-spacing: 2px;
    text-decoration: none;
    transition: all 0.3s ease;
}
.blog-cat-badge:hover {
    background: rgba(6,182,212,0.16);
    color: #fff;
}
.blog-meta-dot {
    width: 3px; height: 3px;
    border-radius: 50%;
    background: rgba(255,255,255,0.2);
}
.blog-meta-item {
    display: inline-flex;
    align-items: center;
    gap: 0.4rem;
    color: var(--text-muted);
    font-size: 0.85rem;
}
.blog-meta-item i { color: var(--secondary); font-size: 0.8rem; }
.blog-show-title {
    font-size: clamp(2.2rem, 6vw, 4rem);
    line-height: 1.1;
    font-weight: 800;
    letter-spacing: -1.5px;
    margin-bottom: 1.5rem;
}
.blog-show-excerpt {
    color: var(--text-muted);
    font-size: 1.1rem;
    line-height: 1.8;
    max-width: 700px;
    margin: 0 auto;
}

/* ══════════════════════════════════════════════════
   LAYOUT
══════════════════════════════════════════════════ */
.cin-blog-show-layout {
    display: grid;
    grid-template-columns: 1fr 360px;
    gap: 3rem;
    align-items: start;
}

/* ══════════════════════════════════════════════════
   FEATURED IMAGE
══════════════════════════════════════════════════ */
.blog-featured-img-wrap {
    position: relative;
    border-radius: 24px;
    overflow: hidden;
    margin-bottom: 2.5rem;
    border: 1px solid rgba(255,255,255,0.07);
    box-shadow: 0 40px 100px rgba(0,0,0,0.5);
}
.blog-featured-img {
    width: 100%;
    height: auto;
    max-height: 540px;
    object-fit: cover;
    display: block;
    transition: transform 0.8s cubic-bezier(0.16,1,0.3,1);
}
.blog-featured-img-wrap:hover .blog-featured-img { transform: scale(1.02); }
.blog-featured-img-overlay {
    position: absolute;
    bottom: 0; left: 0; right: 0;
    height: 40%;
    background: linear-gradient(to top, rgba(5,5,5,0.6), transparent);
    pointer-events: none;
}

/* ══════════════════════════════════════════════════
   ARTICLE CONTENT
══════════════════════════════════════════════════ */
.cin-blog-content {
    font-size: 1.06rem;
    line-height: 1.9;
    color: rgba(255,255,255,0.82);
}
.cin-blog-content h1,.cin-blog-content h2,.cin-blog-content h3,
.cin-blog-content h4,.cin-blog-content h5,.cin-blog-content h6 {
    font-family: var(--font-heading);
    color: #fff;
    margin-top: 2.75rem;
    margin-bottom: 1.1rem;
    line-height: 1.18;
    letter-spacing: -0.5px;
}
.cin-blog-content h2 {
    font-size: 1.9rem;
    padding-bottom: 0.75rem;
    border-bottom: 1px solid rgba(255,255,255,0.06);
}
.cin-blog-content h3 { font-size: 1.5rem; }
.cin-blog-content h4 { font-size: 1.2rem; color: rgba(255,255,255,0.9); }
.cin-blog-content p { margin-bottom: 1.6rem; color: rgba(255,255,255,0.78); }
.cin-blog-content a {
    color: var(--secondary);
    text-decoration: underline;
    text-decoration-color: rgba(6,182,212,0.35);
    transition: color 0.3s, text-decoration-color 0.3s;
}
.cin-blog-content a:hover { color: #fff; text-decoration-color: var(--secondary); }
.cin-blog-content img {
    width: 100%; height: auto;
    border-radius: 16px;
    margin: 2rem 0;
    border: 1px solid rgba(255,255,255,0.07);
    box-shadow: 0 20px 60px rgba(0,0,0,0.3);
}
.cin-blog-content ul,.cin-blog-content ol {
    padding-left: 1.6rem;
    margin-bottom: 1.6rem;
    color: rgba(255,255,255,0.78);
}
.cin-blog-content ul { list-style: none; }
.cin-blog-content ul li {
    position: relative;
    padding-left: 1.2rem;
    margin-bottom: 0.6rem;
}
.cin-blog-content ul li::before {
    content: '';
    position: absolute;
    left: 0; top: 0.65em;
    width: 5px; height: 5px;
    border-radius: 50%;
    background: var(--secondary);
}
.cin-blog-content ol { list-style: decimal; }
.cin-blog-content ol li { margin-bottom: 0.6rem; }
.cin-blog-content blockquote {
    border-left: 3px solid var(--secondary);
    padding: 1.5rem 2rem;
    margin: 2.5rem 0;
    background: rgba(6,182,212,0.04);
    border-radius: 0 16px 16px 0;
    color: rgba(255,255,255,0.75);
    font-style: italic;
    font-size: 1.1rem;
    line-height: 1.8;
    position: relative;
}
.cin-blog-content blockquote::before {
    content: '\201C';
    font-size: 4rem; line-height: 1;
    color: var(--secondary); opacity: 0.25;
    position: absolute;
    top: 0.25rem; left: 1.5rem;
    font-family: Georgia, serif;
}
.cin-blog-content pre {
    background: rgba(0,0,0,0.4);
    border: 1px solid rgba(255,255,255,0.07);
    border-radius: 16px;
    padding: 1.75rem;
    margin: 2rem 0;
    overflow-x: auto;
    font-family: 'JetBrains Mono','Courier New',monospace;
    font-size: 0.88rem;
    line-height: 1.7;
    position: relative;
}
.cin-blog-content pre::before {
    content: '';
    position: absolute;
    top: 0; left: 0; right: 0;
    height: 1px;
    background: linear-gradient(90deg, transparent, rgba(6,182,212,0.3), transparent);
}
.cin-blog-content code {
    font-family: 'JetBrains Mono','Courier New',monospace;
    background: rgba(6,182,212,0.08);
    border: 1px solid rgba(6,182,212,0.15);
    border-radius: 6px;
    font-size: 0.88em;
    color: var(--secondary);
    padding: 0.15rem 0.5rem;
}
.cin-blog-content pre code {
    padding: 0; background: transparent; border: none;
    color: rgba(255,255,255,0.85); font-size: 1em;
}
.cin-blog-content table {
    width: 100%; border-collapse: collapse;
    margin: 2rem 0; font-size: 0.95rem;
    border-radius: 16px; overflow: hidden;
    border: 1px solid rgba(255,255,255,0.06);
}
.cin-blog-content th {
    background: rgba(79,70,229,0.1); color: #fff;
    padding: 0.9rem 1.2rem; text-align: left;
    border-bottom: 1px solid rgba(255,255,255,0.08);
    font-size: 0.85rem; text-transform: uppercase; letter-spacing: 1px;
}
.cin-blog-content td {
    padding: 0.8rem 1.2rem;
    border-bottom: 1px solid rgba(255,255,255,0.04);
    color: rgba(255,255,255,0.72);
}
.cin-blog-content tr:last-child td { border-bottom: none; }
.cin-blog-content tr:hover td { background: rgba(255,255,255,0.02); }
.cin-blog-content hr {
    border: none; height: 1px;
    background: linear-gradient(90deg, transparent, rgba(255,255,255,0.08), transparent);
    margin: 3rem 0;
}

/* ══════════════════════════════════════════════════
   TAGS
══════════════════════════════════════════════════ */
.blog-tags-row {
    display: flex; align-items: center; flex-wrap: wrap;
    gap: 0.5rem; margin-top: 2.5rem;
    padding: 1.5rem 2rem;
    background: rgba(255,255,255,0.02);
    border: 1px solid rgba(255,255,255,0.06);
    border-radius: 16px;
}
.blog-tags-label {
    font-size: 0.78rem; text-transform: uppercase;
    letter-spacing: 2px; color: var(--text-muted);
    margin-right: 0.5rem; white-space: nowrap;
}
.blog-tags-label i { color: var(--secondary); margin-right: 0.3rem; }

/* ══════════════════════════════════════════════════
   SHARE SECTION
══════════════════════════════════════════════════ */
.blog-share-section {
    margin-top: 2rem;
    display: flex; align-items: center;
    flex-wrap: wrap; gap: 1.5rem;
    justify-content: space-between;
}
.blog-share-label {
    display: flex; align-items: center;
    gap: 1rem; flex-shrink: 0;
}
.blog-share-icon-wrap {
    width: 44px; height: 44px;
    border-radius: 12px;
    background: linear-gradient(135deg, rgba(79,70,229,0.15), rgba(6,182,212,0.15));
    border: 1px solid rgba(255,255,255,0.08);
    display: flex; align-items: center; justify-content: center;
    font-size: 1rem; color: var(--secondary);
}
.blog-share-title { font-weight: 700; font-size: 0.95rem; color: #fff; line-height: 1.2; }
.blog-share-sub { font-size: 0.8rem; color: var(--text-muted); }
.blog-share-btns { display: flex; flex-wrap: wrap; gap: 0.6rem; }
.blog-share-btn {
    display: inline-flex; align-items: center; gap: 0.5rem;
    padding: 0.55rem 1.1rem; border-radius: 100px;
    font-size: 0.82rem; font-weight: 600;
    text-decoration: none; border: 1px solid transparent;
    cursor: pointer; transition: all 0.3s cubic-bezier(0.16,1,0.3,1);
    background: none; font-family: inherit;
}
.blog-share-btn--fb { background: rgba(24,119,242,0.1); border-color: rgba(24,119,242,0.2); color: #4A90FF; }
.blog-share-btn--fb:hover { background: rgba(24,119,242,0.22); color: #fff; transform: translateY(-2px); }
.blog-share-btn--tw { background: rgba(29,161,242,0.1); border-color: rgba(29,161,242,0.2); color: #1DA1F2; }
.blog-share-btn--tw:hover { background: rgba(29,161,242,0.22); color: #fff; transform: translateY(-2px); }
.blog-share-btn--li { background: rgba(0,119,181,0.1); border-color: rgba(0,119,181,0.2); color: #0A91C1; }
.blog-share-btn--li:hover { background: rgba(0,119,181,0.22); color: #fff; transform: translateY(-2px); }
.blog-share-btn--copy { background: rgba(255,255,255,0.04); border-color: rgba(255,255,255,0.1); color: var(--text-muted); }
.blog-share-btn--copy:hover { background: rgba(255,255,255,0.1); border-color: rgba(255,255,255,0.2); color: #fff; transform: translateY(-2px); }

/* ══════════════════════════════════════════════════
   SIDEBAR
══════════════════════════════════════════════════ */
.blog-sidebar-sticky { position: sticky; top: 100px; }

.blog-meta-card { text-align: center; margin-bottom: 2rem; padding: 2rem !important; }
.blog-meta-card__icon { display: flex; justify-content: center; margin-bottom: 0.85rem; }
.blog-meta-card__title {
    font-size: 0.85rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 2px;
    margin-bottom: 1.5rem; color: rgba(255,255,255,0.6);
}
.blog-meta-list { list-style: none; padding: 0; margin: 0; text-align: left; }
.blog-meta-list li {
    display: flex; align-items: center; gap: 0.75rem;
    padding: 0.6rem 0;
    border-bottom: 1px solid rgba(255,255,255,0.04);
    font-size: 0.88rem; color: rgba(255,255,255,0.65);
}
.blog-meta-list li:last-child { border-bottom: none; }
.blog-meta-list a { color: var(--secondary); text-decoration: none; transition: color 0.2s; }
.blog-meta-list a:hover { color: #fff; }
.blog-meta-list__icon {
    width: 28px; height: 28px;
    border-radius: 8px;
    background: rgba(6,182,212,0.08);
    border: 1px solid rgba(6,182,212,0.12);
    display: flex; align-items: center; justify-content: center;
    font-size: 0.75rem; color: var(--secondary); flex-shrink: 0;
}

.blog-sidebar-section-title {
    font-size: 0.85rem; font-weight: 700;
    text-transform: uppercase; letter-spacing: 2px;
    color: rgba(255,255,255,0.6);
    margin-bottom: 1.5rem;
    display: flex; align-items: center;
}

.blog-related-list { display: flex; flex-direction: column; gap: 0; }
.blog-related-item {
    display: flex; gap: 0.9rem;
    align-items: flex-start;
    padding: 0.9rem 0;
    border-bottom: 1px solid rgba(255,255,255,0.05);
    text-decoration: none; transition: all 0.3s;
}
.blog-related-item:last-child { border-bottom: none; padding-bottom: 0; }
.blog-related-item:hover .blog-related-title { color: var(--secondary); }
.blog-related-item:hover .blog-related-img { transform: scale(1.05); }
.blog-related-img-wrap {
    width: 72px; height: 56px;
    border-radius: 10px; overflow: hidden;
    flex-shrink: 0; border: 1px solid rgba(255,255,255,0.06);
}
.blog-related-img { width: 100%; height: 100%; object-fit: cover; transition: transform 0.4s ease; }
.blog-related-img-placeholder {
    width: 72px; height: 56px; border-radius: 10px;
    background: linear-gradient(135deg, rgba(79,70,229,0.1), rgba(6,182,212,0.07));
    border: 1px solid rgba(255,255,255,0.06);
    display: flex; align-items: center; justify-content: center;
    color: rgba(255,255,255,0.15); flex-shrink: 0;
}
.blog-related-body { display: flex; flex-direction: column; gap: 0.2rem; min-width: 0; }
.blog-related-cat { font-size: 0.68rem; text-transform: uppercase; letter-spacing: 2px; color: var(--secondary); font-weight: 600; }
.blog-related-title {
    font-size: 0.88rem; font-weight: 600;
    color: rgba(255,255,255,0.85); line-height: 1.35;
    transition: color 0.3s;
    display: -webkit-box; -webkit-line-clamp: 2; -webkit-box-orient: vertical; overflow: hidden;
}
.blog-related-date { font-size: 0.73rem; color: rgba(255,255,255,0.3); }

.blog-newsletter-card { text-align: center; padding: 2rem !important; }
.blog-newsletter-icon { display: flex; justify-content: center; margin-bottom: 0.85rem; }
.blog-newsletter-text { color: var(--text-muted); font-size: 0.85rem; line-height: 1.7; margin: 0.5rem 0 1.25rem; }
.blog-newsletter-form { display: flex; flex-direction: column; gap: 0.6rem; }
.blog-newsletter-btn { width: 100%; justify-content: center; padding: 0.8rem !important; gap: 0.5rem; }

/* ══════════════════════════════════════════════════
   RESPONSIVE
══════════════════════════════════════════════════ */
@media (max-width: 1060px) {
    .cin-blog-show-layout { grid-template-columns: 1fr; }
    .blog-sidebar-sticky { position: static; }
    .cin-sidebar {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(280px, 1fr));
        gap: 1.5rem; align-items: start;
    }
    .cin-sidebar .cin-glass-panel { margin-bottom: 0; }
}
@media (max-width: 640px) {
    .blog-show-title { letter-spacing: -1px; }
    .cin-blog-content { font-size: 0.97rem; }
    .cin-blog-content h2 { font-size: 1.5rem; }
    .cin-blog-content h3 { font-size: 1.2rem; }
    .blog-share-section { flex-direction: column; align-items: flex-start; }
    .cin-sidebar { grid-template-columns: 1fr; }
    .blog-hero-meta { gap: 0.5rem; }
}
</style>
@endpush

@push('scripts')
<script>
document.addEventListener('DOMContentLoaded', function () {

    /* ── Reading Progress Bar ── */
    const progressBar = document.getElementById('blog-progress-bar');
    const article = document.getElementById('blog-article');
    if (progressBar && article) {
        window.addEventListener('scroll', function () {
            const articleTop = article.getBoundingClientRect().top + window.scrollY;
            const scrolled = window.scrollY + window.innerHeight - articleTop;
            const progress = Math.min(Math.max(scrolled / article.offsetHeight * 100, 0), 100);
            progressBar.style.width = progress + '%';
        }, { passive: true });
    }

    /* ── Estimated Read Time ── */
    const content = document.getElementById('blog-content');
    if (content) {
        const words = content.innerText.trim().split(/\s+/).length;
        const readTime = Math.max(1, Math.ceil(words / 220));
        const badge = document.getElementById('read-time-value');
        const sidebar = document.querySelector('.read-time-sidebar');
        if (badge) badge.textContent = readTime;
        if (sidebar) sidebar.textContent = readTime;
    }

    /* ── Copy Link Button ── */
    const copyBtn = document.getElementById('copy-link-btn');
    if (copyBtn) {
        copyBtn.addEventListener('click', function () {
            navigator.clipboard.writeText(window.location.href).then(() => {
                const span = copyBtn.querySelector('span');
                const icon = copyBtn.querySelector('i');
                const origText = span.textContent;
                const origClass = icon.className;
                span.textContent = 'Copied!';
                icon.className = 'fa fa-check';
                copyBtn.style.borderColor = 'rgba(6,182,212,0.4)';
                copyBtn.style.color = 'var(--secondary)';
                setTimeout(() => {
                    span.textContent = origText;
                    icon.className = origClass;
                    copyBtn.style.borderColor = '';
                    copyBtn.style.color = '';
                }, 2200);
            });
        });
    }

});
</script>
@endpush
