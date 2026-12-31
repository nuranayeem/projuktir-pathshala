@use('App\Site\AdminLanguage')
@extends('site.website.layout', ['heading' => AdminLanguage::pick('ওয়েবসাইটের অর্ডার', 'Orders of the website')])

@section('main-content')
    {{-- A new search looks in the orders of every status --}}
    <form method="GET" action="{{ route('admin.website.orders', 'all') }}" class="site-top site-order-search" role="search">
        <label class="site-find">
            <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
            <input type="search" name="search" value="{{ $search }}" maxlength="100"
                placeholder="{{ AdminLanguage::pick('অর্ডার আইডি, শিক্ষার্থী, ফোন বা কোর্স', 'Order ID, student, phone or course') }}"
                aria-label="{{ AdminLanguage::pick('অর্ডার খুঁজুন', 'Search orders') }}">
        </label>
        <input type="hidden" name="sort" value="{{ $sort }}">
        <input type="hidden" name="limit" value="{{ $limit }}">
        <button class="site-button main">{{ AdminLanguage::pick('খুঁজুন', 'Search') }}</button>
        @if ($search !== '')
            <a href="{{ route('admin.website.orders') }}" class="site-button">{{ AdminLanguage::pick('মুছুন', 'Clear') }}</a>
        @endif
    </form>

    <div class="site-order-bar">
        <nav class="site-tabs">
            @foreach (App\Site\OrderController::STATUSES + ['all' => ['সব', 'All']] as $id => $name)
                <a href="{{ route('admin.website.orders', ['status' => $id, ...$choice]) }}" @if ($id === $status) class="active" aria-current="page" @endif>{{ AdminLanguage::pick(...$name) }}</a>
            @endforeach
        </nav>

        <form method="GET" action="{{ route('admin.website.orders', $status) }}" class="site-order-choice">
            @if ($search !== '')
                <input type="hidden" name="search" value="{{ $search }}">
            @endif
            <label>
                {{ AdminLanguage::pick('সাজান', 'Sort') }}
                <select name="sort" onchange="this.form.submit()">
                    @foreach (App\Site\OrderController::SORTS as $id => $name)
                        <option value="{{ $id }}" @selected($id === $sort)>{{ AdminLanguage::pick(...$name) }}</option>
                    @endforeach
                </select>
            </label>
            <label>
                {{ AdminLanguage::pick('প্রতি পেজে', 'Per page') }}
                <select name="limit" onchange="this.form.submit()">
                    @foreach (App\Site\OrderController::PAGE_SIZES as $size)
                        <option value="{{ $size }}" @selected($size === $limit)>{{ $size }}</option>
                    @endforeach
                </select>
            </label>
            <noscript><button class="site-button small">OK</button></noscript>
        </form>
    </div>

    @forelse ($orders as $order)
        @php($orderStatus = $order['status'] ?? $status)
        <article class="site-order">
            <div>
                <span class="site-order-id">{{ AdminLanguage::pick('অর্ডার আইডি', 'Order ID') }}: <strong>{{ $order['number'] }}</strong></span>
                <span class="site-order-status {{ $orderStatus }}">{{ AdminLanguage::pick(...(App\Site\OrderController::STATUSES[$orderStatus] ?? [$orderStatus, $orderStatus])) }}</span>
                <b>{{ $order['name'] }}</b>
                <small>{{ $order['phone'] }}</small>
                <small>{{ $time($order['createdAt']) }}</small>
            </div>
            <div>
                @foreach ($order['items'] as $item)
                    <span>{{ $item['title'] }}</span>
                    <small>{{ ['online' => AdminLanguage::pick('অনলাইন', 'Online'), 'offline' => AdminLanguage::pick('অফলাইন', 'Offline'), 'recorded' => AdminLanguage::pick('রেকর্ডেড', 'Recorded')][$item['mode']] ?? $item['mode'] }}{{ isset($item['batch']) ? ' · '.$item['batch'] : '' }}</small>
                @endforeach
            </div>
            <div>
                <b>৳{{ number_format($order['total']) }}</b>
                @if (isset($order['payment']))
                    <small>{{ ['cash' => AdminLanguage::pick('ক্যাশ পেমেন্ট', 'Cash payment'), 'eps' => 'EPS', 'bkash' => 'bKash'][$order['payment']['method']] ?? ucfirst($order['payment']['method']) }} {{ $order['payment']['sender'] ?? '' }}</small>
                    @if (($order['payment']['mode'] ?? '') === 'sandbox')
                        <small><span class="badge badge-warning">{{ AdminLanguage::pick('টেস্ট, আসল টাকা নয়', 'Test, no real money') }}</span></small>
                    @endif
                    @isset($order['payment']['transactionId'])
                        <small>TrxID: {{ $order['payment']['trxId'] ?? $order['payment']['transactionId'] }}</small>
                    @endisset
                    @isset($order['payment']['paidAt'])
                        <small>{{ AdminLanguage::pick('টাকা পাওয়া গেছে, যাচাই করা', 'Paid, checked with '.($order['payment']['method'] === 'bkash' ? 'bKash' : 'EPS')) }}: {{ $time($order['payment']['paidAt']) }}</small>
                    @endisset
                @else
                    <small>{{ AdminLanguage::pick('ফ্রি', 'Free') }}</small>
                @endif
            </div>
            <form method="POST" action="{{ route('admin.website.orders.update', $order['id'] ?? $order['_id']) }}">
                @csrf
                @method('PUT')
                @if ($orderStatus !== 'confirmed')
                    <button name="status" value="confirmed" class="site-button small main">{{ AdminLanguage::pick('নিশ্চিত করুন', 'Confirm') }}</button>
                @endif
                @if ($orderStatus !== 'cancelled')
                    <button name="status" value="cancelled" class="site-button small">{{ AdminLanguage::pick('বাতিল', 'Cancel') }}</button>
                @endif
            </form>
        </article>
    @empty
        <p class="site-nothing">{{ $search === '' ? AdminLanguage::pick('এখানে কোনো অর্ডার নেই।', 'No orders here.') : AdminLanguage::pick('এই নামে কোনো অর্ডার পাওয়া যায়নি।', 'No order was found.') }}</p>
    @endforelse

    @if ($orders !== [])
        <div class="site-order-bar">
            <p class="site-order-count">
                @php($last = $first + count($orders) - 1)
                {{ AdminLanguage::pick("মোট {$total}টির মধ্যে {$first}–{$last}", "Showing {$first}–{$last} of {$total}") }}
            </p>
            @if ($pages > 1)
                <nav class="site-tabs" aria-label="{{ AdminLanguage::pick('পেজ', 'Pages') }}">
                    @foreach ($numbers as $number)
                        @if ($number === null)
                            <span>…</span>
                        @else
                            <a href="{{ route('admin.website.orders', ['status' => $status, ...$choice, 'page' => $number]) }}" @if ($number === $page) class="active" aria-current="page" @endif>{{ $number }}</a>
                        @endif
                    @endforeach
                </nav>
            @endif
        </div>
    @endif
@endsection
