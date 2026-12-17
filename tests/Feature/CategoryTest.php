<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\DB;
use Tests\TestCase;

class CategoryTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_create_update_and_deactivate_global_category(): void
    {
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post('/admin/categories', ['name' => 'Masakan Jawa', 'slug' => 'masakan-jawa', 'active' => 1])->assertRedirect('/admin/categories');
        $id = DB::table('categories')->value('id');
        $this->get('/admin/categories')->assertOk()->assertSee('Masakan Jawa');
        $this->patch('/admin/categories/'.$id, ['name' => 'Jawa', 'slug' => 'masakan-jawa', 'active' => 0])->assertRedirect('/admin/categories');
        $this->assertDatabaseHas('categories', ['id' => $id, 'name' => 'Jawa', 'active' => false]);
    }

    public function test_merchant_cannot_create_global_category_and_slug_must_be_unique(): void
    {
        $merchant = User::factory()->create(['role' => 'merchant']);
        $data = ['name' => 'Sayuran', 'slug' => 'sayuran', 'active' => 1];
        $this->actingAs($merchant)->post('/admin/categories', $data)->assertForbidden();
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($admin)->post('/admin/categories', $data)->assertRedirect();
        $this->post('/admin/categories', $data)->assertSessionHasErrors('slug');
        $this->assertDatabaseCount('categories', 1);
    }
}
