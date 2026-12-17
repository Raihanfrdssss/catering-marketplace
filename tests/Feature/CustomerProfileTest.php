<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class CustomerProfileTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_can_update_own_profile_without_changing_role(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $this->actingAs($user)->patch('/customer/profile', [
            'name' => 'Nama Baru', 'email' => 'baru@example.test', 'telephone' => '08123456789', 'role' => 'admin',
        ])->assertRedirect('/customer/profile');
        $this->assertDatabaseHas('users', ['id' => $user->id, 'name' => 'Nama Baru', 'email' => 'baru@example.test', 'role' => 'customer']);
        $this->assertDatabaseHas('customer_profiles', ['user_id' => $user->id, 'telephone' => '08123456789', 'account_type' => 'individual']);
    }

    public function test_customer_cannot_use_another_users_email(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create();
        $this->actingAs($user)->patch('/customer/profile', ['name' => 'Nama', 'email' => $other->email])->assertSessionHasErrors('email');
        $this->assertNotEquals($other->email, $user->fresh()->email);
    }

    public function test_customer_can_change_password_only_with_current_password(): void
    {
        $user = User::factory()->create(['role' => 'customer', 'password' => 'old-password123']);
        $this->actingAs($user)->put('/customer/password', ['current_password' => 'wrong', 'password' => 'new-password123', 'password_confirmation' => 'new-password123'])->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('old-password123', $user->fresh()->password));
        $this->actingAs($user)->put('/customer/password', ['current_password' => 'old-password123', 'password' => 'new-password123', 'password_confirmation' => 'new-password123'])->assertRedirect('/customer/profile');
        $this->assertTrue(Hash::check('new-password123', $user->fresh()->password));
    }

    public function test_merchant_cannot_access_customer_profile(): void
    {
        $user = User::factory()->create(['role' => 'merchant']);
        $this->actingAs($user)->get('/customer/profile')->assertForbidden();
    }
}
