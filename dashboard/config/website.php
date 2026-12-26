<?php

/* The website (Next.js) that this dashboard changes: app/Site/WebsiteController.php */
return [
    'url' => rtrim(env('WEBSITE_URL', ''), '/'), // for example https://projuktirpathshala.com
    'key' => env('WEBSITE_KEY', ''), // the same as DASHBOARD_KEY of our API

    // Who gets the answers to the emails of the dashboard: they come from an address nobody reads
    'reply_to' => env('WEBSITE_REPLY_TO', ''),

    // Gets the emails for the staff without a Gmail address, such as "somebody has logged in"
    'office_email' => env('WEBSITE_OFFICE_EMAIL', ''),

    'phone' => '01733-662435', // in the emails: who needs help calls it

    'timezone' => 'Asia/Dhaka', // of the times that are typed in the dashboard
];
