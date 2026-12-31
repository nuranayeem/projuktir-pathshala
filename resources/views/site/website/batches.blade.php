@use('App\Site\AdminLanguage')
@use('App\Site\Batch')
@extends('site.website.layout', ['heading' => AdminLanguage::pick('ব্যাচ', 'Batches')])

@section('main-content')
    <div class="site-top">
        <form method="GET" action="{{ route('admin.website.batches') }}" class="site-top site-order-search site-batch-search" role="search">
            <label class="site-find">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" name="search" value="{{ $search }}" maxlength="100"
                    placeholder="{{ AdminLanguage::pick('ব্যাচ নম্বর বা কোর্স', 'Batch number or course') }}"
                    aria-label="{{ AdminLanguage::pick('ব্যাচ খুঁজুন', 'Search batches') }}">
            </label>
            <button class="site-button">{{ AdminLanguage::pick('খুঁজুন', 'Search') }}</button>
        </form>
        <a href="{{ config('website.url') }}/batches" target="_blank" class="site-button"><i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i> {{ AdminLanguage::pick('ওয়েবসাইটে দেখুন', 'See on the website') }}</a>
        <a href="{{ route('admin.website.batches.students') }}" class="site-button"><i class="fa-solid fa-user-graduate"></i> {{ AdminLanguage::pick('শিক্ষার্থী ও রোল', 'Students and rolls') }}</a>
        @if ($canAdd)
            <a href="{{ route('admin.website.batches.create') }}" class="site-button main"><i class="fa-solid fa-plus"></i> {{ AdminLanguage::pick('নতুন ব্যাচ', 'New batch') }}</a>
        @endif
    </div>

    @error('code')
        <p class="site-batch-note wrong" role="alert">{{ $message }}</p>
    @enderror
    @if ($without)
        <p class="site-batch-note">
            {{ AdminLanguage::pick("{$without} জন শিক্ষার্থীর এখনো ব্যাচ নেই।", $without === 1 ? '1 student has no batch yet.' : "$without students have no batch yet.") }}
            <a href="{{ route('admin.website.batches.students', ['only' => 'none']) }}">{{ AdminLanguage::pick('ব্যাচ দিন', 'Give a batch') }}</a>
        </p>
    @endif

    @if ($waiting->isNotEmpty())
        <details class="site-batch-codes" @if ($all === 0 && $search === '') open @endif>
            <summary>{{ AdminLanguage::pick('কোর্সের কোড দিন', 'Courses without a code') }} <small>{{ $waiting->count() }}</small></summary>
            <p class="site-note">{{ AdminLanguage::pick(
                'কোড থেকে ব্যাচ নম্বর হয়: WEB দিলে WEB-01, WEB-02। কোড একবারই দিতে হয়। আগের শিক্ষার্থীরা প্রথম ব্যাচে যাবে।',
                'The code starts the batch numbers: WEB gives WEB-01, WEB-02. It is typed once. The students the course has already go into the first batch.',
            ) }}</p>
            @foreach ($waiting as $id => $course)
                <form method="POST" action="{{ route('admin.website.batches.code', $id) }}">
                    @csrf
                    @method('PUT')
                    <label for="code_{{ $id }}">{{ $course['title'] }}</label>
                    <input id="code_{{ $id }}" name="code" value="{{ $course['code'] }}" maxlength="8" class="form-control" autocomplete="off" required>
                    <button class="site-button small main">{{ AdminLanguage::pick('সেভ করুন', 'Save') }}</button>
                </form>
            @endforeach
        </details>
    @endif

    <nav class="site-tabs" aria-label="{{ AdminLanguage::pick('ব্যাচের অবস্থা', 'State of the batches') }}">
        @foreach (['all' => ['সব', 'All']] + Batch::STATES as $id => $name)
            <a href="{{ route('admin.website.batches', array_filter(['state' => $id, 'search' => $search])) }}" @if ($id === $state) class="active" aria-current="page" @endif>{{ AdminLanguage::pick(...$name) }} <small>{{ $id === 'all' ? $all : $counts[$id] ?? 0 }}</small></a>
        @endforeach
    </nav>

    @forelse ($batches as $batch)
        <article class="site-order site-batch">
            <div>
                <a href="{{ route('admin.website.batches.show', $batch) }}" class="site-batch-name">{{ $batch->name }}</a>
                @include('site.website.batch-state')
                <small>{{ $batch->course->title }}</small>
            </div>
            <div>@include('site.website.batch-times')</div>
            <div>
                <b>{{ $batch->taken }}{{ $batch->seats ? ' / '.$batch->seats : '' }}</b>
                <small>{{ $batch->seats ? AdminLanguage::pick('আসন ভর্তি', 'seats taken') : AdminLanguage::pick('শিক্ষার্থী', 'students') }}</small>
            </div>
            <div class="site-actions">
                <a href="{{ route('admin.website.batches.show', $batch) }}" class="site-button small">{{ AdminLanguage::pick('শিক্ষার্থী', 'Students') }}</a>
                @php($text = AdminLanguage::pick('এডিট', 'Edit').': '.$batch->name)
                <a href="{{ route('admin.website.batches.edit', $batch) }}" class="site-button small icon edit" title="{{ $text }}" aria-label="{{ $text }}"><i class="fa-solid fa-pen" aria-hidden="true"></i></a>
                @if ($batch->canDelete())
                    @php($delText = AdminLanguage::pick('মুছুন', 'Delete').': '.$batch->name)
                    <form method="POST" action="{{ route('admin.website.batches.destroy', $batch) }}" style="display:inline;"
                        onsubmit="return confirm('{{ AdminLanguage::pick($batch->name.' ব্যাচটি মুছবেন?', 'Delete batch '.$batch->name.'?') }}')">
                        @csrf
                        @method('DELETE')
                        <button type="submit" class="site-button small icon" title="{{ $delText }}" aria-label="{{ $delText }}" style="color:#c9252d;"><i class="fa-solid fa-trash" aria-hidden="true"></i></button>
                    </form>
                @endif
            </div>
        </article>
    @empty
        <p class="site-nothing">{{ AdminLanguage::pick('এখানে কোনো ব্যাচ নেই।', 'No batches here.') }}</p>
    @endforelse
@endsection
