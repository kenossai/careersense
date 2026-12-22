@php
    $leaders = [
        [
            'slug' => 'lanre-fagbayi',
            'photo' => 'lanre-fagbayi.jpg',
            'name' => 'Lanre Fagbayi',
            'role' => 'Founder & Executive Director',
            'bio' => [
                'Lanre Fagbayi founded Black Men Connect to create a global network where Black men can build meaningful relationships, access opportunities and grow together. His background spans technology, business transformation, cybersecurity and mentorship.',
                'BMC brings that founding vision to life by connecting people across generations and creating pathways for personal, professional and economic growth.',
            ],
            'quote' => 'When Black men connect, entire families, businesses, and communities prosper.',
        ],
        [
            'slug' => 'opeyemi-oguntomi',
            'photo' => 'opeyemi-oguntomi.jpg',
            'name' => 'Opeyemi Oguntomi, MBA',
            'role' => 'Executive Director, Community Engagement',
            'summary' => 'Guides membership outreach and engagement, develops community partnerships and supports initiatives shaped by member needs.',
            'bio' => [
                'Opeyemi Oguntomi, MBA, is a youth development, social services, and community development professional with over 15 years of nonprofit experience across Africa and internationally. He has contributed to impactful initiatives with organisations including SOS Children’s Villages Nigeria, CBN–Africa Leadership Forum, Johnson & Johnson Catapult Project, Greig Gender Challenge, and The Next Economy Program, supporting youth empowerment, entrepreneurship, child protection, gender equality, and community development across several African countries.',
                'An Atlas Corps Fellow, Opeyemi holds an MBA, specialized training in business research and data analysis, and a diploma in Social Services and Community Work from New Brunswick Community College, Canada.',
                'He currently serves as Community Program Lead at The Community Pulse Foundation Inc., Fredericton, where he contributes to initiatives that promote inclusion, community engagement, social well-being, and stronger community connections. His community involvement also includes membership in the Sunrise Rotary Club of Fredericton, and serving as a Board Member and Project Coordinator of Phebean NeuroDiversity Support, USA.',
                'Opeyemi is passionate about inclusive leadership, strategic partnerships, relationship-building, youth empowerment, and creating meaningful opportunities for individuals and communities to connect, participate, and thrive.',
            ],
        ],
        [
            'slug' => 'dayo-fadayomi',
            'photo' => 'dayo-fadayomi.png',
            'name' => 'Dayo Fadayomi',
            'role' => 'Director, Programs & Mentorship',
            'summary' => 'Guides program design, mentor engagement, and leadership development.',
            'bio' => [
                'Dayo Fadayomi occupies the Director, Programs and Mentorship role. His background spans consulting, technology and transformation, program governance and banking services. He is passionate about impacting lives, improving processes, and creating meaningful value for others.',
                'At BMC, he guides program design, mentor engagement, and leadership development while coordinating delivery priorities and gathering participant feedback to foster personal and professional growth.',
            ],
        ],
    ];

    $initials = fn (string $name): string => collect(explode(' ', $name))->map(fn (string $part) => mb_substr($part, 0, 1))->take(2)->implode('');

    $photoUrl = fn (string $file): ?string => file_exists(public_path('themes/bmconnect/images/bmconnect/leadership/'.$file))
        ? asset('themes/bmconnect/images/bmconnect/leadership/'.$file)
        : null;

    $board = ['Corporate Leadership', 'Entrepreneurship', 'Finance', 'Education', 'Law', 'Public Service', 'Technology', 'Healthcare', 'Community Development'];
@endphp

<x-bmconnect.layout title="Our Team" description="Black Men Connect is led by a passionate team of professionals, entrepreneurs, community advocates, and mentors.">

    <x-bmconnect.page-header title="Meet Our Team" crumb="Our Team" />

    <div id="leadership" class="bm-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <x-bmconnect.section-title sub="Executive Leadership" title="Dedicated Leaders. Collective Impact." :center="true">Black Men Connect is led by a passionate team of professionals, entrepreneurs, community advocates, and mentors committed to creating opportunities for Black men to thrive. Together, we bring diverse experiences, perspectives, and expertise that help shape the vision and future of our organization.</x-bmconnect.section-title>
                </div>
            </div>

            @foreach ($leaders as $leader)
                @php($photo = $photoUrl($leader['photo']))
                <div id="{{ $leader['slug'] }}" @class(['row align-items-center', 'mt-5 pt-lg-4' => ! $loop->first])>
                    <div @class(['col-lg-4 col-md-6 mb-4 mb-lg-0', 'order-lg-2' => $loop->even])>
                        <div class="bm-portrait wow fadeInUp">
                            @if ($photo)
                                <img src="{{ $photo }}" alt="{{ $leader['name'] }}">
                            @else
                                <span aria-hidden="true">{{ $initials($leader['name']) }}</span>
                            @endif
                        </div>
                    </div>
                    <div @class(['col-lg-8', 'order-lg-1' => $loop->even])>
                        <div class="about-us-content">
                            <span class="bm-row-label wow fadeInUp">{{ $leader['role'] }}</span>
                            <x-bmconnect.section-title :title="$leader['name']" />
                            @isset($leader['summary'])
                                <p class="bm-lead wow fadeInUp"><strong>{{ $leader['summary'] }}</strong></p>
                            @endisset
                            @foreach ($leader['bio'] as $paragraph)
                                <p class="wow fadeInUp">{{ $paragraph }}</p>
                            @endforeach
                            @isset($leader['quote'])
                                <div class="bm-quote wow fadeInUp">
                                    <p>&ldquo;{{ $leader['quote'] }}&rdquo;</p>
                                </div>
                            @endisset
                        </div>
                    </div>
                </div>
            @endforeach
        </div>
    </div>

    <div id="advisory-board" class="bm-section dark-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6">
                    <x-bmconnect.section-title sub="Advisory Board" title="Strategic Guidance. Lasting Impact.">Our Advisory Board provides expertise, mentorship, and strategic direction to help Black Men Connect fulfill its mission. Board members represent diverse backgrounds including:</x-bmconnect.section-title>
                </div>
                <div class="col-lg-6">
                    <x-bmconnect.check-list :items="$board" :columns="true" class="mb-0" />
                </div>
            </div>
        </div>
    </div>

    <x-bmconnect.cta sub="Join Our Leadership Team" title="Help Us Build a Stronger Future">Black Men Connect is always seeking passionate individuals who want to contribute their expertise and leadership. Interested in joining our leadership team or advisory board? Contact us today.</x-bmconnect.cta>

</x-bmconnect.layout>
