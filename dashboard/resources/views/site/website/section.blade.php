@extends('site.website.layout', ['heading' => $section['name'][\App\Site\AdminLanguage::current()]])

@php($language = \App\Site\AdminLanguage::current())

@section('path')
    <div class="breadcrumb-item">{{ $page['name'][$language] }}</div>
@endsection

@section('main-content')
    <div class="row">
        <div class="col-lg-3">
            <nav class="card site-side" aria-label="{{ $page['name'][$language] }}">
                @foreach ($page['parts']->whereNotNull('id') as $item)
                    <a href="{{ $item['link'] }}"
                        @if ($item['id'] === $section['id']) class="active" aria-current="page" @endif>{{ $item['name'][$language] }}</a>
                @endforeach
            </nav>
        </div>
        <div class="col-lg-9">
            @include('site.website.form', ['canReset' => true])
        </div>
    </div>
@endsection
