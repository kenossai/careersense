@php
    /*
     * Director photos: save a portrait as public/themes/careersense/img/careersense/leadership/{slug}.jpg
     * and it replaces the initials automatically.
     */
    $directors = [
        [
            'slug' => 'lanre-marcaulay-fagbayi',
            'name' => 'Lanre Marcaulay Fagbayi',
            'initials' => 'LF',
            'role' => 'Director and Founder',
            'focus' => ['Professional development', 'Leadership', 'Technology education', 'Mentoring', 'Community building'],
            'bio' => 'As a founder of Career Sense, Lanre Marcaulay Fagbayi brings extensive experience in professional development, leadership, technology education, mentoring, and community building. Lanre Marcaulay Fagbayi is passionate about helping newcomers, graduates, emerging professionals, and future leaders develop relevant capabilities, navigate professional opportunities, and use their skills to create positive impact.',
        ],
        [
            'slug' => 'adedoyin-tope-daramola',
            'name' => 'Adedoyin Tope-Daramola',
            'initials' => 'AT',
            'role' => 'Director and Co-Founder',
            'focus' => ['Human resources', 'People development', 'Career coaching', 'Workplace learning', 'Professional growth'],
            'bio' => 'Through Career Sense, Adedoyin Tope-Daramola contributes practical knowledge of human resources, people development, career coaching, workplace learning, and professional growth. Adedoyin Tope-Daramola is passionate about helping newcomers, graduates, and professionals translate career and workplace knowledge into practical actions that support successful transitions and sustainable growth.',
        ],
        [
            'slug' => 'omolara-ogunji-sobulo',
            'name' => 'Omolara Ogunji-Sobulo',
            'initials' => 'OO',
            'role' => 'Director and Co-Founder',
            'focus' => ['Governance', 'Accountability', 'Risk awareness', 'Internal audit', 'Sustainable operations'],
            'bio' => 'Omolara Ogunji-Sobulo is an internal audit professional and a Director of Career Sense. She brings a governance, accountability, and risk-aware perspective to the organization’s leadership and supports its commitment to responsible and sustainable operations. Her professional background complements Career Sense’s work of helping newcomers, graduates, and professionals access practical career guidance, development resources, mentorship, and meaningful opportunities.',
        ],
    ];
@endphp

<x-careersense.layout title="Our Leadership">

    <x-careersense.breadcrumb title="Our Leadership" image="home-2/project-05.jpg">
        Guided by professionals who believe in the power of career development, mentorship, inclusive opportunity, and community support.
    </x-careersense.breadcrumb>

    <section class="about-section-3 section-padding fix">
        <div class="container">
            <div class="row g-4 align-items-center">
                <div class="col-xl-5 col-lg-6 wow fadeInUp" data-wow-delay=".3s">
                    <div class="about-left-image-style-3 fix">
                        <img src="{{ asset('themes/careersense/img/home-10/about-02.jpg') }}" alt="Career Sense leadership in discussion">
                    </div>
                </div>
                <div class="col-xl-7 col-lg-6">
                    <div class="about-right-content-style-3">
                        <x-careersense.section-title subtitle="Leadership" title="Experience That Guides Our Direction" class="mb-0" />
                        <p class="about-text wow fadeInUp" data-wow-delay=".2s">
                            Career Sense is guided by professionals who believe in the power of career development, mentorship, inclusive opportunity, continuous learning, and community support.
                        </p>
                        <p class="about-text wow fadeInUp mt-3" data-wow-delay=".3s">
                            Our directors bring complementary experience across technology, human resources, professional development, coaching, organizational leadership, mentorship, and community engagement.
                        </p>
                        <h3 class="cs-list-label wow fadeInUp" data-wow-delay=".3s">Our Board of Directors comprises:</h3>
                        <x-careersense.check-list :columns="1" :items="collect($directors)->map(fn ($director) => $director['name'].', '.$director['role'])" />
                        <p class="about-text wow fadeInUp mt-4" data-wow-delay=".4s">
                            Together, the leadership team provides strategic direction to help Career Sense deliver relevant and practical support for newcomers, graduates, job seekers, emerging leaders, and experienced professionals.
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    @foreach ($directors as $director)
        @php
            $photo = 'themes/careersense/img/careersense/leadership/'.$director['slug'].'.jpg';
        @endphp
        <section id="{{ $director['slug'] }}" @class(['team-details-section section-padding fix', 'section-bg' => $loop->odd])>
            <div class="container">
                <div class="row g-5 align-items-center">
                    <div @class(['col-lg-5 wow fadeInUp', 'order-lg-2' => $loop->even]) data-wow-delay=".3s">
                        @if (file_exists(public_path($photo)))
                            <div class="team-details-image fix">
                                <img src="{{ asset($photo) }}" alt="{{ $director['name'] }}">
                            </div>
                        @else
                            <div @class(['cs-monogram', 'ms-lg-auto' => $loop->even]) role="img" aria-label="{{ $director['name'] }}">{{ $director['initials'] }}</div>
                        @endif
                    </div>
                    <div @class(['col-lg-7', 'order-lg-1' => $loop->even])>
                        <div @class(['team-details-content', 'ms-0' => $loop->even])>
                            <span class="top-text wow fadeInUp text-uppercase">{{ $director['role'] }}</span>
                            <h2 class="wow fadeInUp" data-wow-delay=".2s">{{ $director['name'] }}</h2>
                            <p class="team-text wow fadeInUp" data-wow-delay=".3s">{{ $director['bio'] }}</p>
                            <div class="d-flex flex-wrap gap-2 mt-4 wow fadeInUp" data-wow-delay=".4s">
                                @foreach ($director['focus'] as $focus)
                                    <span class="cs-chip">{{ $focus }}</span>
                                @endforeach
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </section>
    @endforeach

    <x-careersense.cta title="Join Us in Building Careers">
        Share your experience as a mentor, speaker, volunteer, or partner and help create pathways to career success.

        <x-slot:actions>
            <x-careersense.button :href="route('careersense.get-involved')" class="bg-white-style">Get Involved</x-careersense.button>
            <x-careersense.button :href="route('careersense.contact')" class="bg-white-style">Contact Us</x-careersense.button>
        </x-slot:actions>
    </x-careersense.cta>

</x-careersense.layout>
