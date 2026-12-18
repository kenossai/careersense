@php
    $programs = [
        [
            'id' => 'blackmen-forum',
            'title' => 'Blackmen Forum',
            'image' => 'workshop.jpg',
            'alt' => 'Men and women gathered around a table in discussion',
            'intro' => 'Small-group networking communities that foster genuine relationships, accountability, and personal growth. Monthly discussions focus on:',
            'list' => ['Leadership', 'Career growth', 'Fatherhood', 'Mental wellness', 'Faith and purpose', 'Financial success'],
            'interest' => 'Become a member',
        ],
        [
            'id' => 'rise-mentorship-network',
            'title' => 'Rise Mentorship Network',
            'image' => 'mentoring.jpg',
            'alt' => 'A mentor guiding a colleague through information on a tablet',
            'intro' => 'Connecting students and emerging professionals with accomplished leaders and mentors. Participants receive:',
            'list' => ['One-on-one mentoring', 'Career coaching', 'Professional guidance', 'Leadership development'],
            'interest' => 'Find a mentor',
        ],
        [
            'id' => 'career-accelerator-program',
            'title' => 'Career Accelerator Program',
            'image' => 'laptop.jpg',
            'alt' => 'Colleagues working together on a laptop',
            'intro' => 'Designed to support members seeking new opportunities or career advancement. Topics include:',
            'list' => ['Resume optimization', 'Interview preparation', 'Personal branding', 'Corporate leadership', 'Executive readiness'],
            'interest' => 'Become a member',
        ],
        [
            'id' => 'business-builders-collective',
            'title' => 'Business Builders Collective',
            'image' => 'collaboration.jpg',
            'alt' => 'A team collaborating over plans at a table',
            'intro' => 'Supporting Black entrepreneurs with:',
            'list' => ['Business coaching', 'Startup support', 'Growth strategies', 'Access to funding networks', 'Collaboration opportunities'],
            'interest' => 'Become a member',
        ],
        [
            'id' => 'wealth-investment-circle',
            'title' => 'Wealth & Investment Circle',
            'image' => 'planning.jpg',
            'alt' => 'A group reviewing documents together',
            'intro' => 'Helping members build long-term financial success through education on:',
            'list' => ['Investing', 'Home ownership', 'Real estate', 'Retirement planning', 'Wealth preservation', 'Generational wealth'],
            'interest' => 'Become a member',
        ],
        [
            'id' => 'executive-leadership-forum',
            'title' => 'Executive Leadership Forum',
            'image' => 'office.jpg',
            'alt' => 'Two leaders in conversation in an office',
            'intro' => 'A private network for senior leaders and executives focused on:',
            'list' => ['Executive mentoring', 'Leadership insights', 'Board readiness', 'Strategic relationships', 'Community influence'],
            'interest' => 'Become a member',
        ],
    ];
@endphp

<x-bmconnect.layout title="Programs" description="Six programs for networking, mentorship, career growth, entrepreneurship, wealth building, and executive leadership.">

    <x-bmconnect.page-header title="Our Programs" crumb="Programs" />

    <div class="bm-section">
        <div class="container">
            <div class="row section-row">
                <div class="col-lg-12">
                    <x-bmconnect.section-title sub="Our Programs" title="Programs That Build Brotherhood and Opportunity" :center="true">Six programs for every stage of life and career.</x-bmconnect.section-title>
                </div>
            </div>
            @foreach ($programs as $program)
                <x-bmconnect.feature-row
                    :id="$program['id']"
                    :image="$program['image']"
                    :alt="$program['alt']"
                    :label="'Program '.sprintf('%02d', $loop->iteration)"
                    :title="$program['title']"
                    :list="$program['list']"
                    :reverse="$loop->even"
                    :cta="['Join This Program', route('bmconnect.contact', ['interest' => $program['interest']])]"
                >{{ $program['intro'] }}</x-bmconnect.feature-row>
            @endforeach
        </div>
    </div>

    <x-bmconnect.cta sub="Get Started" title="Find the Program That Fits Your Journey">Tell us where you are and where you want to go, and we will help you connect.</x-bmconnect.cta>

</x-bmconnect.layout>
