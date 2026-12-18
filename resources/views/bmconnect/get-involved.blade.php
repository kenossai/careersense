@php
    $ways = [
        ['id' => 'membership', 'icon' => 'fa-id-card', 'title' => 'Become a Member', 'text' => 'Join a community committed to growth, support, and success.', 'interest' => 'Become a member', 'button' => 'Become a Member'],
        ['id' => 'mentorship', 'icon' => 'fa-user-group', 'title' => 'Become a Mentor', 'text' => 'Share your experiences and help build future leaders.', 'interest' => 'Become a mentor', 'button' => 'Become a Mentor'],
        ['id' => 'partnerships', 'icon' => 'fa-handshake-angle', 'title' => 'Become a Partner', 'text' => 'Support initiatives that create lasting impact.', 'interest' => 'Partner with us', 'button' => 'Become a Partner'],
        ['id' => 'volunteer', 'icon' => 'fa-hand-holding-heart', 'title' => 'Become a Volunteer', 'text' => 'Contribute your time, expertise, and passion.', 'interest' => 'Volunteer', 'button' => 'Become a Volunteer'],
    ];

    $partners = ['Corporations', 'Educational Institutions', 'Government Agencies', 'Community Organizations', 'Non-Profit Organizations', 'Business Associations'];
@endphp

<x-bmconnect.layout title="Get Involved" description="Become a member, mentor, partner, or volunteer with Black Men Connect.">

    <x-bmconnect.page-header title="Get Involved" />

    <div class="bm-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <x-bmconnect.section-title sub="Get Involved" title="Four Ways to Be Part of the Movement" :center="true" />
                </div>
            </div>
            <div class="row justify-content-center">
                @foreach ($ways as $way)
                    <div class="col-xl-3 col-md-6">
                        <div id="{{ $way['id'] }}" class="bm-card wow fadeInUp" data-wow-delay="{{ ($loop->index % 4) * 0.15 }}s">
                            <div class="bm-card-icon"><i class="fa-solid {{ $way['icon'] }}" aria-hidden="true"></i></div>
                            <h3>{{ $way['title'] }}</h3>
                            <p class="mb-4">{{ $way['text'] }}</p>
                            <x-bmconnect.button :href="route('bmconnect.contact', ['interest' => $way['interest']])">{{ $way['button'] }}</x-bmconnect.button>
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
                    <x-bmconnect.section-title sub="Sponsors & Community Partners" title="Sustainable Impact Requires Strong Partnerships" :center="true">Black Men Connect collaborates with:</x-bmconnect.section-title>
                </div>
            </div>
            <div class="row justify-content-center">
                @foreach ($partners as $partner)
                    <div class="col-xl-4 col-md-6">
                        <div class="bm-card wow fadeInUp" style="height: auto;">
                            <h3 class="mb-0">{{ $partner }}</h3>
                        </div>
                    </div>
                @endforeach
            </div>
            <div class="text-center mt-3 wow fadeInUp">
                <p class="text-white mb-4">Together we create opportunities and expand access for Black men and their families.</p>
                <x-bmconnect.button :href="route('bmconnect.contact', ['interest' => 'Sponsor an event or program'])" :highlighted="true">Become a Sponsor or Partner</x-bmconnect.button>
            </div>
        </div>
    </div>

</x-bmconnect.layout>
