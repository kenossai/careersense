@php
    $outcomes = [
        ['icon' => 'fa-solid fa-compass', 'text' => 'Clarify their career direction'],
        ['icon' => 'fa-solid fa-clipboard-check', 'text' => 'Strengthen employment readiness'],
        ['icon' => 'fa-solid fa-graduation-cap', 'text' => 'Transition successfully from education into employment'],
        ['icon' => 'fa-solid fa-earth-americas', 'text' => 'Navigate the Canadian workplace'],
        ['icon' => 'fa-solid fa-id-card', 'text' => 'Present their experience and capabilities effectively'],
        ['icon' => 'fa-solid fa-diagram-project', 'text' => 'Develop professional and industry connections'],
        ['icon' => 'fa-solid fa-people-arrows', 'text' => 'Access coaching and mentorship'],
        ['icon' => 'fa-solid fa-briefcase', 'text' => 'Pursue meaningful employment'],
        ['icon' => 'fa-solid fa-shuffle', 'text' => 'Transition into new professions or industries'],
        ['icon' => 'fa-solid fa-arrow-trend-up', 'text' => 'Prepare for career advancement'],
        ['icon' => 'fa-solid fa-chess-king', 'text' => 'Strengthen leadership capabilities'],
        ['icon' => 'fa-solid fa-hand-holding-dollar', 'text' => 'Achieve greater economic independence'],
    ];
@endphp

<x-careersense.layout title="Our Impact">

    <x-careersense.breadcrumb title="Our Impact" image="home-1/project-05.jpg">
        Building careers and strengthening communities.
    </x-careersense.breadcrumb>

    <section class="about-section-3 section-padding fix">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-xl-5 col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="about-left-image-style-3 fix">
                        <img src="{{ asset('themes/careersense/img/home-11/about-01.jpg') }}" alt="Professionals collaborating at work">
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6">
                    <div class="about-right-content-style-3">
                        <x-careersense.section-title subtitle="Why It Matters" title="Building Careers and Strengthening Communities" class="mb-0" />
                        <p class="about-text wow fadeInUp" data-wow-delay=".2s">
                            When individuals can develop their capabilities and contribute their skills meaningfully, professionals, families, employers, industries, and communities all benefit.
                        </p>
                        <x-careersense.check-list :items="['Professionals', 'Families', 'Employers', 'Industries', 'Communities']" />
                        <x-careersense.button :href="route('careersense.get-involved')" class="wow fadeInUp" data-wow-delay=".8s">Help Create Impact</x-careersense.button>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="section-padding fix section-bg">
        <div class="container">
            <x-careersense.section-title subtitle="Our Impact" title="Career Sense Seeks to Create Impact by Helping Participants" :centered="true" />
            <div class="icon-feature-wrapper">
                <div class="row g-5">
                    @foreach ($outcomes as $outcome)
                        <div class="col-xl-3 col-lg-4 col-md-6 wow fadeInUp" data-wow-delay=".{{ 2 + ($loop->index % 4) * 2 }}s">
                            <div class="icon-feature-box-items-style-3 align-items-center">
                                <div class="icon">
                                    <i class="{{ $outcome['icon'] }} cs-fa-icon"></i>
                                </div>
                                <div class="content">
                                    <h2 class="title cs-outcome-title">{{ $outcome['text'] }}</h2>
                                </div>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>

    <x-careersense.cta title="Be Part of the Impact">
        Mentors, volunteers, employers, educators, and supporters all help create pathways to career success.

        <x-slot:actions>
            <x-careersense.button :href="route('careersense.get-involved')" class="bg-white-style">Get Involved</x-careersense.button>
            <x-careersense.button :href="route('careersense.contact', ['interest' => 'Sponsorship'])" class="bg-white-style">Support Career Sense</x-careersense.button>
        </x-slot:actions>
    </x-careersense.cta>

</x-careersense.layout>
