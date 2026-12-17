<?php

namespace Tests\Feature;

use App\Models\User;
use Database\Seeders\DatabaseSeeder;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class AdminSeederTest extends TestCase
{
    use RefreshDatabase;

    public function test_seeder_requires_explicit_credentials_and_does_not_create_demo_user(): void
    {
        config(['kami.admin.email' => null, 'kami.admin.password' => null]);
        $this->seed(DatabaseSeeder::class);
        $this->assertDatabaseCount('users', 0);
    }

    public function test_seeder_creates_only_one_admin_and_does_not_overwrite_existing_user(): void
    {
        config(['kami.admin.name' => 'Administrator', 'kami.admin.email' => 'admin@example.test', 'kami.admin.password' => 'secure-password123']);
        $this->seed(DatabaseSeeder::class);
        $admin = User::where('email', 'admin@example.test')->firstOrFail();
        $this->assertSame('admin', $admin->role);
        $this->assertTrue(Hash::check('secure-password123', $admin->password));
        config(['kami.admin.password' => 'different-password123']);
        $this->seed(DatabaseSeeder::class);
        $this->assertDatabaseCount('users', 1);
        $this->assertTrue(Hash::check('secure-password123', $admin->fresh()->password));
    }
}
