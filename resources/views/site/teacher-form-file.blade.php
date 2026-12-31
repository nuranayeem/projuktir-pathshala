{{-- One file of the form in teacher-application.blade.php: $key, $file from TeacherForm::files(), $help, $wide, $mark (in place of "optional") --}}
@php($sent = $form?->fileOf($key))
<div class="{{ empty($wide) ? 'col-md-6' : 'col-12' }}" data-file="{{ $key }}" @if ($file['for']) data-for="{{ $file['for'] }}" @endif>
    <label for="file_{{ $key }}" class="form-label fw-semibold">
        {{ $file['title'] }}
        @if ($file['isRequired'])<span class="text-danger" title="Required">*</span>@else<small class="text-muted fw-normal">({{ $mark ?? 'optional' }})</small>@endif
    </label>
    <input type="file" id="file_{{ $key }}" class="form-control" @if ($key !== 'video') name="files[{{ $key }}]" @endif
        accept="{{ ['selfie' => 'image/jpeg,image/png', 'video' => 'video/mp4,video/quicktime,.mp4,.mov'][$key] ?? '.jpg,.jpeg,.png,.pdf,.doc,.docx' }}">
    @isset($help)<small class="text-muted d-block">{{ $help }}</small>@endisset
    @if ($sent)<small class="text-success d-block">Sent before: {{ $sent['name'] }}. Choose a file only to change it.</small>@endif
    <div class="invalid-feedback" data-error="{{ $key === 'video' ? 'video' : "files.$key" }}"></div>
</div>
