@use('App\Site\AdminLanguage')
@inject('site', 'App\Site\WebsiteTexts')
@extends('site.sign-in.layout')

@section('form')
    <form class="account-form" action="{{ route('password.update') }}" method="POST">
        @csrf
        <input type="hidden" name="token" value="{{ $token ?? request()->token }}">
        <span class="form-badge"><i class="fa-solid fa-lock"></i></span>
        <h1>{{ AdminLanguage::pick('নতুন পাসওয়ার্ড দিন', 'Set a new password') }}</h1>
        <p class="account-form-text">{{ AdminLanguage::pick('এরপর নতুন পাসওয়ার্ড দিয়ে লগইন করবেন।', 'After this you log in with the new password.') }}</p>
        @include('site.sign-in.field', ['name' => 'email', 'type' => 'email', 'icon' => 'fa-regular fa-envelope', 'label' => $site->text('forgotPasswordForm.email'), 'value' => request()->email, 'autocomplete' => 'email'])
        @include('site.sign-in.field', ['name' => 'password', 'type' => 'password', 'icon' => 'fa-solid fa-lock', 'label' => AdminLanguage::pick('নতুন পাসওয়ার্ড', 'New password'), 'placeholder' => AdminLanguage::pick('কমপক্ষে ৮ অক্ষর', 'At least 8 characters'), 'autocomplete' => 'new-password'])
        @include('site.sign-in.strength')
        @include('site.sign-in.field', ['name' => 'password_confirmation', 'type' => 'password', 'icon' => 'fa-solid fa-shield-halved', 'label' => $site->text('signUpForm.repeatPassword'), 'placeholder' => $site->text('signUpForm.repeatPlaceholder'), 'autocomplete' => 'new-password'])
        <button type="submit" class="button button-primary form-submit">{{ AdminLanguage::pick('পাসওয়ার্ড সেভ করুন', 'Save password') }} <i class="fa-solid fa-arrow-right"></i></button>
    </form>
@endsection
