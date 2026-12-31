{{-- 403, 419, 429, 500 and 503, like the error pages of the website (client/src/components/ErrorScreen).
     Nothing here asks the database or the website: they may be the problem. app/Site/ErrorPages.php --}}
@use('App\Site\AdminLanguage')
<!DOCTYPE html>
<html lang="{{ AdminLanguage::current() }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="robots" content="noindex">
    <title>{{ $title }} | Projuktir Pathshala Institute</title>
    <link rel="icon" href="/assets/site/brand/favicon.png">
    <link rel="stylesheet" href="https://fonts.googleapis.com/css2?family=Google+Sans:wght@400..700&family=Noto+Serif+Bengali:wght@400..700&display=swap">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.2/css/all.min.css">
    <style>
        * { box-sizing: border-box; margin: 0; }
        body { min-height: 100vh; display: flex; flex-direction: column; background: #f1f6fc; color: #0b1424; font: 17px/1.6 "Google Sans", "Noto Serif Bengali", "Segoe UI", sans-serif; }
        header { background: #fff; border-bottom: 1px solid #e2e8f2; padding: 14px 24px; }
        header img { display: block; height: 52px; }
        main { flex: 1; display: grid; place-items: center; padding: 40px 20px; text-align: center; }
        .code { position: relative; display: inline-block; font-size: clamp(110px, 22vw, 180px); font-weight: 800; line-height: 1; letter-spacing: -4px; }
        .code span { background: linear-gradient(135deg, #0a3f7a, #0f5fb4 45%, #2aa7e1); -webkit-background-clip: text; background-clip: text; color: transparent; }
        .code i { position: absolute; right: -14px; bottom: 6px; width: 58px; height: 58px; display: grid; place-items: center; border: 5px solid #fff; border-radius: 50%; background: #e3242b; color: #fff; font-size: 22px; letter-spacing: 0; }
        h1 { margin-top: 22px; font-size: clamp(26px, 4vw, 36px); line-height: 1.3; }
        p { margin: 10px 0 28px; color: #64708a; }
        .buttons { display: flex; flex-wrap: wrap; justify-content: center; gap: 12px; }
        .buttons > * { padding: 12px 26px; border: 2px solid #0f5fb4; border-radius: 10px; background: #0f5fb4; color: #fff; font: inherit; font-weight: 600; text-decoration: none; cursor: pointer; }
        .buttons > button { background: transparent; color: #0f5fb4; }
        .buttons > :hover { background: #0a3f7a; border-color: #0a3f7a; color: #fff; }
    </style>
</head>
<body>
    <header><a href="{{ config('website.url') }}/"><img src="/assets/site/brand/logo.png" alt="Projuktir Pathshala Institute"></a></header>
    <main>
        <div>
            <div class="code" aria-hidden="true"><span>{{ $status }}</span><i class="fa-solid {{ $icon }}"></i></div>
            <h1>{{ $title }}</h1>
            <p>{{ $text }}</p>
            <div class="buttons">
                <a href="{{ config('website.url') }}/">{{ AdminLanguage::pick('হোম পেজ', 'Home Page') }}</a>
                <button type="button" onclick="history.back()">{{ AdminLanguage::pick('ফিরে যান', 'Go Back') }}</button>
            </div>
        </div>
    </main>
</body>
</html>
