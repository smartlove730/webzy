@php
    use App\Models\Menu;
    use App\Models\Setting;
    use App\Models\ThemeSetting;

    $menu = Menu::where('location', 'header')->with(['items' => function($q) {
        $q->orderBy('order');
    }])->first();
    $settings = $settings ?? Setting::pluck('value', 'key')->toArray();
    $theme = $theme ?? ThemeSetting::first();
    $menuItems = $menu ? $menu->items->where('parent_id', null)->sortBy('order') : collect();

    if (!function_exists('isHeaderUrlActive')) {
        function isHeaderUrlActive($url) {
            if (empty($url) || $url === '#') {
                return false;
            }
            if (str_starts_with($url, 'http://') || str_starts_with($url, 'https://')) {
                $parsed = parse_url($url);
                if (isset($parsed['host']) && $parsed['host'] !== request()->getHost()) {
                    return false;
                }
                $url = $parsed['path'] ?? '/';
            }
            $path = trim(parse_url($url, PHP_URL_PATH) ?? '', '/');
            if ($path === '') {
                return request()->is('/') || request()->path() === '' || request()->path() === '/';
            }
            return request()->is($path) || request()->is($path . '/*');
        }
    }
@endphp

<header class="header site-header" id="site-header">
    <div class="container navbar">
        <div class="brand">
            <a href="{{ route('home') }}" class="brand-link" aria-label="{{ $settings['site_title'] ?? config('app.name', 'Webzy') }}">
                @if($theme && $theme->logo_path)
                    <img src="{{ ($homepageLogo ?? asset('storage/'.$theme->logo_path)) }}"
                         alt="{{ $settings['site_title'] ?? config('app.name', 'Webzy') }}"
                         class="header-logo"
                         width="946"
                         height="235"
                         loading="eager"
                         decoding="async"
                         onerror="this.style.display='none'; var fb = this.parentElement.querySelector('.brand-text'); if(fb) fb.style.display='inline-flex';">
                    <span class="brand-text" style="display:none;">Web<span class="brand-accent">zy</span></span>
                @else
                    <span class="brand-text">Web<span class="brand-accent">zy</span></span>
                @endif
            </a>
        </div>

        <nav class="nav-links" aria-label="Main Navigation">
            @foreach($menuItems as $item)
                @php
                    $hasChildren = $item->children && $item->children->count() > 0;
                    $isItemActive = isHeaderUrlActive($item->url);
                    if (!$isItemActive && $hasChildren) {
                        $isItemActive = $item->children->contains(function($child) {
                            return isHeaderUrlActive($child->url);
                        });
                    }
                @endphp
                <div class="nav-item {{ $hasChildren ? 'has-dropdown' : '' }} {{ $isItemActive ? 'active' : '' }}">
                    <a href="{{ url($item->url) }}" class="nav-link {{ $isItemActive ? 'active' : '' }}">
                        <span>{{ $item->title }}</span>
                        @if($hasChildren)
                            <i class="fa fa-chevron-down nav-chevron" aria-hidden="true"></i>
                        @endif
                    </a>
                    @if($hasChildren)
                        <ul class="dropdown-menu" role="menu">
                            @foreach($item->children->sortBy('order') as $child)
                                @php $isChildActive = isHeaderUrlActive($child->url); @endphp
                                <li role="none">
                                    <a href="{{ url($child->url) }}"
                                       class="dropdown-item {{ $isChildActive ? 'active' : '' }}"
                                       role="menuitem"
                                       @if(str_starts_with($child->url, 'http')) target="_blank" rel="noopener noreferrer" @endif>
                                        <span class="dropdown-dot" aria-hidden="true"></span>
                                        <span class="dropdown-title">{{ $child->title }}</span>
                                    </a>
                                </li>
                            @endforeach
                        </ul>
                    @endif
                </div>
            @endforeach
        </nav>

        <div class="header-actions">
            <a href="{{ url('/contact-us') }}" class="btn-header-cta {{ request()->is('contact-us*') ? 'is-active' : '' }}">
                <span>Get Started</span>
                <i class="fa fa-arrow-right header-cta-icon" aria-hidden="true"></i>
            </a>

            <button class="mobile-toggle" id="header-mobile-toggle" aria-label="Toggle navigation" aria-expanded="false" aria-controls="header-mobile-nav">
                <span class="hamburger-bar bar-1"></span>
                <span class="hamburger-bar bar-2"></span>
                <span class="hamburger-bar bar-3"></span>
            </button>
        </div>
    </div>

    <!-- Mobile Navigation Drawer -->
    <div class="mobile-nav" id="header-mobile-nav" aria-hidden="true">
        <div class="mobile-nav-inner">
            <div class="mobile-menu-list">
                @foreach($menuItems as $item)
                    @php
                        $hasChildren = $item->children && $item->children->count() > 0;
                        $isItemActive = isHeaderUrlActive($item->url);
                        if (!$isItemActive && $hasChildren) {
                            $isItemActive = $item->children->contains(function($child) {
                                return isHeaderUrlActive($child->url);
                            });
                        }
                    @endphp
                    <div class="mobile-nav-item {{ $hasChildren ? 'has-submenu' : '' }} {{ $isItemActive ? 'active' : '' }}">
                        <div class="mobile-nav-row">
                            <a href="{{ $hasChildren ? 'javascript:void(0)' : url($item->url) }}"
                               class="mobile-nav-link {{ $isItemActive ? 'active' : '' }}"
                               @if($hasChildren) onclick="toggleMobileSubmenu(this)" @endif>
                                <span>{{ $item->title }}</span>
                            </a>
                            @if($hasChildren)
                                <button type="button" class="mobile-submenu-toggle {{ $isItemActive ? 'open' : '' }}" onclick="toggleMobileSubmenu(this)" aria-label="Toggle {{ $item->title }} submenu">
                                    <i class="fa fa-chevron-down" aria-hidden="true"></i>
                                </button>
                            @endif
                        </div>
                        @if($hasChildren)
                            <div class="mobile-submenu {{ $isItemActive ? 'open' : '' }}">
                                @foreach($item->children->sortBy('order') as $child)
                                    @php $isChildActive = isHeaderUrlActive($child->url); @endphp
                                    <a href="{{ url($child->url) }}"
                                       class="mobile-sub-link {{ $isChildActive ? 'active' : '' }}"
                                       @if(str_starts_with($child->url, 'http')) target="_blank" rel="noopener noreferrer" @endif>
                                        <span class="mobile-sub-dot" aria-hidden="true"></span>
                                        <span>{{ $child->title }}</span>
                                    </a>
                                @endforeach
                            </div>
                        @endif
                    </div>
                @endforeach
            </div>

            <div class="mobile-nav-footer">
                <a href="{{ url('/contact-us') }}" class="btn btn-primary mobile-cta-btn">
                    <span>Get Started</span>
                    <i class="fa fa-arrow-right" aria-hidden="true"></i>
                </a>
            </div>
        </div>
    </div>
    <div class="mobile-nav-backdrop" id="header-mobile-backdrop" aria-hidden="true"></div>
</header>

<script>
    (function() {
        window.toggleMobileSubmenu = function(trigger) {
            var item = trigger.closest('.mobile-nav-item');
            if (!item) return;
            var submenu = item.querySelector('.mobile-submenu');
            var btn = item.querySelector('.mobile-submenu-toggle');
            if (!submenu) return;
            var isOpen = submenu.classList.contains('open');
            if (isOpen) {
                submenu.classList.remove('open');
                if (btn) btn.classList.remove('open');
            } else {
                submenu.classList.add('open');
                if (btn) btn.classList.add('open');
            }
        };

        function setupHeader() {
            var header = document.getElementById('site-header') || document.getElementById('inner-header') || document.getElementById('main-header') || document.querySelector('.header');
            var toggle = document.getElementById('header-mobile-toggle') || document.querySelector('.mobile-toggle');
            var nav = document.getElementById('header-mobile-nav') || document.querySelector('.mobile-nav');
            var backdrop = document.getElementById('header-mobile-backdrop') || document.querySelector('.mobile-nav-backdrop');

            if (header) {
                var onScroll = function() {
                    header.classList.toggle('scrolled', window.scrollY > 30);
                };
                window.addEventListener('scroll', onScroll, { passive: true });
                onScroll();
            }

            if (toggle && nav) {
                var closeNav = function() {
                    toggle.classList.remove('open');
                    toggle.setAttribute('aria-expanded', 'false');
                    nav.classList.remove('open');
                    nav.setAttribute('aria-hidden', 'true');
                    if (backdrop) {
                        backdrop.classList.remove('open');
                        backdrop.setAttribute('aria-hidden', 'true');
                    }
                    document.body.style.overflow = '';
                };

                var openNav = function() {
                    toggle.classList.add('open');
                    toggle.setAttribute('aria-expanded', 'true');
                    nav.classList.add('open');
                    nav.setAttribute('aria-hidden', 'false');
                    if (backdrop) {
                        backdrop.classList.add('open');
                        backdrop.setAttribute('aria-hidden', 'false');
                    }
                    document.body.style.overflow = 'hidden';
                };

                toggle.addEventListener('click', function(e) {
                    e.stopPropagation();
                    if (nav.classList.contains('open')) {
                        closeNav();
                    } else {
                        openNav();
                    }
                });

                if (backdrop) {
                    backdrop.addEventListener('click', closeNav);
                }

                document.addEventListener('keydown', function(e) {
                    if (e.key === 'Escape' && nav.classList.contains('open')) {
                        closeNav();
                    }
                });

                window.addEventListener('resize', function() {
                    if (window.innerWidth >= 992 && nav.classList.contains('open')) {
                        closeNav();
                    }
                });
            }
        }

        if (document.readyState === 'loading') {
            document.addEventListener('DOMContentLoaded', setupHeader);
        } else {
            setupHeader();
        }
    })();
</script>
