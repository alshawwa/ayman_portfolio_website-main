<?php

return [

    /*
    | Public locales. Arabic is the primary language and lives at the root;
    | English mirrors the same structure under /en.
    */
    'locales' => [
        'ar' => ['prefix' => '', 'dir' => 'rtl', 'label' => 'عربي', 'og' => 'ar_AR'],
        'en' => ['prefix' => 'en', 'dir' => 'ltr', 'label' => 'EN', 'og' => 'en_US'],
    ],

    // Where contact-form notifications go; defaults to the email set in the profile page.
    'notify_email' => env('CONTACT_NOTIFY_EMAIL'),

    // Rendition name => max edge in pixels; every uploaded image gets these WebP sizes.
    'image_sizes' => ['sm' => 480, 'md' => 960, 'lg' => 1920],

    'per_page' => 12,

];
