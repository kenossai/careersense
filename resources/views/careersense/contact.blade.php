@php
    $phone = config('careersense.contact.phone');
    $email = config('careersense.contact.email');
    $location = config('careersense.contact.location');
@endphp

<x-careersense.layout title="Contact Us">

    <x-careersense.breadcrumb title="Let’s Connect" current="Contact" image="home-2/project-05.jpg">
        Career support, mentoring, volunteering, professional development, or partnership: we would be pleased to hear from you.
    </x-careersense.breadcrumb>

    <section class="contact-section fix section-padding">
        <div class="container">
            <div class="contact-top">
                <x-careersense.section-title subtitle="Contact Us" title="We Would Be Pleased to Hear from You" :centered="true">
                    Whether you are looking for career support, interested in mentoring or volunteering, seeking professional development, or exploring an organizational partnership, Career Sense would be pleased to hear from you.
                </x-careersense.section-title>
                <div class="row justify-content-center">
                    @if ($phone)
                        <div class="col-lg-4 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".3s">
                            <div class="icon-box-items-inners">
                                <div class="icon">
                                    <img src="{{ asset('themes/careersense/img/inner/contact-icon-01.png') }}" alt="">
                                </div>
                                <div class="content">
                                    <p>Call Us</p>
                                    <h3 class="title"><a href="tel:{{ preg_replace('/[^0-9+]/', '', $phone) }}">{{ $phone }}</a></h3>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if ($email)
                        <div class="col-lg-4 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".5s">
                            <div class="icon-box-items-inners">
                                <div class="icon">
                                    <img src="{{ asset('themes/careersense/img/inner/contact-icon-03.png') }}" alt="">
                                </div>
                                <div class="content">
                                    <p>Email Us</p>
                                    <h3 class="title"><a href="mailto:{{ $email }}" class="link">{{ $email }}</a></h3>
                                </div>
                            </div>
                        </div>
                    @endif
                    @if ($location)
                        <div class="col-lg-4 col-md-6 col-sm-6 wow fadeInUp" data-wow-delay=".7s">
                            <div class="icon-box-items-inners">
                                <div class="icon">
                                    <i class="fa-solid fa-location-dot"></i>
                                </div>
                                <div class="content">
                                    <p>Where We Serve</p>
                                    <h3 class="title">{{ $location }}</h3>
                                </div>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
            <div class="contact-middle-items">
                <div class="row g-4">
                    <div class="col-lg-7 wow fadeInUp">
                        <form action="{{ route('careersense.contact.store') }}" method="POST" id="contact-form" class="contact-form-box" novalidate>
                            @csrf
                            <h3>Send Us a Message</h3>

                            @if (session('status'))
                                <div class="alert alert-success" role="status">{{ session('status') }}</div>
                            @endif

                            @if ($errors->any())
                                <div class="alert alert-danger" role="alert">Please check the highlighted fields and try again.</div>
                            @endif

                            <div class="cs-honeypot" aria-hidden="true">
                                <label for="website">Leave this field empty</label>
                                <input type="text" name="website" id="website" tabindex="-1" autocomplete="off">
                            </div>

                            <div class="row g-4">
                                <div class="col-md-6">
                                    <div class="form-clt">
                                        <label for="name">Full name</label>
                                        <input type="text" name="name" id="name" value="{{ old('name') }}" placeholder="Your name" required autocomplete="name">
                                        @error('name') <p class="cs-field-error">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-clt">
                                        <label for="email">Email address</label>
                                        <input type="email" name="email" id="email" value="{{ old('email') }}" placeholder="you@example.com" required autocomplete="email">
                                        @error('email') <p class="cs-field-error">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-clt">
                                        <label for="phone">Phone number <span class="fw-normal">(optional)</span></label>
                                        <input type="tel" name="phone" id="phone" value="{{ old('phone') }}" placeholder="Phone number" autocomplete="tel">
                                        @error('phone') <p class="cs-field-error">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-clt">
                                        <label for="audience">I am a</label>
                                        <select name="audience" id="audience" class="single-select w-100">
                                            <option value="" disabled @selected(! old('audience'))>Select one</option>
                                            @foreach (config('careersense.audiences') as $audience)
                                                <option value="{{ $audience }}" @selected(old('audience') === $audience)>{{ $audience }}</option>
                                            @endforeach
                                        </select>
                                        @error('audience') <p class="cs-field-error">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-clt">
                                        <label for="interest">Area of interest</label>
                                        @php($currentInterest = old('interest', $selectedInterest))
                                        <select name="interest" id="interest" class="single-select w-100">
                                            <option value="" disabled @selected(! $currentInterest)>Select an area of interest</option>
                                            @foreach (config('careersense.interests') as $interest)
                                                <option value="{{ $interest }}" @selected($currentInterest === $interest)>{{ $interest }}</option>
                                            @endforeach
                                        </select>
                                        @error('interest') <p class="cs-field-error">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="form-clt">
                                        <label for="message">Message</label>
                                        <textarea name="message" id="message" placeholder="Tell us a little about your goals and how we can help..." required>{{ old('message') }}</textarea>
                                        @error('message') <p class="cs-field-error">{{ $message }}</p> @enderror
                                    </div>
                                </div>
                                <div class="col-12">
                                    <div class="contact-button">
                                        <button type="submit" class="theme-btn">
                                            <span class="btn-arrow-left"><i class="fa-solid fa-arrow-right"></i></span>
                                            <span class="btn-title">Send Message</span>
                                            <span class="btn-arrow-right"><i class="fa-solid fa-arrow-right"></i></span>
                                        </button>
                                    </div>
                                </div>
                            </div>
                        </form>
                    </div>
                    <div class="col-lg-5 wow fadeInUp" data-wow-delay=".3s">
                        <div class="choose-us-right-thumb h-100 cs-contact-thumb">
                            <img src="{{ asset('themes/careersense/img/home-5/hero-img-01.jpg') }}" alt="A Career Sense participant smiling at work">
                            <div class="choose-skill-content">
                                <div class="cs-icon-badge"><i class="fa-solid fa-comments"></i></div>
                                <h4>Looking for a mentor, a workshop, or a partnership? Tell us how we can help and the right person on our team will follow up.</h4>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

</x-careersense.layout>
