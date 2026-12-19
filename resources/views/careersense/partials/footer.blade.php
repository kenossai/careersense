<footer class="footer-section fix bg-cover" style="background-image: url('{{ asset('themes/careersense/img/home-1/project-06.jpg') }}');">
    <div class="footer-info-area">
        <div class="container">
            <div class="footer-info-top">
                @if (config('careersense.contact.email') || config('careersense.contact.phone'))
                    <div class="info-item wow fadeInUp" data-wow-delay=".2s">
                        <div class="icon">
                            <img src="{{ asset('themes/careersense/img/home-1/icon/footer-icon-1.svg') }}" alt="">
                        </div>
                        <div class="content">
                            <h2 class="info-title">Contact us:</h2>
                            @if ($phone = config('careersense.contact.phone'))
                                <p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></p>
                            @endif
                            @if ($email = config('careersense.contact.email'))
                                <p @class(['mt-2' => $phone])><a href="mailto:{{ $email }}">{{ $email }}</a></p>
                            @endif
                        </div>
                    </div>
                @endif
                @if ($location = config('careersense.contact.location'))
                    <div class="info-item wow fadeInUp" data-wow-delay=".4s">
                        <div class="icon">
                            <img src="{{ asset('themes/careersense/img/home-1/icon/footer-icon-2.svg') }}" alt="">
                        </div>
                        <div class="content">
                            <h2 class="info-title">Where We Serve:</h2>
                            <p>{{ $location }}</p>
                        </div>
                    </div>
                @endif
                <div class="info-item wow fadeInUp" data-wow-delay=".6s">
                    <div class="icon">
                        <img src="{{ asset('themes/careersense/img/home-1/icon/footer-icon-3.svg') }}" alt="">
                    </div>
                    <div class="content">
                        <h2 class="info-title">Get Involved:</h2>
                        <p><a href="{{ route('careersense.get-involved') }}">Mentor, volunteer, speak <br> or partner with us</a></p>
                    </div>
                </div>
                <x-careersense.social-links class="social-icon-list wow fadeInUp" data-wow-delay=".8s">
                    <h2 class="info-title">Follow Us:</h2>
                </x-careersense.social-links>
            </div>
        </div>
    </div>
    <div class="container">
        <div class="footer-widget-wrapper-1">
            <div class="row justify-content-between">
                <div class="col-xl-4 col-lg-5 col-md-7 wow fadeInUp" data-wow-delay=".2s">
                    <div class="footer-widget-items">
                        <div class="widget-head">
                            <a href="{{ route('careersense.home') }}">
                                <img src="{{ asset('themes/careersense/img/careersense/logo-white.png') }}" alt="{{ config('careersense.name') }}">
                            </a>
                        </div>
                        <div class="footer-content">
                            <p>{{ config('careersense.description') }}</p>
                        </div>
                    </div>
                </div>
                <div class="col-xl-2 col-lg-3 col-md-5 col-sm-6 wow fadeInUp" data-wow-delay=".4s">
                    <div class="footer-widget-items">
                        <div class="widget-head">
                            <h3>Quick Links</h3>
                        </div>
                        <ul class="list-area">
                            @foreach ([
                                'careersense.about' => 'About Us',
                                'careersense.what-we-do' => 'What We Do',
                                'careersense.leadership' => 'Our Leadership',
                                'careersense.impact' => 'Our Impact',
                                'careersense.get-involved' => 'Get Involved',
                                'careersense.contact' => 'Contact Us',
                            ] as $routeName => $label)
                                <li>
                                    <a href="{{ route($routeName) }}"><i class="fa-solid fa-angles-right"></i> {{ $label }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".6s">
                    <div class="footer-widget-items">
                        <div class="widget-head">
                            <h3>Our Programs</h3>
                        </div>
                        <ul class="list-area">
                            @foreach ([
                                'career-launch' => 'Career Launch Program',
                                'graduate-career-accelerator' => 'Graduate Career Accelerator',
                                'newcomer-career-navigation' => 'Newcomer Career Navigation',
                                'career-mentorship' => 'Career Mentorship Program',
                                'recruiters-connect' => 'Recruiters Connect',
                                'emerging-leaders' => 'Emerging Leaders Program',
                            ] as $anchor => $label)
                                <li>
                                    <a href="{{ route('careersense.programs') }}#{{ $anchor }}"><i class="fa-solid fa-angles-right"></i> {{ $label }}</a>
                                </li>
                            @endforeach
                        </ul>
                    </div>
                </div>
                <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".8s">
                    <div class="footer-widget-items">
                        <div class="footer-form-items">
                            <h3 class="subscribe-text">Ready to take the next step in your career?</h3>
                            <x-careersense.button :href="route('careersense.contact')" class="mt-4">Get Career Support</x-careersense.button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    <div class="footer-bottom wow fadeInUp" data-wow-delay=".3s">
        <div class="container">
            <p class="text-1">&copy; {{ now()->year }} <a href="{{ route('careersense.home') }}">{{ config('careersense.legal_name') }}</a> &middot; {{ config('careersense.tagline') }}</p>
        </div>
    </div>
</footer>
