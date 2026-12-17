<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class MerchantProfileTest extends TestCase
{
    use RefreshDatabase;

    private function details(): array
    {
        return ['business_name' => 'Dapur Contoh', 'description' => 'Masakan rumahan', 'contact' => '08123456789', 'address' => 'Jalan Mawar 1', 'latitude' => '-6.2', 'longitude' => '106.8', 'minimum_portions' => 10];
    }

    public function test_merchant_can_update_only_own_profile_and_cannot_approve_it(): void
    {
        $merchant = User::factory()->create(['role' => 'merchant']);
        $other = User::factory()->create(['role' => 'merchant']);
        $data = $this->details() + ['operational_review_status' => 'approved', 'user_id' => $other->id];
        $this->actingAs($merchant)->get('/merchant/profile')->assertOk();
        $this->actingAs($merchant)->patch('/merchant/profile', $data)->assertRedirect('/merchant/profile');
        $this->assertDatabaseHas('merchant_profiles', ['user_id' => $merchant->id, 'business_name' => 'Dapur Contoh', 'operational_review_status' => 'onboarding']);
        $this->assertDatabaseMissing('merchant_profiles', ['user_id' => $other->id, 'business_name' => 'Dapur Contoh']);
    }

    public function test_merchant_profile_requires_valid_location_and_positive_minimum(): void
    {
        $merchant = User::factory()->create(['role' => 'merchant']);
        $data = array_merge($this->details(), ['latitude' => '91', 'longitude' => '181', 'minimum_portions' => 0]);
        $this->actingAs($merchant)->patch('/merchant/profile', $data)->assertSessionHasErrors(['latitude', 'longitude', 'minimum_portions']);
        $this->assertDatabaseCount('merchant_profiles', 0);
    }

    public function test_customer_cannot_access_merchant_onboarding(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)->get('/merchant/profile')->assertForbidden();
    }
}
