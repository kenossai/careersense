@props([
    'title' => null,
    'description' => config('careersense.description'),
])

@php
    $theme = fn (string $path): string => asset('themes/careersense/'.$path);
@endphp

<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
    <head>
        <meta charset="UTF-8">
        <meta http-equiv="X-UA-Compatible" content="IE=edge">
        <meta name="viewport" content="width=device-width, initial-scale=1">
        <meta name="description" content="{{ $description }}">
        <meta name="csrf-token" content="{{ csrf_token() }}">

        <title>{{ $title ? $title.' | '.config('careersense.name') : config('careersense.name').' | '.config('careersense.tagline') }}</title>

        <meta property="og:site_name" content="{{ config('careersense.name') }}">
        <meta property="og:title" content="{{ $title ?? config('careersense.name') }}">
        <meta property="og:description" content="{{ $description }}">
        <meta property="og:type" content="website">

        <link rel="shortcut icon" type="image/png" href="{{ $theme('img/favicon.png') }}">
        <link rel="stylesheet" href="{{ $theme('css/bootstrap.min.css') }}">
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css" crossorigin="anonymous" referrerpolicy="no-referrer">
        <link rel="stylesheet" href="{{ $theme('css/animate.css') }}">
        <link rel="stylesheet" href="{{ $theme('css/magnific-popup.css') }}">
        <link rel="stylesheet" href="{{ $theme('css/meanmenu.css') }}">
        <link rel="stylesheet" href="{{ $theme('css/swiper-bundle.min.css') }}">
        <link rel="stylesheet" href="{{ $theme('css/nice-select.css') }}">
        <link rel="stylesheet" href="{{ $theme('css/main.css') }}">
        <link rel="stylesheet" href="{{ asset('themes/careersense/css/careersense.css') }}">
    </head>
    <body class="body-bg-1">

        <div class="preloader is-loading">
            <div class="preloader-inner">
                <div class="preloader-ball-wrap">
                    <div class="preloader-ball-inner-wrap">
                        <div class="preloader-ball-inner">
                            <div class="preloader-ball"></div>
                        </div>
                        <div class="preloader-ball-shadow"></div>
                    </div>
                    <div id="weave-anim" class="preloader-text">Loading...</div>
                </div>
            </div>
            <div class="preloader-overlay"></div>
        </div>

        <button id="back-top" class="back-to-top" aria-label="Back to top">
            <i class="fa-solid fa-arrow-up"></i>
        </button>

        <div class="mouseCursor cursor-outer"></div>
        <div class="mouseCursor cursor-inner"></div>

        @include('careersense.partials.offcanvas')
        @include('careersense.partials.header')

        <div id="smooth-wrapper">
            <div id="smooth-content">

                {{ $slot }}

                @include('careersense.partials.footer')

            </div>
        </div>

        <script src="{{ $theme('js/jquery-3.7.1.min.js') }}"></script>
        <script src="{{ $theme('js/viewport.jquery.js') }}"></script>
        <script src="{{ $theme('js/bootstrap.bundle.min.js') }}"></script>
        <script src="{{ $theme('js/gsap.min.js') }}"></script>
        <script src="{{ $theme('js/ScrollTrigger.min.js') }}"></script>
        <script src="{{ $theme('js/ScrollSmoother.min.js') }}"></script>
        <script src="{{ $theme('js/ScrollToPlugin.min.js') }}"></script>
        <script src="{{ $theme('js/SplitText.min.js') }}"></script>
        <script src="{{ $theme('js/TextPlugin.js') }}"></script>
        <script src="{{ $theme('js/jquery.nice-select.min.js') }}"></script>
        <script src="{{ $theme('js/jquery.waypoints.js') }}"></script>
        <script src="{{ $theme('js/jquery.counterup.min.js') }}"></script>
        <script src="{{ $theme('js/swiper-bundle.min.js') }}"></script>
        <script src="{{ $theme('js/jquery.meanmenu.min.js') }}"></script>
        <script src="{{ $theme('js/jquery.magnific-popup.min.js') }}"></script>
        <script src="{{ $theme('js/wow.min.js') }}"></script>
        <script src="{{ $theme('js/main.js') }}"></script>
    @stack('scripts')
    </body>
</html>
