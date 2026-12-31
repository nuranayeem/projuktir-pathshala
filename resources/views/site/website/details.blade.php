@use('App\Site\AdminLanguage')
@extends('site.website.layout', ['heading' => AdminLanguage::pick(...$settings['name'])])

@section('main-content')
    <div class="site-intro">
        <p>{{ AdminLanguage::pick(
            'মোট '.count($items).'টি। ওয়েবসাইটের বাড়তি তথ্য (যেমন ইংরেজি লেখা) দিতে নামে ক্লিক করুন।',
            count($items).' in the list. Click a name to fill in what only the website needs, for example the English text.',
        ) }}</p>
        <a href="{{ route($settings['new']) }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> {{ AdminLanguage::pick('নতুন যোগ করুন', 'Add new') }}
        </a>
    </div>

    @if ($groups)
        <nav class="site-tabs" aria-label="{{ AdminLanguage::pick(...$settings['name']) }}">
            @foreach ($groups as $id => $count)
                <a href="{{ route('admin.website.details.index', [$type, 'group' => $id]) }}"
                    @if ($id === $group) class="active" aria-current="page" @endif>{{ AdminLanguage::pick(...App\Site\CourseGroups::NAMES[$id]) }} <small>{{ $count }}</small></a>
            @endforeach
        </nav>
    @endif

    <div class="card">
        <ul class="site-items">
            @foreach ($items as $item)
                <li>
                    <a href="{{ route('admin.website.details.edit', [$type, $item['id']]) }}">{{ $item['name'] }}</a>
                    @unless ($item['isFilled'])
                        <small class="text-muted">{{ AdminLanguage::pick('বাড়তি তথ্য নেই', 'No details yet') }}</small>
                    @endunless
                    <a href="{{ route($settings['edit'], $item['id']) }}" class="btn btn-sm btn-outline-secondary site-main">
                        {{ AdminLanguage::pick('মূল তথ্য', 'Main form') }}
                    </a>
                </li>
            @endforeach
        </ul>
    </div>
@endsection
