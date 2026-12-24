{{-- The frame of all pages of the website editor --}}
@extends('layouts.admin')

@section('title', $heading ?? \App\Site\AdminLanguage::pick('ওয়েবসাইট এডিট', 'Edit website'))

@section('breadcrumb')
    <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
    <div class="breadcrumb-item"><a href="{{ route('admin.website.index') }}">{{ \App\Site\AdminLanguage::pick('ওয়েবসাইট এডিট', 'Edit website') }}</a></div>
    @yield('path')
    <div class="site-language" data-site-language="{{ \App\Site\AdminLanguage::current() }}">
        @foreach (\App\Site\AdminLanguage::LANGUAGES as $code => $name)
            <a href="{{ route('admin.website.language', $code) }}" lang="{{ $code }}"
                @if ($code === \App\Site\AdminLanguage::current()) class="active" aria-current="true" @endif>{{ $name }}</a>
        @endforeach
    </div>
@endsection

@push('styles')
    {{-- The icons of the website are newer than the ones of EduEx --}}
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <link rel="stylesheet" href="{{ asset('assets/site/editor.css') }}?v={{ filemtime(public_path('assets/site/editor.css')) }}">
@endpush

@push('scripts')
    <script src="{{ asset('assets/site/editor.js') }}?v={{ filemtime(public_path('assets/site/editor.js')) }}"></script>
@endpush
