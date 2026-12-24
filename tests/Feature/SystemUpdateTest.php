<?php

namespace Tests\Feature;

use App\Models\User;
use App\Services\SystemUpdateService;
use Database\Seeders\VersionUpdateSeeder;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Tests\TestCase;

class SystemUpdateTest extends TestCase
{
    protected SystemUpdateService $updateService;

    protected function setUp(): void
    {
        parent::setUp();

        Schema::dropIfExists('platform_settings');
        Schema::create('platform_settings', function ($table) {
            $table->id();
            $table->string('group')->default('general');
            $table->string('key')->unique();
            $table->string('type')->default('string');
            $table->text('payload')->nullable();
            $table->timestamps();
        });

        Schema::dropIfExists('users');
        Schema::create('users', function ($table) {
            $table->id();
            $table->string('name')->default('Test User');
            $table->string('email')->unique();
            $table->timestamp('email_verified_at')->nullable();
            $table->string('password');
            $table->string('role')->default('user');
            $table->rememberToken();
            $table->timestamps();
        });

        $this->updateService = app(SystemUpdateService::class);
    }

    protected function tearDown(): void
    {
        Schema::dropIfExists('platform_settings');
        Schema::dropIfExists('users');
        parent::tearDown();
    }



    public function test_it_detects_update_available_when_system_version_is_lower(): void
    {
        DB::table('platform_settings')->insert([
            'group' => 'general',
            'key' => 'system_version',
            'type' => 'string',
            'payload' => json_encode('1.0.0'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertEquals('1.0.0', $this->updateService->getCurrentVersion());
        $this->assertEquals(VersionUpdateSeeder::NEW_VERSION, $this->updateService->getAvailableVersion());
        $this->assertTrue($this->updateService->isUpdateAvailable());
    }

    public function test_it_detects_no_update_when_system_is_current(): void
    {
        DB::table('platform_settings')->insert([
            'group' => 'general',
            'key' => 'system_version',
            'type' => 'string',
            'payload' => json_encode(VersionUpdateSeeder::NEW_VERSION),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $this->assertEquals(VersionUpdateSeeder::NEW_VERSION, $this->updateService->getCurrentVersion());
        $this->assertFalse($this->updateService->isUpdateAvailable());
    }

    public function test_admin_is_redirected_to_updater_page_after_login_when_update_is_available(): void
    {
        DB::table('platform_settings')->insert([
            'group' => 'general',
            'key' => 'system_version',
            'type' => 'string',
            'payload' => json_encode('1.0.0'),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = User::factory()->create([
            'email' => 'admin_update_test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin_update_test@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.updater.index'));
        $this->assertAuthenticatedAs($admin);
    }

    public function test_admin_is_redirected_to_dashboard_when_no_update_is_available(): void
    {
        DB::table('platform_settings')->insert([
            'group' => 'general',
            'key' => 'system_version',
            'type' => 'string',
            'payload' => json_encode(VersionUpdateSeeder::NEW_VERSION),
            'created_at' => now(),
            'updated_at' => now(),
        ]);

        $admin = User::factory()->create([
            'email' => 'admin_noupdate_test@example.com',
            'password' => Hash::make('password123'),
            'role' => 'admin',
        ]);

        $response = $this->post('/login', [
            'email' => 'admin_noupdate_test@example.com',
            'password' => 'password123',
        ]);

        $response->assertRedirect(route('admin.dashboard'));
        $this->assertAuthenticatedAs($admin);
    }
}
