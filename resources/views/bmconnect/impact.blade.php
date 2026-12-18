@php
    $areas = [
        ['icon' => 'fa-seedling', 'title' => 'Leadership Development', 'text' => 'Preparing the next generation of Black leaders.'],
        ['icon' => 'fa-chart-line', 'title' => 'Economic Empowerment', 'text' => 'Creating pathways to entrepreneurship, wealth, and financial independence.'],
        ['icon' => 'fa-heart-pulse', 'title' => 'Family & Wellness', 'text' => 'Supporting healthy individuals, families, and communities.'],
        ['icon' => 'fa-city', 'title' => 'Community Advancement', 'text' => 'Investing in initiatives that create lasting societal impact.'],
    ];
@endphp

<x-bmconnect.layout title="Community Impact" description="Black Men Connect invests in leadership development, economic empowerment, family and wellness, and community advancement.">

    <x-bmconnect.page-header title="Community Impact" crumb="Impact" />

    <div class="bm-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <x-bmconnect.section-title sub="Community Impact Areas" title="Strengthening Families, Communities, and Future Generations" :center="true" />
                </div>
            </div>
            <x-bmconnect.icon-cards :items="$areas" cols="col-xl-3 col-md-6" />
        </div>
    </div>

    <x-bmconnect.cta sub="Create Impact" title="Help Us Build a Stronger Future">Support initiatives that create lasting impact for Black men and their families.</x-bmconnect.cta>

</x-bmconnect.layout>
