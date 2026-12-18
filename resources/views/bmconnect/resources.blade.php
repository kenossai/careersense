@php
    $hubs = [
        ['id' => 'career-hub', 'icon' => 'fa-briefcase', 'title' => 'Career Hub', 'text' => 'Tools and guidance for career growth.'],
        ['id' => 'business-hub', 'icon' => 'fa-store', 'title' => 'Business Hub', 'text' => 'Support for building and growing businesses.'],
        ['id' => 'wealth-hub', 'icon' => 'fa-coins', 'title' => 'Wealth Hub', 'text' => 'Education for long-term financial success.'],
        ['id' => 'events', 'icon' => 'fa-calendar-days', 'title' => 'Events', 'text' => 'Gatherings that bring the community together.'],
    ];
@endphp

<x-bmconnect.layout title="Resources" description="Career, business, and wealth resources and events from Black Men Connect.">

    <x-bmconnect.page-header title="Resources" />

    <div class="bm-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <x-bmconnect.section-title sub="Resources" title="Resources to Help You Grow" :center="true">Our hubs are being prepared. Join Black Men Connect to be among the first to know when they open.</x-bmconnect.section-title>
                </div>
            </div>
            <div class="row justify-content-center">
                @foreach ($hubs as $hub)
                    <div class="col-xl-3 col-md-6">
                        <div id="{{ $hub['id'] }}" class="bm-card wow fadeInUp" data-wow-delay="{{ $loop->index * 0.15 }}s">
                            <div class="bm-card-icon"><i class="fa-solid {{ $hub['icon'] }}" aria-hidden="true"></i></div>
                            <h3>{{ $hub['title'] }}</h3>
                            <p>{{ $hub['text'] }}</p>
                            <span class="bm-row-label mt-3 mb-0">Coming soon</span>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </div>

    <x-bmconnect.cta sub="Stay Connected" title="Be the First to Know">Become a member and we will let you know as each hub opens.</x-bmconnect.cta>

</x-bmconnect.layout>
