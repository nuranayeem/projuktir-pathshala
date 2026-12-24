@extends('layouts.admin')

@section('title', !empty($template->id) ? 'Edit Certificate Template' : 'Create Certificate Template')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.certificates.index') }}">Certificates</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.certificates.templates') }}">Templates</a></div>
        <div class="breadcrumb-item">{{ !empty($template->id) ? 'Edit' : 'Create' }}</div>
    </div>
@endsection

@section('main-content')
<div id="cert-builder-app">
    <!-- Top Action Bar -->
    <div class="card mb-3 shadow-sm border-0">
        <div class="card-body py-2 px-3">
            <div class="row align-items-center">
                <div class="col-md-5 col-12 mb-2 mb-md-0 d-flex align-items-center">
                    <a href="{{ route('admin.certificates.templates') }}" class="btn btn-outline-secondary btn-sm mr-2" title="Back to templates">
                        <i class="fas fa-arrow-left"></i>
                    </a>
                    <div class="input-group input-group-sm flex-fill">
                        <div class="input-group-prepend">
                            <span class="input-group-text font-weight-bold bg-light">
                                <i class="fas fa-certificate mr-1 text-primary"></i>
                                {{ !empty($template->id) ? 'Edit' : 'New' }}
                            </span>
                        </div>
                        <input type="text" id="template-title" class="form-control font-weight-bold" value="{{ $template->title ?? 'New Certificate Template' }}" placeholder="Template Title...">
                    </div>
                </div>

                <div class="col-md-7 col-12 d-flex justify-content-md-end align-items-center flex-wrap" style="gap: 8px;">
                    <div class="custom-control custom-switch mr-2">
                        <input type="checkbox" class="custom-control-input" id="is-default-switch" {{ ($template->is_default ?? false) ? 'checked' : '' }}>
                        <label class="custom-control-label font-weight-bold small" for="is-default-switch">Default Template</label>
                    </div>

                    <button type="button" class="btn btn-outline-info btn-sm shadow-sm" id="btn-preview-pdf">
                        <i class="fas fa-eye mr-1"></i> Live PDF Preview
                    </button>

                    @if (!empty($template->id))
                        <button type="button" class="btn btn-outline-primary btn-sm shadow-sm font-weight-bold" id="btn-save-as-new" title="Create a new template copy from this canvas">
                            <i class="fas fa-copy mr-1"></i> Save as New
                        </button>
                        <button type="button" class="btn btn-success btn-sm shadow-sm font-weight-bold px-3" id="btn-save-template">
                            <i class="fas fa-save mr-1"></i> Update Template
                        </button>
                    @else
                        <button type="button" class="btn btn-success btn-sm shadow-sm font-weight-bold px-3" id="btn-save-template">
                            <i class="fas fa-save mr-1"></i> Create Template
                        </button>
                    @endif
                </div>
            </div>
        </div>
    </div>

    <!-- Builder Workspace -->
    <div class="row">
        <!-- Left Sidebar: Elements & Backgrounds -->
        <div class="col-xl-3 col-lg-4 col-12 mb-3">
            <div class="card shadow-sm border-0 h-100">
                <div class="card-header p-2 bg-light">
                    <ul class="nav nav-pills nav-fill" id="builderLeftTabs" role="tablist">
                        <li class="nav-item">
                            <a class="nav-link active py-2 font-weight-bold" id="elements-tab" data-toggle="tab" href="#tab-elements" role="tab">
                                <i class="fas fa-cubes mr-1"></i> Elements
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link py-2 font-weight-bold" id="backgrounds-tab" data-toggle="tab" href="#tab-backgrounds" role="tab">
                                <i class="fas fa-image mr-1"></i> Backgrounds
                            </a>
                        </li>
                    </ul>
                </div>

                <div class="card-body p-3">
                    <div class="tab-content" id="builderLeftTabContent">
                        <!-- Elements Tab -->
                        <div class="tab-pane fade show active" id="tab-elements" role="tabpanel">
                            <h6 class="font-weight-bold text-muted small text-uppercase mb-2">Dynamic Variables</h6>
                            <p class="small text-muted mb-2">Click or drag any variable to add to the certificate canvas:</p>

                            <div class="elements-list d-flex flex-column" style="gap: 6px;">
                                <button type="button" class="btn btn-outline-primary btn-sm text-left d-flex align-items-center justify-content-between add-element-btn" data-type="variable" data-var="{student_name}" data-label="Student Name" data-size="32" data-weight="bold">
                                    <span><i class="fas fa-user-graduate mr-2 text-primary"></i> <strong>Student Name</strong></span>
                                    <span class="badge badge-light"><code>{student_name}</code></span>
                                </button>

                                <button type="button" class="btn btn-outline-primary btn-sm text-left d-flex align-items-center justify-content-between add-element-btn" data-type="variable" data-var="{course_title}" data-label="Course Title" data-size="26" data-weight="bold">
                                    <span><i class="fas fa-book-open mr-2 text-info"></i> <strong>Course Title</strong></span>
                                    <span class="badge badge-light"><code>{course_title}</code></span>
                                </button>

                                <button type="button" class="btn btn-outline-primary btn-sm text-left d-flex align-items-center justify-content-between add-element-btn" data-type="signature" data-var="{instructor_name}" data-label="Instructor / Signature" data-size="15" data-weight="bold">
                                    <span><i class="fas fa-signature mr-2 text-dark"></i> <strong>Instructor Signature</strong></span>
                                    <span class="badge badge-light"><code>{instructor_name}</code></span>
                                </button>

                                <button type="button" class="btn btn-outline-primary btn-sm text-left d-flex align-items-center justify-content-between add-element-btn" data-type="variable" data-var="{completion_date}" data-label="Completion Date" data-size="12.5" data-weight="bold" data-prefix="Completed on: ">
                                    <span><i class="fas fa-calendar-check mr-2 text-success"></i> <strong>Completion Date</strong></span>
                                    <span class="badge badge-light"><code>{completion_date}</code></span>
                                </button>

                                <button type="button" class="btn btn-outline-primary btn-sm text-left d-flex align-items-center justify-content-between add-element-btn" data-type="badge" data-var="{certificate_number}" data-label="Certificate Number Badge" data-size="14" data-weight="bold">
                                    <span><i class="fas fa-award mr-2 text-warning"></i> <strong>Certificate No Badge</strong></span>
                                    <span class="badge badge-light"><code>{certificate_number}</code></span>
                                </button>

                                <button type="button" class="btn btn-outline-primary btn-sm text-left d-flex align-items-center justify-content-between add-element-btn" data-type="qr_code" data-var="{qr_code}" data-label="Verification QR Code" data-size="16">
                                    <span><i class="fas fa-qrcode mr-2 text-danger"></i> <strong>QR Code Verification</strong></span>
                                    <span class="badge badge-light"><code>QR</code></span>
                                </button>
                            </div>

                            <hr class="my-3">

                            <h6 class="font-weight-bold text-muted small text-uppercase mb-2">Static Text Elements</h6>
                            <div class="elements-list d-flex flex-column" style="gap: 6px;">
                                <button type="button" class="btn btn-outline-secondary btn-sm text-left add-element-btn" data-type="text" data-text="CERTIFICATE OF COMPLETION" data-size="28" data-weight="bold" data-spacing="2" data-transform="uppercase">
                                    <i class="fas fa-heading mr-2"></i> Heading Title
                                </button>

                                <button type="button" class="btn btn-outline-secondary btn-sm text-left add-element-btn" data-type="text" data-text="THIS CERTIFICATE PROUDLY ACKNOWLEDGES" data-size="14" data-weight="600" data-style="italic" data-spacing="3" data-transform="uppercase">
                                    <i class="fas fa-quote-left mr-2"></i> Subtitle Header
                                </button>

                                <button type="button" class="btn btn-outline-secondary btn-sm text-left add-element-btn" data-type="text" data-text="has successfully completed the" data-size="13.5" data-weight="600" data-style="italic" data-spacing="2">
                                    <i class="fas fa-italic mr-2"></i> Pre-Title Text
                                </button>

                                <button type="button" class="btn btn-outline-secondary btn-sm text-left add-element-btn" data-type="text" data-text="Completion of this program signifies dedication, perseverance, and the successful mastery of the required learning objectives." data-size="12" data-weight="500">
                                    <i class="fas fa-paragraph mr-2"></i> Paragraph / Statement
                                </button>

                                <button type="button" class="btn btn-outline-secondary btn-sm text-left add-element-btn" data-type="text" data-text="Custom Text Block" data-size="16" data-weight="normal">
                                    <i class="fas fa-font mr-2"></i> Custom Text Block
                                </button>
                            </div>
                        </div>

                        <!-- Backgrounds Tab -->
                        <div class="tab-pane fade" id="tab-backgrounds" role="tabpanel">
                            <h6 class="font-weight-bold text-muted small text-uppercase mb-2">Upload Custom Background</h6>
                            
                            <div class="custom-bg-dropzone text-center p-3 border rounded mb-3" id="bg-upload-dropzone" style="border-style: dashed !important; border-width: 2px !important; background-color: #f8fafc; cursor: pointer;">
                                <i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i>
                                <div class="font-weight-bold small text-dark">Drop background image here</div>
                                <div class="text-muted small">PNG, JPG, WEBP (Saved to Laravel storage)</div>
                                <input type="file" id="bg-file-input" accept="image/png,image/jpeg,image/webp,image/svg+xml" class="d-none">
                            </div>

                            <h6 class="font-weight-bold text-muted small text-uppercase mb-2">Predefined Templates</h6>
                            <div class="row no-gutters bg-selector-list" style="max-height: 220px; overflow-y: auto;">
                                @foreach ($predefinedBackgrounds as $bg)
                                    <div class="col-6 p-1">
                                        <div class="bg-thumb-card border rounded p-1 text-center {{ ($template->background_image == $bg['path']) ? 'active-bg border-primary shadow-sm' : '' }}" data-path="{{ $bg['path'] }}" data-url="{{ $bg['url'] }}" style="cursor: pointer;">
                                            <img src="{{ $bg['url'] }}" alt="{{ $bg['name'] }}" class="img-fluid rounded" style="height: 65px; object-fit: cover; width: 100%;">
                                            <div class="small text-truncate mt-1 font-weight-bold" style="font-size: 10px;">{{ $bg['name'] }}</div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>

                            <h6 class="font-weight-bold text-muted small text-uppercase mt-3 mb-2">Your Uploaded Backgrounds</h6>
                            <div class="row no-gutters uploaded-bg-list" id="uploaded-bg-container" style="max-height: 200px; overflow-y: auto;">
                                @forelse ($uploadedBackgrounds as $bg)
                                    <div class="col-6 p-1">
                                        <div class="bg-thumb-card border rounded p-1 text-center {{ ($template->background_image == $bg['path']) ? 'active-bg border-primary shadow-sm' : '' }}" data-path="{{ $bg['path'] }}" data-url="{{ $bg['url'] }}" style="cursor: pointer;">
                                            <img src="{{ $bg['url'] }}" alt="{{ $bg['name'] }}" class="img-fluid rounded" style="height: 65px; object-fit: cover; width: 100%;">
                                            <div class="small text-truncate mt-1" style="font-size: 10px;">{{ $bg['name'] }}</div>
                                        </div>
                                    </div>
                                @empty
                                    <div class="col-12 p-2 text-center text-muted small" id="no-uploaded-bg-msg">
                                        No custom uploaded backgrounds yet.
                                    </div>
                                @endforelse
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Center Canvas Workspace -->
        <div class="col-xl-6 col-lg-8 col-12 mb-3">
            <div class="card shadow-sm border-0">
                <div class="card-header bg-light py-2 px-3 d-flex justify-content-between align-items-center">
                    <div class="font-weight-bold text-dark small">
                        <i class="fas fa-layer-group mr-1 text-primary"></i> Canvas Editor
                        <span class="badge badge-secondary ml-2">279.1 × 210 mm</span>
                    </div>
                    <div>
                        <button type="button" class="btn btn-outline-secondary btn-sm py-0 px-2" id="btn-snap-grid" title="Toggle Grid Overlay">
                            <i class="fas fa-border-all"></i>
                        </button>
                        <button type="button" class="btn btn-outline-danger btn-sm py-0 px-2 ml-1" id="btn-reset-default" title="Reset Layout to Default">
                            <i class="fas fa-undo"></i> Reset
                        </button>
                    </div>
                </div>

                <div class="card-body p-2 d-flex justify-content-center align-items-center bg-secondary" style="min-height: 520px; overflow: hidden;">
                    <!-- Visual Canvas Scaled Container -->
                    <div id="cert-canvas-container" class="position-relative shadow-lg rounded" style="
                        width: 100%;
                        aspect-ratio: 279.1 / 210;
                        max-width: 720px;
                        background-color: #ffffff;
                        background-size: 100% 100%;
                        background-repeat: no-repeat;
                        background-position: center;
                        user-select: none;
                        overflow: hidden;
                    ">
                        <!-- Grid overlay (optional) -->
                        <div id="canvas-grid-overlay" class="position-absolute w-100 h-100 d-none" style="pointer-events: none; background-size: 20px 20px; background-image: linear-gradient(to right, rgba(0,0,0,0.05) 1px, transparent 1px), linear-gradient(to bottom, rgba(0,0,0,0.05) 1px, transparent 1px); z-index: 1;"></div>
                        
                        <!-- Dynamic Canvas Elements will be rendered here -->
                        <div id="cert-canvas-elements" class="position-absolute w-100 h-100" style="top: 0; left: 0; z-index: 2;"></div>
                    </div>
                </div>

                <div class="card-footer bg-light py-2 px-3 text-muted small d-flex justify-content-between">
                    <span><i class="fas fa-info-circle mr-1"></i> Click on any text on the canvas to drag, reposition, resize, or style.</span>
                    <span id="canvas-selection-status">No element selected</span>
                </div>
            </div>
        </div>

        <!-- Right Sidebar: Properties Inspector -->
        <div class="col-xl-3 col-lg-12 col-12 mb-3">
            <div class="card shadow-sm border-0 h-100" id="inspector-card">
                <div class="card-header bg-light py-2 px-3 font-weight-bold text-dark d-flex justify-content-between align-items-center">
                    <span><i class="fas fa-sliders-h mr-1 text-primary"></i> Properties Inspector</span>
                    <button type="button" class="btn btn-sm btn-outline-danger py-0 px-2 d-none" id="btn-delete-element" title="Delete Element">
                        <i class="fas fa-trash-alt"></i>
                    </button>
                </div>

                <div class="card-body p-3" id="inspector-body">
                    <div id="inspector-empty-state" class="text-center py-5 text-muted">
                        <i class="fas fa-mouse-pointer fa-2x mb-2 text-muted"></i>
                        <p class="small mb-0">Select an element on the canvas to inspect and customize its font, size, color, and alignment.</p>
                    </div>

                    <div id="inspector-controls" class="d-none">
                        <!-- Text / Variable Input -->
                        <div class="form-group mb-2">
                            <label class="font-weight-bold small mb-1">Text / Content</label>
                            <textarea id="prop-text" class="form-control form-control-sm" rows="2" placeholder="Text content..."></textarea>
                            <small class="text-muted" style="font-size: 11px;">Supported variables: <code>{student_name}</code>, <code>{course_title}</code>, <code>{instructor_name}</code>, <code>{completion_date}</code>, <code>{certificate_number}</code></small>
                        </div>

                        <!-- Font Family & Size -->
                        <div class="form-row mb-2">
                            <div class="col-7">
                                <label class="font-weight-bold small mb-1">Font Family</label>
                                <select id="prop-font-family" class="form-control form-control-sm">
                                    <option value="hindsiliguri">Hind Siliguri (Bengali / English)</option>
                                    <option value="kalpurush">Kalpurush (Bengali / Classic)</option>
                                    <option value="solaimanlipi">Solaiman Lipi (Bengali)</option>
                                    <option value="freeserif">FreeSerif (Serif Multilingual)</option>
                                    <option value="dejavusans">DejaVu Sans (Modern Sans)</option>
                                    <option value="monospace">Monospace (Code / Numbers)</option>
                                </select>
                            </div>
                            <div class="col-5">
                                <label class="font-weight-bold small mb-1">Size (px)</label>
                                <input type="number" id="prop-font-size" class="form-control form-control-sm" min="8" max="72" step="1">
                            </div>
                        </div>

                        <!-- Font Weight & Style -->
                        <div class="form-row mb-2">
                            <div class="col-6">
                                <label class="font-weight-bold small mb-1">Weight</label>
                                <select id="prop-font-weight" class="form-control form-control-sm">
                                    <option value="normal">Normal (400)</option>
                                    <option value="500">Medium (500)</option>
                                    <option value="600">Semi-Bold (600)</option>
                                    <option value="bold">Bold (700)</option>
                                    <option value="800">Extra Bold (800)</option>
                                </select>
                            </div>
                            <div class="col-6">
                                <label class="font-weight-bold small mb-1">Style</label>
                                <select id="prop-font-style" class="form-control form-control-sm">
                                    <option value="normal">Normal</option>
                                    <option value="italic">Italic</option>
                                </select>
                            </div>
                        </div>

                        <!-- Alignment & Color -->
                        <div class="form-row mb-2">
                            <div class="col-6">
                                <label class="font-weight-bold small mb-1">Alignment</label>
                                <div class="btn-group btn-group-sm btn-group-toggle w-100" data-toggle="buttons">
                                    <label class="btn btn-outline-secondary active btn-sm" id="btn-align-left">
                                        <input type="radio" name="prop_align" value="left"><i class="fas fa-align-left"></i>
                                    </label>
                                    <label class="btn btn-outline-secondary btn-sm" id="btn-align-center">
                                        <input type="radio" name="prop_align" value="center"><i class="fas fa-align-center"></i>
                                    </label>
                                    <label class="btn btn-outline-secondary btn-sm" id="btn-align-right">
                                        <input type="radio" name="prop_align" value="right"><i class="fas fa-align-right"></i>
                                    </label>
                                </div>
                            </div>
                            <div class="col-6">
                                <label class="font-weight-bold small mb-1">Color</label>
                                <div class="input-group input-group-sm">
                                    <input type="color" id="prop-color-picker" class="form-control form-control-sm p-1" style="height: 31px; width: 36px;">
                                    <input type="text" id="prop-color-text" class="form-control form-control-sm font-monospace" placeholder="#1e293b">
                                </div>
                            </div>
                        </div>

                        <!-- Letter Spacing & Transform -->
                        <div class="form-row mb-2">
                            <div class="col-6">
                                <label class="font-weight-bold small mb-1">Letter Spacing</label>
                                <input type="number" id="prop-letter-spacing" class="form-control form-control-sm" min="0" max="10" step="0.5" value="0">
                            </div>
                            <div class="col-6">
                                <label class="font-weight-bold small mb-1">Transform</label>
                                <select id="prop-text-transform" class="form-control form-control-sm">
                                    <option value="none">None</option>
                                    <option value="uppercase">UPPERCASE</option>
                                    <option value="lowercase">lowercase</option>
                                    <option value="capitalize">Capitalize</option>
                                </select>
                            </div>
                        </div>

                        <!-- Position (X %, Y %, Width %) -->
                        <hr class="my-2">
                        <label class="font-weight-bold small text-muted text-uppercase mb-1">Layout & Positioning</label>

                        <div class="form-row mb-2">
                            <div class="col-4">
                                <label class="small mb-1">Top Y (%)</label>
                                <input type="number" id="prop-pos-top" class="form-control form-control-sm" min="0" max="100" step="0.5">
                            </div>
                            <div class="col-4">
                                <label class="small mb-1">Left X (%)</label>
                                <input type="number" id="prop-pos-left" class="form-control form-control-sm" min="0" max="100" step="0.5">
                            </div>
                            <div class="col-4">
                                <label class="small mb-1">Width (%)</label>
                                <input type="number" id="prop-pos-width" class="form-control form-control-sm" min="5" max="100" step="1">
                            </div>
                        </div>

                        <div class="d-flex justify-content-between mt-3">
                            <button type="button" class="btn btn-outline-primary btn-sm flex-fill mr-1" id="btn-center-element">
                                <i class="fas fa-arrows-alt-h mr-1"></i> Center Horizontally
                            </button>
                            <button type="button" class="btn btn-outline-secondary btn-sm" id="btn-duplicate-element" title="Duplicate element">
                                <i class="fas fa-clone"></i>
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Modal for Live PDF Preview -->
<div class="modal fade" id="previewPdfModal" tabindex="-1" role="dialog" aria-labelledby="previewPdfModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-xl modal-dialog-centered" role="document">
        <div class="modal-content border-0 shadow-lg">
            <div class="modal-header bg-dark text-white py-2 px-3">
                <h5 class="modal-title h6 mb-0 font-weight-bold text-white">
                    <i class="fas fa-file-pdf mr-2 text-danger"></i> Live Certificate PDF Preview
                </h5>
                <button type="button" class="close text-white" data-dismiss="modal" aria-label="Close">
                    <span aria-hidden="true">&times;</span>
                </button>
            </div>
            <div class="modal-body p-0" style="height: 80vh; background-color: #525659;">
                <div id="pdf-preview-loading" class="h-100 d-flex flex-column justify-content-center align-items-center text-white">
                    <div class="spinner-border text-primary mb-3" role="status"></div>
                    <div>Rendering PDF with mPDF engine...</div>
                </div>
                <iframe id="pdf-preview-iframe" class="w-100 h-100 border-0 d-none" src="about:blank"></iframe>
            </div>
            <div class="modal-footer py-2 px-3 bg-light">
                <button type="button" class="btn btn-secondary btn-sm" data-dismiss="modal">Close</button>
            </div>
        </div>
    </div>
</div>

<!-- Custom Builder CSS -->
<style>
    .active-bg {
        border-color: #2563eb !important;
        background-color: #eff6ff !important;
    }
    .bg-thumb-card:hover {
        border-color: #3b82f6 !important;
        transform: translateY(-1px);
        transition: all 0.15s ease-in-out;
    }
    .cert-canvas-item {
        position: absolute;
        cursor: move;
        border: 1.5px dashed transparent;
        padding: 2px 4px;
        box-sizing: border-box;
        transition: border-color 0.1s ease;
        line-height: 1.35;
    }
    .cert-canvas-item:hover {
        border-color: rgba(59, 130, 246, 0.5);
    }
    .cert-canvas-item.selected {
        border-color: #2563eb !important;
        border-style: solid !important;
        background-color: rgba(37, 99, 235, 0.05);
        box-shadow: 0 0 0 1px rgba(37, 99, 235, 0.2);
    }
    .cert-resize-handle {
        position: absolute;
        width: 8px;
        height: 8px;
        background-color: #2563eb;
        border: 1px solid #ffffff;
        border-radius: 50%;
        display: none;
    }
    .cert-canvas-item.selected .cert-resize-handle {
        display: block;
    }
    .cert-resize-handle.r-handle {
        right: -4px;
        top: 50%;
        transform: translateY(-50%);
        cursor: ew-resize;
    }
</style>

<!-- Custom Builder JS Logic -->
<script>
document.addEventListener('DOMContentLoaded', function () {
    const templateId = {{ (!empty($template->id) && empty($isCreating)) ? $template->id : 'null' }};
    const defaultLayout = @json($template->layout_data ?? \App\Models\CertificateTemplate::getDefaultLayoutData());
    
    @php
        $initBgPath = $template->background_image ?? 'assets/certificates/backgrounds/classic-gold-green.png';
        if (str_starts_with($initBgPath, 'storage/')) {
            $initBgUrl = asset($initBgPath);
        } elseif (file_exists(public_path($initBgPath))) {
            $initBgUrl = asset($initBgPath);
        } else {
            $initBgUrl = asset('assets/front/img/certificate.png');
        }
    @endphp

    let currentBgPath = @json($initBgPath);
    let currentBgUrl = '{{ $initBgUrl }}';
    let pageWidth = {{ $template->page_width ?? 279.1 }};
    let pageHeight = {{ $template->page_height ?? 210.0 }};

    let elements = JSON.parse(JSON.stringify(defaultLayout.elements || []));
    let selectedElementId = null;
    let isDragging = false;
    let isResizing = false;
    let dragStartX = 0;
    let dragStartY = 0;
    let initialElementTop = 0;
    let initialElementLeft = 0;
    let initialElementWidth = 0;

    const canvasContainer = document.getElementById('cert-canvas-container');
    const canvasElements = document.getElementById('cert-canvas-elements');

    // Initialize Canvas Background
    function updateCanvasBackground() {
        canvasContainer.style.backgroundImage = `url("${currentBgUrl}")`;
    }
    updateCanvasBackground();

    // Render Canvas Elements
    function renderCanvas() {
        canvasElements.innerHTML = '';

        elements.forEach(el => {
            const item = document.createElement('div');
            item.className = 'cert-canvas-item' + (el.id === selectedElementId ? ' selected' : '');
            item.id = el.id;
            item.style.top = el.top + '%';
            item.style.left = el.left + '%';
            item.style.width = (el.width || 80) + '%';
            item.style.fontFamily = el.font_family || 'hindsiliguri';
            item.style.fontSize = (el.font_size ? (el.font_size * 0.72) : 14) + 'px';
            item.style.fontWeight = el.font_weight || 'normal';
            item.style.fontStyle = el.font_style || 'normal';
            item.style.textAlign = el.text_align || 'center';
            item.style.color = el.color || '#1e293b';
            item.style.letterSpacing = (el.letter_spacing ? el.letter_spacing + 'px' : 'normal');
            item.style.textTransform = el.text_transform || 'none';

            let displayText = el.text || '';
            if (el.type === 'signature') {
                let html = '';
                if (el.show_line !== false) {
                    html += `<div style="width: 60%; border-top: 1.5px solid ${el.color || '#1e293b'}; margin: ${el.text_align === 'center' ? '0 auto 2px auto' : (el.text_align === 'right' ? '0 0 2px auto' : '0 auto 2px 0')};"></div>`;
                }
                html += `<div>${displayText}</div>`;
                if (el.subtext) {
                    html += `<div style="font-size: 8px; color: #64748b; text-transform: uppercase; font-weight: 600;">${el.subtext}</div>`;
                }
                item.innerHTML = html;
            } else if (el.type === 'badge') {
                item.innerHTML = `
                    <div style="border: 1px solid #94a3b8; background: #ffffff; border-radius: 4px; padding: 2px 6px; display: inline-block; text-align: ${el.text_align || 'right'};">
                        <div style="font-size: 7px; font-weight: bold; color: #334155; text-transform: uppercase;">${el.label || 'CERTIFICATE NO:'}</div>
                        <div style="font-size: ${el.font_size ? (el.font_size * 0.7) : 10}px; font-weight: bold; font-family: monospace; color: ${el.color || '#0f172a'};">${displayText}</div>
                        <div style="font-size: 6px; color: #2563eb; font-weight: bold;">${el.verify_text || 'Verify Online'}</div>
                    </div>
                `;
            } else if (el.type === 'qr_code') {
                item.innerHTML = `
                    <div style="text-align: ${el.text_align || 'center'};">
                        <div style="display: inline-block; border: 1px solid #cbd5e1; background: #ffffff; padding: 4px; border-radius: 4px;">
                            <i class="fas fa-qrcode" style="font-size: 32px; color: #1e293b;"></i>
                        </div>
                    </div>
                `;
            } else {
                item.innerHTML = displayText.replace(/\n/g, '<br>');
            }

            // Add resize handle
            const resizeHandle = document.createElement('div');
            resizeHandle.className = 'cert-resize-handle r-handle';
            item.appendChild(resizeHandle);

            // Item MouseDown for Selection & Dragging
            item.addEventListener('mousedown', function (e) {
                if (e.target.classList.contains('cert-resize-handle')) {
                    isResizing = true;
                    selectedElementId = el.id;
                    dragStartX = e.clientX;
                    initialElementWidth = el.width || 80;
                    e.stopPropagation();
                    e.preventDefault();
                    return;
                }

                isDragging = true;
                selectedElementId = el.id;
                dragStartX = e.clientX;
                dragStartY = e.clientY;
                initialElementTop = el.top || 0;
                initialElementLeft = el.left || 0;
                selectElement(el.id);
                e.stopPropagation();
                e.preventDefault();
            });

            canvasElements.appendChild(item);
        });

        updateInspector();
    }

    // Window MouseMove for live Drag and Resize
    window.addEventListener('mousemove', function (e) {
        if (!selectedElementId) return;

        const currentEl = elements.find(item => item.id === selectedElementId);
        if (!currentEl) return;

        const canvasRect = canvasContainer.getBoundingClientRect();

        if (isDragging) {
            const deltaX = e.clientX - dragStartX;
            const deltaY = e.clientY - dragStartY;

            const deltaPercentX = (deltaX / canvasRect.width) * 100;
            const deltaPercentY = (deltaY / canvasRect.height) * 100;

            let newLeft = Math.max(0, Math.min(100 - (currentEl.width || 20), initialElementLeft + deltaPercentX));
            let newTop = Math.max(0, Math.min(95, initialElementTop + deltaPercentY));

            currentEl.left = Math.round(newLeft * 10) / 10;
            currentEl.top = Math.round(newTop * 10) / 10;

            const domItem = document.getElementById(selectedElementId);
            if (domItem) {
                domItem.style.left = currentEl.left + '%';
                domItem.style.top = currentEl.top + '%';
            }
            updateInspectorCoordinates();
        } else if (isResizing) {
            const deltaX = e.clientX - dragStartX;
            const deltaPercentX = (deltaX / canvasRect.width) * 100;

            let newWidth = Math.max(10, Math.min(100 - currentEl.left, initialElementWidth + deltaPercentX));
            currentEl.width = Math.round(newWidth);

            const domItem = document.getElementById(selectedElementId);
            if (domItem) {
                domItem.style.width = currentEl.width + '%';
            }
            updateInspectorCoordinates();
        }
    });

    // Window MouseUp
    window.addEventListener('mouseup', function () {
        if (isDragging || isResizing) {
            isDragging = false;
            isResizing = false;
            renderCanvas();
        }
    });

    // Deselect when clicking canvas background
    canvasContainer.addEventListener('mousedown', function (e) {
        if (e.target === canvasContainer || e.target === canvasElements || e.target.id === 'canvas-grid-overlay') {
            selectedElementId = null;
            renderCanvas();
        }
    });

    // Select an element & populate inspector
    function selectElement(id) {
        selectedElementId = id;
        renderCanvas();
    }

    function updateInspector() {
        const el = elements.find(item => item.id === selectedElementId);
        const emptyState = document.getElementById('inspector-empty-state');
        const controls = document.getElementById('inspector-controls');
        const deleteBtn = document.getElementById('btn-delete-element');
        const statusSpan = document.getElementById('canvas-selection-status');

        if (!el) {
            emptyState.classList.remove('d-none');
            controls.classList.add('d-none');
            deleteBtn.classList.add('d-none');
            statusSpan.textContent = 'No element selected';
            return;
        }

        emptyState.classList.add('d-none');
        controls.classList.remove('d-none');
        deleteBtn.classList.remove('d-none');
        statusSpan.textContent = `Selected: ${el.text ? el.text.substring(0, 20) : el.id}`;

        document.getElementById('prop-text').value = el.text || '';
        document.getElementById('prop-font-family').value = el.font_family || 'hindsiliguri';
        document.getElementById('prop-font-size').value = el.font_size || 14;
        document.getElementById('prop-font-weight').value = el.font_weight || 'normal';
        document.getElementById('prop-font-style').value = el.font_style || 'normal';
        document.getElementById('prop-letter-spacing').value = el.letter_spacing || 0;
        document.getElementById('prop-text-transform').value = el.text_transform || 'none';

        const color = el.color || '#1e293b';
        document.getElementById('prop-color-picker').value = color.startsWith('#') && color.length === 7 ? color : '#1e293b';
        document.getElementById('prop-color-text').value = color;

        updateInspectorCoordinates();

        const align = el.text_align || 'center';
        document.querySelectorAll('input[name="prop_align"]').forEach(radio => {
            radio.checked = radio.value === align;
            const parentLabel = radio.closest('label');
            if (radio.value === align) {
                parentLabel.classList.add('active');
            } else {
                parentLabel.classList.remove('active');
            }
        });
    }

    function updateInspectorCoordinates() {
        const el = elements.find(item => item.id === selectedElementId);
        if (!el) return;
        document.getElementById('prop-pos-top').value = el.top || 0;
        document.getElementById('prop-pos-left').value = el.left || 0;
        document.getElementById('prop-pos-width').value = el.width || 80;
    }

    // Inspector Live Event Listeners
    document.getElementById('prop-text').addEventListener('input', function (e) {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            el.text = e.target.value;
            renderCanvas();
        }
    });

    document.getElementById('prop-font-family').addEventListener('change', function (e) {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            el.font_family = e.target.value;
            renderCanvas();
        }
    });

    document.getElementById('prop-font-size').addEventListener('input', function (e) {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            el.font_size = parseFloat(e.target.value) || 14;
            renderCanvas();
        }
    });

    document.getElementById('prop-font-weight').addEventListener('change', function (e) {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            el.font_weight = e.target.value;
            renderCanvas();
        }
    });

    document.getElementById('prop-font-style').addEventListener('change', function (e) {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            el.font_style = e.target.value;
            renderCanvas();
        }
    });

    document.querySelectorAll('input[name="prop_align"]').forEach(radio => {
        radio.addEventListener('change', function () {
            const el = elements.find(item => item.id === selectedElementId);
            if (el) {
                el.text_align = this.value;
                renderCanvas();
            }
        });
    });

    document.getElementById('prop-color-picker').addEventListener('input', function (e) {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            el.color = e.target.value;
            document.getElementById('prop-color-text').value = e.target.value;
            renderCanvas();
        }
    });

    document.getElementById('prop-color-text').addEventListener('input', function (e) {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            el.color = e.target.value;
            if (e.target.value.startsWith('#') && e.target.value.length === 7) {
                document.getElementById('prop-color-picker').value = e.target.value;
            }
            renderCanvas();
        }
    });

    document.getElementById('prop-letter-spacing').addEventListener('input', function (e) {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            el.letter_spacing = parseFloat(e.target.value) || 0;
            renderCanvas();
        }
    });

    document.getElementById('prop-text-transform').addEventListener('change', function (e) {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            el.text_transform = e.target.value;
            renderCanvas();
        }
    });

    document.getElementById('prop-pos-top').addEventListener('input', function (e) {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            el.top = parseFloat(e.target.value) || 0;
            renderCanvas();
        }
    });

    document.getElementById('prop-pos-left').addEventListener('input', function (e) {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            el.left = parseFloat(e.target.value) || 0;
            renderCanvas();
        }
    });

    document.getElementById('prop-pos-width').addEventListener('input', function (e) {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            el.width = parseFloat(e.target.value) || 50;
            renderCanvas();
        }
    });

    // Center Horizontally
    document.getElementById('btn-center-element').addEventListener('click', function () {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            const width = el.width || 80;
            el.left = Math.round(((100 - width) / 2) * 10) / 10;
            renderCanvas();
        }
    });

    // Duplicate Element
    document.getElementById('btn-duplicate-element').addEventListener('click', function () {
        const el = elements.find(item => item.id === selectedElementId);
        if (el) {
            const clone = JSON.parse(JSON.stringify(el));
            clone.id = 'el_' + Date.now();
            clone.top = Math.min(90, (clone.top || 0) + 4);
            elements.push(clone);
            selectElement(clone.id);
        }
    });

    // Delete Element
    document.getElementById('btn-delete-element').addEventListener('click', function () {
        if (!selectedElementId) return;
        elements = elements.filter(item => item.id !== selectedElementId);
        selectedElementId = null;
        renderCanvas();
    });

    // Add Elements from Left Panel
    document.querySelectorAll('.add-element-btn').forEach(btn => {
        btn.addEventListener('click', function () {
            const type = this.getAttribute('data-type') || 'text';
            const varName = this.getAttribute('data-var');
            const text = this.getAttribute('data-text') || varName || this.getAttribute('data-label') || 'New Text';
            const size = parseFloat(this.getAttribute('data-size')) || 14;
            const weight = this.getAttribute('data-weight') || 'normal';
            const style = this.getAttribute('data-style') || 'normal';
            const spacing = parseFloat(this.getAttribute('data-spacing')) || 0;
            const transform = this.getAttribute('data-transform') || 'none';

            const newEl = {
                id: 'el_' + Date.now(),
                type: type,
                text: (this.getAttribute('data-prefix') || '') + text,
                variable: varName || null,
                top: 50,
                left: 10,
                width: 80,
                font_family: 'hindsiliguri',
                font_size: size,
                font_weight: weight,
                font_style: style,
                text_align: 'center',
                color: '#1e293b',
                letter_spacing: spacing,
                text_transform: transform,
            };

            if (type === 'signature') {
                newEl.subtext = 'Course Instructor';
                newEl.show_line = true;
                newEl.width = 30;
                newEl.left = 10;
                newEl.text_align = 'left';
            } else if (type === 'badge') {
                newEl.label = 'CERTIFICATE NO:';
                newEl.verify_text = 'Verify at: {verify_url}';
                newEl.width = 30;
                newEl.left = 60;
                newEl.text_align = 'right';
            } else if (type === 'qr_code') {
                newEl.width = 20;
                newEl.left = 40;
            }

            elements.push(newEl);
            selectElement(newEl.id);
        });
    });

    // Toggle Grid
    document.getElementById('btn-snap-grid').addEventListener('click', function () {
        document.getElementById('canvas-grid-overlay').classList.toggle('d-none');
        this.classList.toggle('active');
    });

    // Reset Default Layout
    document.getElementById('btn-reset-default').addEventListener('click', function () {
        if (confirm('Are you sure you want to reset all elements to default?')) {
            elements = JSON.parse(JSON.stringify(@json(\App\Models\CertificateTemplate::getDefaultLayoutData()['elements'])));
            selectedElementId = null;
            renderCanvas();
        }
    });

    // Select Background Thumbnail
    function bindBgCardClicks() {
        document.querySelectorAll('.bg-thumb-card').forEach(card => {
            card.onclick = function () {
                document.querySelectorAll('.bg-thumb-card').forEach(c => c.classList.remove('active-bg', 'border-primary', 'shadow-sm'));
                this.classList.add('active-bg', 'border-primary', 'shadow-sm');

                currentBgPath = this.getAttribute('data-path');
                currentBgUrl = this.getAttribute('data-url');
                updateCanvasBackground();
            };
        });
    }
    bindBgCardClicks();

    // Custom Background Upload to Laravel storage
    const dropzone = document.getElementById('bg-upload-dropzone');
    const fileInput = document.getElementById('bg-file-input');

    dropzone.addEventListener('click', () => fileInput.click());
    dropzone.addEventListener('dragover', (e) => { e.preventDefault(); dropzone.style.borderColor = '#2563eb'; });
    dropzone.addEventListener('dragleave', () => { dropzone.style.borderColor = '#cbd5e1'; });
    dropzone.addEventListener('drop', (e) => {
        e.preventDefault();
        dropzone.style.borderColor = '#cbd5e1';
        if (e.dataTransfer.files.length) {
            handleBgUpload(e.dataTransfer.files[0]);
        }
    });

    fileInput.addEventListener('change', function () {
        if (this.files.length) {
            handleBgUpload(this.files[0]);
        }
    });

    function handleBgUpload(file) {
        const formData = new FormData();
        formData.append('background', file);
        formData.append('_token', '{{ csrf_token() }}');

        dropzone.innerHTML = '<div class="spinner-border spinner-border-sm text-primary mb-2"></div><div class="small">Uploading to storage...</div>';

        fetch('{{ route("admin.certificates.upload-bg") }}', {
            method: 'POST',
            body: formData,
            headers: {
                'X-Requested-With': 'XMLHttpRequest'
            }
        })
        .then(res => res.json())
        .then(data => {
            if (data.success) {
                currentBgPath = data.path;
                currentBgUrl = data.url;
                updateCanvasBackground();

                dropzone.innerHTML = `<i class="fas fa-check-circle fa-2x text-success mb-2"></i><div class="font-weight-bold small text-success">Saved to Storage!</div><div class="text-muted small">Click to upload another</div>`;

                // Add to uploaded background cards list
                const container = document.getElementById('uploaded-bg-container');
                const emptyMsg = document.getElementById('no-uploaded-bg-msg');
                if (emptyMsg) emptyMsg.remove();

                const newCardHtml = `
                    <div class="col-6 p-1">
                        <div class="bg-thumb-card border rounded p-1 text-center active-bg border-primary shadow-sm" data-path="${data.path}" data-url="${data.url}" style="cursor: pointer;">
                            <img src="${data.url}" class="img-fluid rounded" style="height: 65px; object-fit: cover; width: 100%;">
                            <div class="small text-truncate mt-1" style="font-size: 10px;">Custom Upload</div>
                        </div>
                    </div>
                `;
                container.insertAdjacentHTML('afterbegin', newCardHtml);
                bindBgCardClicks();
            } else {
                alert(data.message || 'Failed to upload background');
                dropzone.innerHTML = `<i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i><div class="font-weight-bold small text-dark">Drop background image here</div>`;
            }
        })
        .catch(() => {
            alert('Upload error occurred');
            dropzone.innerHTML = `<i class="fas fa-cloud-upload-alt fa-2x text-primary mb-2"></i><div class="font-weight-bold small text-dark">Drop background image here</div>`;
        });
    }

    // Save Template (Update existing or create new)
    function executeSave(isNew = false) {
        const title = document.getElementById('template-title').value.trim() || 'Custom Certificate Template';
        const isDefault = document.getElementById('is-default-switch').checked;

        const saveBtn = document.getElementById('btn-save-template');
        const saveAsNewBtn = document.getElementById('btn-save-as-new');

        if (saveBtn) saveBtn.disabled = true;
        if (saveAsNewBtn) saveAsNewBtn.disabled = true;

        const payload = {
            _token: '{{ csrf_token() }}',
            title: title + (isNew ? ' (Copy)' : ''),
            background_image: currentBgPath,
            layout_data: { elements: elements },
            is_default: isDefault ? 1 : 0,
            page_orientation: 'landscape',
            page_width: pageWidth,
            page_height: pageHeight,
        };

        const isCreateMode = isNew || !templateId;
        const url = isCreateMode
            ? '{{ route("admin.certificates.store") }}'
            : '{{ url("admin/certificates/templates") }}/' + templateId;
        
        const method = isCreateMode ? 'POST' : 'PUT';

        fetch(url, {
            method: method,
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
                'Accept': 'application/json'
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.json())
        .then(data => {
            if (saveBtn) saveBtn.disabled = false;
            if (saveAsNewBtn) saveAsNewBtn.disabled = false;

            if (data.success) {
                alert(data.message || 'Template saved successfully!');
                if (data.redirect) {
                    window.location.href = data.redirect;
                }
            } else {
                alert(data.message || 'Failed to save template');
            }
        })
        .catch(() => {
            if (saveBtn) saveBtn.disabled = false;
            if (saveAsNewBtn) saveAsNewBtn.disabled = false;
            alert('An error occurred while saving.');
        });
    }

    const saveBtn = document.getElementById('btn-save-template');
    if (saveBtn) {
        saveBtn.addEventListener('click', function () {
            executeSave(false);
        });
    }

    const saveAsNewBtn = document.getElementById('btn-save-as-new');
    if (saveAsNewBtn) {
        saveAsNewBtn.addEventListener('click', function () {
            executeSave(true);
        });
    }

    // Live PDF Preview
    document.getElementById('btn-preview-pdf').addEventListener('click', function () {
        $('#previewPdfModal').modal('show');
        const iframe = document.getElementById('pdf-preview-iframe');
        const loading = document.getElementById('pdf-preview-loading');

        iframe.classList.add('d-none');
        loading.classList.remove('d-none');

        const payload = {
            _token: '{{ csrf_token() }}',
            background_image: currentBgPath,
            layout_data: { elements: elements },
            page_width: pageWidth,
            page_height: pageHeight,
        };

        fetch('{{ route("admin.certificates.preview-pdf") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-Requested-With': 'XMLHttpRequest',
            },
            body: JSON.stringify(payload)
        })
        .then(res => res.blob())
        .then(blob => {
            const pdfUrl = URL.createObjectURL(blob);
            iframe.src = pdfUrl;
            loading.classList.add('d-none');
            iframe.classList.remove('d-none');
        })
        .catch(() => {
            loading.innerHTML = '<div class="text-danger">Failed to render PDF preview.</div>';
        });
    });

    // Initial render
    renderCanvas();
});
</script>
@endsection
