<?php

namespace App\Site;

use Illuminate\Console\Command;
use Illuminate\Support\Facades\Http;

/* Once after the update to v1.25: the orders that were confirmed before get their payments too. Running it again
   adds nothing twice. A student who has never opened the dashboard gets them with the first visit */
class AddPayments extends Command
{
    protected $signature = 'site:add-payments';

    protected $description = 'Add the payments of the confirmed orders of the website';

    public function handle(): int
    {
        $before = OrderPayments::ids()->count();
        $page = 1;
        do {
            $answer = Http::baseUrl(config('website.url').'/api/admin')
                ->withHeaders(['X-Dashboard-Key' => config('website.key')])
                ->acceptJson()->timeout(30)
                ->get('/orders', ['status' => 'confirmed', 'sort' => 'oldest', 'limit' => 100, 'page' => $page])
                ->throw()->json();
            foreach ($answer['items'] as $order) {
                $student = OrderedCourses::findStudent($order['user']);
                if ($student) {
                    OrderPayments::add($student, $order);
                }
            }
        } while ($page++ < $answer['pages']);
        $this->info(OrderPayments::ids()->count() - $before.' payments added');

        return self::SUCCESS;
    }
}
