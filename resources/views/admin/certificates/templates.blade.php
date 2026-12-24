@extends('layouts.admin')

@section('title', 'Certificate Templates')

@section('breadcrumb')
    <div class="section-header-breadcrumb">
        <div class="breadcrumb-item"><a href="{{ route('admin.dashboard') }}">Dashboard</a></div>
        <div class="breadcrumb-item"><a href="{{ route('admin.certificates.index') }}">Certificates</a></div>
        <div class="breadcrumb-item">Templates</div>
    </div>
@endsection

@section('main-content')
    <div class="row mb-4">
        <div class="col-12 d-flex justify-content-between align-items-center">
            <div>
                <h4 class="mb-1 text-dark">Certificate Templates</h4>
                <p class="text-muted mb-0">Design and manage customized certificate templates with dynamic drag-and-drop elements.</p>
            </div>
            @can('certificates.manage')
                <div>
                    <a href="{{ route('admin.certificates.builder.create') }}" class="btn btn-primary btn-lg shadow-sm">
                        <i class="fas fa-plus-circle mr-1"></i> Create New Template
                    </a>
                </div>
            @endcan
        </div>
    </div>

    @if (session('success'))
        <div class="alert alert-success alert-dismissible show fade">
            <div class="alert-body">
                <button class="close" data-dismiss="alert"><span>&times;</span></button>
                <i class="fas fa-check-circle mr-2"></i> {{ session('success') }}
            </div>
        </div>
    @endif

    @if ($errors->any())
        <div class="alert alert-danger alert-dismissible show fade">
            <div class="alert-body">
                <button class="close" data-dismiss="alert"><span>&times;</span></button>
                @foreach ($errors->all() as $error)
                    <div><i class="fas fa-exclamation-triangle mr-2"></i> {{ $error }}</div>
                @endforeach
            </div>
        </div>
    @endif

    <div class="row">
        @forelse ($templates as $tmpl)
            <div class="col-12 col-md-6 col-lg-4 mb-4">
                <div class="card h-100 shadow-sm border {{ $tmpl->is_default ? 'border-primary' : '' }}">
                    <div class="card-header bg-light d-flex justify-content-between align-items-center py-2 px-3">
                        <h6 class="mb-0 text-truncate font-weight-bold" title="{{ $tmpl->title }}">
                            {{ $tmpl->title }}
                        </h6>
                        @if ($tmpl->is_default)
                            <span class="badge badge-primary"><i class="fas fa-star mr-1"></i> Default</span>
                        @endif
                    </div>

                    <div class="position-relative bg-dark d-flex align-items-center justify-content-center" style="height: 190px; overflow: hidden;">
                        @php
                            $bg = $tmpl->background_image;
                            if (!empty($bg)) {
                                if (str_starts_with($bg, 'storage/')) {
                                    $bgImg = asset($bg);
                                } elseif (file_exists(public_path($bg))) {
                                    $bgImg = asset($bg);
                                } else {
                                    $bgImg = asset('assets/front/img/certificate.png');
                                }
                            } else {
                                $bgImg = asset('assets/front/img/certificate.png');
                            }
                        @endphp
                        <img src="{{ $bgImg }}" alt="{{ $tmpl->title }}" class="img-fluid" style="max-height: 100%; object-fit: contain;">
                        
                        <div class="position-absolute" style="top: 10px; right: 10px;">
                            <span class="badge badge-dark text-uppercase shadow-sm">
                                {{ $tmpl->page_orientation ?? 'Landscape' }}
                            </span>
                        </div>
                    </div>

                    <div class="card-body p-3">
                        <div class="d-flex justify-content-between text-muted small mb-2">
                            <span><i class="fas fa-ruler-combined mr-1"></i> {{ $tmpl->page_width ?? 279.1 }} × {{ $tmpl->page_height ?? 210 }} mm</span>
                            <span><i class="fas fa-clock mr-1"></i> {{ $tmpl->updated_at?->diffForHumans() }}</span>
                        </div>
                        <div class="text-muted small">
                            <i class="fas fa-cubes mr-1"></i> {{ count($tmpl->layout_data['elements'] ?? []) }} interactive elements
                        </div>
                    </div>

                    <div class="card-footer bg-white border-top p-3">
                        <div class="d-flex justify-content-between align-items-center">
                            @can('certificates.manage')
                                <a href="{{ route('admin.certificates.builder', $tmpl->id) }}" class="btn btn-primary btn-sm flex-fill mr-1">
                                    <i class="fas fa-paint-brush mr-1"></i> Edit Builder
                                </a>

                                <div class="dropdown">
                                    <button class="btn btn-outline-secondary btn-sm dropdown-toggle" type="button" data-toggle="dropdown">
                                        <i class="fas fa-ellipsis-v"></i>
                                    </button>
                                    <div class="dropdown-menu dropdown-menu-right">
                                        @if (!$tmpl->is_default)
                                            <form action="{{ route('admin.certificates.set-default', $tmpl->id) }}" method="POST">
                                                @csrf
                                                <button type="submit" class="dropdown-item">
                                                    <i class="fas fa-check text-success mr-2"></i> Set as Default
                                                </button>
                                            </form>
                                        @endif

                                        <form action="{{ route('admin.certificates.duplicate', $tmpl->id) }}" method="POST">
                                            @csrf
                                            <button type="submit" class="dropdown-item">
                                                <i class="fas fa-copy text-info mr-2"></i> Duplicate
                                            </button>
                                        </form>

                                        @if (!$tmpl->is_default && count($templates) > 1)
                                            <div class="dropdown-divider"></div>
                                            <form action="{{ route('admin.certificates.destroy', $tmpl->id) }}" method="POST" onsubmit="return confirm('Are you sure you want to delete this certificate template?');">
                                                @csrf
                                                @method('DELETE')
                                                <button type="submit" class="dropdown-item text-danger">
                                                    <i class="fas fa-trash-alt mr-2"></i> Delete
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                </div>
                            @else
                                <span class="badge badge-light">Read Only</span>
                            @endcan
                        </div>
                    </div>
                </div>
            </div>
        @empty
            <div class="col-12">
                <div class="card text-center p-5">
                    <i class="fas fa-certificate fa-3x text-muted mb-3"></i>
                    <h4>No Certificate Templates Found</h4>
                    <p class="text-muted">Create your first drag-and-drop certificate template to get started.</p>
                    @can('certificates.manage')
                        <div>
                            <a href="{{ route('admin.certificates.builder.create') }}" class="btn btn-primary">
                                <i class="fas fa-plus mr-1"></i> Create Template
                            </a>
                        </div>
                    @endcan
                </div>
            </div>
        @endforelse
    </div>
@endsection
