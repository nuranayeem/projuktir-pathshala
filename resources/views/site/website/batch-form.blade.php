@use('App\Site\AdminLanguage')
@use('App\Site\Batch')
@extends('site.website.layout', ['heading' => $batch->exists ? $batch->name : AdminLanguage::pick('নতুন ব্যাচ', 'New batch')])

@section('path')
    <div class="breadcrumb-item"><a href="{{ route('admin.website.batches') }}">{{ AdminLanguage::pick('ব্যাচ', 'Batches') }}</a></div>
@endsection

@section('main-content')
    @php($days = array_map('intval', (array) old('days', $batch->days)))
    <form method="POST" action="{{ $batch->exists ? route('admin.website.batches.update', $batch) : route('admin.website.batches.store') }}" class="card" id="batch-form">
        @csrf
        @if ($batch->exists)
            @method('PUT')
        @endif
        <div class="card-body">
            <p class="site-note">{{ $batch->exists
                ? $batch->course->title
                : AdminLanguage::pick('ব্যাচ নম্বর নিজে নিজেই হবে।', 'The batch gets its number by itself.') }}</p>
            <div class="row">
                @unless ($batch->exists)
                    <div class="form-group col-md-6">
                        <label for="course_id">{{ AdminLanguage::pick('কোর্স', 'Course') }}</label>
                        <select id="course_id" name="course_id" class="form-control" required>
                            @foreach ($courses as $id => $title)
                                @php($code = Batch::code($id))
                                <option value="{{ $id }}" @selected((int) old('course_id', $batch->course_id) === $id)>{{ $title }}{{ $code ? " ($code)" : '' }}</option>
                            @endforeach
                        </select>
                        @error('course_id')<small class="site-problem">{{ $message }}</small>@enderror
                    </div>
                @endunless
                <div class="form-group col-md-6">
                    <label for="mode">{{ AdminLanguage::pick('ক্লাস কোথায়', 'Classes') }}</label>
                    <select id="mode" name="mode" class="form-control">
                        @foreach (Batch::MODES as $id => $name)
                            <option value="{{ $id }}" @selected(old('mode', $batch->mode) === $id)>{{ AdminLanguage::pick(...$name) }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="form-group col-md-6">
                    <label for="status">{{ AdminLanguage::pick('ভর্তি', 'Admission') }}</label>
                    <select id="status" name="status" class="form-control">
                        <option value="draft" @selected(old('status', $batch->status) === 'draft')>{{ AdminLanguage::pick('খসড়া: শুধু অ্যাডমিন দেখে', 'Draft: only the admin sees it') }}</option>
                        <option value="upcoming" @selected(old('status', $batch->status) === 'upcoming')>{{ AdminLanguage::pick('আসছে: এখনো ভর্তি নয়', 'Upcoming: no admission yet') }}</option>
                        <option value="open" @selected(old('status', $batch->status) === 'open')>{{ AdminLanguage::pick('ভর্তি চলছে', 'Admission open') }}</option>
                    </select>
                    <small class="site-hint">{{ AdminLanguage::pick('ক্লাস শুরু হলে বা আসন শেষ হলে ভর্তি নিজে নিজেই বন্ধ হয়। ওয়েবসাইটে এক কোর্সের একটি অনলাইন ও একটি অফলাইন ব্যাচে একসাথে ভর্তি চলে: যেটির নম্বর আগে।', 'It closes by itself when the classes start or the seats are taken. The website sells one online and one offline batch of a course at a time: the lowest number that is open.') }}</small>
                </div>
                <div class="form-group col-md-6">
                    <label for="seats">{{ AdminLanguage::pick('আসন', 'Seats') }}</label>
                    <input id="seats" name="seats" type="number" min="1" max="10000" value="{{ old('seats', $batch->seats) }}" class="form-control">
                    @error('seats')<small class="site-problem">{{ $message }}</small>@enderror
                </div>
                <div class="form-group col-md-6">
                    <label for="starts_on">{{ AdminLanguage::pick('ক্লাস শুরু', 'First day') }}</label>
                    <input id="starts_on" name="starts_on" type="date" value="{{ old('starts_on', $batch->starts_on?->toDateString()) }}" class="form-control">
                    <small class="site-hint">{{ AdminLanguage::pick('ভর্তি চালু বা আপকামিং দেখাতে আগামীকাল বা পরের তারিখ দিন।', 'Pick tomorrow or a future date to show on Upcoming Batches.') }}</small>
                    @error('starts_on')<small class="site-problem">{{ $message }}</small>@enderror
                </div>
                <div class="form-group col-md-6">
                    <label for="ends_on">{{ AdminLanguage::pick('শেষ দিন', 'Last day') }}</label>
                    <input id="ends_on" name="ends_on" type="date" value="{{ old('ends_on', $batch->ends_on?->toDateString()) }}" class="form-control">
                    <small class="site-hint">{{ AdminLanguage::pick('ফাঁকা রাখলে কোর্সের মেয়াদ থেকে হিসাব হবে।', 'Empty: counted from the length of the course.') }}</small>
                    @error('ends_on')<small class="site-problem">{{ $message }}</small>@enderror
                </div>
                <fieldset class="form-group col-12 site-batch-days">
                    <legend>{{ AdminLanguage::pick('ক্লাসের দিন', 'Days of the classes') }}</legend>
                    @foreach (Batch::DAYS as $id => $name)
                        <label><input type="checkbox" name="days[]" value="{{ $id }}" @checked(in_array($id, $days, true))> <span>{{ AdminLanguage::pick(...$name) }}</span></label>
                    @endforeach
                    @error('days')<small class="site-problem">{{ $message }}</small>@enderror
                </fieldset>
                @foreach (['time_from' => ['ক্লাস শুরুর সময়', 'Classes start at'], 'time_to' => ['ক্লাস শেষের সময়', 'Classes end at']] as $field => $name)
                    <div class="form-group col-md-6">
                        <label for="{{ $field }}">{{ AdminLanguage::pick(...$name) }}</label>
                        <input id="{{ $field }}" name="{{ $field }}" type="time" value="{{ old($field, $batch->$field) }}" class="form-control">
                        @error($field)<small class="site-problem">{{ $message }}</small>@enderror
                    </div>
                @endforeach
            </div>
        </div>
        <div class="card-footer site-actions">
            @if ($batch->exists && $batch->canDelete())
                <button type="submit" form="batch-delete" class="site-button" style="color:#c9252d;">{{ AdminLanguage::pick('ব্যাচ মুছুন', 'Delete batch') }}</button>
            @endif
            <a href="{{ route('admin.website.batches') }}" class="site-button">{{ AdminLanguage::pick('ফিরে যান', 'Back') }}</a>
            <button type="submit" class="site-button main">{{ AdminLanguage::pick('সেভ করুন', 'Save') }}</button>
        </div>
    </form>
    @if ($batch->exists && $batch->canDelete())
        <form id="batch-delete" method="POST" action="{{ route('admin.website.batches.destroy', $batch) }}"
            onsubmit="return confirm('{{ AdminLanguage::pick('এই ব্যাচটি মুছবেন?', 'Delete this batch?') }}')">
            @csrf
            @method('DELETE')
        </form>
    @endif
@endsection

@push('scripts')
    <script>
        // A new first day: the last day is counted again when the batch is saved
        document.getElementById('starts_on').addEventListener('change', () => (document.getElementById('ends_on').value = ''));
    </script>
@endpush
