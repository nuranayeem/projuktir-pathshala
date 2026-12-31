@use('App\Site\AdminLanguage')
@extends('site.website.layout')

{{-- The website from top to bottom: the header, every page with its sections, the footer.
     public/assets/site/editor.js: open, search, hide, delete and SEO --}}
@section('main-content')
    <div class="site-top">
        <label class="site-find">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input type="search" data-site-search
                placeholder="{{ AdminLanguage::pick('পেজ বা সেকশন খুঁজুন', 'Search pages and sections') }}"
                aria-label="{{ AdminLanguage::pick('পেজ বা সেকশন খুঁজুন', 'Search pages and sections') }}">
        </label>
        <a href="{{ route('admin.website.orders') }}" class="site-button">
            <i class="fa-solid fa-receipt" aria-hidden="true"></i> {{ AdminLanguage::pick('অর্ডার', 'Orders') }}
        </a>
        <a href="{{ config('website.url') }}" target="_blank" class="site-button">
            <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
            {{ AdminLanguage::pick('ওয়েবসাইট দেখুন', 'Open website') }}
        </a>
    </div>

    <div class="site-entry site-columns" aria-hidden="true">
        <span>{{ AdminLanguage::pick('পেজ', 'Page') }}</span>
        <span>{{ AdminLanguage::pick('স্লাগ', 'Slug') }}</span>
        <span>{{ AdminLanguage::pick('শেষ এডিট', 'Last edit') }}</span>
        <span>{{ AdminLanguage::pick('স্ট্যাটাস', 'Status') }}</span>
        <span></span>
    </div>

    <div data-site-layout="{{ route('admin.website.api', 'layout') }}" data-site-seo="{{ route('admin.website.seo', 'seo/PAGE') }}"
        data-site-save-seo="{{ route('admin.website.api', 'seo') }}" data-site-upload="{{ route('admin.website.api', 'media') }}"
        data-site-website="{{ config('website.url') }}">
        @foreach ($groups as $group)
            @php($isOpen = in_array($group['id'], ['header', 'home', 'footer'], true))
            <section class="site-page {{ $isOpen ? 'open' : '' }} is-{{ $group['status'] }}" data-page="{{ $group['id'] }}"
                data-place="{{ $group['id'] }}" data-name="{{ implode(' ', $group['name']).' '.($group['path'] ?? '') }}">
                <div class="site-entry site-page-head">
                    <h2>
                        <button type="button" class="site-toggle" aria-expanded="{{ $isOpen ? 'true' : 'false' }}" data-toggle-page>
                            <span class="site-tile tile-{{ $group['id'] }}"><i class="{{ $group['icon'] }}" aria-hidden="true"></i></span>
                            <span class="site-name">{{ AdminLanguage::pick(...$group['name']) }}</span>
                            <i class="fa-solid fa-chevron-right site-arrow" aria-hidden="true"></i>
                        </button>
                    </h2>
                    <span class="site-slug">
                        @if (isset($group['address']))
                            <a href="{{ config('website.url').$group['address'] }}" target="_blank">{{ $group['path'] }}</a>
                        @endif
                    </span>
                    <span class="site-date" data-date>{{ $group['date'] }}</span>
                    @include('site.website.status', ['place' => $group['id'], 'item' => $group])
                    <span class="site-actions">
                        @if ($group['hasSeo'])
                            <button type="button" class="site-button small" data-open-seo="{{ $group['id'] }}">
                                <i class="fa-brands fa-google" aria-hidden="true"></i> SEO
                            </button>
                        @endif
                        <a href="{{ $group['parts']->firstWhere('id')['link'] ?? '#' }}" class="site-button small icon edit" title="{{ AdminLanguage::pick('এডিট', 'Edit').': '.AdminLanguage::pick(...$group['name']) }}" aria-label="{{ AdminLanguage::pick('এডিট', 'Edit').': '.AdminLanguage::pick(...$group['name']) }}"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                        @include('site.website.delete', ['item' => $group])
                    </span>
                </div>

                <ul class="site-parts">
                    @foreach ($group['parts'] as $part)
                        <li class="site-entry is-{{ $part['status'] }}" data-place="{{ $part['place'] }}" data-name="{{ implode(' ', $part['name']) }}">
                            <a href="{{ $part['link'] }}" class="site-part-name">
                                <span class="site-name">{{ AdminLanguage::pick(...$part['name']) }}</span>
                                @if ($part['note'])
                                    <small>{{ $part['note'] }}</small>
                                @endif
                            </a>
                            <span class="site-slug"></span>
                            <span class="site-date" data-date>{{ $part['date'] }}</span>
                            @include('site.website.status', ['place' => $part['place'], 'item' => $part])
                            <span class="site-actions">
                                <a href="{{ $part['link'] }}" class="site-button small icon edit" title="{{ AdminLanguage::pick('এডিট', 'Edit').': '.AdminLanguage::pick(...$part['name']) }}" aria-label="{{ AdminLanguage::pick('এডিট', 'Edit').': '.AdminLanguage::pick(...$part['name']) }}"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                                @include('site.website.delete', ['item' => $part])
                            </span>
                        </li>
                    @endforeach
                </ul>
            </section>
        @endforeach
    </div>

    <p class="site-nothing" data-site-nothing hidden>
        {{ AdminLanguage::pick('এই নামে কিছু নেই। অন্য শব্দ লিখে দেখুন।', 'Nothing has this name. Try another word.') }}
    </p>

    {{-- What was deleted. The script fills it from the lists above --}}
    <section class="site-page site-deleted open" data-site-deleted hidden>
        <div class="site-entry site-page-head">
            <h2>
                <span class="site-tile"><i class="fa-solid fa-trash-can" aria-hidden="true"></i></span>
                <span class="site-name">{{ AdminLanguage::pick('মুছে ফেলা', 'Recently deleted') }}</span>
            </h2>
        </div>
        <ul class="site-parts"></ul>
    </section>

    <dialog class="site-dialog" data-site-dialog aria-labelledby="site-seo-title">
        <form method="dialog" novalidate>
            <h2 id="site-seo-title"></h2>
            <div class="site-google" aria-hidden="true">
                <small data-google-link></small>
                <b data-google-title></b>
                <p data-google-text></p>
            </div>
            <div data-seo-fields></div>
            <p class="site-problem" role="alert" data-seo-problem></p>
            <div class="site-dialog-actions">
                <button type="button" class="site-button" data-seo-close>{{ AdminLanguage::pick('বাতিল', 'Cancel') }}</button>
                <button type="submit" class="site-button main">{{ AdminLanguage::pick('সেভ করুন', 'Save') }}</button>
            </div>
        </form>
    </dialog>
@endsection
