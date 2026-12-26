@extends('site.website.layout', ['heading' => $settings['name'][\App\Site\AdminLanguage::current()]])
@use('App\Site\AdminLanguage')

@section('main-content')
    <div>
        <div class="site-intro">
            <p>{{ AdminLanguage::pick(
                'মোট '.count($items).'টি। বদলাতে নামে ক্লিক করুন। উপরেরটি ওয়েবসাইটে আগে দেখা যায়।',
                count($items).' in the list. Click a name to change it. The first one is shown first on the website.',
            ) }}</p>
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
