@php
    $heroSlides = [
        ['lead' => 'Building', 'highlight' => 'Careers', 'image' => 'home-4/video-img.jpg'],
        ['lead' => 'Creating', 'highlight' => 'Opportunities', 'image' => 'home-1/project-03.jpg'],
        ['lead' => 'Transforming', 'highlight' => 'Lives', 'image' => 'home-7/video-img.jpg'],
    ];

    $marqueeItems = ['Employment Support', 'Career Development', 'Training & Workshops', 'Coaching & Mentorship', 'Networking', 'Employer Connections', 'Professional Community', 'Leadership Development'];

    $audiences = [
        'Newcomers navigating the Canadian job market',
        'College and university students preparing for the workplace',
        'Recent graduates launching their careers',
        'Early-career professionals building workplace confidence',
        'Internationally trained professionals',
        'Experienced professionals seeking career advancement',
        'Individuals transitioning into new careers or industries',
        'Professionals returning to the workforce',
        'Job seekers strengthening their employment readiness',
        'Aspiring leaders developing professional and leadership capabilities',
    ];

    $services = [
        ['title' => 'Employment Support', 'icon' => 'fa-solid fa-briefcase', 'image' => 'home-2/service-04.jpg', 'tags' => ['Résumés & CVs', 'Interview prep'],
            'text' => 'Receive practical guidance on job searching, résumé and CV development, cover letters, interview preparation, and communicating your experience effectively.'],
        ['title' => 'Career Development', 'icon' => 'fa-solid fa-chart-line', 'image' => 'home-2/service-03.jpg', 'tags' => ['Communication', 'Leadership'],
            'text' => 'Develop the professional, communication, leadership, and workplace capabilities needed to grow and succeed throughout your career.'],
        ['title' => 'Training and Workshops', 'icon' => 'fa-solid fa-chalkboard-user', 'image' => 'home-2/service-02.jpg', 'tags' => ['Workplace culture', 'Personal branding'],
            'text' => 'Participate in practical learning sessions covering workplace culture, career planning, interview techniques, personal branding, professional communication, and career advancement.'],
        ['title' => 'Career Coaching and Mentorship', 'icon' => 'fa-solid fa-people-arrows', 'image' => 'home-2/service-05.jpg', 'tags' => ['Coaches', 'Mentors'],
            'text' => 'Connect with coaches, mentors, and experienced professionals who can provide guidance, industry insight, and support at important career stages.'],
        ['title' => 'Networking and Employer Connections', 'icon' => 'fa-solid fa-handshake', 'image' => 'home-2/service-01.jpg', 'tags' => ['Career events', 'Job fairs'],
            'text' => 'Engage with recruiters, employers, industry leaders, community organizations, and other professionals through networking sessions, career events, and job fairs.'],
        ['title' => 'Professional Community', 'icon' => 'fa-solid fa-people-group', 'image' => 'home-2/service-06.jpg', 'tags' => ['Peer learning', 'Belonging'],
            'text' => 'Join a supportive community where participants can learn from one another, share experiences, build professional relationships, and access career opportunities.'],
    ];

    $stages = [
        ['title' => 'Explore', 'icon' => 'fa-solid fa-compass', 'text' => 'Identify your strengths, professional interests, transferable skills, and potential career pathways.'],
        ['title' => 'Prepare', 'icon' => 'fa-solid fa-file-lines', 'text' => 'Develop the résumé, interview, communication, and workplace skills needed to compete effectively.'],
        ['title' => 'Connect', 'icon' => 'fa-solid fa-handshake-angle', 'text' => 'Build meaningful relationships with mentors, recruiters, industry professionals, employers, and peers.'],
        ['title' => 'Advance', 'icon' => 'fa-solid fa-arrow-trend-up', 'text' => 'Strengthen your leadership capabilities, professional brand, network, and career-development plan.'],
        ['title' => 'Transition', 'icon' => 'fa-solid fa-shuffle', 'text' => 'Navigate changes in profession, industry, location, employment status, or level of responsibility with greater confidence.'],
    ];
@endphp

<x-careersense.layout>

    {{-- Hero --}}
    <section class="hero-section-1 hero-1">
        <div class="array-button">
            <button class="array-prev" aria-label="Previous slide"><i class="fa-solid fa-chevron-left"></i></button>
            <button class="array-next" aria-label="Next slide"><i class="fa-solid fa-chevron-right"></i></button>
        </div>
        <div class="swiper banner-active">
            <div class="swiper-wrapper">
                @foreach ($heroSlides as $slide)
                    <div class="swiper-slide">
                        <div class="hero-height">
                            <div class="hero-bg bg-cover" style="background-image: url('{{ asset('themes/careersense/img/'.$slide['image']) }}');"></div>
                            <div class="container">
                                <div class="row">
                                    <div class="col-lg-12">
                                        <div class="hero-content">
                                            <h1>
                                                <span>{{ $slide['lead'] }}</span> <b>{{ $slide['highlight'] }}.</b>
                                            </h1>
                                            <p class="hero-text">
                                                Career Sense empowers newcomers, graduates, and professionals with the guidance, skills, connections, and career-development resources they need to build meaningful and sustainable careers.
                                            </p>
                                        </div>
                                        <div class="hero-button d-flex flex-wrap gap-3 justify-content-center justify-content-xl-start">
                                            <x-careersense.button :href="route('careersense.programs')">Explore Our Programs</x-careersense.button>
                                            <x-careersense.button :href="route('careersense.contact')" class="bg-white-style">Get Career Support</x-careersense.button>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
        <div class="marquee-section-2">
            <div class="marquee">
                @foreach (range(1, 4) as $group)
                    <div class="marquee-group" @if ($group > 1) aria-hidden="true" @endif>
                        @foreach ($marqueeItems as $item)
                            <div class="marquee-icon">
                                <span class="text">{{ $item }}</span>
                                <div class="icon">
                                    <img src="{{ asset('themes/careersense/img/home-1/hero-marquee-icon.png') }}" alt="">
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Welcome --}}
    <section class="about-section-3 section-padding fix">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-xl-5 col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="about-left-image-style-3 fix">
                        <img data-speed=".8" src="{{ asset('themes/careersense/img/home-3/about-01.jpg') }}" alt="A Career Sense coach working with a participant">
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6">
                    <div class="about-right-content-style-3">
                        <x-careersense.section-title subtitle="Welcome to Career Sense" title="Navigate Your Career with Clarity and Confidence" class="mb-0" />
                        <p class="about-text wow fadeInUp" data-wow-delay=".2s">
                            Building a successful career can be challenging, whether you are entering the workforce, adapting to a new country, transitioning into a different field, returning to work, or preparing for greater professional responsibility. Career Sense helps newcomers, graduates, and professionals navigate these important career stages with confidence.
                        </p>
                        <p class="about-text wow fadeInUp mt-3" data-wow-delay=".3s">
                            Through practical employment support, professional-development programs, training, mentorship, coaching, and networking opportunities, we help individuals strengthen their skills, communicate their value, connect with opportunities, and build careers aligned with their experience and aspirations.
                        </p>
                        <x-careersense.check-list :items="['Practical employment support', 'Professional-development programs', 'Mentorship and coaching', 'Networking opportunities']" />
                        <x-careersense.button :href="route('careersense.about')" class="wow fadeInUp" data-wow-delay=".8s">About Career Sense</x-careersense.button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Who We Support --}}
    <section class="section-padding fix section-bg">
        <div class="container">
            <x-careersense.feature-row
                subtitle="Who We Support"
                title="Career Support for Every Stage of Your Professional Journey"
                image="home-2/service-02.jpg"
                :items="$audiences"
                icon="fa-solid fa-route"
                highlight="Whether you are preparing for your first professional role or planning your next career move, Career Sense provides practical support to help you move forward."
            >
                <p>Career Sense supports people at every point of their working lives, including:</p>
            </x-careersense.feature-row>
        </div>
    </section>

    {{-- What We Do --}}
    <section class="service-section-inners section-padding">
        <div class="container">
            <x-careersense.section-title subtitle="What We Do" title="Practical Support for Career Success" :centered="true" :light="true" />
            <div class="row g-4">
                @foreach ($services as $service)
                    <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".{{ 2 + ($loop->index % 3) * 2 }}s">
                        <div class="service-box-items-style-2 mt-0 h-100">
                            <div class="service-thumb">
                                <img class="hover-img" src="{{ asset('themes/careersense/img/'.$service['image']) }}" alt="{{ $service['title'] }}">
                                <img class="hover-img" src="{{ asset('themes/careersense/img/'.$service['image']) }}" alt="">
                                <div class="icon">
                                    <i class="{{ $service['icon'] }} cs-fa-icon"></i>
                                </div>
                            </div>
                            <div class="service-content">
                                <h2><a href="{{ route('careersense.what-we-do') }}">{{ $service['title'] }}</a></h2>
                                <p>{{ $service['text'] }}</p>
                                <ul>
                                    @foreach ($service['tags'] as $tag)
                                        <li>
                                            <img src="{{ asset('themes/careersense/img/home-1/icon/service-check-icon.svg') }}" alt="">
                                            {{ $tag }}
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-5 wow fadeInUp" data-wow-delay=".3s">
                <x-careersense.button :href="route('careersense.what-we-do')" class="bg-white-style">Explore What We Do</x-careersense.button>
            </div>
        </div>
    </section>

    {{-- Career Stages --}}
    <section class="work-process-section-4 section-padding fix section-bg">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-5 col-lg-6">
                    <div class="work-process-left-thumb-style-4">
                        <x-careersense.section-title subtitle="Career Stages We Support" title="From Career Launch to Professional Advancement" class="mb-0" />
                        <div class="work-process-thumb wow fadeInUp" data-wow-delay=".2s">
                            <img src="{{ asset('themes/careersense/img/home-6/work-process-01.jpg') }}" alt="Career Sense participants collaborating">
                        </div>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6">
                    <ul class="work-process-content-style-4">
                        @foreach ($stages as $stage)
                            <li class="wow fadeInUp" data-wow-delay=".{{ 3 + $loop->index }}s">
                                <div class="icon-items">
                                    <div class="icon">
                                        <i class="{{ $stage['icon'] }} cs-fa-icon"></i>
                                    </div>
                                    <div class="number">{{ sprintf('%02d', $loop->iteration) }}</div>
                                    @unless ($loop->last)
                                        <div class="check-shape-1">
                                            <img src="{{ asset('themes/careersense/img/home-4/work-shape-1.png') }}" alt="">
                                        </div>
                                    @endunless
                                </div>
                                <div class="content">
                                    <h3>{{ $stage['title'] }}</h3>
                                    <p>{{ $stage['text'] }}</p>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                </div>
            </div>
        </div>
    </section>

    {{-- Call to action --}}
    <x-careersense.cta>
        Whether you are launching your career, entering the Canadian workforce, changing industries, returning to work, or preparing for advancement, Career Sense is here to support your journey.

        <x-slot:actions>
            <x-careersense.button :href="route('careersense.programs')" class="bg-white-style">Explore Our Programs</x-careersense.button>
            <x-careersense.button :href="route('careersense.contact', ['interest' => 'Professional development'])" class="bg-white-style">Join a Career Workshop</x-careersense.button>
            <x-careersense.button :href="route('careersense.contact', ['interest' => 'Mentorship'])" class="bg-white-style">Find a Mentor</x-careersense.button>
            <x-careersense.button :href="route('careersense.contact', ['interest' => 'Partnership'])" class="bg-white-style">Partner With Us</x-careersense.button>
        </x-slot:actions>
    </x-careersense.cta>

</x-careersense.layout>
