@use('App\Site\AdminLanguage')
@php([$start, $end, $time] = [App\Site\Batch::dateText($batch->starts_on), App\Site\Batch::dateText($batch->ends_on), $batch->time()])
<b>{{ AdminLanguage::pick(...App\Site\Batch::MODES[$batch->mode]) }}</b>
<small>{{ $start ? AdminLanguage::pick($start['bn'], $start['en']).($end ? ' – '.AdminLanguage::pick($end['bn'], $end['en']) : '') : AdminLanguage::pick('তারিখ দেওয়া হয়নি', 'No dates yet') }}</small>
@if ($time)
    <small>{{ AdminLanguage::pick($time['bn'], $time['en']) }}</small>
@endif
