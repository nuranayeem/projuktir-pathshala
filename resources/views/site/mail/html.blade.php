{{-- The look of all emails: app/Site/SiteMail.php has the texts. Programs for email know only tables and
     inline styles, so there is no CSS file. The three colors under the header are the ones of the logo.
     The pictures are on the website: client/public/images/email

     Every card is a cell of a table, so the cards of one row have the same height. On a phone they are one
     below the other: the class "cell" is a card, "gap" the space between two of them --}}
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
            .space { padding: 26px 24px !important; }
            .title { font-size: 26px !important; }
            .cell { display: block !important; width: auto !important; }
            .gap { display: block !important; width: auto !important; height: 12px !important; }
            .picture { padding: 24px 0 !important; }
            .side { display: inline-block !important; vertical-align: middle !important; margin: 0 14px 0 0 !important; }
            .beside { display: inline-block !important; vertical-align: middle !important; max-width: 200px !important; }
            .small { padding: 16px 20px !important; }
        }
    </style>
</head>
@php
    $card = 'background:#ffffff;border-radius:24px;';
    $gap = '<td class="gap" width="14" style="width:14px;font-size:0;line-height:0;">&nbsp;</td>';
    $row = 'role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:14px;"';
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
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="border-radius:24px;overflow:hidden;">
                            <tr>
                                <td class="space" colspan="3" bgcolor="#0f5fb4" style="padding:34px 40px 36px;background:#0f5fb4;background-image:linear-gradient(135deg,#0a3f7a 0%,#0f5fb4 60%,#1672cf 100%);">
                                    <table role="presentation" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td bgcolor="#ffffff" style="padding:6px;background:#ffffff;border-radius:14px;">
                                                <a href="{{ $website }}"><img src="{{ $website }}/images/logo.png" width="60" height="60" alt="{{ config('mail.from.name') }}" style="display:block;border:0;color:#0a3f7a;font-size:10px;"></a>
                                            </td>
                                            <td style="padding-left:16px;font-size:17px;line-height:1.35;font-weight:600;color:#ffffff;">{{ config('mail.from.name') }}</td>
                                        </tr>
                                    </table>
                                    <h1 class="title" style="margin:30px 0 0;font-size:34px;line-height:1.3;font-weight:700;color:#ffffff;">{{ $texts['subject'] }}</h1>
                                </td>
                            </tr>
                            <tr>
                                <td width="33%" height="5" bgcolor="#0b1424" style="height:5px;font-size:0;line-height:0;">&nbsp;</td>
                                <td width="33%" height="5" bgcolor="#e3242b" style="height:5px;font-size:0;line-height:0;">&nbsp;</td>
                                <td width="34%" height="5" bgcolor="#1ba3e0" style="height:5px;font-size:0;line-height:0;">&nbsp;</td>
                            </tr>
                        </table>

                        @if ($letter)
                            <table {!! $row !!}>
                                <tr>
                                    <td class="space" bgcolor="#ffffff" style="padding:34px 40px;{{ $card }}font-size:16px;line-height:1.65;">
                                        {{-- Outlook knows no "white-space" --}}
                                        <div style="word-break:break-word;">{!! nl2br(e($texts['text'])) !!}</div>
                                        <p style="margin:26px 0 0;padding-top:18px;border-top:1px solid #e3e9f2;"><strong style="color:#0b1424;">{{ $letter['signature'] }}</strong>
                                            @if ($letter['signature'] !== config('mail.from.name'))
                                                <br><span style="color:#64708a;">{{ config('mail.from.name') }}</span>
                                            @endif
                                        </p>
                                    </td>
                                </tr>
                            </table>
                            @if ($letter['quote'])
                                <table {!! $row !!}>
                                    <tr>
                                        <td class="space" bgcolor="#dbe8f7" style="padding:18px 26px;background:#dbe8f7;border-radius:24px;font-size:14px;line-height:1.6;color:#3d4a63;">
                                            <strong>{{ $letter['title'] }}</strong>
                                            <div style="word-break:break-word;">{!! nl2br(e($letter['quote'])) !!}</div>
                                        </td>
                                    </tr>
                                </table>
                            @endif
                        @else
                        {{-- The picture beside the words --}}
                        <table {!! $row !!}>
                            <tr>
                                <td class="cell picture" width="308" bgcolor="#ffffff" align="center" style="width:308px;padding:28px 0;{{ $card }}text-align:center;vertical-align:middle;">
                                    <img src="{{ $pictures }}/{{ $picture }}.png" width="280" height="177" alt="" style="display:block;margin:0 auto;border:0;">
                                </td>
                                {!! $gap !!}
                                <td class="cell space" bgcolor="#ffffff" style="padding:34px 36px;{{ $card }}font-size:16px;line-height:1.6;vertical-align:middle;">
                                    <p style="margin:0 0 8px;font-size:25px;line-height:1.35;color:#0b1424;">{{ $hello[0] }}<strong>{{ $hello[1] }}</strong>{{ $hello[2] }}</p>
                                    <p style="margin:0 0 24px;color:#4a566e;">{{ $texts['text'] }}</p>
                                    <table role="presentation" cellpadding="0" cellspacing="0">
                                        <tr>
                                            <td bgcolor="#0f5fb4" style="border-radius:26px;background:#0f5fb4;">
                                                <a href="{{ $link }}" style="display:inline-block;padding:14px 28px;font-size:16px;font-weight:600;color:#ffffff;text-decoration:none;">{{ $texts['button'] }}</a>
                                            </td>
                                        </tr>
                                    </table>
                                </td>
                            </tr>
                        </table>
                        @endif

                        @if ($steps)
                            <table {!! $row !!}>
                                <tr>
                                    @foreach ($steps as $icon => $step)
                                        <td class="cell space" width="230" bgcolor="#ffffff" style="width:182px;padding:26px 24px 28px;{{ $card }}font-size:16px;line-height:1.45;color:#0b1424;font-weight:600;vertical-align:top;">
                                            <img class="side" src="{{ $pictures }}/step-{{ $icon }}.png" width="56" height="56" alt="" style="display:block;margin:0 0 20px;border:0;">
                                            <span class="beside" style="display:block;">
                                                <span style="display:block;margin:0 0 4px;font-size:13px;color:#0f5fb4;">{{ $texts['step'] }} {{ $number($loop->iteration) }}</span>
                                                {{ $step }}
                                            </span>
                                        </td>
                                        @if (! $loop->last)
                                            {!! $gap !!}
                                        @endif
                                    @endforeach
                                </tr>
                            </table>
                        @endif

                        {{-- Two cards in a row. The first one has the whole row when the number is odd --}}
                        @foreach ($tiles as $pair)
                            <table {!! $row !!}>
                                <tr>
                                    @foreach ($pair as $label => $value)
                                        <td class="cell small" width="{{ count($pair) === 1 ? '100%' : '49%' }}" bgcolor="#ffffff" style="padding:20px 26px 22px;{{ $card }}vertical-align:top;">
                                            <span style="display:block;margin:0 0 3px;font-size:13px;line-height:1.5;color:#64708a;">{{ $label }}</span>
                                            <span style="display:block;font-size:17px;line-height:1.4;font-weight:600;color:#0b1424;word-break:break-word;white-space:pre-line;">{{ $value }}</span>
                                        </td>
                                        @if (! $loop->last)
                                            {!! $gap !!}
                                        @endif
                                    @endforeach
                                </tr>
                            </table>
                        @endforeach

                        @isset($texts['note'])
                            <table {!! $row !!}>
                                <tr>
                                    <td class="space" bgcolor="#dbe8f7" style="padding:18px 26px;background:#dbe8f7;border-radius:24px;font-size:14px;line-height:1.6;color:#3d4a63;">{{ $texts['note'] }}</td>
                                </tr>
                            </table>
                        @endisset

                        {{-- Three ways to reach us. The office knows them --}}
                        @if ($ways)
                            <table {!! $row !!}>
                                <tr>
                                    <td class="cell space" width="216" bgcolor="#0f5fb4" style="width:216px;padding:28px 28px;background:#0f5fb4;background-image:linear-gradient(160deg,#1672cf 0%,#0a3f7a 100%);border-radius:24px;vertical-align:middle;">
                                        <h2 style="margin:0 0 8px;font-size:24px;line-height:1.3;font-weight:700;color:#ffffff;">{{ $texts['help'] }}</h2>
                                        <p style="margin:0;font-size:15px;line-height:1.55;color:#dbe8f7;">{{ $texts['help-text'] }}</p>
                                    </td>
                                    {!! $gap !!}
                                    <td class="cell" style="vertical-align:top;">
                                        @foreach ($ways as $icon => $way)
                                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin-top:{{ $loop->first ? 0 : 12 }}px;">
                                                <tr>
                                                    <td bgcolor="#ffffff" width="48" style="width:48px;padding:14px 0 14px 20px;background:#ffffff;border-radius:22px 0 0 22px;">
                                                        <a href="{{ $way['link'] }}"><img src="{{ $pictures }}/{{ $icon }}.png" width="48" height="48" alt="" style="display:block;border:0;"></a>
                                                    </td>
                                                    <td bgcolor="#ffffff" style="padding:14px 20px 14px 16px;background:#ffffff;border-radius:0 22px 22px 0;font-size:15px;line-height:1.5;">
                                                        <strong style="display:block;color:#0b1424;font-size:16px;">{{ $way['title'] }}</strong>
                                                        <a href="{{ $way['link'] }}" style="color:#0f5fb4;text-decoration:none;">{{ $way['text'] }}</a>
                                                    </td>
                                                </tr>
                                            </table>
                                        @endforeach
                                    </td>
                                </tr>
                            </table>
                        @endif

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
                                            <td class="cell space" width="250" style="width:{{ $social ? 250 : 130 }}px;padding:30px 36px 30px 0;vertical-align:top;">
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
