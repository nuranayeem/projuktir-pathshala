@use('App\Site\AdminLanguage')
@extends('site.website.layout', ['heading' => $name])

@section('path')
    <div class="breadcrumb-item"><a href="{{ route('admin.website.details.index', $type) }}">{{ AdminLanguage::pick(...$settings['name']) }}</a></div>
@endsection

@section('main-content')
    <form method="POST" action="{{ route('admin.website.details.update', [$type, $id]) }}" class="card">
        @csrf
        @method('PUT')
        <div class="card-body">
            <p class="site-note">{{ AdminLanguage::pick(...$settings['note']) }}</p>

            <div class="row">
                @foreach ($settings['fields'] as $field => $about)
                    @php
                        $kind = $about['kind'];
                        $value = old("site.$field", $saved[$field] ?? '');
                        $isLong = in_array($kind, ['textarea', 'html', 'lines'], true);
                        $hint = isset($about['hint']) ? AdminLanguage::pick(...$about['hint']) : '';
                        if ($kind === 'lines') {
                            $hint = trim(AdminLanguage::pick('প্রতি লাইনে একটি।', 'One on each line.')." $hint");
                        }
                    @endphp
                    <div class="form-group {{ $isLong ? 'col-12' : 'col-md-6' }}">
                        <label for="site_{{ $field }}">{{ AdminLanguage::pick(...$about['label']) }}</label>

                        @if ($kind === 'select')
                            <select id="site_{{ $field }}" name="site[{{ $field }}]" class="form-control">
                                <option value="">{{ AdminLanguage::pick('বেছে নিন', 'Choose') }}</option>
                                @foreach ($choices[$field] as $key => $text)
                                    <option value="{{ $key }}" @selected((string) $value === (string) $key)>{{ $text }}</option>
                                @endforeach
                            </select>
                        @elseif ($isLong)
                            <textarea id="site_{{ $field }}" name="site[{{ $field }}]" rows="4"
                                class="form-control {{ $kind === 'html' ? 'site-html' : 'site-long' }}">{{ $value }}</textarea>
                        @else
                            <input id="site_{{ $field }}" name="site[{{ $field }}]" type="{{ $kind }}" value="{{ $value }}"
                                @if ($kind === 'number') min="0" step="any" @endif class="form-control">
                        @endif

                        @if ($hint)
                            <small class="form-text text-muted">{{ $hint }}</small>
                        @endif
                    </div>
                @endforeach
            </div>
        </div>
        <div class="card-footer site-actions">
            <a href="{{ route($settings['edit'], $id) }}" class="btn btn-outline-secondary">{{ AdminLanguage::pick('নাম, ছবি ও মূল তথ্য বদলান', 'Change the name, picture and main fields') }}</a>
            <button type="submit" class="btn btn-primary">{{ AdminLanguage::pick('সেভ করুন', 'Save') }}</button>
        </div>
    </form>
@endsection

@push('scripts')
    <script>
        $('.site-html').summernote({
            height: 260,
            toolbar: [['style', ['style', 'bold', 'italic']], ['para', ['ul', 'ol']], ['insert', ['link', 'hr']], ['view', ['codeview']]],
        });
    </script>
@endpush
