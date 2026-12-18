@props([
    'title' => null,
    'description' => config('bmconnect.description'),
])

@php
    $theme = fn (string $path): string => asset('themes/bmconnect/'.$path);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="utf-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <meta name="description" content="{{ $description }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ? $title.' | '.config('bmconnect.name') : config('bmconnect.name').' | '.config('bmconnect.tagline') }}</title>

        <meta property="og:site_name" content="{{ config('bmconnect.name') }}">
        <meta property="og:title" content="{{ $title ?? config('bmconnect.name') }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:type" content="website">

        <link rel="shortcut icon" type="image/png" href="{{ $theme('images/bmconnect/favicon.png') }}">
        <link rel="preconnect" href="https://fonts.googleapis.com">
        <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
        <link href="https://fonts.googleapis.com/css2?family=Stack+Sans+Headline:wght@200..700&display=swap" rel="stylesheet">
        <link rel="stylesheet" href="{{ $theme('css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="{{ $theme('css/slicknav.min.css') }}">
        <link rel="stylesheet" href="{{ $theme('css/swiper-bundle.min.css') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
        <link rel="stylesheet" href="{{ $theme('css/animate.css') }}">
        <link rel="stylesheet" href="{{ $theme('css/magnific-popup.css') }}">
        <link rel="stylesheet" href="{{ $theme('css/mousecursor.css') }}">
        <link rel="stylesheet" href="{{ $theme('css/custom.css') }}">
        <link rel="stylesheet" href="{{ $theme('css/bmconnect.css') }}">
    </head>
    <body>

        <div class="preloader">
            <div class="loading-container">
                <div class="loading"></div>
                <div id="loading-icon"><img src="{{ $theme('images/loader.svg') }}" alt=""></div>
            </div>
        </div>

        @include('bmconnect.partials.header')

        {{ $slot }}

        @include('bmconnect.partials.footer')

        <script src="{{ $theme('js/jquery.min.js') }}"></script>
        <script src="{{ $theme('js/bootstrap.min.js') }}"></script>
        <script src="{{ $theme('js/jquery.slicknav.js') }}"></script>
        <script src="{{ $theme('js/swiper-bundle.min.js') }}"></script>
        <script src="{{ $theme('js/jquery.waypoints.min.js') }}"></script>
        <script src="{{ $theme('js/counter.min.js') }}"></script>
        <script src="{{ $theme('js/jquery.magnific-popup.min.js') }}"></script>
        <script src="{{ $theme('js/lenis.min.js') }}"></script>
        <script src="{{ $theme('js/parallaxie.js') }}"></script>
        <script src="{{ $theme('js/gsap.min.js') }}"></script>
        <script src="{{ $theme('js/magiccursor.js') }}"></script>
        <script src="{{ $theme('js/SplitText.min.js') }}"></script>
        <script src="{{ $theme('js/ScrollTrigger.min.js') }}"></script>
        <script src="{{ $theme('js/wow.min.js') }}"></script>
        <script src="{{ $theme('js/function.js') }}"></script>
        @stack('scripts')
    </body>
</html>
