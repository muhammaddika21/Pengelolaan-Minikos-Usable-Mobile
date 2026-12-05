<?php

namespace Tests\Feature;

use App\Models\Rental;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class TenantTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_tenants_or_private_documents(): void
    {
        Storage::fake('local');
        $path = Storage::disk('local')->putFile('tenant-documents', UploadedFile::fake()->image('ktp.jpg'));

        $tenant = Tenant::create([
            'name' => 'Andi',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_path' => $path,
        ]);

        $this->get('/penghuni')->assertRedirect('/masuk');
        $this->get("/penghuni/{$tenant->id}/dokumen/ktp")->assertRedirect('/masuk');
    }

    public function test_single_tenant_requires_ktp_file_on_create(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)
            ->from('/penghuni/tambah')
            ->post('/penghuni', [
                'name' => 'Andi Tanpa KTP',
                'marital_status' => Tenant::MARITAL_SINGLE,
            ]);

        $response->assertRedirect('/penghuni/tambah');
        $response->assertSessionHasErrors('ktp_file');
        $this->assertDatabaseMissing('tenants', ['name' => 'Andi Tanpa KTP']);
    }

    public function test_married_tenant_requires_spouse_name_ktp_kk_and_marriage_book(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)
            ->from('/penghuni/tambah')
            ->post('/penghuni', [
                'name' => 'Budi Belum Lengkap',
                'marital_status' => Tenant::MARITAL_MARRIED,
                'ktp_file' => UploadedFile::fake()->image('ktp.jpg'),
            ]);

        $response->assertRedirect('/penghuni/tambah');
        $response->assertSessionHasErrors(['spouse_name', 'kk_file', 'marriage_book_file']);
        $this->assertDatabaseMissing('tenants', ['name' => 'Budi Belum Lengkap']);
    }

    public function test_admin_can_create_single_tenant_with_private_ktp_and_view_it(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post('/penghuni', [
            'name' => 'Andi Pratama',
            'phone' => '081234567890',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_file' => UploadedFile::fake()->image('ktp-andi.jpg'),
        ]);

        $tenant = Tenant::where('name', 'Andi Pratama')->firstOrFail();

        $response->assertRedirect("/penghuni/{$tenant->id}");
        $this->assertNotNull($tenant->ktp_path);
        $this->assertSame('https://wa.me/6281234567890', $tenant->whatsappUrl());
        Storage::disk('local')->assertExists($tenant->ktp_path);

        $this->actingAs($admin)
            ->get("/penghuni/{$tenant->id}/dokumen/ktp")
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_admin_can_create_married_tenant_with_ktp_kk_and_marriage_book(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create();

        $this->actingAs($admin)->post('/penghuni', [
            'name' => 'Budi Santoso',
            'phone' => '085711112222',
            'marital_status' => Tenant::MARITAL_MARRIED,
            'spouse_name' => 'Siti Aminah',
            'ktp_file' => UploadedFile::fake()->image('ktp.jpg'),
            'kk_file' => UploadedFile::fake()->image('kk.png'),
            'marriage_book_file' => UploadedFile::fake()->create('buku-nikah.pdf', 120, 'application/pdf'),
        ]);

        $tenant = Tenant::where('name', 'Budi Santoso')->firstOrFail();

        $this->assertTrue($tenant->isMarried());
        $this->assertSame('Siti Aminah', $tenant->spouse_name);
        Storage::disk('local')->assertExists($tenant->ktp_path);
        Storage::disk('local')->assertExists($tenant->kk_path);
        Storage::disk('local')->assertExists($tenant->marriage_book_path);
    }

    public function test_dangerous_file_upload_like_php_is_rejected(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)
            ->from('/penghuni/tambah')
            ->post('/penghuni', [
                'name' => 'Hacker',
                'marital_status' => Tenant::MARITAL_SINGLE,
                'ktp_file' => UploadedFile::fake()->create('shell.php', 10, 'application/x-php'),
            ]);

        $response->assertRedirect('/penghuni/tambah');
        $response->assertSessionHasErrors('ktp_file');
        $this->assertDatabaseMissing('tenants', ['name' => 'Hacker']);
    }

    public function test_updating_tenant_keeps_existing_ktp_and_replaces_when_new_file_uploaded(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create();

        $oldPath = Storage::disk('local')->putFile('tenant-documents', UploadedFile::fake()->image('old.jpg'));
        $tenant = Tenant::create([
            'name' => 'Rina',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_path' => $oldPath,
        ]);

        // Edit nama tanpa upload ulang KTP -> harus tetap lolos
        $this->actingAs($admin)->put("/penghuni/{$tenant->id}", [
            'name' => 'Rina Saja',
            'marital_status' => Tenant::MARITAL_SINGLE,
        ])->assertRedirect("/penghuni/{$tenant->id}");

        $tenant->refresh();
        $this->assertSame('Rina Saja', $tenant->name);
        $this->assertSame($oldPath, $tenant->ktp_path);

        // Edit dengan upload KTP baru -> file lama dihapus, file baru tersimpan
        $this->actingAs($admin)->put("/penghuni/{$tenant->id}", [
            'name' => 'Rina Wijaya',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_file' => UploadedFile::fake()->image('new.jpg'),
        ])->assertRedirect("/penghuni/{$tenant->id}");

        $tenant->refresh();
        $this->assertNotSame($oldPath, $tenant->ktp_path);
        Storage::disk('local')->assertMissing($oldPath);
        Storage::disk('local')->assertExists($tenant->ktp_path);
    }

    public function test_admin_can_search_tenants_by_name(): void
    {
        $admin = User::factory()->create();
        Tenant::create([
            'name' => 'Andi Pratama',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_path' => 'tenant-documents/ktp-andi.jpg',
        ]);
        Tenant::create([
            'name' => 'Siti Aminah',
            'marital_status' => Tenant::MARITAL_MARRIED,
            'spouse_name' => 'Budi',
            'ktp_path' => 'tenant-documents/ktp-siti.jpg',
            'kk_path' => 'tenant-documents/kk-siti.jpg',
            'marriage_book_path' => 'tenant-documents/bn-siti.jpg',
        ]);

        $this->actingAs($admin)
            ->get('/penghuni?cari=Siti')
            ->assertOk()
            ->assertSee('Siti Aminah')
            ->assertDontSee('Andi Pratama');
    }

    public function test_admin_cannot_delete_tenant_with_rental_history(): void
    {
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '1', 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);
        $tenant = Tenant::create([
            'name' => 'Budi',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_path' => 'tenant-documents/ktp-budi.jpg',
        ]);

        Rental::create([
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-11-01',
            'due_day' => 1,
            'monthly_price' => 800000,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)
            ->delete("/penghuni/{$tenant->id}")
            ->assertRedirect("/penghuni/{$tenant->id}")
            ->assertSessionHas('error');

        $this->assertDatabaseHas('tenants', ['id' => $tenant->id]);
    }

    public function test_database_constraint_rejects_married_tenant_without_required_documents(): void
    {
        $this->expectException(\Illuminate\Database\QueryException::class);

        Tenant::create([
            'name' => 'Bypass Check',
            'marital_status' => Tenant::MARITAL_MARRIED,
            'ktp_path' => 'tenant-documents/ktp.jpg',
        ]);
    }
}
