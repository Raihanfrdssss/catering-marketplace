<?php

namespace Tests\Feature;

use App\Models\Package;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class PackageTest extends TestCase
{
    use RefreshDatabase;

    public function test_merchant_creates_updates_and_archives_package(): void
    {
        $user = User::factory()->create(['role' => 'merchant']);
        $user->merchantProfile()->create();
        $data = ['name' => 'Paket Hemat', 'description' => 'Nasi dan lauk', 'price_per_portion' => 25000, 'active' => 1];
        $this->actingAs($user)->post('/merchant/packages', $data)->assertRedirect('/merchant/packages');
        $package = Package::firstOrFail();
        $this->get('/merchant/packages')->assertOk()->assertSee('Paket Hemat');
        $this->get('/merchant/packages/'.$package->id.'/edit')->assertOk();
        $this->patch('/merchant/packages/'.$package->id, array_merge($data, ['price_per_portion' => 30000]))->assertRedirect('/merchant/packages');
        $this->assertSame(30000, $package->fresh()->price_per_portion);
        $this->post('/merchant/packages/'.$package->id.'/archive')->assertRedirect('/merchant/packages');
        $this->assertNotNull($package->fresh()->archived_at);
        $this->assertFalse($package->fresh()->active);
        $this->patch('/merchant/packages/'.$package->id, $data)->assertSessionHasErrors('package');
        $this->assertSame(30000, $package->fresh()->price_per_portion);
        $this->assertDatabaseHas('activity_logs', ['actor_id' => $user->id, 'action' => 'package.created', 'resource_id' => $package->id]);
        $this->assertDatabaseHas('activity_logs', ['actor_id' => $user->id, 'action' => 'package.archived', 'resource_id' => $package->id]);
    }

    public function test_other_merchant_cannot_change_package(): void
    {
        $owner = User::factory()->create(['role' => 'merchant']);
        $owner->merchantProfile()->create();
        $this->actingAs($owner)->post('/merchant/packages', ['name' => 'Privat', 'description' => 'Menu', 'price_per_portion' => 10000, 'active' => 1]);
        $package = Package::firstOrFail();
        $other = User::factory()->create(['role' => 'merchant']);
        $this->actingAs($other)->get('/merchant/packages/'.$package->id.'/edit')->assertForbidden();
        $this->post('/merchant/packages/'.$package->id.'/archive')->assertForbidden();
        $this->assertNull($package->fresh()->archived_at);
    }

    public function test_invalid_price_and_customer_access_are_rejected(): void
    {
        $user = User::factory()->create(['role' => 'merchant']);
        $user->merchantProfile()->create();
        $this->actingAs($user)->post('/merchant/packages', ['name' => 'Paket', 'description' => 'Menu', 'price_per_portion' => 0, 'active' => 1])->assertSessionHasErrors('price_per_portion');
        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)->get('/merchant/packages')->assertForbidden();
    }
}
