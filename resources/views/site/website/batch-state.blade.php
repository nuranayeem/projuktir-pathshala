@php($batchState = $batch->state())
<span class="site-order-status batch-{{ $batchState }}">{{ App\Site\AdminLanguage::pick(...App\Site\Batch::STATES[$batchState]) }}</span>
@if ($batch->isFull() && in_array($batchState, ['open', 'upcoming'], true))
    <span class="site-order-status cancelled">{{ App\Site\AdminLanguage::pick('আসন শেষ', 'Full') }}</span>
@endif
