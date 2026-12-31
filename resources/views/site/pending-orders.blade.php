{{-- On the pages with what is pending: the orders of the website wait on their own page. app/Site/AddPendingOrders.php --}}
<div class="alert alert-warning d-flex justify-content-between align-items-center flex-wrap" style="gap: 12px" role="status">
    <span>
        <i class="fas fa-shopping-cart mr-1"></i>
        @if ($count === null)
            {{ \App\Site\AdminLanguage::pick('ওয়েবসাইট সাড়া দিচ্ছে না, তাই ওয়েবসাইটের বাকি অর্ডার এখন দেখানো যাচ্ছে না।', 'The website does not answer, so its pending orders can not be counted right now.') }}
        @else
            {{ \App\Site\AdminLanguage::pick("ওয়েবসাইটের $count টি অর্ডার যাচাই বাকি। টাকা পেলে \"Orders\" পেজ থেকে নিশ্চিত করুন।", "$count ".($count === 1 ? 'order' : 'orders').' of the website '.($count === 1 ? 'waits' : 'wait').' for you. Confirm the payment under "Orders".') }}
        @endif
    </span>
    <a href="{{ route('admin.website.orders', 'pending') }}" class="btn btn-dark btn-sm">{{ \App\Site\AdminLanguage::pick('অর্ডার দেখুন', 'See Orders') }}</a>
</div>
