<?php

return [

    /*
    |--------------------------------------------------------------------------
    | Studio details
    |--------------------------------------------------------------------------
    |
    | Contact details render only when set, so no placeholder email or booking
    | link ever reaches the page. They also feed the Organization schema. The
    | studio's own email, phone, Instagram and LinkedIn are the defaults; the
    | env can override them.
    |
    */

    'name' => 'The Ordinary Agency',

    'email' => env('AGENCY_EMAIL', 'hello@theordinaryagency.com'),

    'phone' => env('AGENCY_PHONE', '+91 99744 57275'),

    'booking_url' => env('AGENCY_BOOKING_URL'),

    'social' => array_filter([
        'Instagram' => env('AGENCY_INSTAGRAM_URL', 'https://www.instagram.com/theordinaryagencyin/'),
        'LinkedIn' => env('AGENCY_LINKEDIN_URL', 'https://www.linkedin.com/company/the-ordinary-agency/'),
        'Behance' => env('AGENCY_BEHANCE_URL'),
        'Dribbble' => env('AGENCY_DRIBBBLE_URL'),
    ]),

    'og_image' => 'img/og-default.jpg',

    /*
    | Where the studio takes work from, used as schema.org areaServed: India first, plus remote clients abroad.
    */

    'area_served' => ['India', 'Worldwide'],

    /*
    | Cities the studio meets clients in person (there's no walk-in office). Used as areaServed on the
    | Ahmedabad and manufacturing landing pages.
    */

    'local_areas' => ['Ahmedabad', 'Gandhinagar', 'Sanand', 'Kalol', 'Mehsana'],

    /*
    | WhatsApp number in international format, digits only. Defaults to the studio phone.
    */

    'whatsapp' => env('AGENCY_WHATSAPP', preg_replace('/\D/', '', env('AGENCY_PHONE', '+91 99744 57275'))),

    /*
    | The person clients work with. The "Who you'll work with" block on the landing pages renders
    | only once a name is set, so no placeholder person ever reaches the page.
    */

    'founder' => [
        'name' => env('AGENCY_FOUNDER_NAME'),
        'role' => env('AGENCY_FOUNDER_ROLE', 'Founder'),
        'bio' => env('AGENCY_FOUNDER_BIO'),
        'photo' => env('AGENCY_FOUNDER_PHOTO'),
    ],

];
