{{-- The frame of the pages of the staff to sign in, like /sign-in of the website --}}
@use('App\Site\AdminLanguage')
@inject('site', 'App\Site\WebsiteTexts')
@php($language = AdminLanguage::current())
<!DOCTYPE html>
<html lang="{{ $language }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <meta name="robots" content="noindex">
    <title>{{ AdminLanguage::pick('ড্যাশবোর্ড', 'Dashboard') }} | {{ trim($site->text('logo.line1').' '.$site->text('logo.line2').' '.$site->text('logo.line3')) }}</title>
    <link rel="icon" href="{{ asset('assets/site/brand/favicon.png') }}">
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400..700&family=Noto+Serif+Bengali:wght@400..700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    {!! ToastMagic::styles() !!}
    <link rel="stylesheet" href="{{ asset('assets/site/sign-in.css') }}?v={{ filemtime(public_path('assets/site/sign-in.css')) }}">
</head>

<body>
    <header class="top">
        <div class="container">
            <a href="{{ $site->url('/') }}" class="logo">
                <img src="{{ $site->url($site->get('logo.image')) }}" alt="{{ $site->text('logo.imageText') }}">
                <span class="logo-text">
                    <strong>{{ $site->text('logo.line1') }} <em>{{ $site->text('logo.line2') }}</em></strong>
                    <small>{{ $site->text('logo.line3') }}</small>
                </span>
            </a>
            <nav class="top-menu">
                @foreach ($site->menu() as $item)
                    <a href="{{ $site->url($item['link']) }}">{{ $site->pick($item['text']) }}</a>
                @endforeach
            </nav>
            <div class="top-language">
                @foreach (AdminLanguage::LANGUAGES as $code => $name)
                    <a href="{{ route('site.language', $code) }}" lang="{{ $code }}"
                        @if ($code === $language) class="active" aria-current="true" @endif>{{ $name }}</a>
                @endforeach
            </div>
        </div>
    </header>

    <main class="sign-in-section">
        <div class="container">
            <div class="sign-in">
                <aside class="welcome">
                    <span class="welcome-label"><i class="fa-solid fa-graduation-cap"></i> {{ $site->text('welcomePanel.label') }}</span>
                    <h2>{{ $site->text('welcomePanel.title') }}<br><span>{{ $site->text('welcomePanel.titleHighlight') }}</span></h2>
                    <p class="welcome-text">{{ $site->text('welcomePanel.text') }}</p>
                    <ul class="welcome-points">
                        @foreach ($site->get('welcomePanel.points') as $point)
                            <li>
                                <span><i class="{{ $point['icon'] }}"></i></span>
                                <div>
                                    <b>{{ $site->pick($point['title']) }}</b>
                                    <small>{{ $site->pick($point['text']) }}</small>
                                </div>
                            </li>
                        @endforeach
                    </ul>
                    <div class="welcome-rating">
                        <div class="welcome-photos">
                            @foreach ($site->get('welcomePanel.photos') as $photo)
                                <img src="{{ $site->url($photo) }}" alt="">
                            @endforeach
                        </div>
                        <div>
                            <div class="welcome-stars">
                                @for ($star = 0; $star < 5; $star++)
                                    <i class="fa-solid fa-star"></i>
                                @endfor
                                <b>{{ $site->text('welcomePanel.rating') }}</b>
                            </div>
                            <small>{{ $site->text('welcomePanel.ratingText') }}</small>
                        </div>
                    </div>
                </aside>

                <div class="sign-in-main">
                    @yield('form')
                </div>
            </div>
            <p class="sign-in-end">{{ rtrim($site->text('footer.copyright'), ' —') }}</p>
        </div>
    </main>

    {!! ToastMagic::scripts() !!}
    <script src="{{ asset('assets/site/sign-in.js') }}?v={{ filemtime(public_path('assets/site/sign-in.js')) }}"></script>
    @stack('scripts')
</body>

</html>
