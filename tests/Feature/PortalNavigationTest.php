<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PortalNavigationTest extends TestCase
{
    use RefreshDatabase;

    public function test_customer_navigation_exposes_customer_pages_but_not_admin_or_merchant_pages(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $this->actingAs($user)->get('/customer/dashboard')->assertOk()
            ->assertSee('href="'.route('customer.profile').'"', false)
            ->assertSee('href="'.route('customer.addresses.index').'"', false)
            ->assertDontSee('href="'.route('admin.business').'"', false)
            ->assertDontSee('href="'.route('merchant.profile').'"', false);
    }

    public function test_each_role_has_access_to_its_own_navigation(): void
    {
        foreach (['merchant' => 'merchant.profile', 'admin' => 'admin.business'] as $role => $route) {
            $user = User::factory()->create(['role' => $role]);
            $this->actingAs($user)->get('/'.$role.'/dashboard')->assertOk()->assertSee('href="'.route($route).'"', false);
        }
    }
}
