@inject('site', 'App\Site\WebsiteTexts')
@extends('site.sign-in.layout')

@section('form')
    <form class="account-form" action="{{ route('password.email') }}" method="POST">
        @csrf
        <a href="{{ route('ppi-admin') }}" class="form-back"><i class="fa-solid fa-arrow-left"></i> {{ $site->text('forgotPasswordForm.back') }}</a>
        <span class="form-badge"><i class="fa-solid fa-key"></i></span>
        <h1>{{ $site->text('forgotPasswordForm.title') }}</h1>
        <p class="account-form-text">{{ $site->text('forgotPasswordForm.text') }}</p>
        @include('site.sign-in.field', ['name' => 'email', 'type' => 'email', 'icon' => 'fa-regular fa-envelope', 'label' => $site->text('forgotPasswordForm.email'), 'placeholder' => 'you@example.com', 'autocomplete' => 'email', 'focus' => true])
        <x-recaptcha-widget action="password_reset" />
        <button type="submit" class="button button-primary form-submit">{{ $site->text('forgotPasswordForm.button') }} <i class="fa-solid fa-paper-plane"></i></button>
        <p class="form-switch">{{ $site->text('forgotPasswordForm.needHelp') }} <a href="{{ $site->url('/contact') }}">{{ $site->text('forgotPasswordForm.contact') }}</a></p>
    </form>
@endsection
