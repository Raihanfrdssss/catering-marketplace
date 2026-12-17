<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Hash;
use Tests\TestCase;

class MerchantPasswordTest extends TestCase
{
    use RefreshDatabase;

    public function test_merchant_changes_password_only_after_confirming_current_password(): void
    {
        $user = User::factory()->create(['role' => 'merchant', 'password' => 'old-password123']);
        $this->actingAs($user)->put('/merchant/password', ['current_password' => 'wrong', 'password' => 'new-password123', 'password_confirmation' => 'new-password123'])->assertSessionHasErrors('current_password');
        $this->assertTrue(Hash::check('old-password123', $user->fresh()->password));
        $this->actingAs($user)->put('/merchant/password', ['current_password' => 'old-password123', 'password' => 'new-password123', 'password_confirmation' => 'new-password123'])->assertRedirect('/merchant/profile');
        $this->assertTrue(Hash::check('new-password123', $user->fresh()->password));
    }

    public function test_customer_cannot_use_merchant_password_route(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $this->actingAs($user)->put('/merchant/password', [])->assertForbidden();
    }
}
