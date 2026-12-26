@use('App\Site\AdminLanguage')
@inject('site', 'App\Site\WebsiteTexts')
@extends('site.sign-in.layout')

{{-- /ppi-admin, for the staff. Students and teachers sign in on the website: app/Site/ToWebsite.php --}}
@section('form')
    <form class="account-form" action="{{ route('login') }}" method="POST">
        @csrf
        <span class="form-badge"><i class="fa-solid fa-user-shield"></i></span>
        <h1>{{ AdminLanguage::pick('ড্যাশবোর্ডে লগইন', 'Dashboard login') }}</h1>
        <p class="account-form-text">{{ AdminLanguage::pick('প্রযুক্তির পাঠশালার টিমের জন্য।', 'For the team of Projuktir Pathshala.') }}</p>

        @include('site.sign-in.field', ['name' => 'email', 'type' => 'email', 'icon' => 'fa-regular fa-envelope', 'label' => $site->text('forgotPasswordForm.email'), 'placeholder' => 'you@example.com', 'autocomplete' => 'username', 'needed' => true, 'focus' => true])
        @include('site.sign-in.field', ['name' => 'password', 'type' => 'password', 'icon' => 'fa-solid fa-lock', 'label' => $site->text('loginForm.password'), 'placeholder' => $site->text('loginForm.passwordPlaceholder'), 'autocomplete' => 'current-password'])

        <div class="login-options">
            <label class="checkbox"><input type="checkbox" name="remember" value="1"><span></span>{{ $site->text('loginForm.remember') }}</label>
            <a href="{{ route('password.request') }}" class="forgot-link">{{ $site->text('loginForm.forgotPassword') }}</a>
        </div>
        <x-recaptcha-widget action="login" />
        <button type="submit" class="button button-primary form-submit">{{ $site->text('loginForm.button') }} <i class="fa-solid fa-arrow-right"></i></button>
        <p class="form-switch"><a href="{{ $site->url('/') }}">{{ AdminLanguage::pick('ওয়েবসাইটে ফিরে যান', 'Back to the website') }}</a></p>
    </form>
@endsection
