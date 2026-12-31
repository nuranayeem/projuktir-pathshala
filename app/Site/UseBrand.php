<?php

namespace App\Site;

use App\Services\SettingsRepository;
use Illuminate\Console\Command;
use Illuminate\Support\Facades\Storage;

/* php artisan site:brand    Our name, logo and icon in the settings of the dashboard, the same as
   "Settings > Branding" and "Settings > Platform" do. The colours stay. */
class UseBrand extends Command
{
    protected $signature = 'site:brand';

    protected $description = 'Use the name and the logo of the website in the dashboard';

    public function handle(SettingsRepository $settings): int
    {
        $paths = [];
        foreach (['primary_logo_path' => 'logo-white', 'dark_logo_path' => 'logo', 'favicon_path' => 'favicon'] as $field => $name) {
            $paths[$field] = ($field === 'favicon_path' ? 'branding/favicons/' : 'branding/logos/')."projuktir-pathshala-$name.png";
            Storage::disk('public')->put($paths[$field], file_get_contents(public_path("assets/site/brand/$name.png")));
        }
        $settings->set('branding.assets', [...$settings->get('branding.assets', []), ...$paths], 'branding', 'array');
        $settings->set('platform.general', [
            ...$settings->get('platform.general', []),
            'site_name' => 'Projuktir Pathshala Institute',
            'tagline' => 'Freelancing & IT Training',
            'default_currency' => 'BDT',
        ], 'platform', 'array');
        $this->info('Done.');

        return self::SUCCESS;
    }
}
