@php
    $contact = config('bmconnect.contact');
    $social = array_filter(config('bmconnect.social'));
    $socialIcons = ['linkedin' => 'fa-linkedin-in', 'facebook' => 'fa-facebook-f', 'instagram' => 'fa-instagram', 'x' => 'fa-x-twitter'];
@endphp

<footer class="main-footer dark-section">
    <div class="container">
        <div class="row">
            <div class="col-xl-4">
                <div class="about-footer">
                    <div class="footer-logo">
                        <img src="{{ asset('themes/bmconnect/images/bmconnect/logo-light.svg') }}" alt="{{ config('bmconnect.name') }}" width="168" height="40">
                    </div>
                    <div class="about-footer-content">
                        <p>{{ config('bmconnect.tagline') }} A community where Black men connect, grow, and build lasting impact together.</p>
                    </div>
                </div>
            </div>
            <div class="col-xl-8">
                <div class="footer-links-box">
                    <div class="footer-links">
                        <h2>Quick Links</h2>
                        <ul>
                            <li><a href="{{ route('bmconnect.home') }}">Home</a></li>
                            <li><a href="{{ route('bmconnect.about') }}">About Us</a></li>
                            <li><a href="{{ route('bmconnect.community') }}">Our Community</a></li>
                            <li><a href="{{ route('bmconnect.team') }}">Our Team</a></li>
                            <li><a href="{{ route('bmconnect.contact') }}">Contact Us</a></li>
                        </ul>
                    </div>
                    <div class="footer-links">
                        <h2>Explore</h2>
                        <ul>
                            <li><a href="{{ route('bmconnect.programs') }}">Programs</a></li>
                            <li><a href="{{ route('bmconnect.opportunity-exchange') }}">Opportunity Exchange</a></li>
                            <li><a href="{{ route('bmconnect.impact') }}">Community Impact</a></li>
                            <li><a href="{{ route('bmconnect.stories') }}">Stories of Growth</a></li>
                            <li><a href="{{ route('bmconnect.resources') }}">Resources</a></li>
                        </ul>
                    </div>
                    <div class="footer-links footer-location-info">
                        <h2>Get Involved</h2>
                        <ul>
                            <li><a href="{{ route('bmconnect.get-involved') }}#membership">Become a Member</a></li>
                            <li><a href="{{ route('bmconnect.get-involved') }}#mentorship">Mentorship</a></li>
                            <li><a href="{{ route('bmconnect.get-involved') }}#volunteer">Volunteer</a></li>
                            <li><a href="{{ route('bmconnect.get-involved') }}#partnerships">Partner With Us</a></li>
                        </ul>
                        @if ($social)
                            <div class="footer-social-links">
                                <h3>Follow Us On Socials:</h3>
                                <ul>
                                    @foreach ($social as $network => $url)
                                        <li><a href="{{ $url }}" target="_blank" rel="noopener" aria-label="{{ ucfirst($network) }}"><i class="fa-brands {{ $socialIcons[$network] }}"></i></a></li>
                                    @endforeach
                                </ul>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="footer-body">
                    <div class="footer-newsletter-form">
                        <h3 class="text-white mb-0">Ready to connect?</h3>
                    </div>
                    <div class="footer-contact-items-list">
                        @if ($contact['email'])
                            <div class="footer-contact-item">
                                <div class="icon-box">
                                    <img src="{{ asset('themes/bmconnect/images/icon-mail-primary.svg') }}" alt="">
                                </div>
                                <div class="footer-contact-item-content">
                                    <h3>Email Address</h3>
                                    <p><a href="mailto:{{ $contact['email'] }}">{{ $contact['email'] }}</a></p>
                                </div>
                            </div>
                        @endif
                        @if ($contact['phone'])
                            <div class="footer-contact-item">
                                <div class="icon-box">
                                    <img src="{{ asset('themes/bmconnect/images/icon-phone-primary.svg') }}" alt="">
                                </div>
                                <div class="footer-contact-item-content">
                                    <h3>Phone Number</h3>
                                    <p><a href="tel:{{ preg_replace('/[^\d+]/', '', $contact['phone']) }}">{{ $contact['phone'] }}</a></p>
                                </div>
                            </div>
                        @endif
                        <a href="{{ route('bmconnect.contact') }}" class="btn-default btn-highlighted">Contact Us</a>
                    </div>
                </div>
            </div>
            <div class="col-lg-12">
                <div class="footer-copyright-text">
                    <p>Copyright © {{ date('Y') }} {{ config('bmconnect.name') }}. All Rights Reserved.</p>
                </div>
            </div>
        </div>
    </div>
</footer>
