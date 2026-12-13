@props([
    'name' => 'code',
    'class' => 'w-6 h-6',
    'size' => 24,
])

@php
    $icon = strtolower(trim($name));
    // Map common service slugs & aliases
    $map = [
        'custom-website-development' => 'code',
        'ecommerce-solutions' => 'ecommerce',
        'mobile-app-development' => 'mobile',
        'uiux-design' => 'design',
        'content-management-systems' => 'cms',
        'seo-digital-marketing' => 'seo',
        'fa-code' => 'code',
        'fa-shopping-cart' => 'ecommerce',
        'fa-mobile-screen' => 'mobile',
        'fa-paint-brush' => 'design',
        'fa-database' => 'cms',
        'fa-chart-line' => 'seo',
    ];
    $icon = $map[$icon] ?? $icon;
@endphp

<svg xmlns="http://www.w3.org/2000/svg" 
     viewBox="0 0 24 24" 
     fill="none" 
     stroke="currentColor" 
     stroke-width="1.8" 
     stroke-linecap="round" 
     stroke-linejoin="round" 
     width="{{ $size }}" 
     height="{{ $size }}" 
     {{ $attributes->merge(['class' => 'cin-svg-icon ' . $class]) }}
     aria-hidden="true">

    @switch($icon)
        {{-- Custom Website Development / Code --}}
        @case('code')
        @case('web')
        @case('website')
            <rect x="2" y="3" width="20" height="18" rx="3" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <path d="M2 8h20" stroke="currentColor" />
            <circle cx="5" cy="5.5" r="0.75" fill="currentColor" />
            <circle cx="7.5" cy="5.5" r="0.75" fill="currentColor" />
            <circle cx="10" cy="5.5" r="0.75" fill="currentColor" />
            <path d="M8 12l-2.5 2.5L8 17" stroke="currentColor" stroke-width="2" />
            <path d="M16 12l2.5 2.5L16 17" stroke="currentColor" stroke-width="2" />
            <path d="M13 11.5l-2 6" stroke="currentColor" stroke-width="2" />
            @break

        {{-- E-commerce Solutions / Shopping Bag & Cart --}}
        @case('ecommerce')
        @case('cart')
        @case('shop')
            <path d="M5 8h14l-1.5 12a2 2 0 0 1-2 1.8H8.5a2 2 0 0 1-2-1.8L5 8z" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <path d="M9 10V6a3 3 0 0 1 6 0v4" stroke="currentColor" />
            <path d="M10 14h4" stroke="currentColor" stroke-width="2" />
            <path d="M12 12v4" stroke="currentColor" stroke-width="2" />
            <circle cx="17.5" cy="5" r="1.5" fill="currentColor" />
            @break

        {{-- Mobile App Development --}}
        @case('mobile')
        @case('app')
            <rect x="6" y="2" width="12" height="20" rx="3" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <path d="M10 5h4" stroke="currentColor" />
            <rect x="8.5" y="8.5" width="2.5" height="2.5" rx="0.6" stroke="currentColor" fill="currentColor" fill-opacity="0.2" />
            <rect x="13" y="8.5" width="2.5" height="2.5" rx="0.6" stroke="currentColor" fill="currentColor" fill-opacity="0.2" />
            <rect x="8.5" y="13" width="2.5" height="2.5" rx="0.6" stroke="currentColor" fill="currentColor" fill-opacity="0.2" />
            <rect x="13" y="13" width="2.5" height="2.5" rx="0.6" stroke="currentColor" fill="currentColor" fill-opacity="0.2" />
            <path d="M10.5 18.5h3" stroke="currentColor" stroke-width="2" />
            @break

        {{-- UI/UX Design --}}
        @case('design')
        @case('uiux')
        @case('palette')
            <rect x="3" y="3" width="12" height="12" rx="2.5" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <path d="M8 8h10a2 2 0 0 1 2 2v10a2 2 0 0 1-2 2H8" stroke="currentColor" />
            <circle cx="9" cy="9" r="1.5" fill="currentColor" />
            <path d="M14 14l-3 3v3h3l3-3-3-3z" stroke="currentColor" fill="currentColor" fill-opacity="0.2" />
            <path d="M16 12l2 2" stroke="currentColor" />
            @break

        {{-- Custom CMS Development --}}
        @case('cms')
        @case('database')
            <rect x="3" y="3" width="18" height="18" rx="3" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <path d="M9 3v18" stroke="currentColor" />
            <circle cx="6" cy="6.5" r="1" fill="currentColor" />
            <circle cx="6" cy="12" r="1" fill="currentColor" />
            <circle cx="6" cy="17.5" r="1" fill="currentColor" />
            <rect x="12" y="6" width="6" height="4" rx="1" stroke="currentColor" fill="currentColor" fill-opacity="0.15" />
            <rect x="12" y="13" width="6" height="5" rx="1" stroke="currentColor" fill="currentColor" fill-opacity="0.15" />
            @break

        {{-- SEO & Digital Marketing --}}
        @case('seo')
        @case('marketing')
        @case('chart')
            <circle cx="10.5" cy="10.5" r="6.5" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <path d="M15.5 15.5L21 21" stroke="currentColor" stroke-width="2" />
            <path d="M7 12l2.5-2.5 2 2 3-3" stroke="currentColor" stroke-width="1.8" />
            <path d="M11.5 8.5H14.5V11.5" stroke="currentColor" stroke-width="1.8" />
            @break

        {{-- Precision (Core Value) --}}
        @case('precision')
        @case('target')
            <circle cx="12" cy="12" r="9" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <circle cx="12" cy="12" r="5" stroke="currentColor" />
            <circle cx="12" cy="12" r="1.8" fill="currentColor" />
            <path d="M12 2v3M12 19v3M2 12h3M19 12h3" stroke="currentColor" stroke-width="1.8" />
            @break

        {{-- Innovation (Core Value) --}}
        @case('innovation')
        @case('rocket')
            <path d="M12 2.5C7.5 4 5 9.5 5 15l3 3 2.5-2.5L12 17l1.5-1.5L16 18l3-3c0-5.5-2.5-11-7-12.5z" stroke="currentColor" fill="currentColor" fill-opacity="0.08" />
            <circle cx="12" cy="9" r="1.75" stroke="currentColor" fill="currentColor" />
            <path d="M5 15L2.5 17.5 4 20l3.5-1" stroke="currentColor" />
            <path d="M19 15l2.5 2.5L20 20l-3.5-1" stroke="currentColor" />
            <path d="M10 18l2 3.5 2-3.5" stroke="currentColor" />
            @break

        {{-- Partnership (Core Value) --}}
        @case('partnership')
        @case('handshake')
            <path d="M11 15l-4-4a2 2 0 0 1 0-2.8l1-1a2 2 0 0 1 2.8 0L13 9.4" stroke="currentColor" />
            <path d="M13 9l4-4a2 2 0 0 1 2.8 0l1 1a2 2 0 0 1 0 2.8L16 13" stroke="currentColor" />
            <path d="M7 11L3 15a2 2 0 0 0 0 2.8l1.2 1.2a2 2 0 0 0 2.8 0L12 14" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <path d="M17 13l4 4a2 2 0 0 1 0 2.8l-1.2 1.2a2 2 0 0 1-2.8 0L12 16" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <circle cx="12" cy="12" r="1.2" fill="currentColor" />
            @break

        {{-- Performance (Core Value) / Lightning --}}
        @case('performance')
        @case('lightning')
            <path d="M13 2L4 13.5h7L10 22l10-12h-7l2-8z" stroke="currentColor" stroke-width="1.8" fill="currentColor" fill-opacity="0.15" />
            @break

        {{-- Location Pin (Contact) --}}
        @case('location')
        @case('pin')
            <path d="M12 2a7 7 0 0 0-7 7c0 5.2 7 13 7 13s7-7.8 7-13a7 7 0 0 0-7-7z" stroke="currentColor" fill="currentColor" fill-opacity="0.08" />
            <circle cx="12" cy="9" r="2.5" stroke="currentColor" fill="currentColor" />
            @break

        {{-- Email Envelope (Contact) --}}
        @case('email')
        @case('mail')
            <rect x="3" y="4" width="18" height="16" rx="3" stroke="currentColor" fill="currentColor" fill-opacity="0.06" />
            <path d="M3.5 6.5l8.5 6 8.5-6" stroke="currentColor" />
            @break

        {{-- Phone Receiver (Contact) --}}
        @case('phone')
        @case('call')
            <path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92z" stroke="currentColor" fill="currentColor" fill-opacity="0.08" />
            @break

        {{-- Quick Response / Fast Turnaround (Contact) --}}
        @case('quick-response')
        @case('turnaround')
            <circle cx="12" cy="12" r="9" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <path d="M12 7v5l3 2" stroke="currentColor" />
            <path d="M13 2.5l-2.5 4h3l-2.5 4" stroke="currentColor" stroke-width="2" />
            @break

        {{-- Newsletter / Broadcast (Blog) --}}
        @case('newsletter')
        @case('broadcast')
            <path d="M22 2L11 13" stroke="currentColor" stroke-width="2" />
            <path d="M22 2l-7 20-4-9-9-4 20-7z" stroke="currentColor" fill="currentColor" fill-opacity="0.1" />
            @break

        {{-- Article / Document / Info (Blog) --}}
        @case('article')
        @case('document')
        @case('info')
            <path d="M14 2H6a2 2 0 0 0-2 2v16a2 2 0 0 0 2 2h12a2 2 0 0 0 2-2V8z" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <path d="M14 2v6h6" stroke="currentColor" />
            <path d="M8 13h8M8 17h6" stroke="currentColor" />
            @break

        {{-- Star (Rating, Homepage) --}}
        @case('star')
            <path d="M12 2l3.09 6.26L22 9.27l-5 4.87 1.18 6.88L12 17.77l-6.18 3.25L7 14.14 2 9.27l6.91-1.01L12 2z" 
                  stroke="currentColor" 
                  fill="currentColor" />
            @break

        {{-- 3D Viewport Cube / Holographic Prism (Cinematic Viewport & Portfolio Placeholder) --}}
        @case('cube-3d')
        @case('viewport')
        @case('placeholder')
            <path d="M12 2.5l8 4.6v9.8l-8 4.6-8-4.6V7.1l8-4.6z" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <path d="M12 21.5V12" stroke="currentColor" />
            <path d="M20 7.1L12 12 4 7.1" stroke="currentColor" />
            <circle cx="12" cy="12" r="1.5" fill="currentColor" />
            @break

        {{-- Fallback Sparkle / Cube --}}
        @default
            <rect x="3" y="3" width="18" height="18" rx="3" stroke="currentColor" fill="currentColor" fill-opacity="0.05" />
            <path d="M12 7v10M7 12h10" stroke="currentColor" />
    @endswitch
</svg>
