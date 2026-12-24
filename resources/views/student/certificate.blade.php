<!DOCTYPE html>
<html lang="en">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8"/>
    <title>Certificate of Completion</title>
    <style>
        @page {
            size: 279.1mm 210mm;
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
            width: 279.1mm;
            height: 210mm;
            margin: 0;
            padding: 0;
            color: #1e293b;
        }

        .certificate-wrapper {
            width: 232mm;
            margin: 0 auto;
            padding-top: 48mm;
            text-align: center;
        }

        .certificate-heading-title {
            font-size: 28px;
            letter-spacing: 2px;
            font-weight: bold;
            text-transform: uppercase;
            color: #1e293b;
            margin-bottom: 2px;
        }

        .certificate-heading-subtitle {
            font-size: 14px;
            letter-spacing: 3px;
            font-style: italic;
            font-weight: 600;
            text-transform: uppercase;
            color: #475569;
            margin-bottom: 2.5mm;
        }

        .recipient-name {
            font-size: 32px;
            font-weight: bold;
            color: #0f172a;
            margin: 2mm 0;
            line-height: 1.2;
        }

        .pre-title {
            font-size: 13.5px;
            color: #475569;
            text-transform: uppercase;
            letter-spacing: 2px;
            font-style: italic;
            font-weight: 600;
            margin-top: 2mm;
            margin-bottom: 2mm;
        }

        .course-title {
            font-size: 26px;
            font-weight: bold;
            color: #1e293b;
            margin: 2mm 0;
            line-height: 1.25;
        }

        .course-subtitle {
            font-size: 13px;
            font-weight: 600;
            color: #64748b;
            letter-spacing: 1.5px;
            margin-bottom: 2mm;
        }

        .certificate-description {
            margin: 0 auto;
            width: 84%;
            font-size: 12px;
            line-height: 1.5;
            color: #334155;
            font-weight: 500;
        }

        .completion-date-text {
            font-size: 12.5px;
            font-weight: bold;
            color: #334155;
            margin-top: 2mm;
            margin-bottom: 4mm;
        }

        .certificate-footer-table {
            width: 100%;
            border-collapse: collapse;
        }

        .signature-cell {
            width: 42%;
            text-align: left;
            vertical-align: middle;
            padding-left: 6mm;
        }

        .signature-line {
            width: 170px;
            border-top: 2px solid #1e293b;
            margin-bottom: 4px;
        }

        .signature-name {
            font-size: 15px;
            font-weight: bold;
            color: #0f172a;
        }

        .signature-role {
            font-size: 11px;
            font-weight: 600;
            color: #64748b;
            text-transform: uppercase;
            letter-spacing: 1px;
        }

        .center-spacer-cell {
            width: 16%;
            text-align: center;
            vertical-align: middle;
        }

        .cert-info-cell {
            width: 42%;
            text-align: right;
            vertical-align: middle;
            padding-right: 6mm;
        }

        .cert-badge-table {
            border: 1.5px solid #94a3b8;
            background-color: #ffffff;
            border-radius: 6px;
            padding: 6px 12px;
            text-align: right;
            border-collapse: separate;
        }
    </style>
</head>

<body>
    <div class="certificate-wrapper">
        <div class="certificate-heading-title">Certificate of Completion</div>
        <div class="certificate-heading-subtitle">This certificate proudly acknowledges</div>

        <div class="recipient-name">{{ $student_name }}</div>

        <div class="pre-title">has successfully completed the</div>
        <div class="course-title">{{ $course_title }}</div>
        <div class="course-subtitle">(Course)</div>

        <div class="certificate-description">
            Completion of this program signifies dedication, perseverance, and the successful mastery of the
            required learning objectives. We applaud your commitment to excellence and continued growth.
        </div>

        <div class="completion-date-text">
            Completed on: {{ $completion_date }}
        </div>

        <table class="certificate-footer-table">
            <tr>
                <td class="signature-cell">
                    <div class="signature-line"></div>
                    <div class="signature-name">{{ $instructor_name }}</div>
                    <div class="signature-role">Course Instructor</div>
                </td>

                <td class="center-spacer-cell">
                    <!-- Spacer to keep the central emblem unobstructed -->
                </td>

                <td class="cert-info-cell">
                    <table align="right" class="cert-badge-table">
                        <tr>
                            <td style="font-size: 9.5px; font-weight: bold; color: #334155; text-transform: uppercase; letter-spacing: 0.5px; text-align: right;">
                                Certificate No:
                            </td>
                        </tr>
                        <tr>
                            <td style="font-size: 14px; font-weight: bold; color: #0f172a; font-family: monospace; letter-spacing: 0.5px; text-align: right;">
                                {{ $certificate_number }}
                            </td>
                        </tr>
                        <tr>
                            <td style="font-size: 9px; font-weight: bold; color: #2563eb; text-align: right;">
                                Verify at: {{ route('verify-certificate', ['code' => $certificate_number]) }}
                            </td>
                        </tr>
                    </table>
                </td>
            </tr>
        </table>
    </div>
</body>

</html>
