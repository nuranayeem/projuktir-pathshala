<?php

use App\Models\Menu;
use App\Models\MenuItem;
use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\Cache;

return new class extends Migration
{
    /**
     * Run the migrations.
     */
    public function up(): void
    {
        $locations = ['main-navigation', 'mobile-navigation'];

        foreach ($locations as $location) {
            $menu = Menu::where('location', $location)->first();
            if (! $menu) {
                continue;
            }

            $exists = MenuItem::where('menu_id', $menu->id)
                ->where(function ($query) {
                    $query->where('title', 'Subscriptions')
                        ->orWhere('url', 'like', '%/subscriptions%')
                        ->orWhere('route_name', 'subscriptions.index');
                })
                ->exists();

            if (! $exists) {
                MenuItem::where('menu_id', $menu->id)
                    ->where('order', '>=', 2)
                    ->increment('order');

                MenuItem::create([
                    'menu_id' => $menu->id,
                    'title' => 'Subscriptions',
                    'url' => url('/subscriptions'),
                    'route_name' => 'subscriptions.index',
                    'target' => '_self',
                    'order' => 2,
                    'is_active' => true,
                ]);
            }
        }

        Cache::forget('frontend.menus.locations');
    }

    /**
     * Reverse the migrations.
     */
    public function down(): void
    {
        $locations = ['main-navigation', 'mobile-navigation'];

        foreach ($locations as $location) {
            $menu = Menu::where('location', $location)->first();
            if (! $menu) {
                continue;
            }

            MenuItem::where('menu_id', $menu->id)
                ->where(function ($query) {
                    $query->where('title', 'Subscriptions')
                        ->orWhere('url', 'like', '%/subscriptions%')
                        ->orWhere('route_name', 'subscriptions.index');
                })
                ->delete();
        }

        Cache::forget('frontend.menus.locations');
    }
};
