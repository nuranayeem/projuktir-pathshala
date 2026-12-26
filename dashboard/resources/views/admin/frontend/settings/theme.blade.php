@extends('layouts.admin')

@section('title', 'Frontend Themes')

@php
    $remainingSeconds = null;
    if ($activeTheme === 'eduna' && filter_var(env('DEMO_MODE'), FILTER_VALIDATE_BOOLEAN)) {
        $activatedAt = \App\Models\FrontendSetting::getValue('homepage.eduna_activated_at', null);
        if ($activatedAt) {
            $remainingSeconds = max(0, 600 - (time() - (int)$activatedAt));
        }
    }
@endphp

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item">Themes</div>
    </div>
@endsection

@section('main-content')
    <div class="row">
        <!-- Discovered Themes list -->
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h4>Available Themes</h4>
                    <div class="card-header-action">
                        <button class="btn btn-primary" type="button" data-toggle="collapse" data-target="#installThemeCollapse" aria-expanded="{{ $errors->has('theme_zip') ? 'true' : 'false' }}" aria-controls="installThemeCollapse" id="toggleInstallBtn">
                            <i class="fas fa-plus mr-1"></i> <span id="toggleInstallText">{{ $errors->has('theme_zip') ? 'Hide Install' : 'Install New Custom Theme' }}</span>
                        </button>
                    </div>
                </div>

                <!-- Collapsible Install New Theme Section -->
                <div class="collapse {{ $errors->has('theme_zip') ? 'show' : '' }}" id="installThemeCollapse">
                    <div class="card-body border-bottom bg-light">
                        <div class="p-3 bg-white rounded border">
                            <div class="d-flex justify-content-between align-items-center mb-3">
                                <h6 class="mb-0 text-primary font-weight-bold">
                                    <i class="fas fa-cloud-upload-alt mr-2"></i>Install New Theme
                                </h6>
                                <button type="button" class="close text-muted" data-toggle="collapse" data-target="#installThemeCollapse" aria-label="Close">
                                    <span aria-hidden="true">&times;</span>
                                </button>
                            </div>
                            <form method="POST" action="{{ route('admin.frontend.theme.upload') }}" enctype="multipart/form-data">
                                @csrf
                                <div class="row align-items-center">
                                    <div class="col-md-8 col-lg-9">
                                        <div class="form-group mb-md-0">
                                            <label class="font-weight-bold">Theme ZIP Package</label>
                                            <div class="custom-file">
                                                <input type="file" class="custom-file-input @error('theme_zip') is-invalid @enderror" id="theme_zip" name="theme_zip" required accept=".zip">
                                                <label class="custom-file-label" for="theme_zip" id="theme_zip_label">Choose zip file...</label>
                                                @error('theme_zip')
                                                    <div class="invalid-feedback">{{ $message }}</div>
                                                @enderror
                                            </div>
                                            <small class="form-text text-muted">Upload a valid frontend theme zip containing <code>theme.json</code>, template views, and <code>assets/</code> directory.</small>
                                        </div>
                                    </div>
                                    <div class="col-md-4 col-lg-3 text-right">
                                        <button type="submit" class="btn btn-primary btn-block btn-lg">
                                            <i class="fas fa-upload mr-2"></i> Upload &amp; Install
                                        </button>
                                    </div>
                                </div>
                            </form>
                        </div>
                    </div>
                </div>

                <div class="card-body">
                    <div class="row">
                        @foreach($themes as $slug => $theme)
                            @php
                                $isDefault = ($slug === 'default');
                                $isActive = $isDefault ? ($activeTheme === null || $activeTheme === 'default') : ($activeTheme === $slug);
                                $variants = $theme['variants'] ?? [];
                                $hasMultipleVariants = count($variants) > 1;
                                $thumbnail = $theme['thumbnail'] ?? null;
                                
                                if ($isDefault) {
                                    $thumbnailUrl = file_exists(public_path('assets/admin/img/default.png'))
                                        ? asset('assets/admin/img/default.png')
                                        : null;
                                } elseif ($thumbnail) {
                                    $thumbnailUrl = theme_asset($thumbnail, $slug);
                                } else {
                                    $thumbnailUrl = null;
                                }
                            @endphp
                            <div class="col-md-6 col-lg-4 mb-4">
                                <div class="card h-100 border @if($isActive) border-success shadow-sm @else border-light @endif">
                                    <div class="position-relative bg-light d-flex align-items-center justify-content-center" style="height: 200px; overflow: hidden;">
                                        @if($thumbnailUrl)
                                            <img src="{{ $thumbnailUrl }}" class="w-100 h-100" style="object-fit: cover;" alt="{{ $theme['name'] }}" onerror="this.src='https://placehold.co/600x400?text={{ urlencode($theme['name']) }}'">
                                        @else
                                            <div class="text-center text-muted">
                                                <i class="fas fa-paint-brush fa-3x mb-2"></i>
                                                <p class="mb-0">{{ $theme['name'] }} Preview</p>
                                            </div>
                                        @endif

                                        @if(filter_var(env('DEMO_MODE'), FILTER_VALIDATE_BOOLEAN) && $slug === 'eduna')
                                            <a href="https://codecanyon.net/item/eduna-eduex-lms-script-laravel-theme/64222922" target="_blank" class="badge badge-warning position-absolute addon-badge" style="top: 10px; left: 10px; font-size: 0.85rem; padding: 0.4em 0.8em; z-index: 10; color: #fff;">
                                                <i class="fas fa-shopping-cart mr-1"></i> Addon Theme (Buy Here)
                                            </a>
                                        @endif

                                        @if($isActive)
                                            <span class="badge badge-success position-absolute" style="top: 10px; right: 10px; font-size: 0.85rem; padding: 0.4em 0.8em;">
                                                <i class="fas fa-check-circle mr-1"></i> Active
                                            </span>
                                        @endif
                                    </div>
                                    <div class="card-body d-flex flex-column">
                                        <div class="d-flex justify-content-between align-items-start mb-1">
                                            <h5 class="card-title mb-0">{{ $theme['name'] }}</h5>
                                            <div class="d-flex align-items-center">
                                                @if(filter_var(env('DEMO_MODE'), FILTER_VALIDATE_BOOLEAN) && $slug === 'eduna')
                                                    <a href="https://codecanyon.net/item/eduna-eduex-lms-script-laravel-theme/64222922" target="_blank" class="badge badge-warning text-white mr-2 addon-badge" style="font-size: 0.75rem; padding: 0.3em 0.6em;">
                                                        <i class="fas fa-shopping-cart mr-1"></i> Addon (Buy)
                                                    </a>
                                                @endif
                                                <span class="badge badge-secondary">v{{ $theme['version'] ?? '1.0.0' }}</span>
                                            </div>
                                        </div>
                                        <p class="text-muted small mb-2">By {{ $theme['author'] ?? 'Unknown' }}</p>
                                        <p class="card-text text-secondary small flex-grow-1">
                                            {{ $theme['description'] ?? 'No description provided.' }}
                                        </p>

                                        @if($isActive && isset($remainingSeconds) && $remainingSeconds !== null && $slug === 'eduna')
                                            <div class="alert alert-warning mb-2 p-2 small text-center" id="demo-countdown-container" style="border-radius: 4px; border-left: 4px solid #ffc107;">
                                                <i class="fas fa-clock mr-1"></i> Reverts to default in <strong id="demo-countdown" class="text-danger">--:--</strong>
                                            </div>
                                        @endif

                                        <!-- Activation/Variant Form -->
                                        <form method="POST" action="{{ route('admin.frontend.theme.update') }}" class="mt-3">
                                            @csrf
                                            @method('PUT')
                                            <input type="hidden" name="theme" value="{{ $slug }}">

                                            @if($hasMultipleVariants)
                                                <div class="form-group mb-2">
                                                    <label class="small font-weight-bold">Select Homepage Variant</label>
                                                    <select name="variant" class="form-control form-control-sm">
                                                        @foreach($variants as $variant)
                                                            <option value="{{ $variant['file'] }}" @if($isActive && $activeVariant === $variant['file']) selected @endif>
                                                                {{ $variant['label'] }}
                                                            </option>
                                                        @endforeach
                                                    </select>
                                                </div>
                                            @endif

                                            <div class="row no-gutters">
                                                <div class="@if($isActive && !$hasMultipleVariants) col-12 @elseif($isDefault) col-12 @else col-9 pr-1 @endif">
                                                    @if($isActive && !$hasMultipleVariants)
                                                        <button type="button" class="btn btn-outline-success btn-block disabled" disabled>
                                                            Active Theme
                                                        </button>
                                                    @else
                                                        <button type="submit" class="btn btn-primary btn-block">
                                                            @if($isActive) Update Variant @else Activate @endif
                                                        </button>
                                                    @endif
                                                </div>
                                                @if(!$isActive && !$isDefault)
                                                    <div class="col-3 pl-1">
                                                        <button type="button" class="btn btn-outline-danger btn-block" onclick="confirmDeleteTheme('{{ $slug }}')">
                                                            <i class="fas fa-trash-alt"></i>
                                                        </button>
                                                    </div>
                                                @endif
                                            </div>
                                        </form>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Delete Confirmation Form -->
    <form id="delete-theme-form" method="POST" action="{{ route('admin.frontend.theme.delete') }}" style="display:none;">
        @csrf
        @method('DELETE')
        <input type="hidden" name="theme" id="delete-theme-slug">
    </form>
@endsection

@push('scripts')
    <script>
        // Custom File Input Display Name
        document.getElementById('theme_zip').addEventListener('change', function(e) {
            var fileName = e.target.files[0].name;
            var nextSibling = e.target.nextElementSibling;
            nextSibling.innerText = fileName;
        });

        // Theme Delete Confirmation
        function confirmDeleteTheme(slug) {
            Swal.fire({
                title: 'Are you sure?',
                text: "This will permanently delete the theme '" + slug + "' and all its assets. This action cannot be undone!",
                icon: 'warning',
                showCancelButton: true,
                confirmButtonColor: '#dc3545',
                cancelButtonColor: '#6c757d',
                confirmButtonText: 'Yes, delete it!'
            }).then((result) => {
                if (result.isConfirmed) {
                    document.getElementById('delete-theme-slug').value = slug;
                    document.getElementById('delete-theme-form').submit();
                }
            });
        }

        $(document).ready(function() {
            $('#theme_zip').on('change', function() {
                var fileName = $(this).val().split('\\').pop();
                $(this).next('.custom-file-label').addClass("selected").html(fileName || 'Choose zip file...');
            });

            $('#installThemeCollapse').on('show.bs.collapse', function () {
                $('#toggleInstallBtn i').removeClass('fa-plus').addClass('fa-minus');
                $('#toggleInstallText').text('Hide Install');
            });

            $('#installThemeCollapse').on('hide.bs.collapse', function () {
                $('#toggleInstallBtn i').removeClass('fa-minus').addClass('fa-plus');
                $('#toggleInstallText').text('Install New Theme');
            });
        });

        @if(isset($remainingSeconds) && $remainingSeconds !== null)
            (function() {
                var remaining = {{ $remainingSeconds }};
                var display = document.getElementById('demo-countdown');
                
                function updateTimer() {
                    if (remaining <= 0) {
                        if (display) {
                            display.innerHTML = "Reverting...";
                        }
                        setTimeout(function() {
                            window.location.reload();
                        }, 2000);
                        return;
                    }
                    
                    var minutes = Math.floor(remaining / 60);
                    var seconds = remaining % 60;
                    
                    minutes = minutes < 10 ? "0" + minutes : minutes;
                    seconds = seconds < 10 ? "0" + seconds : seconds;
                    
                    if (display) {
                        display.innerHTML = minutes + ":" + seconds;
                    }
                    remaining--;
                    setTimeout(updateTimer, 1000);
                }
                
                if (display) {
                    updateTimer();
                }
            })();
        @endif
    </script>
@endpush

@push('styles')
    <style>
        .addon-badge {
            transition: all 0.3s ease;
        }
        .addon-badge:hover {
            transform: scale(1.05);
            background-color: #d39e00 !important;
            border-color: #c69500 !important;
            color: #fff !important;
            text-decoration: none;
            box-shadow: 0 4px 8px rgba(0,0,0,0.2) !important;
        }
    </style>
@endpush
