<?php

namespace App\Site;

use App\Services\SettingsRepository;
use Database\Seeders\PlatformSettingSeeder;

/* `php artisan db:seed` of a new installation gives the teachers 80%. Our start is 15%: TeacherShare.php */
class PlatformSettings extends PlatformSettingSeeder
{
    public function run(): void
    {
        parent::run();
        TeacherShare::setStart(app(SettingsRepository::class));
    }
}
