<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Domain
    |--------------------------------------------------------------------------
    |
    | When a domain is set, the Black Men Connect website is served from the
    | root of that domain. When it is empty, the website is served locally
    | under the "/bmconnect" path prefix instead.
    |
    */

    'domain' => env('BMCONNECT_DOMAIN'),

    'name' => 'Black Men Connect',

    'short_name' => 'BMConnect',

    'tagline' => 'Stronger Together. Greater Tomorrow.',

    'description' => 'Black Men Connect is a community-driven platform that brings Black men together to build meaningful relationships, access opportunities, strengthen families, grow businesses, and create lasting economic and social impact.',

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
        'email' => env('BMCONNECT_EMAIL'),
        'phone' => env('BMCONNECT_PHONE'),
        'location' => env('BMCONNECT_LOCATION'),
        'inbox' => env('BMCONNECT_INBOX', env('BMCONNECT_EMAIL', env('MAIL_FROM_ADDRESS', 'hello@example.com'))),
    ],

    'social' => [
        'linkedin' => env('BMCONNECT_LINKEDIN_URL'),
        'facebook' => env('BMCONNECT_FACEBOOK_URL'),
        'instagram' => env('BMCONNECT_INSTAGRAM_URL'),
        'x' => env('BMCONNECT_X_URL'),
    ],

    /*
    |--------------------------------------------------------------------------
    | Contact Form Options
    |--------------------------------------------------------------------------
    */

    'interests' => [
        'Become a member',
        'Find a mentor',
        'Become a mentor',
        'Volunteer',
        'Partner with us',
        'Sponsor an event or program',
        'Join the leadership team or advisory board',
        'General question',
    ],

];
