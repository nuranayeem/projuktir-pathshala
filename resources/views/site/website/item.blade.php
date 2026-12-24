@extends('site.website.layout', ['heading' => $settings['name'][\App\Site\AdminLanguage::current()].': '.($isNew
        ? \App\Site\AdminLanguage::pick('নতুন', 'new')
        : \App\Site\AdminLanguage::pick('এডিট', 'edit'))])

@section('path')
    <div class="breadcrumb-item"><a href="{{ route('admin.website.items', $list) }}">{{ $settings['name'][\App\Site\AdminLanguage::current()] }}</a></div>
@endsection

@section('main-content')
    @include('site.website.form')
@endsection
