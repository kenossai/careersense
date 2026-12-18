<div class="fix-area">
    <div class="offcanvas__info">
        <div class="offcanvas__wrapper">
            <div class="offcanvas__content">
                <div class="offcanvas__top d-flex justify-content-between align-items-center">
                    <div class="offcanvas__logo">
                        <a href="{{ route('careersense.home') }}">
                            <img src="{{ asset('themes/careersense/img/careersense/logo-white.svg') }}" alt="{{ config('careersense.name') }}">
                        </a>
                    </div>
                    <div class="offcanvas__close">
                        <button aria-label="Close menu">
                            <i class="fa-solid fa-xmark"></i>
                        </button>
                    </div>
                </div>
                <p class="text d-none d-xl-block">
                    Empowering newcomers, graduates, and professionals with the guidance, skills, and connections to build meaningful and sustainable careers.
                </p>
                <div class="mobile-menu fix"></div>
                <div class="off-contact-info">
                    <span class="info-title">Contact Info</span>
                    @if ($phone = config('careersense.contact.phone'))
                        <div class="contact-details">
                            <span class="sub-info">Phone</span>
                            <p><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></p>
                        </div>
                    @endif
                    @if ($email = config('careersense.contact.email'))
                        <div class="contact-details">
                            <span class="sub-info">Email</span>
                            <p><a href="mailto:{{ $email }}">{{ $email }}</a></p>
                        </div>
                    @endif
                    @if ($location = config('careersense.contact.location'))
                        <div class="contact-details">
                            <span class="sub-info">Location</span>
                            <p>{{ $location }}</p>
                        </div>
                    @endif
                </div>
            </div>
            <x-careersense.social-links class="social-icon-list">
                <span class="follow-title">Follow us:</span>
            </x-careersense.social-links>
        </div>
    </div>
</div>
<div class="offcanvas__overlay"></div>
