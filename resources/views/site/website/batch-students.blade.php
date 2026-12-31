@use('App\Site\AdminLanguage')
@extends('site.website.layout', ['heading' => $batch?->name ?? AdminLanguage::pick('শিক্ষার্থী ও রোল', 'Students and rolls')])

@section('path')
    <div class="breadcrumb-item"><a href="{{ route('admin.website.batches') }}">{{ AdminLanguage::pick('ব্যাচ', 'Batches') }}</a></div>
@endsection

@section('main-content')
    @if ($batch)
        <article class="site-order site-batch">
            <div>
                @include('site.website.batch-state')
                <b>{{ $batch->course->title }}</b>
            </div>
            <div>@include('site.website.batch-times')</div>
            <div>
                <b>{{ $batch->taken }}{{ $batch->seats ? ' / '.$batch->seats : '' }}</b>
                <small>{{ $batch->seats ? AdminLanguage::pick('আসন ভর্তি', 'seats taken') : AdminLanguage::pick('শিক্ষার্থী', 'students') }}</small>
            </div>
            <div class="site-actions">
                <a href="{{ route('admin.website.batches.edit', $batch) }}" class="site-button small main">{{ AdminLanguage::pick('এডিট', 'Edit') }}</a>
            </div>
        </article>
    @endif

    <form method="GET" class="site-top site-order-search" role="search">
        <label class="site-find">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input type="search" name="search" value="{{ $search }}" maxlength="100"
                placeholder="{{ AdminLanguage::pick('রোল, নাম, ফোন, ইমেইল বা কোর্স', 'Roll, name, phone, email or course') }}"
                aria-label="{{ AdminLanguage::pick('শিক্ষার্থী খুঁজুন', 'Search students') }}">
        </label>
        @if ($only)
            <input type="hidden" name="only" value="{{ $only }}">
        @endif
        <button class="site-button main">{{ AdminLanguage::pick('খুঁজুন', 'Search') }}</button>
    </form>

    @unless ($batch)
        <nav class="site-tabs">
            @foreach (['' => ['সব', 'All'], 'none' => ['ব্যাচ নেই', 'Without batch']] as $id => $name)
                <a href="{{ route('admin.website.batches.students', array_filter(['only' => $id])) }}" @if ($id === (string) $only) class="active" aria-current="page" @endif>{{ AdminLanguage::pick(...$name) }}</a>
            @endforeach
        </nav>
    @endunless

    @forelse ($students as $student)
        <article class="site-order site-batch">
            <div>
                <span class="site-batch-name">{{ $student->roll ?? AdminLanguage::pick('রোল নেই', 'No roll') }}</span>
                <small>{{ AdminLanguage::pick('ভর্তি', 'Enrolled') }}: {{ $student->enrolled_at ? Illuminate\Support\Carbon::parse($student->enrolled_at)->timezone(config('website.timezone'))->format('j M Y') : '–' }}</small>
            </div>
            <div>
                <b>{{ $student->name }}</b>
                <small>{{ $student->phone }}</small>
                <small>{{ $student->email }}</small>
            </div>
            <div>
                <span>{{ $student->course }}</span>
                @if ($student->batch && ! $batch)
                    <small>{{ $student->batch }}</small>
                @endif
            </div>
            @if ($choices->has($student->course_id))
                <form method="POST" action="{{ route('admin.website.batches.move', [$student->user_id, $student->course_id]) }}">
                    @csrf
                    @method('PUT')
                    <select name="batch_id" class="form-control" aria-label="{{ AdminLanguage::pick('ব্যাচ', 'Batch') }}: {{ $student->name }}" required>
                        @unless ($student->batch_id)
                            <option value="">{{ AdminLanguage::pick('ব্যাচ বেছে নিন', 'Choose a batch') }}</option>
                        @endunless
                        @foreach ($choices[$student->course_id] as $choice)
                            <option value="{{ $choice->id }}" @selected($choice->id === $student->batch_id) @disabled($choice->isFull() && $choice->id !== $student->batch_id)>{{ $choice->name }} ({{ AdminLanguage::pick(...App\Site\Batch::MODES[$choice->mode]) }}){{ $choice->isFull() ? ' · '.AdminLanguage::pick('আসন শেষ', 'full') : '' }}</option>
                        @endforeach
                    </select>
                    <button class="site-button small">{{ $student->batch_id ? AdminLanguage::pick('বদলান', 'Move') : AdminLanguage::pick('দিন', 'Give') }}</button>
                </form>
            @else
                <div></div>
            @endif
        </article>
    @empty
        <p class="site-nothing">{{ AdminLanguage::pick('কোনো শিক্ষার্থী নেই।', 'No students here.') }}</p>
    @endforelse

    @if ($students->hasPages())
        <nav class="site-tabs" aria-label="{{ AdminLanguage::pick('পেজ', 'Pages') }}">
            @foreach ($numbers as $number)
                @if ($number === null)
                    <span>…</span>
                @else
                    <a href="{{ $students->url($number) }}" @if ($number === $students->currentPage()) class="active" aria-current="page" @endif>{{ $number }}</a>
                @endif
            @endforeach
        </nav>
    @endif
@endsection
