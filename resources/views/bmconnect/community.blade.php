@php
    $groups = [
        ['icon' => 'fa-user-graduate', 'title' => 'Students & Graduates', 'text' => 'Building confidence, skills, and professional networks.'],
        ['icon' => 'fa-laptop-code', 'title' => 'Young Professionals', 'text' => 'Accelerating career growth and leadership development.'],
        ['icon' => 'fa-rocket', 'title' => 'Entrepreneurs', 'text' => 'Launching, growing, and scaling businesses.'],
        ['icon' => 'fa-user-tie', 'title' => 'Executives & Leaders', 'text' => 'Giving back through mentorship while expanding influence and impact.'],
        ['icon' => 'fa-screwdriver-wrench', 'title' => 'Skilled Trades & Technicians', 'text' => 'Creating networks and pathways for career advancement and business growth.'],
        ['icon' => 'fa-people-roof', 'title' => 'Community Builders', 'text' => 'Strengthening families and communities through collective action.'],
    ];
@endphp

<x-bmconnect.layout title="Our Community" description="Black Men Connect welcomes men from every stage of life and career.">

    <x-bmconnect.page-header title="Our Community" />

    <div class="bm-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <x-bmconnect.section-title sub="Who We Serve" title="Men From Every Stage of Life and Career" :center="true">Black Men Connect welcomes men from every stage of life and career.</x-bmconnect.section-title>
                </div>
            </div>
            <x-bmconnect.icon-cards :items="$groups" />
        </div>
    </div>

    <x-bmconnect.cta sub="Find Your Place" title="There Is a Place for You Here">Join a community committed to growth, support, and success.</x-bmconnect.cta>

</x-bmconnect.layout>
