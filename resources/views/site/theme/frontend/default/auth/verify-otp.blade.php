@use('App\Site\AdminLanguage')
@inject('site', 'App\Site\WebsiteTexts')
@extends('site.sign-in.layout')

@section('form')
    <form class="account-form" action="{{ route('login.otp.verify') }}" method="POST">
        @csrf
        <a href="{{ route('ppi-admin') }}" class="form-back"><i class="fa-solid fa-arrow-left"></i> {{ $site->text('forgotPasswordForm.back') }}</a>
        <span class="form-badge"><i class="fa-solid fa-envelope-open-text"></i></span>
        <h1>{{ AdminLanguage::pick('কোডটি লিখুন', 'Enter the code') }}</h1>
        <p class="account-form-text">{{ AdminLanguage::pick("$email ঠিকানায় ৬ সংখ্যার একটি কোড পাঠানো হয়েছে।", "We sent a 6-digit code to $email.") }}</p>
        @include('site.sign-in.field', ['name' => 'code', 'icon' => 'fa-solid fa-hashtag', 'label' => AdminLanguage::pick('৬ সংখ্যার কোড', '6-digit code'), 'inputmode' => 'numeric', 'class' => 'code-input', 'autocomplete' => 'one-time-code', 'focus' => true])
        <button type="submit" class="button button-primary form-submit">{{ $site->text('loginForm.button') }} <i class="fa-solid fa-arrow-right"></i></button>
    </form>
    <form action="{{ route('login.otp.resend') }}" method="POST" class="form-switch">
        @csrf
        {{ AdminLanguage::pick('কোড পাননি?', 'No code yet?') }} <button type="submit">{{ AdminLanguage::pick('আবার পাঠান', 'Send it again') }}</button>
    </form>
@endsection
