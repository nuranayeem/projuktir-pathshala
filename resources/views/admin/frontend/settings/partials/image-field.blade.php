@php
    $previewTargetId = 'preview_' . $section . '_' . $field;
    $resolvedUrl = frontend_media($current ?? null, $default ?? null);
    $defaultAssetUrl = !empty($default) ? (Str::startsWith($default, ['http://', 'https://']) ? $default : asset($default)) : '#';
@endphp

<div class="card border image-field-card shadow-none h-100 mb-0">
    <div class="card-header bg-white py-2 px-3 d-flex justify-content-between align-items-center">
        <label class="font-weight-bold mb-0 text-dark small">{{ $label }}</label>
        @if(!empty($recommendation))
            <span class="badge badge-light text-muted font-weight-normal border" style="font-size: 11px;">
                {{ $recommendation }}
            </span>
        @endif
    </div>
    <div class="card-body p-3">
        <div class="image-preview-box mb-3">
            <img id="{{ $previewTargetId }}" src="{{ $resolvedUrl }}" alt="{{ $label }}">
        </div>

        <div class="form-group mb-2">
            <div class="custom-file">
                <input type="file" 
                       name="{{ $section }}[{{ $field }}_file]" 
                       class="custom-file-input homepage-image-input" 
                       id="file_{{ $section }}_{{ $field }}"
                       data-preview-target="{{ $previewTargetId }}"
                       accept="image/png,image/jpeg,image/webp,image/svg+xml,image/gif">
                <label class="custom-file-label text-truncate" for="file_{{ $section }}_{{ $field }}">Choose new file...</label>
            </div>
        </div>

        <!-- Hidden input storing current path value & remove flag -->
        <input type="hidden" name="{{ $section }}[{{ $field }}]" class="homepage-image-text" value="{{ $current ?? '' }}">
        <input type="hidden" name="{{ $section }}[{{ $field }}_remove]" class="remove-image-flag" value="0">

        <div class="d-flex justify-content-between align-items-center mt-2">
            <small class="text-muted text-truncate mr-2" style="max-width: 65%;" title="{{ $current ? $current : 'Using default asset' }}">
                <i class="fas fa-file-image mr-1"></i>
                {{ $current ? basename($current) : 'Default template asset' }}
            </small>
            <button type="button" 
                    class="btn btn-sm btn-outline-secondary btn-reset-image py-0 px-2" 
                    style="font-size: 11px;"
                    data-preview-target="{{ $previewTargetId }}" 
                    data-default-url="{{ $defaultAssetUrl }}"
                    title="Reset to default theme asset">
                <i class="fas fa-undo mr-1"></i> Reset
            </button>
        </div>
    </div>
</div>
