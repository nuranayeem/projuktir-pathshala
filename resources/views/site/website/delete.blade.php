@if ($item['canHide'])
    @php($text = App\Site\AdminLanguage::pick('মুছুন', 'Delete').': '.App\Site\AdminLanguage::pick(...$item['name']))
    <button type="button" class="site-button small icon" data-delete-place title="{{ $text }}" aria-label="{{ $text }}">
        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
    </button>
@else
    {{-- In the place of the button, so the buttons of all lines are below each other --}}
    @php($text = App\Site\AdminLanguage::pick('ওয়েবসাইটের জন্য দরকার, মোছা যায় না', 'The website needs it, it can not be deleted'))
    <span class="site-no-delete" title="{{ $text }}"><i class="fa-solid fa-lock" aria-hidden="true"></i></span>
@endif
