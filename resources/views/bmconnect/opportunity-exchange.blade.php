@php
    $exchange = [
        ['icon' => 'fa-briefcase', 'title' => 'Career Opportunities', 'list' => ['Job openings', 'Internships', 'Leadership positions']],
        ['icon' => 'fa-building', 'title' => 'Business Opportunities', 'list' => ['Partnerships', 'Joint ventures', 'Supplier opportunities', 'Procurement opportunities']],
        ['icon' => 'fa-coins', 'title' => 'Investment Opportunities', 'list' => ['Investor introductions', 'Business investment opportunities', 'Real estate opportunities']],
        ['icon' => 'fa-people-group', 'title' => 'Community Opportunities', 'list' => ['Board appointments', 'Volunteer leadership roles', 'Community initiatives']],
    ];
@endphp

<x-bmconnect.layout title="The Opportunity Exchange" description="A unique platform where Black Men Connect members discover and share career, business, investment, and community opportunities.">

    <x-bmconnect.page-header title="The Opportunity Exchange" crumb="Opportunity Exchange" />

    <div class="bm-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <x-bmconnect.section-title sub="Signature Initiative" title="Relationships That Become Real Outcomes" :center="true">A unique platform where members can discover and share opportunities.</x-bmconnect.section-title>
                </div>
            </div>
            <x-bmconnect.info-cards :items="$exchange" cols="col-xl-3 col-md-6" />
            <div class="row mt-4">
                <div class="col-lg-10 offset-lg-1">
                    <div class="bm-quote wow fadeInUp">
                        <p>The Opportunity Exchange is designed to transform relationships into real economic outcomes.</p>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <x-bmconnect.cta sub="Join the Exchange" title="Open Doors for Yourself and Others">Become a member to discover and share opportunities with the network.</x-bmconnect.cta>

</x-bmconnect.layout>
