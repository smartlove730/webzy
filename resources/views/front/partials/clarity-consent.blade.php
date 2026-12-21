@if (request()->routeIs('home', 'about', 'services', 'services.show', 'portfolio', 'portfolio.show', 'portfolio.case-study', 'blog', 'blog.show', 'faqs', 'privacy'))
    <section data-webzy-clarity hidden aria-label="Analytics preferences" style="padding:12px 20px;text-align:center;background:#101828;color:#fff">
        @unless (request()->routeIs('privacy'))
            <div data-analytics-choices hidden>
                <p>Optional analytics: Microsoft Clarity can measure how you use our public pages. <a href="{{ route('privacy') }}" style="text-decoration:underline">Privacy policy</a></p>
                <button type="button" data-analytics-allow style="padding:8px;text-decoration:underline">Allow analytics</button>
                <button type="button" data-analytics-deny style="padding:8px;text-decoration:underline">Decline analytics</button>
            </div>
        @else
            <div data-analytics-choices hidden>
                <p>Manage optional Microsoft Clarity analytics on Webzy’s public pages.</p>
                <button type="button" data-analytics-allow style="padding:8px;text-decoration:underline">Allow analytics</button>
                <button type="button" data-analytics-deny style="padding:8px;text-decoration:underline">Decline analytics</button>
            </div>
        @endunless
        <button type="button" data-analytics-settings style="padding:8px;text-decoration:underline">Analytics preferences</button>
    </section>
    <script src="{{ asset('js/webzy-clarity.js') }}" defer></script>
@endif
