{{-- One field, like FormField.jsx of the website.
     name, label, icon; optional: type, value, hint, autocomplete, placeholder, options [value => text], accept, needed, focus --}}
@php
    $type ??= 'text';
    $needed ??= true;
    $isSecret = $type === 'password';
    $value = $isSecret || $type === 'file' ? null : old($name, $value ?? '');
    $problem = \App\Site\SignInLanguage::message($errors->first($name));
@endphp
<div class="form-field {{ $problem ? 'wrong' : '' }}">
    <label for="{{ $name }}">{{ $label }} @if ($needed)<b>*</b>@endif</label>
    <div class="form-input {{ $type === 'textarea' ? 'form-textarea' : '' }} {{ $class ?? '' }}">
        <i class="{{ $icon }}"></i>
        @if ($type === 'textarea')
            <textarea id="{{ $name }}" name="{{ $name }}" rows="3" placeholder="{{ $placeholder ?? '' }}" @required($needed)
                @if ($problem) aria-invalid="true" aria-describedby="{{ $name }}-problem" @endif>{{ $value }}</textarea>
        @elseif ($type === 'select')
            <select id="{{ $name }}" name="{{ $name }}" @required($needed)
                @if ($problem) aria-invalid="true" aria-describedby="{{ $name }}-problem" @endif>
                @foreach ($options as $key => $text)
                    <option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $text }}</option>
                @endforeach
            </select>
        @else
            <input id="{{ $name }}" name="{{ $name }}" type="{{ $type }}" @unless ($isSecret || $type === 'file') value="{{ $value }}" @endunless
                placeholder="{{ $placeholder ?? '' }}" autocomplete="{{ $autocomplete ?? 'off' }}" @required($needed) @if ($focus ?? false) autofocus @endif
                @isset($accept) accept="{{ $accept }}" @endisset @isset($inputmode) inputmode="{{ $inputmode }}" maxlength="6" @endisset
                @if ($problem) aria-invalid="true" aria-describedby="{{ $name }}-problem" @endif>
            @if ($isSecret)
                <button type="button" class="show-password" data-show-password
                    aria-label="{{ App\Site\AdminLanguage::pick('পাসওয়ার্ড দেখুন', 'Show password') }}"><i class="fa-regular fa-eye"></i></button>
            @endif
        @endif
    </div>
    @isset($hint)
        <small class="form-hint">{{ $hint }}</small>
    @endisset
    @if ($problem)
        <small class="form-error" id="{{ $name }}-problem">{{ $problem }}</small>
    @endif
</div>
