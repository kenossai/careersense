@php
    $whatWeDo = [
        ['icon' => 'fa-handshake', 'title' => 'We Connect', 'text' => 'Creating opportunities for meaningful relationships and lifelong brotherhood.'],
        ['icon' => 'fa-graduation-cap', 'title' => 'We Empower', 'text' => 'Providing mentorship, education, leadership development, and life skills.'],
        ['icon' => 'fa-door-open', 'title' => 'We Create Opportunity', 'text' => 'Opening doors to careers, entrepreneurship, partnerships, and investment opportunities.'],
        ['icon' => 'fa-hands-holding-circle', 'title' => 'We Inspire Impact', 'text' => 'Supporting positive change within families, businesses, and communities.'],
    ];
@endphp

<x-bmconnect.layout title="About Us" description="Black Men Connect was founded on a simple belief: no Black man should have to navigate life, career, business, or leadership alone.">

    <x-bmconnect.page-header title="About Us" />

    <div class="bm-section">
        <div class="container">
            <x-bmconnect.feature-row
                image="mentoring.jpg"
                alt="A mentor and colleague reviewing information on a tablet"
                sub="About Us"
                title="Building a Brotherhood Without Borders"
            >Black Men Connect was founded on a simple belief: no Black man should have to navigate life, career, business, or leadership alone. Across our communities, there are talented professionals, entrepreneurs, tradespeople, students, executives, creatives, and leaders with extraordinary experiences and insights.</x-bmconnect.feature-row>
            <div class="row mt-5">
                <div class="col-lg-10 offset-lg-1">
                    <div class="bm-quote wow fadeInUp">
                        <p>Yet many remain disconnected from the relationships, opportunities, mentorship, and information that can accelerate success. Black Men Connect bridges these gaps by bringing together Black men from diverse backgrounds, cultures, industries, and generations.</p>
                    </div>
                    <p class="mt-4 wow fadeInUp">We celebrate our diversity while building a unified network focused on growth, collaboration, and collective advancement.</p>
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
                    <x-bmconnect.section-title sub="What We Do" title="Connecting Men. Creating Opportunity." :center="true" />
                </div>
            </div>
            <x-bmconnect.icon-cards :items="$whatWeDo" cols="col-xl-3 col-md-6" />
        </div>
    </div>

    <x-bmconnect.cta sub="Join Us" title="No One Journeys Alone">Join a community committed to growth, support, and success.</x-bmconnect.cta>

</x-bmconnect.layout>
