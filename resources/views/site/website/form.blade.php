{{-- The editor fills this form (public/assets/site/editor.js) --}}
@use('App\Site\AdminLanguage')

<form class="card site-form" data-site-editor novalidate>
    <div class="card-body">
        <p class="site-note">{{ AdminLanguage::pick(
            'প্রতিটি লেখা দুই ভাষায় আছে: আগে English, পরে বাংলা। দুটোই বদলান।',
            'Every text has two languages, English first and then Bangla. Change both.',
        ) }}</p>
        <div data-site-fields></div>
    </div>
    <div class="card-footer site-actions">
        <span class="site-status" role="status" data-site-status></span>
        <a href="{{ $address }}" target="_blank" class="btn btn-outline-secondary">
            <i class="fas fa-external-link-alt"></i> {{ AdminLanguage::pick('ওয়েবসাইটে দেখুন', 'See on the website') }}
        </a>
        @if ($canReset ?? false)
            <button type="button" class="btn btn-outline-danger" data-site-reset>{{ AdminLanguage::pick('প্রথম অবস্থায় ফিরুন', 'Back to the first content') }}</button>
        @endif
        <button type="submit" class="btn btn-primary">{{ AdminLanguage::pick('সেভ করুন', 'Save') }}</button>
    </div>
</form>

<div class="card">
    <div class="card-header">
        <h4>{{ AdminLanguage::pick('ওয়েবসাইটে এখন যেমন দেখাচ্ছে', 'How the website looks now') }}</h4>
    </div>
    <iframe class="site-preview" data-site-preview src="{{ $address }}" loading="lazy"
        title="{{ AdminLanguage::pick('ওয়েবসাইট', 'The website') }}"></iframe>
</div>

<script type="application/json" id="site-editor-data">{!! json_encode($editor, JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) !!}</script>
