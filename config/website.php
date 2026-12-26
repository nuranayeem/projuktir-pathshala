<?php

/* The website (Next.js) that this dashboard changes: app/Site/WebsiteController.php */
return [
    'url' => rtrim(env('WEBSITE_URL', ''), '/'), // for example https://projuktirpathshala.com
    'key' => env('WEBSITE_KEY', ''), // the same as DASHBOARD_KEY of our API

    // Who gets the answers to the emails of the dashboard: they come from an address nobody reads
    'reply_to' => env('WEBSITE_REPLY_TO', ''),

    'timezone' => 'Asia/Dhaka', // of the times that are typed in the dashboard
];
