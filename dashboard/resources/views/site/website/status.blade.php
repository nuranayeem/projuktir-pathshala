{{-- Two marks: the ticked one counts. A list or a needed page has none --}}
@if ($item['canHide'])
    <span class="site-status-choice" role="radiogroup" aria-label="{{ App\Site\AdminLanguage::pick('স্ট্যাটাস', 'Status').': '.App\Site\AdminLanguage::pick(...$item['name']) }}">
        @foreach (['live' => ['চালু', 'Live'], 'hidden' => ['হাইড', 'Hidden']] as $status => $text)
            <label>
                <input type="radio" name="status-{{ $place }}" value="{{ $status }}" @checked($item['status'] === $status) data-status>
                <i class="fa-solid fa-circle-check" aria-hidden="true"></i>
                {{ App\Site\AdminLanguage::pick(...$text) }}
            </label>
        @endforeach
    </span>
@else
    <span class="site-status-choice always">{{ App\Site\AdminLanguage::pick('সবসময় চালু', 'Always live') }}</span>
@endif
