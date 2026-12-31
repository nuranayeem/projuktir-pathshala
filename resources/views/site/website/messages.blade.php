@use('App\Site\AdminLanguage')
@use('App\Site\MessageInbox')
@extends('site.website.layout', ['heading' => AdminLanguage::pick('মেসেজ', 'Messages')])

@section('main-content')
    <div data-messages @if ($folder === 'inbox') data-unread-all="{{ $unread['all'] ?? 0 }}" @endif>
    @include('site.website.message-tabs')
    @include('site.website.message-warnings')

    @if ($folder === 'inbox')

    <form method="GET" action="{{ route('admin.website.messages') }}" class="site-top site-order-search" role="search">
        <label class="site-find">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input type="search" name="search" value="{{ $search }}" maxlength="100"
                placeholder="{{ AdminLanguage::pick('নাম, ফোন, ইমেইল বা মেসেজ', 'Name, phone, email or message') }}"
                aria-label="{{ AdminLanguage::pick('মেসেজ খুঁজুন', 'Search messages') }}">
        </label>
        @foreach (Arr::except($choice, 'search') as $name => $value)
            <input type="hidden" name="{{ $name }}" value="{{ $value }}">
        @endforeach
        <button class="site-button main">{{ AdminLanguage::pick('খুঁজুন', 'Search') }}</button>
        @if ($search !== '')
            <a href="{{ route('admin.website.messages', Arr::except($choice, 'search')) }}" class="site-button">{{ AdminLanguage::pick('মুছুন', 'Clear') }}</a>
        @endif
    </form>

    <div class="site-order-bar">
        <nav class="site-tabs" aria-label="{{ AdminLanguage::pick('ফর্ম', 'Form') }}">
            @foreach (['' => ['সব', 'All']] + MessageInbox::KINDS as $id => $name)
                @php($count = $unread[$id ?: 'all'] ?? 0)
                <a href="{{ route('admin.website.messages', array_filter(['kind' => $id] + $choice)) }}" @if ($id === $kind) class="active" aria-current="page" @endif>{{ AdminLanguage::pick(...$name) }}@if ($count) <small title="{{ AdminLanguage::pick('পড়া হয়নি', 'Not read') }}">{{ $count }}</small>@endif</a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('admin.website.messages') }}" class="site-order-choice">
            @foreach (Arr::only($choice, ['kind', 'search']) as $name => $value)
                <input type="hidden" name="{{ $name }}" value="{{ $value }}">
            @endforeach
            <label>
                <input type="checkbox" name="unread" value="1" onchange="this.form.submit()" @checked(isset($choice['unread']))>
                {{ AdminLanguage::pick('শুধু না পড়া', 'Only unread') }}
            </label>
            <label>
                {{ AdminLanguage::pick('প্রতি পেজে', 'Per page') }}
                <select name="limit" onchange="this.form.submit()">
                    @foreach (App\Site\MessageController::PAGE_SIZES as $size)
                        <option value="{{ $size }}" @selected($size === $limit)>{{ $size }}</option>
                    @endforeach
                </select>
            </label>
            <noscript><button class="site-button small">OK</button></noscript>
        </form>
    </div>

    @endif

    <div class="site-mails {{ $item ? 'has-message' : '' }}">
        <div class="site-mails-list" data-list>
            @include('site.website.message-list')
        </div>
        <div class="site-mails-open" data-open>
            @if ($item)
                <a href="{{ $folder === 'inbox' ? route('admin.website.messages', [...$choice, 'page' => $page]) : route('admin.website.messages.folder', [$folder, 'page' => $page]) }}" class="site-button small site-mails-back"><i class="fa-solid fa-arrow-left" aria-hidden="true"></i> {{ AdminLanguage::pick('তালিকা', 'All messages') }}</a>
                @include('site.website.message')
            @else
                <p class="site-nothing"><i class="fa-regular fa-envelope-open" aria-hidden="true"></i>{{ AdminLanguage::pick('পড়তে বাঁ দিক থেকে একটি মেসেজ বেছে নিন', 'Choose a message on the left to read it') }}</p>
            @endif
        </div>
    </div>
    </div>
@endsection

@push('scripts')
    <script src="{{ asset('assets/site/messages.js') }}?v={{ filemtime(public_path('assets/site/messages.js')) }}"></script>
@endpush
