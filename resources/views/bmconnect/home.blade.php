@php
    $photo = fn (string $file): string => asset('themes/bmconnect/images/bmconnect/photos/'.$file);

    $programs = [
        ['tag' => 'Networking', 'title' => 'Blackmen Forum', 'image' => 'workshop.jpg', 'anchor' => 'blackmen-forum'],
        ['tag' => 'Mentorship', 'title' => 'Rise Mentorship Network', 'image' => 'mentoring.jpg', 'anchor' => 'rise-mentorship-network'],
        ['tag' => 'Career Growth', 'title' => 'Career Accelerator Program', 'image' => 'laptop.jpg', 'anchor' => 'career-accelerator-program'],
        ['tag' => 'Entrepreneurship', 'title' => 'Business Builders Collective', 'image' => 'collaboration.jpg', 'anchor' => 'business-builders-collective'],
        ['tag' => 'Financial Success', 'title' => 'Wealth & Investment Circle', 'image' => 'planning.jpg', 'anchor' => 'wealth-investment-circle'],
        ['tag' => 'Leadership', 'title' => 'Executive Leadership Forum', 'image' => 'office.jpg', 'anchor' => 'executive-leadership-forum'],
    ];

    $pillars = [
        ['icon' => 'fa-handshake', 'title' => 'Connect', 'text' => 'Creating authentic relationships that foster trust, collaboration, support, and lifelong brotherhood.'],
        ['icon' => 'fa-graduation-cap', 'title' => 'Empower', 'text' => 'Providing education, mentorship, leadership development, and resources that unlock personal and professional growth.'],
        ['icon' => 'fa-chart-line', 'title' => 'Prosper', 'text' => 'Expanding access to career opportunities, entrepreneurship, investments, and wealth-building pathways.'],
        ['icon' => 'fa-people-roof', 'title' => 'Impact', 'text' => 'Strengthening families, communities, and future generations through service and leadership.'],
    ];

    $exchange = [
        ['icon' => 'fa-briefcase', 'title' => 'Career Opportunities', 'list' => ['Job openings', 'Internships', 'Leadership positions']],
        ['icon' => 'fa-building', 'title' => 'Business Opportunities', 'list' => ['Partnerships', 'Joint ventures', 'Supplier opportunities', 'Procurement opportunities']],
        ['icon' => 'fa-coins', 'title' => 'Investment Opportunities', 'list' => ['Investor introductions', 'Business investment opportunities', 'Real estate opportunities']],
        ['icon' => 'fa-people-group', 'title' => 'Community Opportunities', 'list' => ['Board appointments', 'Volunteer leadership roles', 'Community initiatives']],
    ];
@endphp

<x-bmconnect.layout title="Stronger Together. Greater Tomorrow.">

    <div class="hero dark-section parallaxie">
        <div class="container">
            <div class="row">
                <div class="col-xl-10">
                    <div class="hero-content">
                        <div class="hero-sub-heading wow fadeInUp">
                            <div class="satisfy-client-content">
                                <p>Welcome to Black Men Connect</p>
                            </div>
                        </div>
                        <div class="section-title">
                            <h1 class="text-anime-style-3" data-cursor="-opaque">Stronger Together. Greater Tomorrow.</h1>
                        </div>
                    </div>
                </div>
            </div>
            <div class="row">
                <div class="col-lg-12">
                    <div class="hero-body">
                        <div class="hero-body-content">
                            <div class="hero-content wow fadeInUp" data-wow-delay="0.2s">
                                <p>A thriving community where Black men from Africa, the Caribbean, the Americas, and around the world connect, learn, collaborate, and create opportunities for personal, professional, and economic growth.</p>
                            </div>
                            <div class="hero-body-btn wow fadeInUp" data-wow-delay="0.4s">
                                <x-bmconnect.button :href="route('bmconnect.contact', ['interest' => 'Become a member'])" :highlighted="true">Become a Member</x-bmconnect.button>
                                <x-bmconnect.button :href="route('bmconnect.contact', ['interest' => 'Find a mentor'])">Find a Mentor</x-bmconnect.button>
                                <x-bmconnect.button :href="route('bmconnect.contact', ['interest' => 'Partner with us'])">Partner With Us</x-bmconnect.button>
                            </div>
                        </div>
                        <div class="hero-counter-box wow fadeInUp" data-wow-delay="0.2s">
                            <h2><span class="counter">6</span></h2>
                            <h3>Signature Programs</h3>
                            <p>Networking, mentorship, careers, business, wealth, and leadership.</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-bmconnect.ticker :items="['Connect', 'Empower', 'Prosper', 'Impact']" />

    <div class="bm-section">
        <div class="container">
            <x-bmconnect.feature-row
                image="discussion.jpg"
                alt="Two men discussing a project at a table"
                sub="Why Black Men Connect?"
                title="Building Brotherhood Without Borders"
                :list="['Limited professional networks', 'Lack of mentorship', 'Restricted access to opportunities', 'Underrepresentation in leadership', 'Limited access to entrepreneurial and investment ecosystems']"
                :cta="['More About Us', route('bmconnect.about')]"
            >Across our communities, countless Black men are working hard to advance their careers, build businesses, support families, and create meaningful change. Yet many face similar challenges:</x-bmconnect.feature-row>
            <div class="row mt-5">
                <div class="col-lg-10 offset-lg-1">
                    <div class="bm-quote wow fadeInUp">
                        <p>Black Men Connect exists to change that. We are creating a community where Black men can build authentic relationships, exchange knowledge, access opportunities, and support one another's growth. Because success becomes more attainable when no one journeys alone.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bm-section dark-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-6">
                    <div class="bm-card wow fadeInUp">
                        <div class="bm-card-icon"><i class="fa-solid fa-eye" aria-hidden="true"></i></div>
                        <h3>Our Vision</h3>
                        <p>A world where Black men are connected, informed, empowered, and equipped to thrive in every aspect of life while creating generational prosperity for future generations.</p>
                    </div>
                </div>
                <div class="col-lg-6">
                    <div class="bm-card wow fadeInUp" data-wow-delay="0.2s">
                        <div class="bm-card-icon"><i class="fa-solid fa-bullseye" aria-hidden="true"></i></div>
                        <h3>Our Mission</h3>
                        <p>To create an inclusive global network of Black men that fosters meaningful connections, leadership development, economic empowerment, mentorship, and community impact.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <div class="bm-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <x-bmconnect.section-title sub="Our Pillars" title="Four Pillars That Guide Everything We Do" :center="true">Every program, event, and partnership at Black Men Connect is built on these four commitments.</x-bmconnect.section-title>
                </div>
            </div>
            <x-bmconnect.icon-cards :items="$pillars" cols="col-xl-3 col-md-6" />
        </div>
    </div>

    <div class="our-program">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <x-bmconnect.section-title sub="Our Programs" title="Programs That Build Brotherhood and Opportunity" :center="true">Six programs for every stage of life and career, from students and graduates to entrepreneurs and executives.</x-bmconnect.section-title>
                </div>
            </div>
            <div class="row">
                @foreach ($programs as $program)
                    <div class="col-xl-4 col-md-6">
                        <div class="program-item wow fadeInUp" data-wow-delay="{{ ($loop->index % 3) * 0.2 }}s">
                            <div class="program-item-image">
                                <a href="{{ route('bmconnect.programs') }}#{{ $program['anchor'] }}" data-cursor-text="View">
                                    <figure>
                                        <img src="{{ $photo($program['image']) }}" alt="" loading="lazy" style="aspect-ratio: 3 / 2; object-fit: cover; width: 100%;">
                                    </figure>
                                </a>
                            </div>
                            <div class="program-item-content">
                                <ul>
                                    <li>{{ $program['tag'] }}</li>
                                </ul>
                                <h2><a href="{{ route('bmconnect.programs') }}#{{ $program['anchor'] }}">{{ $program['title'] }}</a></h2>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <div class="bm-section dark-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <x-bmconnect.section-title sub="Signature Initiative" title="The Opportunity Exchange" :center="true">A unique platform where members can discover and share opportunities. It is designed to transform relationships into real economic outcomes.</x-bmconnect.section-title>
                </div>
            </div>
            <x-bmconnect.info-cards :items="$exchange" cols="col-xl-3 col-md-6" />
            <div class="text-center mt-3 wow fadeInUp">
                <x-bmconnect.button :href="route('bmconnect.opportunity-exchange')" :highlighted="true">Explore the Opportunity Exchange</x-bmconnect.button>
            </div>
        </div>
    </div>

    <x-bmconnect.cta sub="Get Involved" title="Join a Community Committed to Growth, Support, and Success">Whether you want to join, mentor, partner, or volunteer, there is a place for you at Black Men Connect.</x-bmconnect.cta>

</x-bmconnect.layout>
