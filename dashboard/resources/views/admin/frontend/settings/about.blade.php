@extends('layouts.admin')

@section('title', 'About Page Settings')

@section('breadcrumb')
    <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
    <div class="breadcrumb-item"><a href="{{ route('admin.frontend.menus.index') }}">Frontend Manager</a></div>
    <div class="breadcrumb-item">About Page Settings</div>
@endsection

@section('main-content')
    <div class="row">
        <div class="col-12">
            <form action="{{ route('admin.frontend.about.update') }}" method="POST" enctype="multipart/form-data" id="aboutSettingsForm">
                @csrf
                @method('PUT')

                <!-- Header Actions Bar -->
                <div class="card mb-4 shadow-sm border-0">
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center py-3">
                        <div>
                            <h4 class="text-primary font-weight-bold mb-1"><i class="fas fa-info-circle mr-2"></i>About Page Content &amp; Media Manager</h4>
                            <p class="text-muted mb-0 small">Customize all About page text content, section banners, founder portraits, and floating decorative graphics.</p>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <a href="{{ route('about') }}" target="_blank" class="btn btn-outline-secondary mr-2">
                                <i class="fas fa-external-link-alt mr-1"></i> Preview About Page
                            </a>
                            <button type="submit" class="btn btn-primary shadow-sm px-4">
                                <i class="fas fa-save mr-1"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Navigation Tabs -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white pb-0 border-bottom-0">
                        <ul class="nav nav-pills" id="aboutSettingsTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active font-weight-bold" id="tab-hero" data-toggle="pill" href="#pane-hero" role="tab">
                                    <i class="fas fa-bullhorn mr-1"></i> Main About Section
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-features" data-toggle="pill" href="#pane-features" role="tab">
                                    <i class="fas fa-check-circle mr-1"></i> Why Choose Us
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-highlights" data-toggle="pill" href="#pane-highlights" role="tab">
                                    <i class="fas fa-chart-line mr-1"></i> Stat Counters
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-category" data-toggle="pill" href="#pane-category" role="tab">
                                    <i class="fas fa-th-large mr-1"></i> Categories Banner
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-cta" data-toggle="pill" href="#pane-cta" role="tab">
                                    <i class="fas fa-envelope-open-text mr-1"></i> CTA Section
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Tab Panes -->
                <div class="tab-content" id="aboutSettingsTabContent">
                    
                    {{-- ============================== MAIN ABOUT / HERO ============================== --}}
                    <div class="tab-pane fade show active" id="pane-hero" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-font mr-2 text-primary"></i>Main Content &amp; Story</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="about_hero_subheading" class="font-weight-bold">Subheading</label>
                                        <input type="text" id="about_hero_subheading" name="hero[subheading]" class="form-control"
                                            value="{{ old('hero.subheading', $hero['subheading'] ?? '') }}" placeholder="e.g. About Us">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="about_hero_heading" class="font-weight-bold">Main Heading</label>
                                        <input type="text" id="about_hero_heading" name="hero[heading]" class="form-control"
                                            value="{{ old('hero.heading', $hero['heading'] ?? '') }}" placeholder="e.g. Transforming Learning Into Lasting Impact">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="about_hero_description" class="font-weight-bold">Description</label>
                                    <textarea id="about_hero_description" name="hero[description]" class="form-control" rows="3">{{ old('hero.description', $hero['description'] ?? '') }}</textarea>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="about_hero_cta_label" class="font-weight-bold">CTA Button Label</label>
                                        <input type="text" id="about_hero_cta_label" name="hero[cta_label]" class="form-control"
                                            value="{{ old('hero.cta_label', $hero['cta_label'] ?? '') }}" placeholder="e.g. Explore Courses">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="about_hero_cta_url" class="font-weight-bold">CTA Button URL</label>
                                        <input type="text" id="about_hero_cta_url" name="hero[cta_url]" class="form-control"
                                            value="{{ old('hero.cta_url', $hero['cta_url'] ?? '') }}" placeholder="e.g. {{ route('courses') }}">
                                    </div>
                                </div>
                                <div class="form-row mb-0">
                                    <div class="form-group col-md-6">
                                        <label for="about_hero_author_name" class="font-weight-bold">Founder / Author Name</label>
                                        <input type="text" id="about_hero_author_name" name="hero[author_name]" class="form-control"
                                            value="{{ old('hero.author_name', $hero['author_name'] ?? '') }}" placeholder="e.g. Ronald Richards">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="about_hero_author_title" class="font-weight-bold">Founder / Author Title</label>
                                        <input type="text" id="about_hero_author_title" name="hero[author_title]" class="form-control"
                                            value="{{ old('hero.author_title', $hero['author_title'] ?? '') }}" placeholder="e.g. Co-Founder">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-images mr-2 text-primary"></i>Main About Images</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- Main About Image --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'image_1',
                                            'label' => 'Main Illustration / Classroom Image',
                                            'recommendation' => 'Recommended: 600x600 px (PNG/JPG)',
                                            'current' => $hero['image_1'] ?? null,
                                            'default' => 'assets/front/img/home-1/about/about-01.png',
                                        ])
                                    </div>

                                    {{-- Founder Avatar --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'author_image',
                                            'label' => 'Founder / Author Avatar Photo',
                                            'recommendation' => 'Recommended: 120x120 px (Circle/Square PNG/JPG)',
                                            'current' => $hero['author_image'] ?? null,
                                            'default' => 'assets/front/img/home-1/about/client-01.png',
                                        ])
                                    </div>

                                    {{-- Floating Badge 1 --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'image_2',
                                            'label' => 'Floating Badge Graphic 1 (Top Float)',
                                            'recommendation' => 'Recommended: 250x250 px (PNG transparent)',
                                            'current' => $hero['image_2'] ?? null,
                                            'default' => 'assets/front/img/home-1/about/about-02.png',
                                        ])
                                    </div>

                                    {{-- Floating Badge 2 --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'image_3',
                                            'label' => 'Floating Badge Graphic 2 (Bottom Float)',
                                            'recommendation' => 'Recommended: 250x250 px (PNG transparent)',
                                            'current' => $hero['image_3'] ?? null,
                                            'default' => 'assets/front/img/home-1/about/about-03.png',
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ============================== WHY CHOOSE US ============================== --}}
                    <div class="tab-pane fade" id="pane-features" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-check-circle mr-2 text-primary"></i>Why Choose Us Features</h5>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="add-about-feature">
                                    <i class="fas fa-plus mr-1"></i> Add Feature
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label class="font-weight-bold">Section Title</label>
                                        <input type="text" name="features[title]" class="form-control"
                                            value="{{ old('features.title', $features['title'] ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="font-weight-bold">Section Subtitle</label>
                                        <input type="text" name="features[subtitle]" class="form-control"
                                            value="{{ old('features.subtitle', $features['subtitle'] ?? '') }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Description</label>
                                    <textarea name="features[description]" class="form-control" rows="3">{{ old('features.description', $features['description'] ?? '') }}</textarea>
                                </div>

                                <label class="font-weight-bold mt-2">Checklist Bullet Items</label>
                                @php($aboutFeatures = old('features.items', $features['items'] ?? []))
                                <div id="about-feature-wrapper">
                                    @forelse($aboutFeatures as $index => $item)
                                        <div class="card about-feature-card mb-3 border">
                                            <div class="card-body p-3">
                                                <div class="form-row">
                                                    <div class="form-group col-md-3 mb-2">
                                                        <label class="small font-weight-bold">FontAwesome Icon</label>
                                                        <input type="text" name="features[items][{{ $index }}][icon]"
                                                            class="form-control form-control-sm" value="{{ $item['icon'] ?? '' }}"
                                                            placeholder="fa-solid fa-check">
                                                    </div>
                                                    <div class="form-group col-md-8 mb-2">
                                                        <label class="small font-weight-bold">Feature Text</label>
                                                        <input type="text" name="features[items][{{ $index }}][text]"
                                                            class="form-control form-control-sm" value="{{ $item['text'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-1 d-flex align-items-end mb-2">
                                                        <button type="button" class="btn btn-sm btn-outline-danger remove-about-feature w-100">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="card about-feature-card mb-3 border">
                                            <div class="card-body p-3">
                                                <div class="form-row">
                                                    <div class="form-group col-md-3 mb-2">
                                                        <label class="small font-weight-bold">FontAwesome Icon</label>
                                                        <input type="text" name="features[items][0][icon]" class="form-control form-control-sm"
                                                            placeholder="fa-solid fa-check">
                                                    </div>
                                                    <div class="form-group col-md-8 mb-2">
                                                        <label class="small font-weight-bold">Feature Text</label>
                                                        <input type="text" name="features[items][0][text]" class="form-control form-control-sm">
                                                    </div>
                                                    <div class="col-md-1 d-flex align-items-end mb-2">
                                                        <button type="button" class="btn btn-sm btn-outline-danger remove-about-feature w-100">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @endforelse
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ============================== STAT COUNTERS ============================== --}}
                    <div class="tab-pane fade" id="pane-highlights" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-chart-line mr-2 text-primary"></i>Highlights &amp; Statistic Boxes</h5>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small mb-4">Configure the stat badge tiles displayed in the two-column grid on the About page.</p>
                                @php($highlightLeft = old('highlights.left', $highlights['left'] ?? []))
                                @php($highlightRight = old('highlights.right', $highlights['right'] ?? []))
                                <div class="form-row">
                                    <div class="col-md-6 mb-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="font-weight-bold text-dark mb-0">Left Column Badges</h6>
                                            <button type="button" class="btn btn-outline-secondary btn-sm" id="add-highlight-left">
                                                <i class="fas fa-plus mr-1"></i> Add Box
                                            </button>
                                        </div>
                                        <div id="highlight-left-wrapper">
                                            @foreach ($highlightLeft ?: [[]] as $index => $item)
                                                <div class="card highlight-item-card mb-3 border">
                                                    <div class="card-body p-3">
                                                        <div class="form-row">
                                                            <div class="form-group col-md-4 mb-2">
                                                                <label class="small font-weight-bold">Icon</label>
                                                                <input type="text" name="highlights[left][{{ $index }}][icon]"
                                                                    class="form-control form-control-sm" value="{{ $item['icon'] ?? '' }}"
                                                                    placeholder="fa-solid fa-star">
                                                            </div>
                                                            <div class="form-group col-md-4 mb-2">
                                                                <label class="small font-weight-bold">Count / Value</label>
                                                                <input type="text" name="highlights[left][{{ $index }}][count]"
                                                                    class="form-control form-control-sm" value="{{ $item['count'] ?? '' }}"
                                                                    placeholder="e.g. 50k+">
                                                            </div>
                                                            <div class="form-group col-md-4 mb-2">
                                                                <label class="small font-weight-bold">Label</label>
                                                                <input type="text" name="highlights[left][{{ $index }}][label]"
                                                                    class="form-control form-control-sm" value="{{ $item['label'] ?? '' }}"
                                                                    placeholder="e.g. Happy Students">
                                                            </div>
                                                        </div>
                                                        <button type="button" class="btn btn-sm btn-outline-danger remove-highlight-item py-0 px-2" style="font-size:11px;">
                                                            <i class="fas fa-trash"></i> Remove
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                    <div class="col-md-6 mb-4">
                                        <div class="d-flex justify-content-between align-items-center mb-2">
                                            <h6 class="font-weight-bold text-dark mb-0">Right Column Badges</h6>
                                            <button type="button" class="btn btn-outline-secondary btn-sm" id="add-highlight-right">
                                                <i class="fas fa-plus mr-1"></i> Add Box
                                            </button>
                                        </div>
                                        <div id="highlight-right-wrapper">
                                            @foreach ($highlightRight ?: [[]] as $index => $item)
                                                <div class="card highlight-item-card mb-3 border">
                                                    <div class="card-body p-3">
                                                        <div class="form-row">
                                                            <div class="form-group col-md-4 mb-2">
                                                                <label class="small font-weight-bold">Icon</label>
                                                                <input type="text" name="highlights[right][{{ $index }}][icon]"
                                                                    class="form-control form-control-sm" value="{{ $item['icon'] ?? '' }}"
                                                                    placeholder="fa-solid fa-graduation-cap">
                                                            </div>
                                                            <div class="form-group col-md-4 mb-2">
                                                                <label class="small font-weight-bold">Count / Value</label>
                                                                <input type="text" name="highlights[right][{{ $index }}][count]"
                                                                    class="form-control form-control-sm" value="{{ $item['count'] ?? '' }}"
                                                                    placeholder="e.g. 100%">
                                                            </div>
                                                            <div class="form-group col-md-4 mb-2">
                                                                <label class="small font-weight-bold">Label</label>
                                                                <input type="text" name="highlights[right][{{ $index }}][label]"
                                                                    class="form-control form-control-sm" value="{{ $item['label'] ?? '' }}"
                                                                    placeholder="e.g. Satisfaction">
                                                            </div>
                                                        </div>
                                                        <button type="button" class="btn btn-sm btn-outline-danger remove-highlight-item py-0 px-2" style="font-size:11px;">
                                                            <i class="fas fa-trash"></i> Remove
                                                        </button>
                                                    </div>
                                                </div>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ============================== CATEGORIES BANNER ============================== --}}
                    <div class="tab-pane fade" id="pane-category" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-images mr-2 text-primary"></i>Top Categories Background Banner</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'category',
                                            'field' => 'bg_image',
                                            'label' => 'Categories Section Background Banner',
                                            'recommendation' => 'Recommended: 1920x600 px (JPG/WebP)',
                                            'current' => $category['bg_image'] ?? null,
                                            'default' => 'assets/front/img/home-1/category/category-bg.jpg',
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ============================== CTA SECTION ============================== --}}
                    <div class="tab-pane fade" id="pane-cta" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-font mr-2 text-primary"></i>Ready to Take Step CTA Content</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label class="font-weight-bold">Heading</label>
                                    <input type="text" name="cta[heading]" class="form-control"
                                        value="{{ old('cta.heading', $cta['heading'] ?? '') }}">
                                </div>
                                <div class="form-group">
                                    <label class="font-weight-bold">Description</label>
                                    <textarea name="cta[description]" class="form-control" rows="3">{{ old('cta.description', $cta['description'] ?? '') }}</textarea>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label class="font-weight-bold">Primary Button Label</label>
                                        <input type="text" name="cta[primary_label]" class="form-control"
                                            value="{{ old('cta.primary_label', $cta['primary_label'] ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="font-weight-bold">Primary Button URL</label>
                                        <input type="text" name="cta[primary_url]" class="form-control"
                                            value="{{ old('cta.primary_url', $cta['primary_url'] ?? '') }}">
                                    </div>
                                </div>
                                <div class="form-row mb-0">
                                    <div class="form-group col-md-6">
                                        <label class="font-weight-bold">Secondary Button Label</label>
                                        <input type="text" name="cta[secondary_label]" class="form-control"
                                            value="{{ old('cta.secondary_label', $cta['secondary_label'] ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label class="font-weight-bold">Secondary Button URL</label>
                                        <input type="text" name="cta[secondary_url]" class="form-control"
                                            value="{{ old('cta.secondary_url', $cta['secondary_url'] ?? '') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-images mr-2 text-primary"></i>CTA Background Banner &amp; Shapes</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- CTA Background Banner --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'cta',
                                            'field' => 'bg_image',
                                            'label' => 'CTA Section Background Banner',
                                            'recommendation' => 'Recommended: 1920x500 px (JPG/WebP)',
                                            'current' => $cta['bg_image'] ?? null,
                                            'default' => 'assets/front/img/home-1/cta/cta-bg.jpg',
                                        ])
                                    </div>

                                    {{-- CTA Shape 1 --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'cta',
                                            'field' => 'shape_1',
                                            'label' => 'Decorative Shape 1',
                                            'recommendation' => 'Recommended: 120x120 px (PNG transparent)',
                                            'current' => $cta['shape_1'] ?? null,
                                            'default' => 'assets/front/img/home-1/cta/shape-01.png',
                                        ])
                                    </div>

                                    {{-- CTA Shape 2 --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'cta',
                                            'field' => 'shape_2',
                                            'label' => 'Decorative Shape 2',
                                            'recommendation' => 'Recommended: 120x120 px (PNG transparent)',
                                            'current' => $cta['shape_2'] ?? null,
                                            'default' => 'assets/front/img/home-1/cta/shape-02.png',
                                        ])
                                    </div>

                                    {{-- CTA Shape 3 --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'cta',
                                            'field' => 'shape_3',
                                            'label' => 'Decorative Shape 3',
                                            'recommendation' => 'Recommended: 120x120 px (PNG transparent)',
                                            'current' => $cta['shape_3'] ?? null,
                                            'default' => 'assets/front/img/home-1/cta/shape-03.png',
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                </div>

                <!-- Footer Save Actions -->
                <div class="card shadow-sm border-0">
                    <div class="card-footer bg-white text-right py-3">
                        <button type="submit" class="btn btn-primary shadow-sm btn-lg px-5 font-weight-bold">
                            <i class="fas fa-save mr-2"></i> Save About Page Settings
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>
@endsection

@push('styles')
    <style>
        .image-preview-box {
            background-color: #f8fafc;
            background-image: 
                linear-gradient(45deg, #eef2f6 25%, transparent 25%), 
                linear-gradient(-45deg, #eef2f6 25%, transparent 25%), 
                linear-gradient(45deg, transparent 75%, #eef2f6 75%), 
                linear-gradient(-45deg, transparent 75%, #eef2f6 75%);
            background-size: 16px 16px;
            background-position: 0 0, 0 8px, 8px -8px, -8px 0px;
            border: 2px dashed #cbd5e1;
            border-radius: 8px;
            height: 160px;
            display: flex;
            align-items: center;
            justify-content: center;
            overflow: hidden;
            position: relative;
            transition: border-color 0.2s ease;
        }
        .image-preview-box:hover {
            border-color: #3b82f6;
        }
        .image-preview-box img {
            max-height: 100%;
            max-width: 100%;
            object-fit: contain;
            display: block;
        }
        .nav-pills .nav-link {
            border-radius: 6px;
            padding: 10px 18px;
            color: #64748b;
            transition: all 0.2s ease;
        }
        .nav-pills .nav-link.active {
            background-color: #6777ef;
            color: #fff;
            box-shadow: 0 2px 6px rgba(103, 119, 239, 0.4);
        }
        .about-feature-card, .highlight-item-card {
            background-color: #fdfdfd;
            border-radius: 6px;
        }
    </style>
@endpush

@push('scripts')
    <script>
        (function($) {
            'use strict';

            // Instant image preview on file input change
            $(document).on('change', '.homepage-image-input', function(e) {
                const input = this;
                const targetId = $(input).data('preview-target');
                const $previewImg = $('#' + targetId);
                const $removeFlag = $(input).closest('.image-field-card').find('.remove-image-flag');

                if (input.files && input.files[0]) {
                    const reader = new FileReader();
                    reader.onload = function(event) {
                        $previewImg.attr('src', event.target.result);
                        if ($removeFlag.length) {
                            $removeFlag.val('0');
                        }
                    };
                    reader.readAsDataURL(input.files[0]);
                }
            });

            // Reset image to default
            $(document).on('click', '.btn-reset-image', function(e) {
                e.preventDefault();
                const $btn = $(this);
                const defaultUrl = $btn.data('default-url');
                const targetId = $btn.data('preview-target');
                const $previewImg = $('#' + targetId);
                const $card = $btn.closest('.image-field-card');
                const $fileInput = $card.find('.homepage-image-input');
                const $textInput = $card.find('.homepage-image-text');
                const $removeFlag = $card.find('.remove-image-flag');

                $previewImg.attr('src', defaultUrl);
                $fileInput.val('');
                $textInput.val('');
                $removeFlag.val('1');

                Swal.fire({
                    icon: 'info',
                    title: 'Reset to Default',
                    text: 'Image set to default asset. Save changes to apply.',
                    timer: 1800,
                    showConfirmButton: false
                });
            });

            // Dynamic About Checklist Items
            const $aboutWrapper = $('#about-feature-wrapper');
            let nextAboutIndex = $aboutWrapper.find('.about-feature-card').length;

            $('#add-about-feature').on('click', function() {
                const template = `
                <div class="card about-feature-card mb-3 border">
                    <div class="card-body p-3">
                        <div class="form-row">
                            <div class="form-group col-md-3 mb-2">
                                <label class="small font-weight-bold">Icon Class</label>
                                <input type="text" name="features[items][${nextAboutIndex}][icon]" class="form-control form-control-sm" placeholder="fa-solid fa-check">
                            </div>
                            <div class="form-group col-md-8 mb-2">
                                <label class="small font-weight-bold">Feature Text</label>
                                <input type="text" name="features[items][${nextAboutIndex}][text]" class="form-control form-control-sm">
                            </div>
                            <div class="col-md-1 d-flex align-items-end mb-2">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-about-feature w-100">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>`;
                $aboutWrapper.append(template);
                nextAboutIndex++;
            });

            $aboutWrapper.on('click', '.remove-about-feature', function() {
                if ($aboutWrapper.find('.about-feature-card').length <= 1) {
                    Swal.fire({
                        icon: 'info',
                        title: 'At least one item',
                        text: 'Please keep at least one feature item.',
                    });
                    return;
                }
                $(this).closest('.about-feature-card').remove();
            });

            // Dynamic Highlight Counters
            function setupHighlightAdd(buttonId, wrapperId, side) {
                const $wrap = $('#' + wrapperId);
                let idx = $wrap.find('.highlight-item-card').length;

                $('#' + buttonId).on('click', function() {
                    const template = `
                    <div class="card highlight-item-card mb-3 border">
                        <div class="card-body p-3">
                            <div class="form-row">
                                <div class="form-group col-md-4 mb-2">
                                    <label class="small font-weight-bold">Icon</label>
                                    <input type="text" name="highlights[${side}][${idx}][icon]" class="form-control form-control-sm" placeholder="fa-solid fa-star">
                                </div>
                                <div class="form-group col-md-4 mb-2">
                                    <label class="small font-weight-bold">Count</label>
                                    <input type="text" name="highlights[${side}][${idx}][count]" class="form-control form-control-sm" placeholder="10k+">
                                </div>
                                <div class="form-group col-md-4 mb-2">
                                    <label class="small font-weight-bold">Label</label>
                                    <input type="text" name="highlights[${side}][${idx}][label]" class="form-control form-control-sm" placeholder="Active Learners">
                                </div>
                            </div>
                            <button type="button" class="btn btn-sm btn-outline-danger remove-highlight-item py-0 px-2" style="font-size:11px;">
                                <i class="fas fa-trash"></i> Remove
                            </button>
                        </div>
                    </div>`;
                    $wrap.append(template);
                    idx++;
                });
            }

            setupHighlightAdd('add-highlight-left', 'highlight-left-wrapper', 'left');
            setupHighlightAdd('add-highlight-right', 'highlight-right-wrapper', 'right');

            $(document).on('click', '.remove-highlight-item', function() {
                $(this).closest('.highlight-item-card').remove();
            });

            // Retain active tab on reload if anchor hash exists
            const hash = window.location.hash;
            if (hash) {
                $('#aboutSettingsTabs a[href="' + hash + '"]').tab('show');
            }
            $('#aboutSettingsTabs a').on('shown.bs.tab', function(e) {
                window.location.hash = e.target.hash;
            });

        })(jQuery);
    </script>
@endpush
