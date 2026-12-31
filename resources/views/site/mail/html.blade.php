{{-- The look of all emails: app/Site/SiteMail.php has the texts. Programs for email know only tables and
     inline styles, so there is no CSS file. The three colors under the header are the ones of the logo.
     The pictures are on the website: client/public/images/email

     Every email has three cards: Header, Body (holding all middle content) and Footer. On a phone multi-column
     cells stack one below the other: the class "cell" is a column, "gap" the space between two of them --}}
<!DOCTYPE html>
<html lang="{{ $language }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>{{ $texts['subject'] }}</title>
    <style>
        @media (max-width: 600px) {
            .page { padding: 12px !important; }
            .space { padding: 26px 22px !important; }
            .brand { font-size: 19px !important; }
            .title { font-size: 24px !important; }
            .cell { display: block !important; width: auto !important; }
            .gap { display: block !important; width: auto !important; height: 12px !important; }
            .side { display: inline-block !important; vertical-align: middle !important; margin: 0 12px 0 0 !important; }
            .beside { display: inline-block !important; vertical-align: middle !important; max-width: 210px !important; }
            .small { padding: 16px 18px !important; }
            .footer-right { padding: 0 22px 26px !important; width: auto !important; }
        }
    </style>
</head>
@php
    $card = 'background:#ffffff;border-radius:24px;';
    $box = 'background:#f5f8fc;border:1px solid #e3ecf7;border-radius:16px;';
    $gap = '<td class="gap" width="12" style="width:12px;font-size:0;line-height:0;">&nbsp;</td>';
    $row = 'role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:16px;"';
    $divider = 'border-top:1px solid #e6edf7;';
@endphp
<body style="margin:0;padding:0;background:#e9f0f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,'Hind Siliguri','Noto Sans Bengali',Arial,sans-serif;color:#2a3448;">
{{-- The line after the subject in the inbox --}}
<div style="display:none;max-height:0;overflow:hidden;opacity:0;">{{ Str::limit($texts['text'], 200) }}</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#e9f0f9">
    <tr>
        <td class="page" align="center" style="padding:36px 16px;">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:720px;text-align:left;">
                <tr>
                    <td>
                        {{-- Card 1: Header --}}
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-radius:24px;overflow:hidden;">
                            <tr>
                                <td class="space" colspan="3" bgcolor="#0f5fb4" style="padding:34px 40px 36px;background:#0f5fb4;background-image:linear-gradient(135deg,#0a3f7a 0%,#0f5fb4 60%,#1672cf 100%);">
                                    <table role="presentation" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td bgcolor="#ffffff" style="padding:6px;background:#ffffff;border-radius:14px;">
                                                <a href="{{ $website }}"><img src="{{ $website }}/images/logo.png" width="60" height="60" alt="{{ config('mail.from.name') }}" style="display:block;border:0;color:#0a3f7a;font-size:10px;"></a>
                                            </td>
                                            <td class="brand" style="padding-left:18px;font-size:24px;line-height:1.25;font-weight:700;letter-spacing:-0.01em;color:#ffffff;">{{ config('mail.from.name') }}</td>
                                        </tr>
                                    </table>
                                    <h1 class="title" style="margin:28px 0 0;font-size:32px;line-height:1.3;font-weight:700;color:#ffffff;">{{ $texts['subject'] }}</h1>
                                </td>
                            </tr>
                            <tr>
                                <td width="33%" height="5" bgcolor="#0b1424" style="height:5px;font-size:0;line-height:0;">&nbsp;</td>
                                <td width="33%" height="5" bgcolor="#e3242b" style="height:5px;font-size:0;line-height:0;">&nbsp;</td>
                                <td width="34%" height="5" bgcolor="#1ba3e0" style="height:5px;font-size:0;line-height:0;">&nbsp;</td>
                            </tr>
                        </table>

                        {{-- Card 2: Single Body Card with all middle content --}}
                        <table {!! $row !!}>
                            <tr>
                                <td class="space" bgcolor="#ffffff" style="padding:36px 40px;{{ $card }}font-size:16px;line-height:1.65;">
                                    @if ($letter)
                                        {{-- Outlook knows no "white-space" --}}
                                        <div style="word-break:break-word;">{!! nl2br(e($texts['text'])) !!}</div>
                                        <p style="margin:26px 0 0;padding-top:18px;{{ $divider }}"><strong style="color:#0b1424;">{{ $letter['signature'] }}</strong>
                                            @if ($letter['signature'] !== config('mail.from.name'))
                                                <br><span style="color:#64708a;">{{ config('mail.from.name') }}</span>
                                            @endif
                                        </p>
                                        @if ($letter['quote'])
                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:22px;">
                                                <tr>
                                                    <td bgcolor="#eef5fd" style="padding:16px 20px;background:#eef5fd;border:1px solid #d7e6f8;border-radius:16px;font-size:14px;line-height:1.6;color:#3d4a63;">
                                                        <strong style="display:block;margin-bottom:4px;color:#0b1424;">{{ $letter['title'] }}</strong>
                                                        <div style="word-break:break-word;">{!! nl2br(e($letter['quote'])) !!}</div>
                                                    </td>
                                                </tr>
                                            </table>
                                        @endif
                                    @else
                                        <p style="margin:0 0 10px;font-size:25px;line-height:1.35;color:#0b1424;">{{ $hello[0] }}<strong>{{ $hello[1] }}</strong>{{ $hello[2] }}</p>
                                        <p style="margin:0 0 24px;font-size:16px;line-height:1.65;color:#4a566e;">{{ $texts['text'] }}</p>
                                        <table role="presentation" cellpadding="0" cellspacing="0">
                                            <tr>
                                                <td bgcolor="#0f5fb4" style="border-radius:26px;background:#0f5fb4;">
                                                    <a href="{{ $link }}" style="display:inline-block;padding:14px 28px;font-size:16px;font-weight:600;color:#ffffff;text-decoration:none;">{{ $texts['button'] }}</a>
                                                </td>
                                            </tr>
                                        </table>
                                    @endif

                                    @if ($steps)
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:28px;">
                                            <tr>
                                                <td style="padding-top:26px;{{ $divider }}">
                                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            @foreach ($steps as $icon => $step)
                                                                <td class="cell small" width="32%" bgcolor="#f5f8fc" style="padding:18px 18px 20px;{{ $box }}font-size:15px;line-height:1.45;color:#0b1424;font-weight:600;vertical-align:top;">
                                                                    <img class="side" src="{{ $pictures }}/step-{{ $icon }}.png" width="44" height="44" alt="" style="display:block;margin:0 0 14px;border:0;">
                                                                    <span class="beside" style="display:block;">
                                                                        <span style="display:block;margin:0 0 4px;font-size:12.5px;color:#0f5fb4;">{{ $texts['step'] }} {{ $number($loop->iteration) }}</span>
                                                                        {{ $step }}
                                                                    </span>
                                                                </td>
                                                                @if (! $loop->last)
                                                                    {!! $gap !!}
                                                                @endif
                                                            @endforeach
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    @endif

                                    {{-- Details in a 2-column tinted grid inside the body card --}}
                                    @if ($tiles)
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:28px;">
                                            <tr>
                                                <td style="padding-top:26px;{{ $divider }}">
                                                    @foreach ($tiles as $pair)
                                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:{{ $loop->first ? 0 : 12 }}px;">
                                                            <tr>
                                                                @foreach ($pair as $label => $value)
                                                                    <td class="cell small" width="{{ count($pair) === 1 ? '100%' : '49%' }}" bgcolor="#f5f8fc" style="padding:16px 20px 18px;{{ $box }}vertical-align:top;">
                                                                        <span style="display:block;margin:0 0 4px;font-size:12.5px;line-height:1.4;color:#64708a;">{{ $label }}</span>
                                                                        <span style="display:block;font-size:16px;line-height:1.45;font-weight:600;color:#0b1424;word-break:break-word;white-space:pre-line;">{{ $value }}</span>
                                                                    </td>
                                                                    @if (! $loop->last)
                                                                        {!! $gap !!}
                                                                    @endif
                                                                @endforeach
                                                            </tr>
                                                        </table>
                                                    @endforeach
                                                </td>
                                            </tr>
                                        </table>
                                    @endif

                                    @isset($texts['note'])
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:22px;">
                                            <tr>
                                                <td bgcolor="#eef5fd" style="padding:14px 18px;background:#eef5fd;border:1px solid #d7e6f8;border-radius:14px;font-size:14px;line-height:1.6;color:#3d4a63;">{{ $texts['note'] }}</td>
                                            </tr>
                                        </table>
                                    @endisset

                                    {{-- Three ways to reach us, neatly inside the bottom of the body card --}}
                                    @if ($ways)
                                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:28px;">
                                            <tr>
                                                <td style="padding-top:26px;{{ $divider }}">
                                                    <h2 style="margin:0 0 4px;font-size:18px;line-height:1.35;font-weight:700;color:#0b1424;">{{ $texts['help'] }}</h2>
                                                    <p style="margin:0 0 18px;font-size:14px;line-height:1.55;color:#64708a;">{{ $texts['help-text'] }}</p>
                                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                                        <tr>
                                                            @foreach ($ways as $icon => $way)
                                                                <td class="cell small" width="32%" bgcolor="#f5f8fc" style="padding:14px 16px;{{ $box }}vertical-align:top;">
                                                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                                                                        <tr>
                                                                            <td width="38" style="width:38px;vertical-align:top;padding-right:12px;">
                                                                                <a href="{{ $way['link'] }}"><img src="{{ $pictures }}/{{ $icon }}.png" width="36" height="36" alt="" style="display:block;border:0;"></a>
                                                                            </td>
                                                                            <td style="vertical-align:top;font-size:13.5px;line-height:1.45;">
                                                                                <strong style="display:block;color:#0b1424;font-size:14.5px;margin-bottom:2px;">{{ $way['title'] }}</strong>
                                                                                <a href="{{ $way['link'] }}" style="color:#0f5fb4;text-decoration:none;word-break:break-word;">{{ $way['text'] }}</a>
                                                                            </td>
                                                                        </tr>
                                                                    </table>
                                                                </td>
                                                                @if (! $loop->last)
                                                                    {!! $gap !!}
                                                                @endif
                                                            @endforeach
                                                        </tr>
                                                    </table>
                                                </td>
                                            </tr>
                                        </table>
                                    @endif
                                </td>
                            </tr>
                        </table>

                        {{-- Card 3: Footer --}}
                        <table {!! $row !!}>
                            <tr>
                                <td bgcolor="#0b1424" style="background:#0b1424;border-radius:24px;">
                                    <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="font-size:13px;line-height:1.7;color:#a9b6cc;">
                                        <tr>
                                            <td class="cell space" style="padding:30px 20px 30px 36px;vertical-align:top;">
                                                <p style="margin:0;color:#ffffff;font-size:16px;font-weight:600;">{{ config('mail.from.name') }}</p>
                                                <p style="margin:2px 0 14px;">{{ $texts['about'] }}</p>
                                                <p style="margin:0;">{{ $texts['sent-to'] }} <a href="mailto:{{ $sentTo }}" style="color:#d5deec;text-decoration:none;">{{ $sentTo }}</a><br>
                                                    &copy; {{ $number(now()->year) }} <a href="{{ $website }}" style="color:#d5deec;text-decoration:none;">{{ parse_url($website, PHP_URL_HOST) }}</a></p>
                                            </td>
                                            <td class="cell footer-right" width="250" style="width:{{ $social ? 250 : 130 }}px;padding:30px 36px 30px 0;vertical-align:top;">
                                                @foreach ($pages as $page => $title)
                                                    <a href="{{ $website }}{{ $page }}" style="display:block;margin:0 0 6px;font-size:14px;color:#ffffff;font-weight:600;text-decoration:none;">{{ $title }}</a>
                                                @endforeach
                                                @if ($social)
                                                    <table role="presentation" cellpadding="0" cellspacing="0" style="margin-top:14px;">
                                                        <tr>
                                                            @foreach ($social as $name => ['icon' => $icon, 'link' => $address])
                                                                <td style="padding:0 10px 0 0;"><a href="{{ $address }}"><img src="{{ $pictures }}/{{ $icon }}.png" width="34" height="34" alt="{{ $name }}" style="display:block;border:0;color:#ffffff;font-size:12px;"></a></td>
                                                            @endforeach
                                                        </tr>
                                                    </table>
                                                @endif
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
