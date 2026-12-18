@php
    $logo = asset('themes/bmconnect/images/bmconnect/logo-light.svg');
@endphp

<header class="main-header">
    <div class="header-sticky">
        <nav class="navbar navbar-expand-lg">
            <div class="container">
                <a class="navbar-brand" href="{{ route('bmconnect.home') }}">
                    <img src="{{ $logo }}" alt="{{ config('bmconnect.name') }}" width="168" height="40">
                </a>

                <div class="collapse navbar-collapse main-menu">
                    <div class="nav-menu-wrapper">
                        <ul class="navbar-nav mr-auto" id="menu">
                            <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.home') }}">Home</a></li>
                            <li class="nav-item submenu"><a class="nav-link" href="{{ route('bmconnect.about') }}">About Us</a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.about') }}">About Us</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.community') }}">Our Community</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.programs') }}">Programs</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.opportunity-exchange') }}">Opportunity Exchange</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.impact') }}">Impact</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.stories') }}">Stories</a></li>
                                </ul>
                            </li>
                            <li class="nav-item submenu"><a class="nav-link" href="{{ route('bmconnect.get-involved') }}">Get Involved</a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.get-involved') }}#membership">Membership</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.get-involved') }}#mentorship">Mentorship</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.get-involved') }}#volunteer">Volunteer</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.get-involved') }}#partnerships">Partnerships</a></li>
                                </ul>
                            </li>
                            <li class="nav-item submenu"><a class="nav-link" href="{{ route('bmconnect.resources') }}">Resources</a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.resources') }}#career-hub">Career Hub</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.resources') }}#business-hub">Business Hub</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.resources') }}#wealth-hub">Wealth Hub</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.resources') }}#events">Events</a></li>
                                </ul>
                            </li>
                            <li class="nav-item submenu"><a class="nav-link" href="{{ route('bmconnect.team') }}">Our Team</a>
                                <ul>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.team') }}#leadership">Leadership Team</a></li>
                                    <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.team') }}#advisory-board">Advisory Board</a></li>
                                </ul>
                            </li>
                            <li class="nav-item"><a class="nav-link" href="{{ route('bmconnect.contact') }}">Contact Us</a></li>
                        </ul>
                    </div>
                    <div class="header-btn">
                        <a href="{{ route('bmconnect.contact', ['interest' => 'Become a member']) }}" class="btn-default btn-highlighted">Become a Member</a>
                    </div>
                </div>
                <div class="navbar-toggle"></div>
            </div>
        </nav>
        <div class="responsive-menu"></div>
    </div>
</header>
