{{-- The look of all emails: app/Site/SiteMail.php has the texts. Programs for email know only tables and
     inline styles, so there is no CSS file. The three colors under the header are the ones of the logo --}}
<!DOCTYPE html>
<html lang="{{ $language }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="color-scheme" content="light">
    <meta name="supported-color-schemes" content="light">
    <title>{{ $texts['subject'] }}</title>
    <style>
        @media (max-width: 520px) {
            .page { padding: 0 !important; }
            .card { border-radius: 0 !important; }
            .space { padding-left: 24px !important; padding-right: 24px !important; }
            .title { font-size: 26px !important; }
            .label { padding-left: 14px !important; font-size: 14px !important; }
            .value { padding-left: 0 !important; padding-right: 10px !important; font-size: 14px !important; }
        }
    </style>
</head>
<body style="margin:0;padding:0;background:#e9f0f9;font-family:-apple-system,BlinkMacSystemFont,'Segoe UI',Roboto,'Hind Siliguri','Noto Sans Bengali',Arial,sans-serif;color:#2a3448;">
{{-- The line after the subject in the inbox --}}
<div style="display:none;max-height:0;overflow:hidden;opacity:0;">{{ $texts['text'] }}</div>

<table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#e9f0f9">
    <tr>
        <td class="page" align="center" style="padding:40px 16px;">
            <table role="presentation" class="card" width="100%" cellpadding="0" cellspacing="0" bgcolor="#ffffff" style="max-width:560px;background:#ffffff;border-radius:20px;overflow:hidden;">
                <tr>
                    <td class="space" bgcolor="#0f5fb4" style="padding:32px 40px 36px;background:#0f5fb4;background-image:linear-gradient(135deg,#0a3f7a 0%,#0f5fb4 60%,#1672cf 100%);">
                        <table role="presentation" cellpadding="0" cellspacing="0">
                            <tr>
                                <td bgcolor="#ffffff" style="padding:6px;background:#ffffff;border-radius:14px;">
                                    <a href="{{ $website }}"><img src="{{ $website }}/images/logo.png" width="60" height="60" alt="{{ config('mail.from.name') }}" style="display:block;border:0;color:#0a3f7a;font-size:10px;"></a>
                                </td>
                                <td style="padding-left:16px;font-size:17px;line-height:1.35;font-weight:600;color:#ffffff;">{{ config('mail.from.name') }}</td>
                            </tr>
                        </table>
                        <h1 class="title" style="margin:32px 0 0;font-size:30px;line-height:1.35;font-weight:700;color:#ffffff;">{{ $texts['subject'] }}</h1>
                    </td>
                </tr>
                <tr>
                    <td style="font-size:0;line-height:0;">
                        <table role="presentation" width="100%" cellpadding="0" cellspacing="0">
                            <tr>
                                <td width="33%" height="5" bgcolor="#0b1424" style="height:5px;">&nbsp;</td>
                                <td width="33%" height="5" bgcolor="#e3242b" style="height:5px;">&nbsp;</td>
                                <td width="34%" height="5" bgcolor="#1ba3e0" style="height:5px;">&nbsp;</td>
                            </tr>
                        </table>
                    </td>
                </tr>
                <tr>
                    <td class="space" style="padding:36px 40px 40px;font-size:16px;line-height:1.65;">
                        <p style="margin:0 0 6px;font-size:18px;font-weight:600;color:#0b1424;">{{ $texts['hello'] }}</p>
                        <p style="margin:0 0 28px;">{{ $texts['text'] }}</p>

                        @if ($rows)
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" bgcolor="#f1f6fc" style="margin:0 0 28px;background:#f1f6fc;border-radius:14px;font-size:15px;line-height:1.5;">
                                @foreach ($rows as $label => $value)
                                    <tr>
                                        <td class="label" style="padding:13px 12px 13px 20px;color:#64708a;white-space:nowrap;vertical-align:top;{{ $loop->last ? '' : 'border-bottom:1px solid #dfe8f4;' }}">{{ $label }}</td>
                                        <td class="value" width="75%" style="padding:13px 20px 13px 8px;color:#0b1424;font-weight:600;word-break:break-word;{{ $loop->last ? '' : 'border-bottom:1px solid #dfe8f4;' }}">{{ $value }}</td>
                                    </tr>
                                @endforeach
                            </table>
                        @endif

                        @if ($steps)
                            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="margin:0 0 24px;">
                                @foreach ($steps as $step)
                                    <tr>
                                        <td width="30" style="padding:3px 14px 13px 0;vertical-align:top;">
                                            <div style="width:30px;height:30px;border-radius:15px;background:#e3eefa;color:#0f5fb4;font-size:15px;line-height:30px;font-weight:700;text-align:center;">{{ $number($loop->iteration) }}</div>
                                        </td>
                                        <td style="padding:5px 0 13px;vertical-align:top;">{{ $step }}</td>
                                    </tr>
                                @endforeach
                            </table>
                        @endif

                        <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 {{ isset($texts['note']) ? 28 : 0 }}px;">
                            <tr>
                                <td bgcolor="#0f5fb4" style="border-radius:12px;background:#0f5fb4;">
                                    <a href="{{ $link }}" style="display:inline-block;padding:14px 30px;font-size:16px;font-weight:600;color:#ffffff;text-decoration:none;">{{ $texts['button'] }}</a>
                                </td>
                            </tr>
                        </table>

                        @isset($texts['note'])
                            <p style="margin:0;color:#64708a;font-size:14px;line-height:1.6;">{{ $texts['note'] }}</p>
                        @endisset
                    </td>
                </tr>
                <tr>
                    <td class="space" bgcolor="#f7fafd" style="padding:22px 40px;background:#f7fafd;border-top:1px solid #e2e8f2;font-size:14px;line-height:1.7;color:#64708a;">
                        {{ $texts['help'] }}
                        <a href="tel:+88{{ str_replace('-', '', config('website.phone')) }}" style="color:#0f5fb4;font-weight:600;text-decoration:none;white-space:nowrap;">{{ config('website.phone') }}</a><br>
                        <a href="{{ $website }}" style="color:#0f5fb4;text-decoration:none;">{{ parse_url($website, PHP_URL_HOST) }}</a>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
