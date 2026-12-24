@if ($item['canHide'])
    @php($text = App\Site\AdminLanguage::pick('মুছুন', 'Delete').': '.App\Site\AdminLanguage::pick(...$item['name']))
    <button type="button" class="site-button small icon" data-delete-place title="{{ $text }}" aria-label="{{ $text }}">
        <i class="fa-solid fa-trash-can" aria-hidden="true"></i>
    </button>
@else
    <span class="site-no-delete"></span>
@endif
