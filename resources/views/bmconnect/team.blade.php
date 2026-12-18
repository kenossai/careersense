@php
    $initials = fn (string $name): string => collect(explode(' ', $name))->map(fn (string $part) => mb_substr($part, 0, 1))->take(2)->implode('');

    $photo = function (string $slug): ?string {
        return file_exists(public_path('themes/bmconnect/images/bmconnect/team/'.$slug.'.jpg'))
            ? asset('themes/bmconnect/images/bmconnect/team/'.$slug.'.jpg')
            : null;
    };

    $directors = [
        ['role' => 'Director, Community Engagement', 'text' => 'Leading membership growth, partnerships, and community development initiatives.', 'icon' => 'fa-people-group'],
        ['role' => 'Director, Programs & Mentorship', 'text' => 'Overseeing learning programs, mentorship initiatives, and leadership development.', 'icon' => 'fa-graduation-cap'],
        ['role' => 'Director, Economic Development', 'text' => 'Driving entrepreneurship, career acceleration, investment education, and business development initiatives.', 'icon' => 'fa-chart-line'],
        ['role' => 'Director, Communications & Marketing', 'text' => 'Leading brand strategy, communications, member engagement, and storytelling.', 'icon' => 'fa-bullhorn'],
    ];

    $board = ['Corporate Leadership', 'Entrepreneurship', 'Finance', 'Education', 'Law', 'Public Service', 'Technology', 'Healthcare', 'Community Development'];
    $founderPhoto = $photo('lanre-fagbayi');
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

            <div class="row align-items-center">
                <div class="col-lg-4 col-md-6 mb-4 mb-lg-0">
                    <div class="bm-portrait wow fadeInUp">
                        @if ($founderPhoto)
                            <img src="{{ $founderPhoto }}" alt="Lanre Fagbayi">
                        @else
                            <span aria-hidden="true">{{ $initials('Lanre Fagbayi') }}</span>
                        @endif
                    </div>
                </div>
                <div class="col-lg-8">
                    <div class="about-us-content">
                        <span class="bm-row-label wow fadeInUp">Founder &amp; Executive Director</span>
                        <x-bmconnect.section-title title="Lanre Fagbayi">Lanre founded Black Men Connect with a vision of creating a global network where Black men can build meaningful relationships, access opportunity, and grow together. With extensive leadership experience spanning technology, business transformation, cybersecurity, and mentorship, Lanre is passionate about empowering men to achieve personal, professional, and economic success.</x-bmconnect.section-title>
                        <div class="bm-quote wow fadeInUp">
                            <p>&ldquo;When Black men connect, entire families, businesses, and communities prosper.&rdquo;</p>
                        </div>
                    </div>
                </div>
            </div>

            <div class="row mt-5 justify-content-center">
                @foreach ($directors as $director)
                    <div class="col-xl-3 col-md-6">
                        <div class="bm-card wow fadeInUp" data-wow-delay="{{ $loop->index * 0.15 }}s">
                            <div class="bm-card-icon"><i class="fa-solid {{ $director['icon'] }}" aria-hidden="true"></i></div>
                            <h3>{{ $director['role'] }}</h3>
                            <p>{{ $director['text'] }}</p>
                        </div>
                    </div>
                @endforeach
            </div>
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
