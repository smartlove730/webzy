@php
    use App\Models\FooterSection;
    use App\Models\SocialLink;
    use App\Models\Setting;
    use App\Models\ThemeSetting;
    use App\Support\FooterContent;
    $footerSections = FooterSection::with('links')->orderBy('order')->get();
    $socialLinks = SocialLink::orderBy('platform')->get();
    $settings = $settings ?? Setting::pluck('value', 'key')->toArray();
    $theme = $theme ?? ThemeSetting::first();
@endphp

<footer class="footer">
    <div class="container footer-grid">
        @foreach($footerSections as $section)
            @php($sectionKey = strtolower(trim($section->title)))
            <div class="footer-col">
                @if($loop->first && in_array($sectionKey, ['company', 'webzy'], true))
                    <a href="{{ route('home') }}" class="footer-brand" aria-label="{{ $settings['site_title'] ?? config('app.name', 'Webzy') }}">
                        @if($theme && $theme->logo_path)
                            <img src="{{ ($homepageLogo ?? asset('storage/'.$theme->logo_path)) }}"
                                 alt="{{ $settings['site_title'] ?? config('app.name', 'Webzy') }}"
                                 class="footer-logo"
                                 width="946"
                                 height="235"
                                 loading="lazy"
                                 decoding="async"
                                 onerror="this.style.display='none'; var fb = this.parentElement.querySelector('.brand-text'); if(fb) fb.style.display='inline-flex';">
                            <span class="brand-text" style="display:none; font-size:1.45rem;">Web<span class="brand-accent">zy</span></span>
                        @else
                            <span class="brand-text" style="font-size:1.45rem;">Web<span class="brand-accent">zy</span></span>
                        @endif
                    </a>
                @else
                    <h4>{{ $section->title }}</h4>
                @endif
                @if($sectionKey === 'contact')
                    <p>
                        @if(filled($settings['address'] ?? null))
                            {{ $settings['address'] }}<br/>
                        @endif
                        Phone: <a href="tel:{{ $settings['contact_phone'] ?? '' }}">{{ $settings['contact_phone'] ?? '' }}</a><br/>
                        Email: <a href="mailto:{{ $settings['contact_email'] ?? '' }}">{{ $settings['contact_email'] ?? '' }}</a>
                    </p>
                @elseif($section->content)
                    <div>
                        {!! in_array($sectionKey, ['company', 'webzy'], true) ? FooterContent::companyDescription($section->content) : $section->content !!}
                    </div>
                @endif
                @if($section->links->count())
                    <div class="footer-links">
                        @foreach($section->links as $link)
                            {{-- The seeded Careers link has no public page yet. --}}
                            @continue(in_array($link->url, ['careers', '/careers', url('/careers')], true) && !\Illuminate\Support\Facades\Route::has('careers'))
                            <a href="{{ url($sectionKey === 'services' ? FooterContent::serviceLink($link->url) : $link->url) }}">{{ $link->title }}</a>
                        @endforeach
                    </div>
                @endif
            </div>
        @endforeach

        <!-- Newsletter column -->
        <div class="footer-col">
            <h4>Newsletter</h4>
            <p>Subscribe to receive news and updates.</p>
            <form action="{{ route('newsletter.subscribe') }}" method="POST" class="footer-newsletter" data-clarity-mask="true">
                @csrf
                <input type="email" name="email" placeholder="Your email" aria-label="Email address" required>
                <button type="submit">Subscribe</button>
            </form>
        </div>
    </div>

    <div class="footer-bottom">
        <div class="container footer-bottom-inner">
            <div class="footer-copyright">
                &copy; {{ date('Y') }} {{ $settings['site_title'] ?? config('app.name') }}. All rights reserved.
            </div>
            <div class="social-icons">
                @foreach($socialLinks as $link)
                    <a href="{{ $link->url }}" target="_blank" title="{{ $link->platform }}">
                        <i class="fa-brands {{ $link->icon }}"></i>
                    </a>
                @endforeach
            </div>
        </div>
    </div>
</footer>
