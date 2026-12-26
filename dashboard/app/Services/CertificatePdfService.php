<?php

namespace App\Services;

use App\Models\CertificateTemplate;
use App\Models\Enrollment;
use BaconQrCode\Renderer\Image\SvgImageBackEnd;
use BaconQrCode\Renderer\ImageRenderer;
use BaconQrCode\Renderer\RendererStyle\RendererStyle;
use BaconQrCode\Writer;
use Illuminate\Http\Response;
use Illuminate\Support\Str;
use Mpdf\Config\ConfigVariables;
use Mpdf\Config\FontVariables;
use Mpdf\Mpdf;

/**
 * Certificate PDF Service
 *
 * Dedicated service for generating multilingual, high-fidelity PDF certificates using mPDF.
 * Supports custom drag-and-drop templates, variables, QR codes, and complex scripts (Bangla, Arabic, Hindi, etc.).
 */
class CertificatePdfService
{
    /**
     * Generate mPDF instance for certificate
     *
     * @param array $data
     * @param CertificateTemplate|null $template
     * @return Mpdf
     */
    public function generateMpdf(array $data, ?CertificateTemplate $template = null): Mpdf
    {
        $template = $template ?? CertificateTemplate::getDefault();

        $defaultConfig = (new ConfigVariables())->getDefaults();
        $fontDirs = $defaultConfig['fontDir'];

        $defaultFontConfig = (new FontVariables())->getDefaults();
        $fontData = $defaultFontConfig['fontdata'];

        $tempDir = storage_path('app/mpdf');
        if (!file_exists($tempDir)) {
            mkdir($tempDir, 0777, true);
        }

        $customFontDir = public_path('assets/fonts');

        $pageWidth = $template?->page_width ? (float) $template->page_width : 279.1;
        $pageHeight = $template?->page_height ? (float) $template->page_height : 210.0;

        $mpdf = new Mpdf([
            'mode' => 'utf-8',
            'format' => [$pageWidth, $pageHeight],
            'default_font' => 'hindsiliguri',
            'tempDir' => $tempDir,
            'margin_top' => 0,
            'margin_bottom' => 0,
            'margin_left' => 0,
            'margin_right' => 0,
            'fontDir' => file_exists($customFontDir) ? array_merge($fontDirs, [$customFontDir]) : $fontDirs,
            'fontdata' => array_merge($fontData, [
                'hindsiliguri' => [
                    'R' => 'HindSiliguri-Regular.ttf',
                    'B' => 'HindSiliguri-Bold.ttf',
                    'useOTL' => 0xFF,
                ],
                'kalpurush' => [
                    'R' => 'Kalpurush.ttf',
                    'B' => 'Kalpurush.ttf',
                    'useOTL' => 0xFF,
                    'useKashida' => 75,
                ],
                'solaimanlipi' => [
                    'R' => 'SolaimanLipi.ttf',
                    'B' => 'SolaimanLipi.ttf',
                    'useOTL' => 0xFF,
                    'useKashida' => 75,
                ],
                'nikosh' => [
                    'R' => 'Nikosh.ttf',
                    'B' => 'Nikosh.ttf',
                    'useOTL' => 0xFF,
                ],
                'freeserif' => [
                    'R' => 'HindSiliguri-Regular.ttf',
                    'B' => 'HindSiliguri-Bold.ttf',
                    'useOTL' => 0xFF,
                ],
            ]),
            'autoScriptToLang' => true,
            'autoLangToFont' => true,
        ]);

        if ($template && !empty($template->layout_data['elements'])) {
            $viewData = $this->prepareDynamicViewData($data, $template);
            $html = view('student.dynamic_certificate', $viewData)->render();
        } else {
            $html = view('student.certificate', $data)->render();
        }

        $mpdf->WriteHTML($html);

        return $mpdf;
    }

    /**
     * Prepare dynamic view data from template layout and enrollment data
     *
     * @param array $data
     * @param CertificateTemplate $template
     * @return array
     */
    public function prepareDynamicViewData(array $data, CertificateTemplate $template): array
    {
        $elements = $template->layout_data['elements'] ?? [];
        $verifyUrl = $data['verify_url'] ?? route('verify-certificate', ['code' => $data['certificate_number'] ?? '']);

        $replacements = [
            '{student_name}' => $data['student_name'] ?? '',
            '{course_title}' => $data['course_title'] ?? '',
            '{instructor_name}' => $data['instructor_name'] ?? '',
            '{completion_date}' => $data['completion_date'] ?? '',
            '{certificate_number}' => $data['certificate_number'] ?? '',
            '{verify_url}' => $verifyUrl,
        ];

        foreach ($elements as &$el) {
            if (!empty($el['text'])) {
                $el['parsed_text'] = strtr($el['text'], $replacements);
            }
            if (!empty($el['verify_text'])) {
                $el['parsed_verify_text'] = strtr($el['verify_text'], $replacements);
            }
        }
        unset($el);

        $bgPath = null;
        if (!empty($template->background_image)) {
            $bg = $template->background_image;
            if (str_starts_with($bg, 'storage/')) {
                $storageSubPath = substr($bg, 8);
                if (\Illuminate\Support\Facades\Storage::disk('public')->exists($storageSubPath)) {
                    $bgPath = \Illuminate\Support\Facades\Storage::disk('public')->path($storageSubPath);
                }
            } elseif (\Illuminate\Support\Facades\Storage::disk('public')->exists($bg)) {
                $bgPath = \Illuminate\Support\Facades\Storage::disk('public')->path($bg);
            }

            if (!$bgPath && file_exists(public_path($bg))) {
                $bgPath = public_path($bg);
            }
        }
        if (!$bgPath && !empty($data['background_path'])) {
            $bgPath = $data['background_path'];
        }

        $qrCodeImage = null;
        if (!empty($verifyUrl)) {
            $qrCodeImage = $this->generateQrCodeDataUri($verifyUrl);
        }

        return [
            'data' => $data,
            'template' => $template,
            'elements' => $elements,
            'page_width' => $template->page_width ?? 279.1,
            'page_height' => $template->page_height ?? 210.0,
            'background_path' => $bgPath,
            'background_base64' => $bgPath && file_exists($bgPath) ? base64_encode(file_get_contents($bgPath)) : null,
            'qr_code_image' => $qrCodeImage,
        ];
    }

    /**
     * Generate QR Code as Data URI (SVG)
     *
     * @param string $content
     * @return string
     */
    public function generateQrCodeDataUri(string $content): string
    {
        try {
            $renderer = new ImageRenderer(
                new RendererStyle(180),
                new SvgImageBackEnd()
            );
            $writer = new Writer($renderer);
            $svg = $writer->writeString($content);
            return 'data:image/svg+xml;base64,' . base64_encode($svg);
        } catch (\Throwable $e) {
            return '';
        }
    }

    /**
     * Build certificate data array from enrollment
     *
     * @param Enrollment $enrollment
     * @return array
     */
    public function getCertificateData(Enrollment $enrollment): array
    {
        $enrollment->loadMissing(['user', 'course.instructor']);

        $bgPath = public_path('assets/front/img/certificate.png');
        $certNumber = $enrollment->certificate_number;

        return [
            'student_name' => $enrollment->user?->name ?? 'Student',
            'course_title' => $enrollment->course?->title ?? 'Course',
            'instructor_name' => $enrollment->course?->instructor?->name ?? 'Instructor',
            'completion_date' => optional($enrollment->updated_at)->format('F d, Y'),
            'certificate_number' => $certNumber,
            'verify_url' => route('verify-certificate', ['code' => $certNumber]),
            'background_path' => file_exists($bgPath) ? $bgPath : null,
            'background_base64' => $this->certificateBackgroundBase64(),
        ];
    }

    /**
     * Download certificate PDF response
     *
     * @param Enrollment $enrollment
     * @param CertificateTemplate|null $template
     * @return Response
     */
    public function downloadResponse(Enrollment $enrollment, ?CertificateTemplate $template = null): Response
    {
        $data = $this->getCertificateData($enrollment);
        $mpdf = $this->generateMpdf($data, $template);

        $filename = 'certificate-' . Str::slug($data['course_title']) . '-' . date('Y-m-d') . '.pdf';
        $content = $mpdf->Output('', 'S');

        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'attachment; filename="' . $filename . '"',
        ]);
    }

    /**
     * Get the certificate background as base64 string
     *
     * @return string|null
     */
    public function certificateBackgroundBase64(): ?string
    {
        $path = public_path('assets/front/img/certificate.png');

        if (!file_exists($path)) {
            return null;
        }

        return base64_encode(file_get_contents($path));
    }
}
