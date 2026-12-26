<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Http\Requests\Admin\CertificateTemplateRequest;
use App\Models\CertificateTemplate;
use App\Models\Enrollment;
use App\Services\CertificatePdfService;
use Illuminate\Contracts\View\View;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Http\Response;
use Illuminate\Support\Facades\File;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Str;

/**
 * Certificate Controller
 *
 * Handles certificate listing, issuance management, and interactive drag-and-drop builder.
 *
 * @package App\Http\Controllers\Admin
 */
class CertificateController extends Controller
{
    /**
     * Display all issued certificates
     *
     * @param Request $request
     * @return View
     */
    public function index(Request $request): View
    {
        $search = trim((string) $request->query('search', ''));
        $dateFrom = $request->query('date_from');
        $dateTo = $request->query('date_to');

        $statisticsBase = Enrollment::completed();
        $statistics = [
            'total' => (clone $statisticsBase)->count(),
            'this_month' => (clone $statisticsBase)
                ->whereBetween('updated_at', [now()->startOfMonth(), now()->endOfMonth()])
                ->count(),
            'last_seven_days' => (clone $statisticsBase)
                ->where('updated_at', '>=', now()->subDays(7))
                ->count(),
        ];

        $certificatesQuery = Enrollment::completed()
            ->with(['user', 'course.instructor'])
            ->orderByDesc('updated_at');

        if ($search !== '') {
            $certificatesQuery->where(function ($builder) use ($search) {
                $builder
                    ->whereHas('user', function ($query) use ($search) {
                        $query->where('name', 'like', '%' . $search . '%')
                            ->orWhere('email', 'like', '%' . $search . '%');
                    })
                    ->orWhereHas('course', function ($query) use ($search) {
                        $query->where('title', 'like', '%' . $search . '%');
                    })
                    ->orWhere('certificate_number', 'like', '%' . $search . '%')
                    ->orWhere('id', $search);
            });
        }

        if ($dateFrom) {
            $certificatesQuery->whereDate('updated_at', '>=', $dateFrom);
        }

        if ($dateTo) {
            $certificatesQuery->whereDate('updated_at', '<=', $dateTo);
        }

        $certificates = $certificatesQuery->paginate(20)->withQueryString();

        return view('admin.certificates.index', [
            'certificates' => $certificates,
            'statistics' => $statistics,
            'search' => $search,
            'dateFrom' => $dateFrom,
            'dateTo' => $dateTo,
        ]);
    }

    /**
     * List all certificate templates
     *
     * @return View
     */
    public function templates(): View
    {
        $templates = CertificateTemplate::orderByDesc('is_default')
            ->orderByDesc('updated_at')
            ->get();

        return view('admin.certificates.templates', [
            'templates' => $templates,
        ]);
    }

    /**
     * Redirect to default template builder or creation
     *
     * @return RedirectResponse
     */
    public function builderIndex(): RedirectResponse
    {
        $default = CertificateTemplate::getDefault();
        if ($default) {
            return redirect()->route('admin.certificates.builder', $default->id);
        }
        return redirect()->route('admin.certificates.builder.create');
    }

    /**
     * Create New Certificate Template in Builder
     *
     * @return View
     */
    public function create(): View
    {
        $template = new CertificateTemplate([
            'title' => 'New Certificate Template',
            'background_image' => 'assets/certificates/backgrounds/classic-gold-green.png',
            'layout_data' => CertificateTemplate::getDefaultLayoutData(),
            'is_default' => CertificateTemplate::count() === 0,
            'page_orientation' => 'landscape',
            'page_width' => 279.1,
            'page_height' => 210.0,
        ]);

        return view('admin.certificates.builder', [
            'template' => $template,
            'isCreating' => true,
            'predefinedBackgrounds' => $this->getPredefinedBackgrounds(),
            'uploadedBackgrounds' => $this->getUploadedBackgrounds(),
        ]);
    }

    /**
     * Edit Existing Certificate Template in Builder (or redirect to default/create if none specified)
     *
     * @param CertificateTemplate|null $template
     * @return View|RedirectResponse
     */
    public function builder(?CertificateTemplate $template = null): View|RedirectResponse
    {
        if (!$template || !$template->exists) {
            $default = CertificateTemplate::getDefault() ?? CertificateTemplate::first();
            if ($default) {
                return redirect()->route('admin.certificates.builder', $default->id);
            }
            return redirect()->route('admin.certificates.builder.create');
        }

        return view('admin.certificates.builder', [
            'template' => $template,
            'isCreating' => false,
            'predefinedBackgrounds' => $this->getPredefinedBackgrounds(),
            'uploadedBackgrounds' => $this->getUploadedBackgrounds(),
        ]);
    }

    /**
     * Store new certificate template
     *
     * @param CertificateTemplateRequest $request
     * @return JsonResponse|RedirectResponse
     */
    public function store(CertificateTemplateRequest $request): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $template = new CertificateTemplate();
        $template->title = $validated['title'];
        $template->slug = Str::slug($validated['title']) . '-' . Str::random(5);
        $template->background_image = $validated['background_image'] ?? 'assets/certificates/backgrounds/classic-gold-green.png';
        $template->layout_data = $validated['layout_data'];
        $template->page_orientation = $validated['page_orientation'] ?? 'landscape';
        $template->page_width = $validated['page_width'] ?? 279.1;
        $template->page_height = $validated['page_height'] ?? 210.0;
        $template->is_default = !empty($validated['is_default']);
        $template->save();

        if ($template->is_default) {
            $template->makeDefault();
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'New certificate template created successfully!',
                'redirect' => route('admin.certificates.builder', $template->id),
                'template' => $template,
            ]);
        }

        return redirect()->route('admin.certificates.builder', $template->id)
            ->with('success', 'New certificate template created successfully!');
    }

    /**
     * Update existing certificate template
     *
     * @param CertificateTemplateRequest $request
     * @param CertificateTemplate $template
     * @return JsonResponse|RedirectResponse
     */
    public function update(CertificateTemplateRequest $request, CertificateTemplate $template): JsonResponse|RedirectResponse
    {
        $validated = $request->validated();

        $template->title = $validated['title'];
        if (!empty($validated['background_image'])) {
            $template->background_image = $validated['background_image'];
        }
        $template->layout_data = $validated['layout_data'];
        $template->page_orientation = $validated['page_orientation'] ?? 'landscape';
        $template->page_width = $validated['page_width'] ?? 279.1;
        $template->page_height = $validated['page_height'] ?? 210.0;

        if (!empty($validated['is_default'])) {
            $template->makeDefault();
        } else {
            $template->is_default = false;
            $template->save();
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Certificate template updated successfully!',
                'template' => $template,
            ]);
        }

        return redirect()->back()->with('success', 'Certificate template updated successfully!');
    }

    /**
     * Set a template as active default
     *
     * @param CertificateTemplate $template
     * @return RedirectResponse|JsonResponse
     */
    public function setDefault(CertificateTemplate $template, Request $request): RedirectResponse|JsonResponse
    {
        $template->makeDefault();

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => "{$template->title} is now set as the default certificate template.",
            ]);
        }

        return redirect()->back()->with('success', "{$template->title} is now set as the default certificate template.");
    }

    /**
     * Duplicate a certificate template
     *
     * @param CertificateTemplate $template
     * @return RedirectResponse
     */
    public function duplicate(CertificateTemplate $template): RedirectResponse
    {
        $newTemplate = $template->replicate();
        $newTemplate->title = $template->title . ' (Copy)';
        $newTemplate->slug = Str::slug($newTemplate->title) . '-' . Str::random(5);
        $newTemplate->is_default = false;
        $newTemplate->save();

        return redirect()->route('admin.certificates.builder', $newTemplate->id)
            ->with('success', 'Template duplicated successfully.');
    }

    /**
     * Delete certificate template
     *
     * @param CertificateTemplate $template
     * @return RedirectResponse|JsonResponse
     */
    public function destroy(CertificateTemplate $template, Request $request): RedirectResponse|JsonResponse
    {
        if (CertificateTemplate::count() <= 1) {
            $msg = 'You cannot delete the only remaining certificate template.';
            if ($request->wantsJson() || $request->ajax()) {
                return response()->json(['success' => false, 'message' => $msg], 422);
            }
            return redirect()->back()->withErrors($msg);
        }

        $wasDefault = $template->is_default;
        $template->delete();

        if ($wasDefault) {
            $fallback = CertificateTemplate::first();
            if ($fallback) {
                $fallback->makeDefault();
            }
        }

        if ($request->wantsJson() || $request->ajax()) {
            return response()->json([
                'success' => true,
                'message' => 'Certificate template deleted successfully.',
            ]);
        }

        return redirect()->route('admin.certificates.templates')
            ->with('success', 'Certificate template deleted successfully.');
    }

    /**
     * Upload custom certificate background image to Laravel storage
     *
     * @param Request $request
     * @return JsonResponse
     */
    public function uploadBackground(Request $request): JsonResponse
    {
        $request->validate([
            'background' => 'required|image|mimes:png,jpg,jpeg,webp,svg|max:10240', // up to 10MB
        ]);

        $file = $request->file('background');
        $storedPath = $file->store('certificates/backgrounds', 'public');
        $relativePath = 'storage/' . $storedPath;

        return response()->json([
            'success' => true,
            'message' => 'Background image uploaded successfully to storage!',
            'path' => $relativePath,
            'url' => Storage::disk('public')->url($storedPath),
        ]);
    }

    /**
     * Generate real-time test preview PDF from builder canvas
     *
     * @param Request $request
     * @param CertificatePdfService $certificatePdfService
     * @return Response
     */
    public function previewPdf(Request $request, CertificatePdfService $certificatePdfService): Response
    {
        $layoutData = $request->input('layout_data', []);
        if (is_string($layoutData)) {
            $layoutData = json_decode($layoutData, true) ?? [];
        }

        $bgImage = $request->input('background_image', 'assets/certificates/backgrounds/classic-gold-green.png');
        $pageWidth = (float) $request->input('page_width', 279.1);
        $pageHeight = (float) $request->input('page_height', 210.0);

        // Dummy template instance for preview
        $tempTemplate = new CertificateTemplate([
            'title' => 'Preview Certificate',
            'background_image' => $bgImage,
            'layout_data' => $layoutData,
            'page_width' => $pageWidth,
            'page_height' => $pageHeight,
        ]);

        $previewData = [
            'student_name' => 'রাশেদ খান (Rashed Khan)',
            'course_title' => 'ফুল-স্ট্যাক ওয়েব ডেভেলপমেন্ট (Full-Stack Web Mastery)',
            'instructor_name' => 'ড. মোহাম্মদ আলী (Dr. Mohammad Ali)',
            'completion_date' => now()->format('F d, Y'),
            'certificate_number' => 'CERT-' . strtoupper(Str::random(6)) . '-PREVIEW',
            'verify_url' => url('/verify-certificate?code=PREVIEW-SAMPLE'),
        ];

        $mpdf = $certificatePdfService->generateMpdf($previewData, $tempTemplate);
        $content = $mpdf->Output('', 'S');

        return response($content, 200, [
            'Content-Type' => 'application/pdf',
            'Content-Disposition' => 'inline; filename="certificate-preview.pdf"',
        ]);
    }

    /**
     * Download an issued certificate
     *
     * @param Enrollment $enrollment
     * @param CertificatePdfService $certificatePdfService
     * @return Response|RedirectResponse
     */
    public function download(Enrollment $enrollment, CertificatePdfService $certificatePdfService): Response|RedirectResponse
    {
        if (!$enrollment->isCompleted()) {
            return redirect()
                ->back()
                ->withErrors('Certificate can only be downloaded for completed enrollments.');
        }

        return $certificatePdfService->downloadResponse($enrollment);
    }

    /**
     * Get list of predefined background images
     *
     * @return array
     */
    protected function getPredefinedBackgrounds(): array
    {
        $dir = public_path('assets/certificates/backgrounds');
        if (!File::exists($dir)) {
            return [];
        }

        $files = File::files($dir);
        $backgrounds = [];

        foreach ($files as $file) {
            $name = $file->getFilename();
            $backgrounds[] = [
                'name' => ucwords(str_replace(['-', '_', '.png', '.jpg', '.jpeg'], ' ', $name)),
                'path' => 'assets/certificates/backgrounds/' . $name,
                'url' => asset('assets/certificates/backgrounds/' . $name),
            ];
        }

        return $backgrounds;
    }

    /**
     * Get list of uploaded custom background images from Laravel public storage disk
     *
     * @return array
     */
    protected function getUploadedBackgrounds(): array
    {
        if (!Storage::disk('public')->exists('certificates/backgrounds')) {
            return [];
        }

        $files = Storage::disk('public')->files('certificates/backgrounds');
        $backgrounds = [];

        foreach ($files as $file) {
            $name = basename($file);
            $backgrounds[] = [
                'name' => $name,
                'path' => 'storage/' . $file,
                'url' => Storage::disk('public')->url($file),
            ];
        }

        return $backgrounds;
    }
}
