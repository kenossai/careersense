@php
    $objectives = [
        ['title' => 'Practical Career Tools', 'text' => 'Provide newcomers, graduates, and professionals with practical tools and resources for meaningful employment and career advancement.'],
        ['title' => 'Education to Employment', 'text' => 'Help students and recent graduates transition successfully from education into the workplace.'],
        ['title' => 'Newcomer Integration', 'text' => 'Support newcomers and internationally trained professionals in understanding and navigating the Canadian employment environment.'],
        ['title' => 'Career Transitions', 'text' => 'Help experienced professionals manage career transitions, strengthen their professional brands, and pursue advancement opportunities.'],
        ['title' => 'Equitable Access', 'text' => 'Promote diversity, inclusion, and equitable access to professional and economic opportunities.'],
        ['title' => 'Meaningful Connections', 'text' => 'Connect job seekers and professionals with employers, recruiters, mentors, industry leaders, and community partners.'],
        ['title' => 'Workshops and Training', 'text' => 'Deliver workshops and training programs that strengthen employability, workplace effectiveness, leadership, and professional confidence.'],
        ['title' => 'Mentorship and Coaching', 'text' => 'Facilitate mentorship, coaching, and networking opportunities that support personal and professional growth.'],
        ['title' => 'A Career Ecosystem', 'text' => 'Collaborate with employers, educational institutions, professional associations, and community organizations to develop a supportive career ecosystem.'],
        ['title' => 'Lifelong Learning', 'text' => 'Encourage lifelong learning, adaptability, and continuous professional development.'],
    ];

    $values = [
        ['title' => 'Empowerment', 'icon' => 'fa-solid fa-hand-fist', 'text' => 'We help individuals recognize their strengths, build confidence, and take informed ownership of their career journeys.'],
        ['title' => 'Inclusion', 'icon' => 'fa-solid fa-people-group', 'text' => 'We believe people from every background and at every career stage should have equitable access to professional opportunities.'],
        ['title' => 'Integrity', 'icon' => 'fa-solid fa-scale-balanced', 'text' => 'We serve participants, partners, and communities with honesty, accountability, respect, and professionalism.'],
        ['title' => 'Collaboration', 'icon' => 'fa-solid fa-handshake', 'text' => 'We bring together professionals, employers, educators, mentors, volunteers, and community organizations to create meaningful opportunities.'],
        ['title' => 'Practicality', 'icon' => 'fa-solid fa-screwdriver-wrench', 'text' => 'We provide accessible, relevant, and action-oriented support that participants can apply to real career and workplace situations.'],
        ['title' => 'Continuous Growth', 'icon' => 'fa-solid fa-seedling', 'text' => 'We encourage lifelong learning, adaptability, curiosity, resilience, and professional development.'],
        ['title' => 'Community', 'icon' => 'fa-solid fa-house-chimney-user', 'text' => 'We believe sustainable careers are strengthened by meaningful relationships, supportive networks, and a genuine sense of belonging.'],
    ];
@endphp

<x-careersense.layout title="About Us">

    <x-careersense.breadcrumb title="About Career Sense" current="About Us" image="home-1/project-03.jpg">
        Helping people build meaningful careers, access opportunities, and achieve economic independence.
    </x-careersense.breadcrumb>

    {{-- Who We Are --}}
    <section class="about-section-3 section-padding fix">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-xl-5 col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="about-left-image-style-3 fix">
                        <img src="{{ asset('themes/careersense/img/home-12/about-01.jpg') }}" alt="Career Sense mentoring session">
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6">
                    <div class="about-right-content-style-3">
                        <x-careersense.section-title subtitle="Who We Are" title="A Not-for-Profit Dedicated to Meaningful, Sustainable Careers" class="mb-0" />
                        <p class="about-text wow fadeInUp" data-wow-delay=".2s">
                            Career Sense Inc. is a not-for-profit career-service and professional-development organization dedicated to helping newcomers, graduates, and professionals build meaningful and sustainable careers.
                        </p>
                        <p class="about-text wow fadeInUp mt-3" data-wow-delay=".3s">
                            We recognize that people face different challenges throughout their professional journeys. Some are preparing to enter the workforce for the first time. Others are adapting their experience to a new country, changing careers, returning to work, working toward leadership positions, or responding to changes in their industries.
                        </p>
                        <p class="about-text wow fadeInUp mt-3" data-wow-delay=".4s">
                            Career Sense helps individuals navigate these challenges through employment support, career coaching, professional guidance, training, mentorship, networking opportunities, and practical career-development resources.
                        </p>
                        <x-careersense.check-list :items="['From uncertainty to clarity', 'From preparation to opportunity', 'From employment to continued growth', 'Support at every career stage']" />
                        <x-careersense.button :href="route('careersense.programs')" class="wow fadeInUp" data-wow-delay=".8s">Explore Our Programs</x-careersense.button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    {{-- Purpose, Mission & Vision --}}
    <section class="section-padding fix">
        <div class="container">
            <div class="section-title-area align-items-end flex-wrap gap-4">
                <x-careersense.section-title subtitle="Our Purpose" title="Turning Potential into Opportunity" />
                <p class="wow fadeInUp cs-title-aside" data-wow-delay=".2s">
                    Career Sense exists to help people recognize their strengths, develop relevant capabilities, access professional opportunities, and build careers that support long-term personal and economic well-being.
                </p>
            </div>
            <div class="row g-4">
                    @foreach ([
                        ['title' => 'Bridging Talent and Opportunity', 'icon' => 'fa-solid fa-bridge', 'text' => 'By combining practical career preparation, skills development, coaching, mentorship, industry connections, and employer engagement, we help participants build stronger foundations for sustainable career success.'],
                        ['title' => 'Our Mission', 'icon' => 'fa-solid fa-bullseye', 'text' => 'To empower newcomers, graduates, and professionals through employment support, career-development programs, mentorship, training, and professional connections that foster meaningful employment, career advancement, and economic independence.'],
                        ['title' => 'Our Vision', 'icon' => 'fa-solid fa-eye', 'text' => 'To create an inclusive society where individuals from diverse backgrounds and at every career stage have equitable access to professional-development resources, meaningful employment, and opportunities to thrive.'],
                    ] as $feature)
                        <div class="col-xl-4 col-lg-6 col-md-6 wow fadeInUp" data-wow-delay=".{{ 3 + $loop->index * 2 }}s">
                            <div class="icon-feature-box-items-style-3 h-100">
                                <div class="icon">
                                    <i class="{{ $feature['icon'] }} cs-fa-icon"></i>
                                </div>
                                <div class="content">
                                    <h2 class="title">{{ $feature['title'] }}</h2>
                                    <div class="line"></div>
                                    <p>{{ $feature['text'] }}</p>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
        </div>
    </section>

    {{-- Objectives --}}
    <section class="work-process-section-3 section-padding fix section-bg">
        <div class="container">
            <x-careersense.section-title subtitle="Our Objectives" title="What Career Sense Works to Achieve" :centered="true">
                Ten commitments guide everything we deliver for participants, partners, and communities.
            </x-careersense.section-title>
            <div class="row g-4 justify-content-center">
                @foreach ($objectives as $objective)
                    <div class="col-xl-4 col-md-6 wow fadeInUp" data-wow-delay=".{{ 2 + ($loop->index % 3) * 2 }}s">
                        <div class="work-process-box-items-style-3 cs-numbered-card h-100 mt-0">
                            <h3>{{ $objective['title'] }}</h3>
                            <div class="line"></div>
                            <p>{{ $objective['text'] }}</p>
                            <span>{{ sprintf('%02d', $loop->iteration) }}</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    {{-- Values --}}
    <section class="service-section-3 section-padding tp-panel-pin-area fix section-bg-3 approach-area">
        <div class="container">
            <div class="row g-4">
                <div class="col-xl-5 col-lg-5">
                    <div class="service-left-items-style-3 tp-panel-pin">
                        <x-careersense.section-title subtitle="Our Values" title="The Principles Behind Our Work" :light="true" class="mb-0">
                            Seven values shape how we serve participants, work with partners, and build community.
                        </x-careersense.section-title>
                        <x-careersense.button :href="route('careersense.leadership')">Meet Our Leadership</x-careersense.button>
                    </div>
                </div>
                <div class="col-xl-7 col-lg-7">
                    <div class="service-right-box-items-style-3 approach-wrapper-box fix">
                        @foreach ($values as $value)
                            <div class="approach-box">
                                <div class="service-box">
                                    <div class="icon-area">
                                        <div class="icon cs-icon-badge mb-0">
                                            <i class="{{ $value['icon'] }}"></i>
                                        </div>
                                        <h3 class="text-white">{{ $value['title'] }}</h3>
                                    </div>
                                    <div class="content-area">
                                        <p>{{ $value['text'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </section>

    <x-careersense.cta>
        Discover programs designed for newcomers, graduates, and professionals at every stage of their career.

        <x-slot:actions>
            <x-careersense.button :href="route('careersense.programs')" class="bg-white-style">Explore Our Programs</x-careersense.button>
            <x-careersense.button :href="route('careersense.get-involved')" class="bg-white-style">Get Involved</x-careersense.button>
        </x-slot:actions>
    </x-careersense.cta>

</x-careersense.layout>
