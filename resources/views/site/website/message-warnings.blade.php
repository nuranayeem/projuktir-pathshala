@use('App\Site\AdminLanguage')
@if (App\Site\Reply::isOnlyTest())
    <p class="site-warning">{{ AdminLanguage::pick(
        'এখান থেকে সত্যিকারের ইমেইল যায় না, এটি শুধু পরীক্ষার জন্য (Settings > SMTP)।',
        'No real email leaves this place, it is only for tests (Settings > SMTP).',
    ) }}</p>
@endif
@if ($isLate)
    <p class="site-warning">{{ AdminLanguage::pick(
        'শিডিউলের একটি উত্তর সময়মতো যায়নি। সার্ভারের টাইমার (cron job) চালু আছে কি না দেখুন, অথবা উত্তরটি খুলে এখনই পাঠান।',
        'A scheduled reply did not leave in time. Check the timer (cron job) of the server, or open the reply and send it now.',
    ) }}</p>
@endif
