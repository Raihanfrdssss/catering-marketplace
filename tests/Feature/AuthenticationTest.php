<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AuthenticationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_and_merchant_can_register_and_are_redirected_to_their_portals(): void
    {
        foreach (['customer', 'merchant'] as $role) {
            $this->post('/register', [
                'name' => 'Pengguna', 'email' => "$role@example.test", 'role' => $role,
                'password' => 'password123', 'password_confirmation' => 'password123',
            ])->assertRedirect("/$role/dashboard");
            $this->assertAuthenticated();
            $this->assertDatabaseHas('users', ['email' => "$role@example.test", 'role' => $role]);
            if ($role === 'customer') {
                $this->assertDatabaseHas('customer_profiles', ['user_id' => auth()->id(), 'account_type' => 'individual']);
            } else {
                $this->assertDatabaseHas('merchant_profiles', ['user_id' => auth()->id(), 'operational_review_status' => 'onboarding']);
            }
            auth()->logout();
        }
    }

    public function test_public_registration_cannot_create_admin(): void
    {
        $this->post('/register', [
            'name' => 'Admin', 'email' => 'admin@example.test', 'role' => 'admin',
            'password' => 'password123', 'password_confirmation' => 'password123',
        ])->assertSessionHasErrors('role');
        $this->assertDatabaseMissing('users', ['email' => 'admin@example.test']);
    }

    public function test_user_cannot_access_another_roles_portal(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $this->actingAs($user)->get('/merchant/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/admin/dashboard')->assertForbidden();
        $this->actingAs($user)->get('/customer/dashboard')->assertOk();
    }

    public function test_login_rejects_invalid_credentials_and_logout_ends_session(): void
    {
        $user = User::factory()->create(['role' => 'customer', 'password' => 'password123']);
        $this->post('/login', ['email' => $user->email, 'password' => 'incorrect'])->assertSessionHasErrors('email');
        $this->assertGuest();
        $this->post('/login', ['email' => $user->email, 'password' => 'password123'])->assertRedirect('/customer/dashboard');
        $this->post('/logout')->assertRedirect('/login');
        $this->assertGuest();
    }
}
