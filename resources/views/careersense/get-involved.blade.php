@php
    $opportunities = [
        [
            'id' => 'become-a-mentor',
            'subtitle' => 'Become a Mentor',
            'title' => 'Share Your Professional Experience',
            'text' => 'Share your professional experience and help a newcomer, graduate, or fellow professional navigate career planning, workplace expectations, networking, transition, and professional growth.',
            'image' => 'home-9/news-04.jpg',
            'icon' => 'fa-solid fa-people-arrows',
            'highlight' => 'A single conversation with the right mentor can change the direction of a career.',
            'button' => 'Become a Mentor',
            'interest' => 'Mentorship',
        ],
        [
            'id' => 'become-a-speaker',
            'subtitle' => 'Become a Career Speaker or Facilitator',
            'title' => 'Share Practical Insight with Participants',
            'text' => 'Share practical insight through workshops, panel discussions, career conversations, and professional-development sessions.',
            'label' => 'Potential contributors include:',
            'image' => 'inner/news-grid-01.jpg',
            'items' => ['Human-resources professionals', 'Recruiters', 'Career coaches', 'Business leaders', 'Technology professionals', 'Entrepreneurs', 'Educators', 'Industry specialists', 'Leadership-development professionals'],
            'button' => 'Become a Speaker',
            'interest' => 'Professional development',
        ],
        [
            'id' => 'volunteer',
            'subtitle' => 'Volunteer With Us',
            'title' => 'Contribute Your Time and Knowledge',
            'text' => 'Contribute your time and knowledge by supporting:',
            'image' => 'home-8/choose-02.jpg',
            'icon' => 'fa-solid fa-hand-holding-heart',
            'highlight' => 'From mock interviews to event coordination, every skill you bring makes a difference.',
            'items' => ['Résumé and LinkedIn clinics', 'Mock interviews', 'Graduate career programs', 'Newcomer career programs', 'Career-transition workshops', 'Mentorship activities', 'Professional networking', 'Event coordination', 'Technology support', 'Employer engagement', 'Communications and outreach'],
            'button' => 'Volunteer With Career Sense',
            'interest' => 'Volunteering',
        ],
        [
            'id' => 'partner-with-us',
            'subtitle' => 'Partner With Us',
            'title' => 'Build a Stronger Career Ecosystem Together',
            'text' => 'Together, we can build stronger connections between education, talent, employment, professional development, and economic opportunity.',
            'label' => 'Career Sense welcomes collaboration with:',
            'image' => 'home-2/project-04.jpg',
            'items' => ['Employers and recruiters', 'Colleges and universities', 'Secondary schools', 'Settlement organizations', 'Professional associations', 'Community organizations', 'Government agencies', 'Training providers', 'Technology organizations', 'Sponsors and funders'],
            'button' => 'Become a Partner',
            'interest' => 'Partnership',
        ],
        [
            'id' => 'support-our-mission',
            'subtitle' => 'Support Our Mission',
            'title' => 'Help Us Reach More People',
            'text' => 'Your support can help Career Sense provide career-development programs, mentorship, employment-readiness resources, professional training, and networking opportunities to newcomers, graduates, and professionals.',
            'image' => 'home-7/about.jpg',
            'icon' => 'fa-solid fa-heart',
            'highlight' => 'Sponsors and donors make practical career support accessible to more people.',
            'items' => ['Career-development programs', 'Mentorship', 'Employment-readiness resources', 'Professional training', 'Networking opportunities'],
            'button' => 'Support Career Sense',
            'interest' => 'Sponsorship',
        ],
    ];
@endphp

<x-careersense.layout title="Get Involved">

    <x-careersense.breadcrumb title="Get Involved" image="home-7/video-img.jpg">
        Help create pathways to career success.
    </x-careersense.breadcrumb>

    <section class="section-padding fix">
        <div class="container">
            <x-careersense.section-title subtitle="Get Involved" title="Help Create Pathways to Career Success" :centered="true" class="mb-5">
                Career development is strengthened by community. Whether you are a professional, employer, educator, recruiter, volunteer, mentor, community organization, or donor, you can help individuals develop relevant skills, build professional networks, and access meaningful opportunities.
            </x-careersense.section-title>

            <div class="d-flex flex-wrap justify-content-center gap-2 mb-5 wow fadeInUp" data-wow-delay=".3s">
                @foreach ($opportunities as $opportunity)
                    <a href="#{{ $opportunity['id'] }}" class="cs-chip">{{ $opportunity['subtitle'] }}</a>
                @endforeach
            </div>

            @foreach ($opportunities as $opportunity)
                <x-careersense.feature-row
                    :id="$opportunity['id']"
                    :subtitle="$opportunity['subtitle']"
                    :title="$opportunity['title']"
                    :image="$opportunity['image']"
                    :items="$opportunity['items'] ?? []"
                    :items-label="$opportunity['label'] ?? null"
                    :reversed="$loop->odd === false"
                    :icon="$opportunity['icon'] ?? null"
                    :highlight="$opportunity['highlight'] ?? null"
                >
                    <p>{{ $opportunity['text'] }}</p>

                    <x-slot:actions>
                        <x-careersense.button :href="route('careersense.contact', ['interest' => $opportunity['interest']])" class="mt-4 wow fadeInUp" data-wow-delay=".5s">{{ $opportunity['button'] }}</x-careersense.button>
                    </x-slot:actions>
                </x-careersense.feature-row>
            @endforeach
        </div>
    </section>

    <x-careersense.cta title="Have Another Way to Help?">
        We would love to hear your ideas for supporting newcomers, graduates, and professionals in our community.

        <x-slot:actions>
            <x-careersense.button :href="route('careersense.contact')" class="bg-white-style">Get in Touch</x-careersense.button>
        </x-slot:actions>
    </x-careersense.cta>

</x-careersense.layout>
