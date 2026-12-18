@props([
    'title' => 'Ready to Take the Next Step in Your Career?',
])

<section class="cta-section-3 fix">
    <div class="container">
        <div class="row g-4 align-items-center">
            <div class="col-xl-7">
                <div class="cta-wrapper-3">
                    <div class="cta-icon-area">
                        <div class="cta-first-items wow fadeInUp">
                            <div class="icon">
                                <img src="{{ asset('themes/careersense/img/home-1/icon/faq-icon-01.svg') }}" alt="">
                            </div>
                            <div class="content">
                                <p><a href="mailto:{{ config('careersense.contact.email') }}">{{ config('careersense.contact.email') }}</a></p>
                                <a href="{{ route('careersense.contact') }}" class="mail-text">Send us a message</a>
                            </div>
                        </div>
                        <h2 class="title split-title">{{ $title }}</h2>
                    </div>
                </div>
                @if ($slot->isNotEmpty())
                    <p class="cs-cta-text wow fadeInUp" data-wow-delay=".3s">{{ $slot }}</p>
                @endif
            </div>
            <div class="col-xl-5">
                <div class="cs-cta-actions wow fadeInUp" data-wow-delay=".5s">
                    @isset($actions)
                        {{ $actions }}
                    @else
                        <x-careersense.button :href="route('careersense.contact')" class="bg-white-style">Get Career Support</x-careersense.button>
                    @endisset
                </div>
            </div>
        </div>
    </div>
</section>
