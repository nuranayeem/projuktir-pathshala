@extends('site.website.layout', ['heading' => $settings['name'][\App\Site\AdminLanguage::current()]])
@use('App\Site\AdminLanguage')

@section('main-content')
    <div>
        <div class="site-intro">
            <p>{{ AdminLanguage::pick(
                'মোট '.count($items).'টি। বদলাতে নামে ক্লিক করুন। উপরেরটি ওয়েবসাইটে আগে দেখা যায়।',
                count($items).' in the list. Click a name to change it. The first one is shown first on the website.',
            ) }}
                @if ($list === 'stories')
                    <br>{{ AdminLanguage::pick('হোম পেজে এখন দেখাচ্ছে:', 'On the home page now:') }}
                    <b data-on-home>{{ collect($items)->where('showOnHome', true)->count() }}</b>.
                    {{ AdminLanguage::pick('পাশের সুইচ দিয়ে চালু বা বন্ধ করুন। এক সারিতে ৪টি, তাই ৪, ৮ বা ১২টি রাখলে সুন্দর দেখায়।', 'Use the switch of a video to change it. A row has 4, so 4, 8 or 12 look best.') }}
                @endif
            </p>
            <a href="{{ $address }}" target="_blank" class="btn btn-outline-secondary">{{ AdminLanguage::pick('ওয়েবসাইটে দেখুন', 'See on the website') }}</a>
            <a href="{{ route('admin.website.items.new', $list) }}" class="btn btn-primary">
                <i class="fas fa-plus"></i> {{ AdminLanguage::pick('নতুন যোগ করুন', 'Add new') }}
            </a>
        </div>

        <div class="card">
            <ul class="site-items" data-site-items="{{ route('admin.website.api', $list) }}">
                @foreach ($items as $item)
                    @php($image = $settings['image'] ? $item[$settings['image']] ?? '' : '')
                    <li data-id="{{ $item['id'] }}">
                        @if ($image)
                            <img src="{{ str_starts_with($image, '/') ? config('website.url').$image : $image }}" alt="">
                        @endif
                        <a href="{{ route('admin.website.items.edit', [$list, $item['id']]) }}">{{ $item[$settings['title']][AdminLanguage::current()] ?: $item[$settings['title']]['bn'] }}</a>
                        @isset($item['tag'])
                            <span class="site-tag">{{ $item['tag'] }}</span>
                        @endisset
                        @if ($item['isMissing'] ?? false)
                            <span class="site-tag missing">{{ AdminLanguage::pick('ভিডিও দেওয়া হয়নি', 'No video yet') }}</span>
                        @endif
                        @if ($item['isExpired'] ?? false)
                            <span class="site-tag missing">{{ AdminLanguage::pick('মেয়াদ শেষ (সাইটে নেই)', 'Expired (auto-removed)') }}</span>
                        @endif
                        @if ($list === 'stories')
                            <button type="button" class="site-home" data-home aria-pressed="{{ ($item['showOnHome'] ?? false) ? 'true' : 'false' }}"
                                title="{{ AdminLanguage::pick('হোম পেজে দেখাবে কি না', 'Show it on the home page or not') }}">
                                <i class="fas fa-home"></i> {{ AdminLanguage::pick('হোম পেজ', 'Home page') }} <span class="site-switch"></span>
                            </button>
                        @endif
                        <span class="site-tools">
                            <button type="button" data-move="-1" title="{{ AdminLanguage::pick('উপরে নিন', 'Move up') }}" aria-label="{{ AdminLanguage::pick('উপরে নিন', 'Move up') }}"><i class="fas fa-arrow-up"></i></button>
                            <button type="button" data-move="1" title="{{ AdminLanguage::pick('নিচে নিন', 'Move down') }}" aria-label="{{ AdminLanguage::pick('নিচে নিন', 'Move down') }}"><i class="fas fa-arrow-down"></i></button>
                            <button type="button" data-delete title="{{ AdminLanguage::pick('মুছুন', 'Delete') }}" aria-label="{{ AdminLanguage::pick('মুছুন', 'Delete') }}"><i class="fas fa-trash"></i></button>
                        </span>
                    </li>
                @endforeach
            </ul>
        </div>
    </div>
@endsection
