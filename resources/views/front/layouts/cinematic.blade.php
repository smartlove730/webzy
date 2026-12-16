<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <link rel="icon" type="image/png" sizes="32x32" href="/WebzyFavicon.png">
    @php
        $settings = $settings ?? \App\Models\Setting::pluck('value', 'key')->toArray();
        $theme = $theme ?? \App\Models\ThemeSetting::first();
        $primary = $theme->primary_color ?? '#4F46E5';
        $secondary = $theme->secondary_color ?? '#06B6D4';
    @endphp
    @include('front.partials.seo')
    <meta name="theme-color" content="#050505">
    <link rel="icon" type="image/png" href="{{ $theme && $theme->favicon_path ? asset('storage/'.$theme->favicon_path) : asset('WebzyFavicon.png') }}">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" rel="stylesheet">

    @vite(['resources/css/app.css', 'resources/css/cinematic.css', 'resources/js/cinematic-pages.js'])

    <style>
        :root { --primary: {{ $primary }}; --secondary: {{ $secondary }}; }
    </style>
    @stack('styles')
</head>
<body>
    {{-- Ambient background --}}
    <div class="ambient-bg" aria-hidden="true">
        <div class="blob blob-1"></div>
        <div class="blob blob-2"></div>
        <div class="blob blob-3"></div>
    </div>
    <div class="noise-overlay" aria-hidden="true"></div>
    <div class="cin-vignette" aria-hidden="true"></div>
    <div id="cursor-glow"></div>

    <div class="cinematic-overlay">
        @include('front.partials.header')

        <main>
            @yield('content')
        </main>

        @include('front.partials.footer')
    </div>

    @stack('scripts')

    <!--Start of Tawk.to Script-->
    <script type="text/javascript">
    var Tawk_API=Tawk_API||{}, Tawk_LoadStart=new Date();
    (function(){
    var s1=document.createElement("script"),s0=document.getElementsByTagName("script")[0];
    s1.async=true;
    s1.src='https://embed.tawk.to/616ed34af7c0440a591efc84/1ficein0j';
    s1.charset='UTF-8';
    s1.setAttribute('crossorigin','*');
    s0.parentNode.insertBefore(s1,s0);
    })();
    </script>
    <!--End of Tawk.to Script-->
    @include('front.partials.clarity-consent')
</body>
</html>
