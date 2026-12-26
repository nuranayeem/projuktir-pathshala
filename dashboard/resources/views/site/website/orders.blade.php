@use('App\Site\AdminLanguage')
@extends('site.website.layout', ['heading' => AdminLanguage::pick('ওয়েবসাইটের অর্ডার', 'Orders of the website')])

@section('main-content')
    <nav class="site-tabs">
        @foreach (App\Site\OrderController::STATUSES as $id => $name)
            <a href="{{ route('admin.website.orders', $id) }}" @if ($id === $status) class="active" aria-current="page" @endif>{{ AdminLanguage::pick(...$name) }}</a>
        @endforeach
    </nav>

    @forelse ($orders as $order)
        <article class="site-order">
            <div>
                <b>{{ $order['name'] }}</b>
                <small>{{ $order['phone'] }}</small>
                <small>{{ $order['number'] }}, {{ $time($order['createdAt']) }}</small>
            </div>
            <div>
                @foreach ($order['items'] as $item)
                    <span>{{ $item['title'] }}</span>
                    <small>{{ ['online' => AdminLanguage::pick('অনলাইন', 'Online'), 'offline' => AdminLanguage::pick('অফলাইন', 'Offline'), 'recorded' => AdminLanguage::pick('রেকর্ডেড', 'Recorded')][$item['mode']] ?? $item['mode'] }}</small>
                @endforeach
            </div>
            <div>
                <b>৳{{ number_format($order['total']) }}</b>
                @if (isset($order['payment']))
                    <small>{{ ucfirst($order['payment']['method']) }} {{ $order['payment']['sender'] }}</small>
                    <small>TrxID: {{ $order['payment']['transactionId'] }}</small>
                @else
                    <small>{{ AdminLanguage::pick('ফ্রি', 'Free') }}</small>
                @endif
            </div>
            <form method="POST" action="{{ route('admin.website.orders.update', $order['id'] ?? $order['_id']) }}">
                @csrf
                @method('PUT')
                @if ($status !== 'confirmed')
                    <button name="status" value="confirmed" class="site-button small main">{{ AdminLanguage::pick('নিশ্চিত করুন', 'Confirm') }}</button>
                @endif
                @if ($status !== 'cancelled')
                    <button name="status" value="cancelled" class="site-button small">{{ AdminLanguage::pick('বাতিল', 'Cancel') }}</button>
                @endif
            </form>
        </article>
    @empty
        <p class="site-nothing">{{ AdminLanguage::pick('এখানে কোনো অর্ডার নেই।', 'No orders here.') }}</p>
    @endforelse

    @if ($pages > 1)
        <nav class="site-tabs">
            @for ($number = 1; $number <= $pages; $number++)
                <a href="{{ route('admin.website.orders', ['status' => $status, 'page' => $number]) }}" @if ($number === $page) class="active" aria-current="page" @endif>{{ $number }}</a>
            @endfor
        </nav>
    @endif
@endsection
