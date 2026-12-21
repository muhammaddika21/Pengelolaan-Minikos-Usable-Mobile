<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RoomTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_rooms_page(): void
    {
        $this->get('/kamar')->assertRedirect('/masuk');
    }

    public function test_admin_can_view_rooms_ordered_numerically_and_filter(): void
    {
        $admin = User::factory()->create();

        Room::create(['room_number' => '10', 'monthly_price' => 850000, 'status' => Room::STATUS_OCCUPIED]);
        Room::create(['room_number' => '2', 'monthly_price' => 750000, 'status' => Room::STATUS_AVAILABLE]);
        Room::create(['room_number' => '1', 'monthly_price' => 700000, 'status' => Room::STATUS_AVAILABLE]);

        $this->actingAs($admin)
            ->get('/kamar')
            ->assertOk()
            ->assertSeeInOrder(['Kamar 1', 'Kamar 2', 'Kamar 10']);

        $this->actingAs($admin)
            ->get('/kamar?status=available')
            ->assertOk()
            ->assertSee('Kamar 1')
            ->assertSee('Kamar 2')
            ->assertDontSee('Kamar 10');
    }

    public function test_admin_can_create_a_new_room(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)->post('/kamar', [
            'room_number' => '15',
            'monthly_price' => 850000,
            'notes' => 'Kamar baru lantai 2',
        ]);

        $response->assertRedirect('/kamar');
        $this->assertDatabaseHas('rooms', [
            'room_number' => '15',
            'monthly_price' => 850000,
            'status' => Room::STATUS_AVAILABLE,
        ]);
    }

    public function test_invalid_room_numbers_like_leading_zero_negative_or_zero_are_rejected(): void
    {
        $admin = User::factory()->create();

        foreach (['01', '02', '0', '-1', '-2', '100', 'A1'] as $invalidNumber) {
            $response = $this->actingAs($admin)
                ->from('/kamar/tambah')
                ->post('/kamar', [
                    'room_number' => $invalidNumber,
                    'monthly_price' => 750000,
                ]);

            $response->assertRedirect('/kamar/tambah');
            $response->assertSessionHasErrors('room_number');
        }

        $this->assertSame(0, Room::count());
    }

    public function test_room_price_below_300000_is_rejected(): void
    {
        $admin = User::factory()->create();

        $response = $this->actingAs($admin)
            ->from('/kamar/tambah')
            ->post('/kamar', [
                'room_number' => '1',
                'monthly_price' => 250000,
            ]);

        $response->assertRedirect('/kamar/tambah');
        $response->assertSessionHasErrors('monthly_price');
    }

    public function test_duplicate_room_number_is_rejected(): void
    {
        $admin = User::factory()->create();
        Room::create(['room_number' => '1', 'monthly_price' => 750000, 'status' => Room::STATUS_AVAILABLE]);

        $response = $this->actingAs($admin)
            ->from('/kamar/tambah')
            ->post('/kamar', [
                'room_number' => '1',
                'monthly_price' => 800000,
            ]);

        $response->assertRedirect('/kamar/tambah');
        $response->assertSessionHasErrors('room_number');
    }

    public function test_admin_can_update_room_price_and_notes(): void
    {
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '3', 'monthly_price' => 700000, 'status' => Room::STATUS_AVAILABLE]);

        $response = $this->actingAs($admin)->put("/kamar/{$room->id}", [
            'room_number' => '3',
            'monthly_price' => 800000,
            'notes' => 'Cat ulang tembok',
        ]);

        $response->assertRedirect("/kamar/{$room->id}");
        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'monthly_price' => 800000,
            'status' => Room::STATUS_AVAILABLE,
            'notes' => 'Cat ulang tembok',
        ]);
    }

    public function test_maintenance_status_is_no_longer_supported_in_filter_or_update(): void
    {
        $admin = User::factory()->create();
        $vacantRoom = Room::create(['room_number' => '3', 'monthly_price' => 700000, 'status' => Room::STATUS_AVAILABLE]);
        $occupiedRoom = Room::create(['room_number' => '4', 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);
        $tenant = Tenant::create([
            'name' => 'Siti',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_path' => 'tenant-documents/ktp-siti.jpg',
        ]);
        Rental::create([
            'room_id' => $occupiedRoom->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-11-01',
            'due_day' => 1,
            'monthly_price' => 800000,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)
            ->get('/kamar?status=maintenance')
            ->assertOk()
            ->assertSee('Kamar 3')
            ->assertSee('Kamar 4')
            ->assertDontSee('Perbaikan');

        $this->actingAs($admin)
            ->put("/kamar/{$vacantRoom->id}", [
                'room_number' => '3',
                'monthly_price' => 750000,
                'status' => 'maintenance',
            ])
            ->assertRedirect("/kamar/{$vacantRoom->id}");

        $this->assertDatabaseHas('rooms', [
            'id' => $vacantRoom->id,
            'status' => Room::STATUS_AVAILABLE,
        ]);

        $this->actingAs($admin)
            ->put("/kamar/{$occupiedRoom->id}", [
                'room_number' => '4',
                'monthly_price' => 850000,
                'status' => 'maintenance',
            ])
            ->assertRedirect("/kamar/{$occupiedRoom->id}");

        $this->assertDatabaseHas('rooms', [
            'id' => $occupiedRoom->id,
            'status' => Room::STATUS_OCCUPIED,
        ]);
    }

    public function test_admin_can_delete_room_without_rental_history(): void
    {
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '99', 'monthly_price' => 700000, 'status' => Room::STATUS_AVAILABLE]);

        $this->actingAs($admin)
            ->delete("/kamar/{$room->id}")
            ->assertRedirect('/kamar');

        $this->assertDatabaseMissing('rooms', ['id' => $room->id]);
    }

    public function test_admin_cannot_delete_room_with_active_rental(): void
    {
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '5', 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);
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
            ->delete("/kamar/{$room->id}")
            ->assertRedirect("/kamar/{$room->id}")
            ->assertSessionHas('error');

        $this->assertNotSoftDeleted('rooms', ['id' => $room->id]);
    }

    public function test_empty_room_with_past_rental_is_soft_deleted_preserving_payment_history(): void
    {
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '12', 'monthly_price' => 800000, 'status' => Room::STATUS_AVAILABLE]);
        $tenant = Tenant::create([
            'name' => 'Rudi',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_path' => 'tenant-documents/ktp-rudi.jpg',
        ]);
        $rental = Rental::create([
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-10-01',
            'end_date' => '2026-11-30',
            'due_day' => 1,
            'monthly_price' => 800000,
            'status' => Rental::STATUS_ENDED,
            'key_returned' => true,
        ]);
        Payment::create([
            'rental_id' => $rental->id,
            'billing_year' => 2026,
            'billing_month' => 11,
            'amount' => 800000,
            'paid_at' => '2026-11-01',
        ]);

        // Hapus kamar kosong yang punya riwayat -> soft delete
        $this->actingAs($admin)
            ->delete("/kamar/{$room->id}")
            ->assertRedirect('/kamar')
            ->assertSessionHas('success');

        $this->assertSoftDeleted('rooms', ['id' => $room->id]);

        // Hilang dari daftar kamar aktif (total aktif jadi 0)
        $this->assertSame(0, Room::count());
        $this->actingAs($admin)
            ->get('/kamar')
            ->assertOk()
            ->assertSee('Terisi (0)')
            ->assertSee('Kosong (0)');

        // Riwayat pembayaran bulan lalu & riwayat penghuni tetap utuh tanpa error
        $this->actingAs($admin)
            ->get('/pembayaran?tahun=2026&bulan=11&tab=paid')
            ->assertOk()
            ->assertSee('Kamar 12')
            ->assertSee('Rp 800.000');

        $this->actingAs($admin)
            ->get("/penghuni/{$tenant->id}")
            ->assertOk()
            ->assertSee('Kamar 12')
            ->assertSee('(Sudah dihapus)');

        // Nomor kamar 12 bisa dibuat ulang lagi di masa depan
        $this->actingAs($admin)
            ->post('/kamar', [
                'room_number' => '12',
                'monthly_price' => 900000,
            ])
            ->assertRedirect('/kamar');

        $this->assertSame(1, Room::where('room_number', '12')->count());
    }

    public function test_updating_occupied_room_price_keeps_active_rental_price_unless_checked(): void
    {
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '1', 'monthly_price' => 700000, 'status' => Room::STATUS_OCCUPIED]);
        $tenant = Tenant::create([
            'name' => 'Andi',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_path' => 'tenant-documents/ktp-andi.jpg',
        ]);
        $rental = Rental::create([
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-11-01',
            'due_day' => 1,
            'monthly_price' => 700000,
            'status' => Rental::STATUS_ACTIVE,
        ]);
        $pastPayment = Payment::create([
            'rental_id' => $rental->id,
            'billing_year' => 2026,
            'billing_month' => 11,
            'amount' => 700000,
            'paid_at' => '2026-11-01',
        ]);

        // 1. Tanpa centang -> harga kamar naik 800rb, kontrak Andi tetap 700rb
        $this->actingAs($admin)->put("/kamar/{$room->id}", [
            'room_number' => '1',
            'monthly_price' => 800000,
        ])->assertRedirect("/kamar/{$room->id}");

        $this->assertDatabaseHas('rooms', ['id' => $room->id, 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);
        $this->assertDatabaseHas('rentals', ['id' => $rental->id, 'monthly_price' => 700000]);

        // 2. Dengan centang -> kontrak Andi ikut naik 850rb, pembayaran bulan lalu tetap 700rb
        $this->actingAs($admin)->put("/kamar/{$room->id}", [
            'room_number' => '1',
            'monthly_price' => 850000,
            'apply_to_active_rental' => '1',
        ])->assertRedirect("/kamar/{$room->id}");

        $this->assertDatabaseHas('rooms', ['id' => $room->id, 'monthly_price' => 850000]);
        $this->assertDatabaseHas('rentals', ['id' => $rental->id, 'monthly_price' => 850000]);
        $this->assertDatabaseHas('payments', ['id' => $pastPayment->id, 'amount' => 700000]);
    }
}
