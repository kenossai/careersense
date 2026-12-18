@php
    $stories = [
        ['icon' => 'fa-arrow-trend-up', 'title' => 'Career Advancement'],
        ['icon' => 'fa-store', 'title' => 'Business Growth'],
        ['icon' => 'fa-user-group', 'title' => 'Successful Mentorship Relationships'],
        ['icon' => 'fa-people-roof', 'title' => 'Community Leadership'],
        ['icon' => 'fa-star', 'title' => 'Personal Transformation'],
    ];
@endphp

<x-bmconnect.layout title="Stories of Growth" description="Real connections. Real impact. Stories from Black Men Connect members.">

    <x-bmconnect.page-header title="Stories of Growth" crumb="Stories" />

    <div class="bm-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <x-bmconnect.section-title sub="Stories of Growth" title="Real Connections. Real Impact." :center="true">Our members will share stories of:</x-bmconnect.section-title>
                </div>
            </div>
            <x-bmconnect.info-cards :items="$stories" cols="col-xl-4 col-md-6" />
            <div class="row mt-4">
                <div class="col-lg-10 offset-lg-1">
                    <div class="bm-quote wow fadeInUp">
                        <p>Every success story strengthens our collective future.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-bmconnect.cta sub="Be Part of the Story" title="Your Story Could Be Next">Join the community and grow with a network that has your back.</x-bmconnect.cta>

</x-bmconnect.layout>
