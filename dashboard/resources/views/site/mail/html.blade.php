<!DOCTYPE html>
<html lang="{{ $language }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $texts['subject'] }}</title>
</head>
<body style="margin:0;background:#f4f6fa;font-family:-apple-system,'Segoe UI',Roboto,'Noto Sans Bengali',Arial,sans-serif;color:#1d2433;">
<table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="padding:32px 16px;">
    <tr>
        <td align="center">
            <table role="presentation" width="100%" cellpadding="0" cellspacing="0" style="max-width:480px;background:#ffffff;border-radius:16px;">
                <tr>
                    <td style="padding:36px 32px;font-size:16px;line-height:1.6;">
                        <p style="margin:0 0 20px;font-weight:700;color:#0f5fb4;">{{ config('mail.from.name') }}</p>
                        <h1 style="margin:0 0 16px;font-size:24px;line-height:1.3;">{{ $texts['subject'] }}</h1>
                        <p style="margin:0 0 8px;">{{ $texts['hello'] }}</p>
                        <p style="margin:0 0 24px;">{{ $texts['text'] }}</p>
                        @if ($rows)
                            <table role="presentation" cellpadding="0" cellspacing="0" style="margin:0 0 24px;font-size:15px;line-height:1.7;">
                                @foreach ($rows as $label => $value)
                                    <tr>
                                        <td style="padding-right:20px;color:#5b6475;white-space:nowrap;vertical-align:top;">{{ $label }}</td>
                                        <td>{{ $value }}</td>
                                    </tr>
                                @endforeach
                            </table>
                        @endif
                        <p style="margin:0 0 24px;">
                            <a href="{{ $link }}" style="display:inline-block;padding:13px 26px;border-radius:12px;background:#0f5fb4;color:#ffffff;font-weight:600;text-decoration:none;">{{ $texts['button'] }}</a>
                        </p>
                        <p style="margin:0 0 20px;color:#5b6475;font-size:14px;">{{ $texts['note'] }}</p>
                        <p style="margin:0;font-size:13px;word-break:break-all;"><a href="{{ $link }}" style="color:#0f5fb4;">{{ $link }}</a></p>
                    </td>
                </tr>
            </table>
        </td>
    </tr>
</table>
</body>
</html>
