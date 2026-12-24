<?php

/* The website (Next.js) that this dashboard changes: app/Site/WebsiteController.php */
return [
    'url' => rtrim(env('WEBSITE_URL', ''), '/'), // for example https://projuktir-pathshala.vercel.app
    'key' => env('WEBSITE_KEY', ''), // the same as DASHBOARD_KEY of our API

    'timezone' => 'Asia/Dhaka', // of the times that are typed in the dashboard
];
