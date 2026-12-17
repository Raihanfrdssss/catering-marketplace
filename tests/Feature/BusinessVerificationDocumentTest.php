<?php

namespace Tests\Feature;

use App\Models\BusinessVerification;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class BusinessVerificationDocumentTest extends TestCase
{
    use RefreshDatabase;

    private function payload(): array
    {
        return ['organization_name' => 'Kantor', 'organization_type' => 'Perusahaan', 'address' => 'Jalan Melati', 'contact_name' => 'Petugas', 'telephone' => '0812345678', 'company_email' => 'kantor@example.test'];
    }

    public function test_optional_document_is_private_and_only_owner_and_admin_can_access_it(): void
    {
        Storage::fake('local');
        $customer = User::factory()->create(['role' => 'customer']);
        $other = User::factory()->create(['role' => 'customer']);
        $admin = User::factory()->create(['role' => 'admin']);
        $this->actingAs($customer)->post('/customer/business-verification', $this->payload() + ['document' => UploadedFile::fake()->create('berkas.pdf', 10, 'application/pdf')])->assertRedirect();
        $application = BusinessVerification::firstOrFail();
        Storage::disk('local')->assertExists($application->document_path);
        $this->assertArrayNotHasKey('document', $application->submitted_data);
        $url = '/business-verifications/'.$application->id.'/document';
        $this->actingAs($other)->get($url)->assertForbidden();
        $this->actingAs($customer)->get($url)->assertOk();
        $this->actingAs($admin)->get($url)->assertOk();
    }

    public function test_invalid_or_oversized_document_is_rejected(): void
    {
        Storage::fake('local');
        $customer = User::factory()->create(['role' => 'customer']);
        $this->actingAs($customer)->post('/customer/business-verification', $this->payload() + ['document' => UploadedFile::fake()->create('file.txt', 1, 'text/plain')])->assertSessionHasErrors('document');
        $this->actingAs($customer)->post('/customer/business-verification', $this->payload() + ['document' => UploadedFile::fake()->create('file.pdf', 5121, 'application/pdf')])->assertSessionHasErrors('document');
        $this->assertDatabaseCount('business_verifications', 0);
    }
}
