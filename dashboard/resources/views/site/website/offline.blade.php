@extends('site.website.layout')
@use('App\Site\AdminLanguage')

@section('main-content')
    <div class="card">
        <div class="card-body">
            @if ($problem === 'settings')
                <h5>{{ AdminLanguage::pick('ওয়েবসাইট এখনো যুক্ত করা হয়নি', 'The website is not connected yet') }}</h5>
                <p class="mb-0">
                    {{ AdminLanguage::pick('EduEx-এর .env ফাইলে এই দুটি দিন:', 'Set these two in the .env file of EduEx:') }}
                    <code>WEBSITE_URL</code>, <code>WEBSITE_KEY</code> (<code>docs/site/README.md</code>)
                </p>
            @else
                <h5>{{ AdminLanguage::pick('ওয়েবসাইট সাড়া দিচ্ছে না', 'The website does not answer') }}</h5>
                <p><code>{{ config('website.url') }}</code></p>
                <p>{{ AdminLanguage::pick(
                    'ওয়েবসাইটটি চালু আছে কি না দেখুন। চালু থাকলে EduEx-এর WEBSITE_KEY আর ওয়েবসাইটের DASHBOARD_KEY একই কি না দেখুন।',
                    'Check that the website is online. If it is, WEBSITE_KEY of EduEx and DASHBOARD_KEY of the website must be the same.',
                ) }}</p>
                <a href="{{ url()->current() }}" class="btn btn-primary">{{ AdminLanguage::pick('আবার চেষ্টা করুন', 'Try again') }}</a>
            @endif
        </div>
    </div>
@endsection
