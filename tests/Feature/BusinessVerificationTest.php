<?php

namespace Tests\Feature;

use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class BusinessVerificationTest extends TestCase
{
    use RefreshDatabase;

    private function application(): array
    {
        return ['organization_name' => 'Contoh Kantor', 'organization_type' => 'Perusahaan', 'address' => 'Jalan Melati', 'contact_name' => 'Petugas', 'telephone' => '0812345678', 'company_email' => 'kantor@example.test'];
    }

    public function test_customer_submits_one_pending_application_and_remains_individual(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)->get('/customer/business-verification')->assertOk();
        $this->actingAs($customer)->post('/customer/business-verification', $this->application())->assertRedirect('/customer/business-verification');
        $this->assertDatabaseHas('business_verifications', ['user_id' => $customer->id, 'status' => 'pending']);
        $this->actingAs($customer)->post('/customer/business-verification', $this->application())->assertSessionHasErrors('application');
        $this->assertDatabaseCount('business_verifications', 1);
    }

    public function test_admin_approval_upgrades_only_applicant_and_allows_multiple_addresses(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($customer)->post('/customer/business-verification', $this->application());
        $this->actingAs($admin)->get('/admin/business-verifications')->assertOk()->assertSee('Contoh Kantor');
        $id = \DB::table('business_verifications')->where('user_id', $customer->id)->value('id');
        $this->actingAs($admin)->post('/admin/business-verifications/'.$id.'/approve')->assertRedirect('/admin/business-verifications');
        $this->assertDatabaseHas('customer_profiles', ['user_id' => $customer->id, 'account_type' => 'business']);
        $this->assertDatabaseHas('business_profiles', ['user_id' => $customer->id, 'organization_name' => 'Contoh Kantor']);
        $this->actingAs($customer)->post('/customer/addresses', ['label' => 'Satu', 'full_address' => 'Alamat satu'])->assertRedirect();
        $this->actingAs($customer)->post('/customer/addresses', ['label' => 'Dua', 'full_address' => 'Alamat dua'])->assertRedirect();
        $this->assertDatabaseCount('customer_addresses', 2);
    }

    public function test_non_admin_cannot_approve_and_rejected_application_does_not_upgrade(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($customer)->post('/customer/business-verification', $this->application());
        $id = \DB::table('business_verifications')->where('user_id', $customer->id)->value('id');
        $this->actingAs($other)->post('/admin/business-verifications/'.$id.'/approve')->assertForbidden();
        $this->actingAs($admin)->post('/admin/business-verifications/'.$id.'/reject', ['reason' => 'Data belum lengkap'])->assertRedirect();
        $this->assertDatabaseHas('business_verifications', ['id' => $id, 'status' => 'rejected', 'decision_reason' => 'Data belum lengkap']);
        $this->assertDatabaseMissing('customer_profiles', ['user_id' => $customer->id, 'account_type' => 'business']);
        $this->actingAs($admin)->post('/admin/business-verifications/'.$id.'/approve')->assertSessionHasErrors('application');
    }

    public function test_verified_business_can_update_own_profile_without_rewriting_application_snapshot(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($customer)->post('/customer/business-verification', $this->application());
        $id = \DB::table('business_verifications')->where('user_id', $customer->id)->value('id');
        $this->actingAs($admin)->post('/admin/business-verifications/'.$id.'/approve');
        $data = $this->application();
        $data['organization_name'] = 'Kantor Baru';
        $this->actingAs($customer)->get('/customer/business-profile')->assertOk();
        $this->actingAs($customer)->patch('/customer/business-profile', $data)->assertRedirect('/customer/business-profile');
        $this->assertDatabaseHas('business_profiles', ['user_id' => $customer->id, 'organization_name' => 'Kantor Baru']);
        $this->assertSame('Contoh Kantor', json_decode(\DB::table('business_verifications')->find($id)->submitted_data, true)['organization_name']);
    }

    public function test_individual_cannot_update_a_business_profile(): void
    {
        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)->get('/customer/business-profile')->assertForbidden();
        $this->actingAs($customer)->patch('/customer/business-profile', $this->application())->assertForbidden();
        $this->assertDatabaseCount('business_profiles', 0);
    }
}
