@extends('layouts.admin')

@section('title', 'Homepage Settings')

@section('breadcrumb')
    <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
    <div class="breadcrumb-item"><a href="{{ route('admin.frontend.menus.index') }}">Frontend Manager</a></div>
    <div class="breadcrumb-item">Homepage Settings</div>
@endsection

@section('main-content')
    <div class="row">
        <div class="col-12">
            <form action="{{ route('admin.frontend.home.update') }}" method="POST" enctype="multipart/form-data" id="homepageSettingsForm">
                @csrf
                @method('PUT')

                <input type="hidden" name="theme" value="{{ $selectedTheme }}">
                <input type="hidden" name="variant" value="{{ $selectedVariant }}">

                @if(isset($errors) && $errors->any())
                    <div class="alert alert-danger shadow-sm mb-3">
                        <div class="font-weight-bold mb-1"><i class="fas fa-exclamation-triangle mr-2"></i>Please correct the following errors:</div>
                        <ul class="mb-0 pl-3">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                <!-- Header Actions Bar -->
                <div class="card mb-3 shadow-sm border-0">
                    <div class="card-body d-flex flex-wrap justify-content-between align-items-center py-3">
                        <div>
                            <h4 class="text-primary font-weight-bold mb-1"><i class="fas fa-magic mr-2"></i>Homepage Content &amp; Media Manager</h4>
                            <p class="text-muted mb-0 small">Customize all homepage text content, background banners, floating shapes, student figures, and decorative graphics.</p>
                        </div>
                        <div class="mt-2 mt-md-0">
                            <a href="{{ url('/') }}" target="_blank" class="btn btn-outline-secondary mr-2">
                                <i class="fas fa-external-link-alt mr-1"></i> Preview Homepage
                            </a>
                            <button type="submit" class="btn btn-primary shadow-sm px-4">
                                <i class="fas fa-save mr-1"></i> Save Changes
                            </button>
                        </div>
                    </div>
                </div>

                <!-- Theme & Variant Selector Card -->
                <div class="card mb-4 shadow-sm border-0 border-left-primary bg-white">
                    <div class="card-body py-3">
                        <div class="row align-items-center">
                            <div class="col-lg-6 col-md-7">
                                <label class="font-weight-bold text-dark mb-1 d-flex align-items-center small text-uppercase tracking-wider">
                                    <i class="fas fa-palette text-primary mr-2"></i> Customizing Theme / Homepage Variant:
                                </label>
                                <div class="input-group">
                                    <div class="input-group-prepend">
                                        <span class="input-group-text bg-light border-right-0"><i class="fas fa-layer-group text-muted"></i></span>
                                    </div>
                                    <select class="form-control custom-select border-left-0 font-weight-bold text-dark" id="themeVariantSelector" onchange="switchThemeVariant(this.value)">
                                        <option value="theme=default&variant=index" {{ ($selectedTheme === 'default' || empty($selectedTheme)) ? 'selected' : '' }}>
                                            🏠 Default Theme (Standard Homepage)
                                        </option>
                                        @foreach($availableThemes as $themeSlug => $themeInfo)
                                            @php
                                                $variants = $themeInfo['variants'] ?? [['file' => 'index', 'label' => $themeInfo['name'] ?? $themeSlug]];
                                            @endphp
                                            <optgroup label="🎨 {{ $themeInfo['name'] ?? ucfirst($themeSlug) }} Theme">
                                                @foreach($variants as $var)
                                                    @php
                                                        $val = "theme={$themeSlug}&variant={$var['file']}";
                                                        $isSel = ($selectedTheme === $themeSlug && $selectedVariant === $var['file']);
                                                    @endphp
                                                    <option value="{{ $val }}" {{ $isSel ? 'selected' : '' }}>
                                                        {{ $themeInfo['name'] }} — {{ $var['label'] }} ({{ $var['file'] }}.blade.php)
                                                    </option>
                                                @endforeach
                                            </optgroup>
                                        @endforeach
                                    </select>
                                </div>
                            </div>
                            <div class="col-lg-6 col-md-5 mt-3 mt-md-0 d-flex flex-wrap align-items-center justify-content-md-end">
                                @php
                                    $isCurrentlyActive = ($selectedTheme === ($activeTheme ?? 'default')) && ($selectedTheme === 'default' || $selectedVariant === ($activeVariant ?? 'index'));
                                @endphp
                                @if($isCurrentlyActive)
                                    <span class="badge badge-success px-3 py-2 mr-2 shadow-sm font-weight-bold">
                                        <i class="fas fa-check-circle mr-1"></i> Live on Site
                                    </span>
                                @else
                                    <span class="badge badge-warning text-dark px-3 py-2 mr-2 shadow-sm font-weight-bold">
                                        <i class="fas fa-pencil-ruler mr-1"></i> Customizing Inactive Variant
                                    </span>
                                    <a href="{{ route('admin.frontend.theme.edit') }}" class="btn btn-sm btn-outline-primary shadow-sm">
                                        <i class="fas fa-toggle-on mr-1"></i> Activate in Theme Manager
                                    </a>
                                @endif
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Navigation Tabs -->
                <div class="card shadow-sm border-0 mb-4">
                    <div class="card-header bg-white pb-0 border-bottom-0">
                        <ul class="nav nav-pills" id="homeSettingsTabs" role="tablist">
                            <li class="nav-item">
                                <a class="nav-link active font-weight-bold" id="tab-hero" data-toggle="pill" href="#pane-hero" role="tab">
                                    <i class="fas fa-star mr-1"></i> Hero Section
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-about" data-toggle="pill" href="#pane-about" role="tab">
                                    <i class="fas fa-info-circle mr-1"></i> About Section
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-features" data-toggle="pill" href="#pane-features" role="tab">
                                    <i class="fas fa-check-circle mr-1"></i> Why Choose Us
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-category" data-toggle="pill" href="#pane-category" role="tab">
                                    <i class="fas fa-th-large mr-1"></i> Categories
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-discount" data-toggle="pill" href="#pane-discount" role="tab">
                                    <i class="fas fa-tags mr-1"></i> Discount Banner
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-team" data-toggle="pill" href="#pane-team" role="tab">
                                    <i class="fas fa-chalkboard-teacher mr-1"></i> Instructors
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-testimonial" data-toggle="pill" href="#pane-testimonial" role="tab">
                                    <i class="fas fa-quote-left mr-1"></i> Testimonials
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-blog" data-toggle="pill" href="#pane-blog" role="tab">
                                    <i class="fas fa-newspaper mr-1"></i> Blog Section
                                </a>
                            </li>
                            <li class="nav-item">
                                <a class="nav-link font-weight-bold" id="tab-cta" data-toggle="pill" href="#pane-cta" role="tab">
                                    <i class="fas fa-envelope-open-text mr-1"></i> Newsletter CTA
                                </a>
                            </li>
                        </ul>
                    </div>
                </div>

                <!-- Tab Panes -->
                <div class="tab-content" id="homeSettingsTabContent">
                    
                    {{-- ============================== HERO SECTION ============================== --}}
                    <div class="tab-pane fade show active" id="pane-hero" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-font mr-2 text-primary"></i>Hero Text Content</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="hero_preheading" class="font-weight-bold">Preheading / Badge Text</label>
                                        <input type="text" id="hero_preheading" name="hero[preheading]" class="form-control"
                                            value="{{ old('hero.preheading', $hero['preheading'] ?? '') }}" placeholder="e.g. Learn without limits">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="hero_heading" class="font-weight-bold">Main Heading</label>
                                        <input type="text" id="hero_heading" name="hero[heading]" class="form-control"
                                            value="{{ old('hero.heading', $hero['heading'] ?? '') }}" placeholder="e.g. Skill Up With Courses Designed By Experts">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="hero_description" class="font-weight-bold">Description</label>
                                    <textarea id="hero_description" name="hero[description]" class="form-control" rows="3"
                                        placeholder="Enter hero description text...">{{ old('hero.description', $hero['description'] ?? '') }}</textarea>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="hero_cta_label" class="font-weight-bold">CTA Button Label</label>
                                        <input type="text" id="hero_cta_label" name="hero[cta_label]" class="form-control"
                                            value="{{ old('hero.cta_label', $hero['cta_label'] ?? '') }}" placeholder="e.g. Explore Courses">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="hero_cta_url" class="font-weight-bold">CTA Button URL</label>
                                        <input type="text" id="hero_cta_url" name="hero[cta_url]" class="form-control"
                                            value="{{ old('hero.cta_url', $hero['cta_url'] ?? '') }}" placeholder="e.g. {{ route('courses') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-images mr-2 text-primary"></i>Hero Images &amp; Floating Graphics</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- Hero Background --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'bg_image',
                                            'label' => 'Hero Background Banner',
                                            'recommendation' => 'Recommended: 1920x850 px (JPG/WebP)',
                                            'current' => $hero['bg_image'] ?? null,
                                            'default' => $defaults['hero']['bg_image'] ?? 'assets/front/img/home-1/hero/hero-bg.jpg',
                                        ])
                                    </div>

                                    {{-- Student Avatars Badge --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'client_image',
                                            'label' => 'Learners Avatars Badge (23+ Students)',
                                            'recommendation' => 'Recommended: 200x60 px (PNG transparent)',
                                            'current' => $hero['client_image'] ?? null,
                                            'default' => $defaults['hero']['client_image'] ?? 'assets/front/img/home-1/hero/client-img.png',
                                        ])
                                    </div>

                                    {{-- Hero Student 1 (Left / Girl) --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'image_1',
                                            'label' => 'Hero Main Graphic / Student 1',
                                            'recommendation' => 'Recommended: 500x700 px (PNG transparent)',
                                            'current' => $hero['image_1'] ?? null,
                                            'default' => $defaults['hero']['image_1'] ?? 'assets/front/img/home-1/hero/hero-01.png',
                                        ])
                                    </div>

                                    {{-- Hero Student 2 (Right / Guy) --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'image_2',
                                            'label' => 'Hero Graphic 2 (Right Frame / Optional)',
                                            'recommendation' => 'Recommended: 600x750 px (PNG transparent)',
                                            'current' => $hero['image_2'] ?? null,
                                            'default' => $defaults['hero']['image_2'] ?? 'assets/front/img/home-1/hero/hero-02.png',
                                        ])
                                    </div>

                                    {{-- Shape 1 (Hot Air Balloon) --}}
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'shape_1',
                                            'label' => 'Shape 1 (Floating Accent)',
                                            'recommendation' => 'Recommended: 120x150 px (PNG)',
                                            'current' => $hero['shape_1'] ?? null,
                                            'default' => $defaults['hero']['shape_1'] ?? 'assets/front/img/home-1/hero/shape-01.png',
                                        ])
                                    </div>

                                    {{-- Shape 2 --}}
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'shape_2',
                                            'label' => 'Shape 2 (Floating Book/Icon)',
                                            'recommendation' => 'Recommended: 100x100 px (PNG)',
                                            'current' => $hero['shape_2'] ?? null,
                                            'default' => $defaults['hero']['shape_2'] ?? 'assets/front/img/home-1/hero/shape-02.png',
                                        ])
                                    </div>

                                    {{-- Shape 3 --}}
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'shape_3',
                                            'label' => 'Shape 3 (Doodle Star/Accent)',
                                            'recommendation' => 'Recommended: 80x80 px (PNG)',
                                            'current' => $hero['shape_3'] ?? null,
                                            'default' => $defaults['hero']['shape_3'] ?? 'assets/front/img/home-1/hero/shape-03.png',
                                        ])
                                    </div>

                                    {{-- Shape 4 --}}
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'shape_4',
                                            'label' => 'Shape 4 (Right Floating Accent)',
                                            'recommendation' => 'Recommended: 100x100 px (PNG)',
                                            'current' => $hero['shape_4'] ?? null,
                                            'default' => $defaults['hero']['shape_4'] ?? 'assets/front/img/home-1/hero/shape-04.png',
                                        ])
                                    </div>

                                    {{-- Shape 5 --}}
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'shape_5',
                                            'label' => 'Shape 5 (Decorative Line/Curve)',
                                            'recommendation' => 'Recommended: 120x120 px (PNG)',
                                            'current' => $hero['shape_5'] ?? null,
                                            'default' => $defaults['hero']['shape_5'] ?? 'assets/front/img/home-1/hero/shape-05.png',
                                        ])
                                    </div>

                                    {{-- Shape 6 --}}
                                    <div class="col-lg-4 col-md-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'hero',
                                            'field' => 'shape_6',
                                            'label' => 'Shape 6 (Accent Floating Shape 6)',
                                            'recommendation' => 'Recommended: 100x100 px (PNG)',
                                            'current' => $hero['shape_6'] ?? null,
                                            'default' => $defaults['hero']['shape_6'] ?? null,
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ============================== ABOUT SECTION ============================== --}}
                    <div class="tab-pane fade" id="pane-about" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-font mr-2 text-primary"></i>About Section Content</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="about_subheading" class="font-weight-bold">Subheading</label>
                                        <input type="text" id="about_subheading" name="about[subheading]" class="form-control"
                                            value="{{ old('about.subheading', $about['subheading'] ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="about_heading" class="font-weight-bold">Heading</label>
                                        <input type="text" id="about_heading" name="about[heading]" class="form-control"
                                            value="{{ old('about.heading', $about['heading'] ?? '') }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="about_description" class="font-weight-bold">Description</label>
                                    <textarea id="about_description" name="about[description]" class="form-control" rows="3">{{ old('about.description', $about['description'] ?? '') }}</textarea>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="about_cta_label" class="font-weight-bold">CTA Button Label</label>
                                        <input type="text" id="about_cta_label" name="about[cta_label]" class="form-control"
                                            value="{{ old('about.cta_label', $about['cta_label'] ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="about_cta_url" class="font-weight-bold">CTA Button URL</label>
                                        <input type="text" id="about_cta_url" name="about[cta_url]" class="form-control"
                                            value="{{ old('about.cta_url', $about['cta_url'] ?? '') }}">
                                    </div>
                                </div>
                                <div class="form-row mb-0">
                                    <div class="form-group col-md-6">
                                        <label for="about_author_name" class="font-weight-bold">Author / Founder Name</label>
                                        <input type="text" id="about_author_name" name="about[author_name]" class="form-control"
                                            value="{{ old('about.author_name', $about['author_name'] ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="about_author_title" class="font-weight-bold">Author / Founder Title</label>
                                        <input type="text" id="about_author_title" name="about[author_title]" class="form-control"
                                            value="{{ old('about.author_title', $about['author_title'] ?? '') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-images mr-2 text-primary"></i>About Section Images</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- Main About Image --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'about',
                                            'field' => 'image_1',
                                            'label' => 'Main About Image (Large)',
                                            'recommendation' => 'Recommended: 600x600 px (PNG/JPG)',
                                            'current' => $about['image_1'] ?? null,
                                            'default' => $defaults['about']['image_1'] ?? 'assets/front/img/home-1/about/about-01.png',
                                        ])
                                    </div>

                                    {{-- Author Avatar --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'about',
                                            'field' => 'author_image',
                                            'label' => 'Founder / Author Avatar Photo',
                                            'recommendation' => 'Recommended: 120x120 px (Circle/Square PNG/JPG)',
                                            'current' => $about['author_image'] ?? null,
                                            'default' => $defaults['about']['author_image'] ?? 'assets/front/img/home-1/about/client-01.png',
                                        ])
                                    </div>

                                    {{-- Floating Badge 1 --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'about',
                                            'field' => 'image_2',
                                            'label' => 'Floating Badge Image 1 (Top Float)',
                                            'recommendation' => 'Recommended: 250x250 px (PNG transparent)',
                                            'current' => $about['image_2'] ?? null,
                                            'default' => $defaults['about']['image_2'] ?? 'assets/front/img/home-1/about/about-02.png',
                                        ])
                                    </div>

                                    {{-- Floating Badge 2 --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'about',
                                            'field' => 'image_3',
                                            'label' => 'Floating Badge Image 2 (Bottom Float)',
                                            'recommendation' => 'Recommended: 250x250 px (PNG transparent)',
                                            'current' => $about['image_3'] ?? null,
                                            'default' => $defaults['about']['image_3'] ?? 'assets/front/img/home-1/about/about-03.png',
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
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-check-circle mr-2 text-primary"></i>Why Choose Us Content</h5>
                                <button type="button" class="btn btn-outline-primary btn-sm" id="add-feature-item">
                                    <i class="fas fa-plus mr-1"></i> Add Feature
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="features_title" class="font-weight-bold">Section Title</label>
                                        <input type="text" id="features_title" name="features[title]" class="form-control"
                                            value="{{ old('features.title', $features['title'] ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="features_subtitle" class="font-weight-bold">Section Subtitle</label>
                                        <input type="text" id="features_subtitle" name="features[subtitle]" class="form-control"
                                            value="{{ old('features.subtitle', $features['subtitle'] ?? '') }}">
                                    </div>
                                </div>
                                <div class="form-group">
                                    <label for="features_description" class="font-weight-bold">Description</label>
                                    <textarea id="features_description" name="features[description]" class="form-control" rows="3">{{ old('features.description', $features['description'] ?? '') }}</textarea>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-4">
                                        <label for="features_highlight_count" class="font-weight-bold">Highlight Number (e.g. 92)</label>
                                        <input type="number" id="features_highlight_count" name="features[highlight_count]"
                                            class="form-control"
                                            value="{{ old('features.highlight_count', $features['highlight_count'] ?? 0) }}">
                                    </div>
                                    <div class="form-group col-md-8">
                                        <label for="features_highlight_label" class="font-weight-bold">Highlight Label</label>
                                        <input type="text" id="features_highlight_label" name="features[highlight_label]"
                                            class="form-control"
                                            value="{{ old('features.highlight_label', $features['highlight_label'] ?? '') }}">
                                    </div>
                                </div>

                                <label class="font-weight-bold mt-2">Feature Benefit Items</label>
                                @php($featureItems = old('features.items', $features['items'] ?? []))
                                <div id="feature-items-wrapper">
                                    @forelse($featureItems as $index => $item)
                                        <div class="card feature-item-card mb-3 border">
                                            <div class="card-body p-3">
                                                <div class="form-row">
                                                    <div class="form-group col-md-3 mb-2">
                                                        <label class="small font-weight-bold">FontAwesome Icon</label>
                                                        <input type="text" name="features[items][{{ $index }}][icon]"
                                                            class="form-control form-control-sm" value="{{ $item['icon'] ?? '' }}"
                                                            placeholder="fa-solid fa-star">
                                                    </div>
                                                    <div class="form-group col-md-4 mb-2">
                                                        <label class="small font-weight-bold">Title</label>
                                                        <input type="text" name="features[items][{{ $index }}][title]"
                                                            class="form-control form-control-sm" value="{{ $item['title'] ?? '' }}">
                                                    </div>
                                                    <div class="form-group col-md-4 mb-2">
                                                        <label class="small font-weight-bold">Description</label>
                                                        <input type="text" name="features[items][{{ $index }}][description]"
                                                            class="form-control form-control-sm" value="{{ $item['description'] ?? '' }}">
                                                    </div>
                                                    <div class="col-md-1 d-flex align-items-end mb-2">
                                                        <button type="button" class="btn btn-sm btn-outline-danger remove-feature-item w-100" title="Remove">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                        </div>
                                    @empty
                                        <div class="card feature-item-card mb-3 border">
                                            <div class="card-body p-3">
                                                <div class="form-row">
                                                    <div class="form-group col-md-3 mb-2">
                                                        <label class="small font-weight-bold">FontAwesome Icon</label>
                                                        <input type="text" name="features[items][0][icon]"
                                                            class="form-control form-control-sm" placeholder="fa-solid fa-star">
                                                    </div>
                                                    <div class="form-group col-md-4 mb-2">
                                                        <label class="small font-weight-bold">Title</label>
                                                        <input type="text" name="features[items][0][title]"
                                                            class="form-control form-control-sm">
                                                    </div>
                                                    <div class="form-group col-md-4 mb-2">
                                                        <label class="small font-weight-bold">Description</label>
                                                        <input type="text" name="features[items][0][description]"
                                                            class="form-control form-control-sm">
                                                    </div>
                                                    <div class="col-md-1 d-flex align-items-end mb-2">
                                                        <button type="button" class="btn btn-sm btn-outline-danger remove-feature-item w-100">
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

                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-images mr-2 text-primary"></i>Why Choose Us Images</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- Main Choose Us Image --}}
                                    <div class="col-lg-4 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'features',
                                            'field' => 'image_1',
                                            'label' => 'Main Illustration Image',
                                            'recommendation' => 'Recommended: 550x550 px (PNG/JPG)',
                                            'current' => $features['image_1'] ?? null,
                                            'default' => $defaults['features']['image_1'] ?? 'assets/front/img/home-1/choose-us/choose-1.png',
                                        ])
                                    </div>

                                    {{-- Floating Badge 2 --}}
                                    <div class="col-lg-4 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'features',
                                            'field' => 'image_2',
                                            'label' => 'Floating Badge Graphic 2',
                                            'recommendation' => 'Recommended: 250x250 px (PNG transparent)',
                                            'current' => $features['image_2'] ?? null,
                                            'default' => $defaults['features']['image_2'] ?? 'assets/front/img/home-1/choose-us/choose-2.png',
                                        ])
                                    </div>

                                    {{-- Floating Badge 3 --}}
                                    <div class="col-lg-4 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'features',
                                            'field' => 'image_3',
                                            'label' => 'Floating Badge Graphic 3',
                                            'recommendation' => 'Recommended: 250x250 px (PNG transparent)',
                                            'current' => $features['image_3'] ?? null,
                                            'default' => $defaults['features']['image_3'] ?? 'assets/front/img/home-1/choose-us/choose-3.png',
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ============================== CATEGORIES ============================== --}}
                    <div class="tab-pane fade" id="pane-category" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-images mr-2 text-primary"></i>Top Categories Background &amp; Shapes</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- Category Background Banner --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'category',
                                            'field' => 'bg_image',
                                            'label' => 'Top Category Section Background',
                                            'recommendation' => 'Recommended: 1920x600 px (JPG/WebP)',
                                            'current' => $category['bg_image'] ?? null,
                                            'default' => $defaults['category']['bg_image'] ?? 'assets/front/img/home-1/category/category-bg.jpg',
                                        ])
                                    </div>

                                    {{-- Category Floating Shape --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'category',
                                            'field' => 'shape_1',
                                            'label' => 'Category Floating Decorative Shape',
                                            'recommendation' => 'Recommended: 150x150 px (PNG)',
                                            'current' => $category['shape_1'] ?? null,
                                            'default' => $defaults['category']['shape_1'] ?? 'assets/front/img/home-1/category/shape-01.png',
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ============================== DISCOUNT ============================== --}}
                    <div class="tab-pane fade" id="pane-discount" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-font mr-2 text-primary"></i>Discount Banner Content</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="discount_heading" class="font-weight-bold">Heading</label>
                                    <input type="text" id="discount_heading" name="discount[heading]" class="form-control"
                                        value="{{ old('discount.heading', $discount['heading'] ?? '') }}">
                                </div>
                                <div class="form-group">
                                    <label for="discount_description" class="font-weight-bold">Description / Subtitle</label>
                                    <textarea id="discount_description" name="discount[description]" class="form-control" rows="3">{{ old('discount.description', $discount['description'] ?? '') }}</textarea>
                                </div>
                                <div class="form-row">
                                    <div class="form-group col-md-6">
                                        <label for="discount_primary_label" class="font-weight-bold">Primary Button Label</label>
                                        <input type="text" id="discount_primary_label" name="discount[primary_label]" class="form-control"
                                            value="{{ old('discount.primary_label', $discount['primary_label'] ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="discount_primary_url" class="font-weight-bold">Primary Button URL</label>
                                        <input type="text" id="discount_primary_url" name="discount[primary_url]" class="form-control"
                                            value="{{ old('discount.primary_url', $discount['primary_url'] ?? '') }}">
                                    </div>
                                </div>
                                <div class="form-row mb-0">
                                    <div class="form-group col-md-6">
                                        <label for="discount_secondary_label" class="font-weight-bold">Secondary Button Label</label>
                                        <input type="text" id="discount_secondary_label" name="discount[secondary_label]" class="form-control"
                                            value="{{ old('discount.secondary_label', $discount['secondary_label'] ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="discount_secondary_url" class="font-weight-bold">Secondary Button URL</label>
                                        <input type="text" id="discount_secondary_url" name="discount[secondary_url]" class="form-control"
                                            value="{{ old('discount.secondary_url', $discount['secondary_url'] ?? '') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-images mr-2 text-primary"></i>Discount Section Background</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'discount',
                                            'field' => 'bg_image',
                                            'label' => 'Discount Parallax Banner Background',
                                            'recommendation' => 'Recommended: 1920x500 px (JPG/WebP)',
                                            'current' => $discount['bg_image'] ?? null,
                                            'default' => $defaults['discount']['bg_image'] ?? 'assets/front/img/home-1/discount/bg-img.jpg',
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ============================== INSTRUCTORS / TEAM ============================== --}}
                    <div class="tab-pane fade" id="pane-team" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-images mr-2 text-primary"></i>Instructors Section Background</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    <div class="col-lg-12">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'team',
                                            'field' => 'bg_image',
                                            'label' => 'Instructors / Team Section Background Banner',
                                            'recommendation' => 'Recommended: 1920x600 px (JPG/WebP)',
                                            'current' => $team['bg_image'] ?? null,
                                            'default' => $defaults['team']['bg_image'] ?? 'assets/front/img/home-1/team/team-bg.jpg',
                                        ])
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ============================== TESTIMONIALS ============================== --}}
                    <div class="tab-pane fade" id="pane-testimonial" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-quote-left mr-2 text-primary"></i>Testimonial Section Content</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="testimonial_title" class="font-weight-bold">Badge / Title</label>
                                    <input type="text" id="testimonial_title" name="testimonial[title]" class="form-control"
                                        value="{{ old('testimonial.title', $testimonial['title'] ?? '') }}" placeholder="e.g. Students Reviews">
                                </div>
                                <div class="form-group">
                                    <label for="testimonial_subtitle" class="font-weight-bold">Main Heading</label>
                                    <textarea id="testimonial_subtitle" name="testimonial[subtitle]" class="form-control" rows="2"
                                        placeholder="e.g. What Students Say About Our Platform">{{ old('testimonial.subtitle', $testimonial['subtitle'] ?? '') }}</textarea>
                                </div>
                                <div class="form-row mb-0">
                                    <div class="form-group col-md-6">
                                        <label for="testimonial_cta_label" class="font-weight-bold">CTA Button Label</label>
                                        <input type="text" id="testimonial_cta_label" name="testimonial[cta_label]" class="form-control"
                                            value="{{ old('testimonial.cta_label', $testimonial['cta_label'] ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="testimonial_cta_url" class="font-weight-bold">CTA Button URL</label>
                                        <input type="text" id="testimonial_cta_url" name="testimonial[cta_url]" class="form-control"
                                            value="{{ old('testimonial.cta_url', $testimonial['cta_url'] ?? '') }}">
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ============================== BLOG ============================== --}}
                    <div class="tab-pane fade" id="pane-blog" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-newspaper mr-2 text-primary"></i>Blog Section Content</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="blog_title" class="font-weight-bold">Badge / Title</label>
                                    <input type="text" id="blog_title" name="blog[title]" class="form-control"
                                        value="{{ old('blog.title', $blog['title'] ?? '') }}" placeholder="e.g. Our Blogs">
                                </div>
                                <div class="form-group">
                                    <label for="blog_subtitle" class="font-weight-bold">Heading</label>
                                    <input type="text" id="blog_subtitle" name="blog[subtitle]" class="form-control"
                                        value="{{ old('blog.subtitle', $blog['subtitle'] ?? '') }}" placeholder="e.g. Read Our Latest Articles & News">
                                </div>
                                <div class="form-group mb-0">
                                    <label for="blog_description" class="font-weight-bold">Description</label>
                                    <textarea id="blog_description" name="blog[description]" class="form-control" rows="3">{{ old('blog.description', $blog['description'] ?? '') }}</textarea>
                                </div>
                            </div>
                        </div>
                    </div>

                    {{-- ============================== NEWSLETTER CTA ============================== --}}
                    <div class="tab-pane fade" id="pane-cta" role="tabpanel">
                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-font mr-2 text-primary"></i>Newsletter Section Content</h5>
                            </div>
                            <div class="card-body">
                                <div class="form-group">
                                    <label for="cta_heading" class="font-weight-bold">Heading</label>
                                    <input type="text" id="cta_heading" name="cta[heading]" class="form-control"
                                        value="{{ old('cta.heading', $cta['heading'] ?? '') }}">
                                </div>
                                <div class="form-group">
                                    <label for="cta_description" class="font-weight-bold">Description</label>
                                    <textarea id="cta_description" name="cta[description]" class="form-control" rows="2">{{ old('cta.description', $cta['description'] ?? '') }}</textarea>
                                </div>
                                <div class="form-row mb-0">
                                    <div class="form-group col-md-6">
                                        <label for="cta_placeholder" class="font-weight-bold">Email Input Placeholder</label>
                                        <input type="text" id="cta_placeholder" name="cta[placeholder]" class="form-control"
                                            value="{{ old('cta.placeholder', $cta['placeholder'] ?? '') }}">
                                    </div>
                                    <div class="form-group col-md-6">
                                        <label for="cta_button_label" class="font-weight-bold">Submit Button Label</label>
                                        <input type="text" id="cta_button_label" name="cta[button_label]" class="form-control"
                                            value="{{ old('cta.button_label', $cta['button_label'] ?? '') }}">
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card shadow-sm border-0 mb-4">
                            <div class="card-header bg-light">
                                <h5 class="mb-0 text-dark font-weight-bold"><i class="fas fa-images mr-2 text-primary"></i>Newsletter Background &amp; Floating Shapes</h5>
                            </div>
                            <div class="card-body">
                                <div class="row">
                                    {{-- CTA Background --}}
                                    <div class="col-lg-6 mb-4">
                                        @include('admin.frontend.settings.partials.image-field', [
                                            'section' => 'cta',
                                            'field' => 'bg_image',
                                            'label' => 'Newsletter Background Banner',
                                            'recommendation' => 'Recommended: 1920x500 px (JPG/WebP)',
                                            'current' => $cta['bg_image'] ?? null,
                                            'default' => $defaults['cta']['bg_image'] ?? 'assets/front/img/home-1/cta/cta-bg.jpg',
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
                                            'default' => $defaults['cta']['shape_1'] ?? 'assets/front/img/home-1/cta/shape-01.png',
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
                                            'default' => $defaults['cta']['shape_2'] ?? 'assets/front/img/home-1/cta/shape-02.png',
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
                                            'default' => $defaults['cta']['shape_3'] ?? 'assets/front/img/home-1/cta/shape-03.png',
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
                            <i class="fas fa-save mr-2"></i> Save Homepage Settings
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
        .feature-item-card {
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
                    text: 'Image set to default template asset. Save changes to apply.',
                    timer: 1800,
                    showConfirmButton: false
                });
            });

            // Dynamic Feature Items
            const $wrapper = $('#feature-items-wrapper');
            let nextIndex = $wrapper.find('.feature-item-card').length;

            $('#add-feature-item').on('click', function() {
                const template = `
                <div class="card feature-item-card mb-3 border">
                    <div class="card-body p-3">
                        <div class="form-row">
                            <div class="form-group col-md-3 mb-2">
                                <label class="small font-weight-bold">FontAwesome Icon</label>
                                <input type="text" name="features[items][${nextIndex}][icon]" class="form-control form-control-sm" placeholder="fa-solid fa-star">
                            </div>
                            <div class="form-group col-md-4 mb-2">
                                <label class="small font-weight-bold">Title</label>
                                <input type="text" name="features[items][${nextIndex}][title]" class="form-control form-control-sm" placeholder="e.g. Expert Mentorship">
                            </div>
                            <div class="form-group col-md-4 mb-2">
                                <label class="small font-weight-bold">Description</label>
                                <input type="text" name="features[items][${nextIndex}][description]" class="form-control form-control-sm" placeholder="e.g. Personalized 1-on-1 feedback">
                            </div>
                            <div class="col-md-1 d-flex align-items-end mb-2">
                                <button type="button" class="btn btn-sm btn-outline-danger remove-feature-item w-100" title="Remove">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </div>
                        </div>
                    </div>
                </div>`;
                $wrapper.append(template);
                nextIndex++;
            });

            $wrapper.on('click', '.remove-feature-item', function() {
                if ($wrapper.find('.feature-item-card').length <= 1) {
                    Swal.fire({
                        icon: 'info',
                        title: 'At least one feature',
                        text: 'Please keep at least one feature item.',
                    });
                    return;
                }
                $(this).closest('.feature-item-card').remove();
            });

            // Switch theme/variant URL redirect
            window.switchThemeVariant = function(queryStr) {
                const currentHash = window.location.hash || '';
                window.location.href = "{{ route('admin.frontend.home.edit') }}?" + queryStr + currentHash;
            };

            // Retain active tab on reload if anchor hash exists
            const hash = window.location.hash;
            if (hash) {
                $('#homeSettingsTabs a[href="' + hash + '"]').tab('show');
            }
            $('#homeSettingsTabs a').on('shown.bs.tab', function(e) {
                window.location.hash = e.target.hash;
            });

        })(jQuery);
    </script>
@endpush
