<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class CustomerAddressTest extends TestCase
{
    use RefreshDatabase;

    public function test_individual_can_add_and_update_a_delivery_address(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $this->actingAs($user)->get('/customer/addresses')->assertOk();
        $this->actingAs($user)->post('/customer/addresses', ['label' => 'Rumah', 'full_address' => 'Jalan Mawar 1'])->assertRedirect('/customer/addresses');
        $id = \DB::table('customer_addresses')->where('user_id', $user->id)->value('id');
        $this->actingAs($user)->get('/customer/addresses/'.$id.'/edit')->assertOk();
        $this->actingAs($user)->patch('/customer/addresses/'.$id, ['label' => 'Rumah baru', 'full_address' => 'Jalan Melati 2'])->assertRedirect('/customer/addresses');
        $this->assertDatabaseHas('customer_addresses', ['id' => $id, 'user_id' => $user->id, 'full_address' => 'Jalan Melati 2']);
    }

    public function test_individual_cannot_add_a_second_address(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $this->actingAs($user)->post('/customer/addresses', ['label' => 'Rumah', 'full_address' => 'Alamat pertama']);
        $this->actingAs($user)->post('/customer/addresses', ['label' => 'Kantor', 'full_address' => 'Alamat kedua'])->assertSessionHasErrors('address');
        $this->assertDatabaseCount('customer_addresses', 1);
    }

    public function test_customer_cannot_view_or_change_another_customers_address(): void
    {
        $owner = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $this->actingAs($owner)->post('/customer/addresses', ['label' => 'Rumah', 'full_address' => 'Alamat pribadi']);
        $id = \DB::table('customer_addresses')->where('user_id', $owner->id)->value('id');
        $this->actingAs($other)->get('/customer/addresses/'.$id.'/edit')->assertForbidden();
        $this->actingAs($other)->patch('/customer/addresses/'.$id, ['label' => 'Lain', 'full_address' => 'Diubah'])->assertForbidden();
        $this->assertDatabaseHas('customer_addresses', ['id' => $id, 'full_address' => 'Alamat pribadi']);
    }

    public function test_coordinates_must_be_valid_and_supplied_together(): void
    {
        $user = User::factory()->create(['role' => 'customer']);
        $this->actingAs($user)->post('/customer/addresses', ['label' => 'Rumah', 'full_address' => 'Jalan Mawar', 'latitude' => 91, 'longitude' => 181])->assertSessionHasErrors(['latitude', 'longitude']);
        $this->actingAs($user)->post('/customer/addresses', ['label' => 'Rumah', 'full_address' => 'Jalan Mawar', 'latitude' => -6.2])->assertSessionHasErrors('longitude');
        $this->assertDatabaseCount('customer_addresses', 0);
    }
}
