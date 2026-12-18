<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Domain
    |--------------------------------------------------------------------------
    |
    | When a domain is set, the Career Sense website is served from the root
    | of that domain (e.g. careersense.ca). When it is empty, the website is
    | served locally under the "/careersense" path prefix instead.
    |
    */

    'domain' => env('CAREERSENSE_DOMAIN'),

    'name' => 'Career Sense',

    'legal_name' => 'Career Sense Inc.',

    'tagline' => 'Building Careers. Creating Opportunities. Transforming Lives.',

    'description' => 'Career Sense Inc. is a not-for-profit career-service and professional-development organization that empowers newcomers, graduates, and professionals through employment support, career guidance, training, mentorship, networking, and practical development resources.',

    /*
    |--------------------------------------------------------------------------
    | Contact Details
    |--------------------------------------------------------------------------
    |
    | Blank values are hidden on the website. "inbox" receives the messages
    | submitted through the contact form.
    |
    */

    'contact' => [
        'email' => env('CAREERSENSE_EMAIL', 'info@careersense.ca'),
        'phone' => env('CAREERSENSE_PHONE'),
        'location' => env('CAREERSENSE_LOCATION', 'Canada'),
        'inbox' => env('CAREERSENSE_INBOX', env('CAREERSENSE_EMAIL', 'info@careersense.ca')),
    ],

    'social' => [
        'linkedin' => env('CAREERSENSE_LINKEDIN_URL'),
        'facebook' => env('CAREERSENSE_FACEBOOK_URL'),
        'instagram' => env('CAREERSENSE_INSTAGRAM_URL'),
        'x' => env('CAREERSENSE_X_URL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact Form Options
    |--------------------------------------------------------------------------
    */

    'audiences' => [
        'Student',
        'Recent graduate',
        'Newcomer',
        'Job seeker',
        'Early-career professional',
        'Experienced professional',
        'Professional navigating a career transition',
        'Mentor or career coach',
        'Volunteer',
        'Employer or recruiter',
        'Educational institution',
        'Community organization',
        'Sponsor or donor',
        'Other',
    ],

    'interests' => [
        'Career coaching',
        'Résumé or LinkedIn support',
        'Interview preparation',
        'Newcomer career support',
        'Graduate career support',
        'Career transition',
        'Professional development',
        'Leadership development',
        'Mentorship',
        'Networking and events',
        'Volunteering',
        'Partnership',
        'Sponsorship',
        'Other',
    ],

];
