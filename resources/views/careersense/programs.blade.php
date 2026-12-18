@php
    $programs = [
        [
            'id' => 'career-launch',
            'name' => 'Career Launch Program',
            'tagline' => 'Start Your Career with Confidence',
            'description' => 'Designed for students, graduates, newcomers, and individuals preparing to enter or re-enter the workforce.',
            'label' => 'Program topics may include:',
            'topics' => ['Career exploration', 'Identifying strengths and transferable skills', 'Setting professional goals', 'Understanding workplace expectations', 'Preparing a professional résumé', 'Developing an effective job-search plan', 'Building interview confidence', 'Creating a professional network'],
            'button' => 'Register Your Interest',
            'interest' => 'Career coaching',
        ],
        [
            'id' => 'graduate-career-accelerator',
            'name' => 'Graduate Career Accelerator',
            'tagline' => 'Move from Education to Employment',
            'description' => 'A career-readiness program designed to help college and university students and recent graduates prepare for professional opportunities.',
            'label' => 'Program topics may include:',
            'topics' => ['Graduate job-search strategies', 'Entry-level résumé development', 'Interview preparation', 'Workplace communication', 'Personal branding', 'Networking fundamentals', 'Internship and employment preparation', 'Early-career planning'],
            'button' => 'Join the Graduate Program',
            'interest' => 'Graduate career support',
        ],
        [
            'id' => 'newcomer-career-navigation',
            'name' => 'Newcomer Career Navigation Program',
            'tagline' => 'Translate Your Experience into Opportunity',
            'description' => 'A focused program that supports newcomers and internationally trained professionals in navigating the Canadian workplace.',
            'label' => 'Program topics may include:',
            'topics' => ['Understanding the Canadian employment environment', 'Communicating international experience', 'Résumé adaptation', 'Interview preparation', 'Workplace culture and communication', 'Professional networking', 'Mentorship', 'Career-pathway planning'],
            'button' => 'Explore Newcomer Support',
            'interest' => 'Newcomer career support',
        ],
        [
            'id' => 'resume-and-profile-clinic',
            'name' => 'Résumé and Professional Profile Clinic',
            'tagline' => 'Present Your Experience Effectively',
            'description' => 'Participants receive practical guidance on developing professional résumés, CVs, cover letters, LinkedIn profiles, and career summaries.',
            'label' => 'The clinic may include:',
            'topics' => ['Résumé and CV fundamentals', 'Content and formatting guidance', 'Achievement-focused writing', 'Communicating transferable skills', 'Tailoring applications to opportunities', 'LinkedIn profile development', 'Individual profile reviews', 'Recommendations for improvement'],
            'button' => 'Join a Career Clinic',
            'interest' => 'Résumé or LinkedIn support',
        ],
        [
            'id' => 'interview-success-workshop',
            'name' => 'Interview Success Workshop',
            'tagline' => 'Prepare. Practise. Communicate with Confidence.',
            'description' => 'A practical workshop that helps graduates, newcomers, and professionals prepare for interviews and communicate their value effectively.',
            'label' => 'The workshop may include:',
            'topics' => ['Interview preparation techniques', 'Behavioural and situational questions', 'Communicating skills and accomplishments', 'Presenting international or transferable experience', 'Mock interviews', 'Role-playing exercises', 'Constructive feedback', 'Post-interview follow-up'],
            'button' => 'Register for a Workshop',
            'interest' => 'Interview preparation',
        ],
        [
            'id' => 'career-transition-program',
            'name' => 'Career Transition Program',
            'tagline' => 'Prepare for Your Next Professional Chapter',
            'description' => 'Designed for professionals moving into a new role, industry, profession, or stage of employment.',
            'label' => 'Program topics may include:',
            'topics' => ['Career-transition assessment', 'Transferable-skills identification', 'Professional-brand repositioning', 'Résumé and LinkedIn updates', 'Networking strategies', 'Interview preparation', 'Industry-transition planning', 'Return-to-work support'],
            'button' => 'Start Your Transition',
            'interest' => 'Career transition',
        ],
        [
            'id' => 'career-mentorship',
            'name' => 'Career Mentorship Program',
            'tagline' => 'Learn from Experience',
            'description' => 'Participants are connected with professionals who can share workplace insights and support career development.',
            'label' => 'Mentorship areas may include:',
            'topics' => ['Career planning', 'Industry orientation', 'Workplace integration', 'Networking', 'Professional communication', 'Career transition', 'Personal branding', 'Professional confidence'],
            'button' => 'Find a Mentor',
            'interest' => 'Mentorship',
        ],
        [
            'id' => 'recruiters-connect',
            'name' => 'Recruiters Connect',
            'tagline' => 'Connecting Talent with Opportunity',
            'description' => 'Recruiters Connect brings job seekers, graduates, professionals, employers, recruiters, industry leaders, and community partners together.',
            'label' => 'The program is designed to:',
            'topics' => ['Expand professional networks', 'Create opportunities for employer engagement', 'Increase awareness of available career paths', 'Help participants understand recruitment expectations', 'Enable employers to connect with diverse talent', 'Promote internships, entry-level roles, professional positions, and advancement opportunities'],
            'button' => 'Attend Recruiters Connect',
            'interest' => 'Networking and events',
        ],
        [
            'id' => 'professional-development-series',
            'name' => 'Professional Development Series',
            'tagline' => 'Keep Learning. Keep Growing.',
            'description' => 'A series of workshops and conversations supporting continued professional growth.',
            'label' => 'Topics may include:',
            'topics' => ['Workplace communication', 'Leadership and people skills', 'Career advancement', 'Personal branding', 'Relationship building', 'Professional confidence', 'Workplace culture', 'Continuous learning', 'Strategic networking', 'Managing career change'],
            'button' => 'View Upcoming Sessions',
            'interest' => 'Professional development',
        ],
        [
            'id' => 'emerging-leaders',
            'name' => 'Emerging Leaders Program',
            'tagline' => 'Prepare for Greater Responsibility',
            'description' => 'A development program for early-career and experienced professionals preparing for leadership opportunities.',
            'label' => 'Program topics may include:',
            'topics' => ['Personal leadership', 'Communication and influence', 'Team collaboration', 'Stakeholder management', 'Decision-making', 'Conflict navigation', 'Professional presence', 'Career-advancement planning'],
            'button' => 'Explore Leadership Development',
            'interest' => 'Leadership development',
        ],
    ];
@endphp

<x-careersense.layout title="Programs">

    <x-careersense.breadcrumb title="Our Programs" current="Programs" image="home-1/project-01.jpg">
        Practical knowledge, professional-development tools, and meaningful connections for individuals at different stages of their careers.
    </x-careersense.breadcrumb>

    <section class="pricing-section-2 section-padding fix section-bg">
        <div class="container-fluid px-4 px-xxl-5">
            <x-careersense.section-title subtitle="Career Sense Programs" title="Programs That Prepare, Connect, and Empower" :centered="true">
                Career Sense programs provide practical knowledge, professional-development tools, and meaningful connections for individuals at different stages of their careers.
            </x-careersense.section-title>

            <div class="d-flex flex-wrap justify-content-center gap-2 mb-4 wow fadeInUp" data-wow-delay=".3s">
                @foreach ($programs as $program)
                    <a href="#{{ $program['id'] }}" class="cs-chip">{{ $program['name'] }}</a>
                @endforeach
            </div>

            <div class="row row-cols-1 row-cols-md-2 row-cols-xl-3 row-cols-xxl-5 justify-content-center">
                @foreach ($programs as $program)
                    <div id="{{ $program['id'] }}" class="col wow fadeInUp" data-wow-delay=".{{ 3 + ($loop->index % 5) }}s">
                        <div class="pricing-box-items cs-program-card">
                            <div class="pricing-head">
                                <h2>{{ sprintf('%02d', $loop->iteration) }}</h2>
                                <sup>Career Sense Program</sup>
                            </div>
                            <div class="pricing-content">
                                <span>{{ $program['tagline'] }}</span>
                                <h3>{{ $program['name'] }}</h3>
                                <div class="line"></div>
                                <p>{{ $program['description'] }}</p>
                                <button type="button" class="cs-program-toggle" aria-expanded="false" aria-controls="panel-{{ $program['id'] }}">View topics <i class="fa-solid fa-chevron-down"></i></button>
                            </div>
                            <div class="cs-program-panel" id="panel-{{ $program['id'] }}">
                                <h4 class="cs-topics-label">{{ $program['label'] }}</h4>
                                <ul>
                                    @foreach ($program['topics'] as $topic)
                                        <li>
                                            <img src="{{ asset('themes/careersense/img/home-1/icon/check-icon.svg') }}" alt="">
                                            {{ $topic }}
                                        </li>
                                    @endforeach
                                </ul>
                                <a href="{{ route('careersense.contact', ['interest' => $program['interest']]) }}" class="pricing-theme-btn">
                                {{ $program['button'] }}
                                <i class="fa-solid fa-arrow-right"></i>
                            </a>
                            </div>
                        </div>
                    </div>
                @endforeach
            </div>
        </div>
    </section>

    <x-careersense.cta title="Not Sure Which Program Fits You?">
        Tell us where you are in your career journey and we will recommend the program, workshop, or mentorship opportunity that suits you best.

        <x-slot:actions>
            <x-careersense.button :href="route('careersense.contact')" class="bg-white-style">Talk to Our Team</x-careersense.button>
        </x-slot:actions>
    </x-careersense.cta>

</x-careersense.layout>

@pushOnce('scripts')
    <script>
        (function () {
            var cards = document.querySelectorAll('.cs-program-card');

            function setOpen(card, open) {
                card.classList.toggle('is-open', open);
                card.querySelector('.cs-program-toggle').setAttribute('aria-expanded', open ? 'true' : 'false');
            }

            cards.forEach(function (card) {
                card.querySelector('.cs-program-toggle').addEventListener('click', function (event) {
                    event.stopPropagation();
                    var willOpen = !card.classList.contains('is-open');
                    cards.forEach(function (other) { setOpen(other, false); });
                    setOpen(card, willOpen);
                });
            });

            document.addEventListener('click', function (event) {
                if (!event.target.closest('.cs-program-card')) {
                    cards.forEach(function (card) { setOpen(card, false); });
                }
            });

            document.addEventListener('keydown', function (event) {
                if (event.key === 'Escape') {
                    cards.forEach(function (card) { setOpen(card, false); });
                }
            });
        })();
    </script>
@endPushOnce
