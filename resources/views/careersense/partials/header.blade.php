@php
    $navigation = [
        ['label' => 'Home', 'route' => 'careersense.home'],
        ['label' => 'About Us', 'route' => 'careersense.about', 'children' => [
            ['label' => 'About Career Sense', 'route' => 'careersense.about'],
            ['label' => 'Our Leadership', 'route' => 'careersense.leadership'],
            ['label' => 'Our Impact', 'route' => 'careersense.impact'],
        ]],
        ['label' => 'What We Do', 'route' => 'careersense.what-we-do'],
        ['label' => 'Programs', 'route' => 'careersense.programs'],
        ['label' => 'Get Involved', 'route' => 'careersense.get-involved'],
        ['label' => 'Contact', 'route' => 'careersense.contact'],
    ];
@endphp

<header id="header-sticky" class="header-1">
    <div class="container">
        <div class="mega-menu-wrapper">
            <div class="header-main">
                <a href="{{ route('careersense.home') }}" class="logo">
                    <img src="{{ asset('themes/careersense/img/careersense/logo-white.png') }}" alt="{{ config('careersense.name') }}">
                </a>
                <div class="header-right d-flex justify-content-end align-items-center">
                    <div class="mean__menu-wrapper">
                        <div class="main-menu">
                            <nav id="mobile-menu">
                                <ul>
                                    @foreach ($navigation as $item)
                                        @php
                                            $childRoutes = collect($item['children'] ?? [])->pluck('route')->all();
                                            $isActive = request()->routeIs($item['route'], ...$childRoutes);
                                        @endphp
                                        <li @class(['has-dropdown' => isset($item['children']), 'active' => $isActive])>
                                            <a href="{{ route($item['route']) }}">
                                                {{ $item['label'] }}
                                                @isset($item['children'])
                                                    <i class="fa-solid fa-chevron-down"></i>
                                                @endisset
                                            </a>
                                            @isset($item['children'])
                                                <ul class="submenu">
                                                    @foreach ($item['children'] as $child)
                                                        <li><a href="{{ route($child['route']) }}">{{ $child['label'] }}</a></li>
                                                    @endforeach
                                                </ul>
                                            @endisset
                                        </li>
                                    @endforeach
                                </ul>
                            </nav>
                        </div>
                    </div>
                    <a href="{{ route('careersense.contact') }}" class="theme-btn header-bg">Get Career Support <i class="fa-solid fa-arrow-right"></i></a>
                    <div class="header__hamburger my-auto">
                        <div class="sidebar__toggle">
                            <span></span>
                            <span></span>
                            <span></span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</header>
