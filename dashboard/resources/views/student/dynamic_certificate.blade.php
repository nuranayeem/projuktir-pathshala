<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>{{ $data['course_title'] ?? 'Certificate of Completion' }}</title>
    <style>
        @page {
            size: {{ $page_width ?? 279.1 }}mm {{ $page_height ?? 210 }}mm;
            margin: 0mm;
            @if (!empty($background_path))
                background-image: url('{{ $background_path }}');
                background-image-resize: 6;
                background-position: top left;
            @elseif (!empty($background_base64))
                background-image: url('data:image/png;base64,{{ $background_base64 }}');
                background-image-resize: 6;
                background-position: top left;
            @endif
        }

        * {
            box-sizing: border-box;
            margin: 0;
            padding: 0;
        }

        body {
            font-family: 'hindsiliguri', 'kalpurush', 'solaimanlipi', 'freeserif', 'dejavusans', sans-serif;
            width: {{ $page_width ?? 279.1 }}mm;
            height: {{ $page_height ?? 210 }}mm;
            margin: 0;
            padding: 0;
            position: relative;
            color: #1e293b;
        }

        .canvas-container {
            position: absolute;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
        }

        .cert-element {
            position: absolute;
            box-sizing: border-box;
            line-height: 1.35;
        }

        .cert-signature-line {
            width: 170px;
            border-top: 2px solid #1e293b;
            margin-bottom: 4px;
        }

        .cert-badge-box {
            border: 1.5px solid #94a3b8;
            background-color: #ffffff;
            border-radius: 6px;
            padding: 6px 12px;
            display: inline-block;
        }
    </style>
</head>

<body>
    @foreach ($elements as $el)
        @php
            $pageW = $page_width ?? 279.1;
            $pageH = $page_height ?? 210.0;
            $topPercent = (float) ($el['top'] ?? 0);
            $leftPercent = (float) ($el['left'] ?? 0);
            $widthPercent = (float) ($el['width'] ?? 80);

            $topMm = ($topPercent / 100) * $pageH;
            $leftMm = ($leftPercent / 100) * $pageW;
            $widthMm = ($widthPercent / 100) * $pageW;

            $fontSize = $el['font_size'] ?? 14;
            $fontWeight = $el['font_weight'] ?? 'normal';
            $fontStyle = $el['font_style'] ?? 'normal';
            $textAlign = $el['text_align'] ?? 'center';
            $color = $el['color'] ?? '#1e293b';
            $fontFamily = $el['font_family'] ?? 'hindsiliguri';
            $letterSpacing = isset($el['letter_spacing']) ? $el['letter_spacing'] . 'px' : 'normal';
            $textTransform = $el['text_transform'] ?? 'none';
            $type = $el['type'] ?? 'text';
            $text = $el['parsed_text'] ?? ($el['text'] ?? '');
        @endphp

        @if ($type === 'text')
            <div class="cert-element" style="
                top: {{ round($topMm, 2) }}mm;
                left: {{ round($leftMm, 2) }}mm;
                width: {{ round($widthMm, 2) }}mm;
                font-family: '{{ $fontFamily }}', 'kalpurush', 'freeserif', 'dejavusans', sans-serif;
                font-size: {{ $fontSize }}px;
                font-weight: {{ $fontWeight }};
                font-style: {{ $fontStyle }};
                text-align: {{ $textAlign }};
                color: {{ $color }};
                letter-spacing: {{ $letterSpacing }};
                text-transform: {{ $textTransform }};
            ">
                {!! nl2br(e($text)) !!}
            </div>

        @elseif ($type === 'signature')
            <div class="cert-element" style="
                top: {{ round($topMm, 2) }}mm;
                left: {{ round($leftMm, 2) }}mm;
                width: {{ round($widthMm, 2) }}mm;
                text-align: {{ $textAlign }};
            ">
                @if (!empty($el['show_line']))
                    <div class="cert-signature-line" style="border-top-color: {{ $color }}; {{ $textAlign === 'center' ? 'margin: 0 auto 4px auto;' : ($textAlign === 'right' ? 'margin-left: auto; margin-bottom: 4px;' : '') }}"></div>
                @endif
                <div style="
                    font-family: '{{ $fontFamily }}', 'kalpurush', 'freeserif', sans-serif;
                    font-size: {{ $fontSize }}px;
                    font-weight: {{ $fontWeight }};
                    color: {{ $color }};
                ">
                    {{ $text }}
                </div>
                @if (!empty($el['subtext']))
                    <div style="
                        font-size: {{ max(9, $fontSize - 4) }}px;
                        color: #64748b;
                        text-transform: uppercase;
                        letter-spacing: 1px;
                        font-weight: 600;
                        margin-top: 2px;
                    ">
                        {{ $el['subtext'] }}
                    </div>
                @endif
            </div>

        @elseif ($type === 'badge')
            <div class="cert-element" style="
                top: {{ round($topMm, 2) }}mm;
                left: {{ round($leftMm, 2) }}mm;
                width: {{ round($widthMm, 2) }}mm;
                text-align: {{ $textAlign }};
            ">
                <div class="cert-badge-box" style="text-align: {{ $textAlign }};">
                    @if (!empty($el['label']))
                        <div style="font-size: 9.5px; font-weight: bold; color: #334155; text-transform: uppercase; letter-spacing: 0.5px;">
                            {{ $el['label'] }}
                        </div>
                    @endif
                    <div style="
                        font-family: monospace, 'hindsiliguri', sans-serif;
                        font-size: {{ $fontSize }}px;
                        font-weight: bold;
                        color: {{ $color }};
                        letter-spacing: 0.5px;
                    ">
                        {{ $text }}
                    </div>
                    @if (!empty($el['parsed_verify_text']))
                        <div style="font-size: 9px; font-weight: bold; color: #2563eb; margin-top: 2px;">
                            {{ $el['parsed_verify_text'] }}
                        </div>
                    @endif
                </div>
            </div>

        @elseif ($type === 'qr_code' && !empty($qr_code_image))
            <div class="cert-element" style="
                top: {{ round($topMm, 2) }}mm;
                left: {{ round($leftMm, 2) }}mm;
                width: {{ round($widthMm, 2) }}mm;
                text-align: {{ $textAlign }};
            ">
                <img src="{{ $qr_code_image }}" style="width: {{ $fontSize * 3.5 }}px; height: {{ $fontSize * 3.5 }}px;" alt="QR Code"/>
            </div>
        @endif
    @endforeach
</body>

</html>
