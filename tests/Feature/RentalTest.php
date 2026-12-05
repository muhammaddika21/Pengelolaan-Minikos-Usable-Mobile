<?php

namespace Tests\Feature;

use App\Models\Rental;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class RentalTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_rental_routes(): void
    {
        $this->get('/penyewaan/masuk')->assertRedirect('/masuk');
    }

    public function test_admin_can_check_in_tenant_to_available_room(): void
    {
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '01', 'monthly_price' => 800000, 'status' => Room::STATUS_AVAILABLE]);
        $tenant = Tenant::create(['name' => 'Andi', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'tenant-documents/ktp.jpg']);

        $response = $this->actingAs($admin)->post('/penyewaan', [
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-12-12',
        ]);

        $response->assertRedirect("/kamar/{$room->id}");

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'status' => Room::STATUS_OCCUPIED,
        ]);

        $this->assertDatabaseHas('rentals', [
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'due_day' => 12,
            'monthly_price' => 800000,
            'status' => Rental::STATUS_ACTIVE,
            'key_returned' => false,
        ]);
    }

    public function test_cannot_double_book_an_occupied_room(): void
    {
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '01', 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);
        $tenant1 = Tenant::create(['name' => 'Andi', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'tenant-documents/ktp1.jpg']);
        $tenant2 = Tenant::create(['name' => 'Budi', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'tenant-documents/ktp2.jpg']);

        Rental::create([
            'room_id' => $room->id,
            'tenant_id' => $tenant1->id,
            'start_date' => '2026-11-01',
            'due_day' => 1,
            'monthly_price' => 800000,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        $response = $this->actingAs($admin)
            ->from('/penyewaan/masuk')
            ->post('/penyewaan', [
                'room_id' => $room->id,
                'tenant_id' => $tenant2->id,
                'start_date' => '2026-12-01',
            ]);

        $response->assertRedirect('/penyewaan/masuk');
        $response->assertSessionHasErrors('room_id');
        $this->assertSame(1, Rental::count());
    }

    public function test_active_tenant_cannot_be_checked_in_to_second_room(): void
    {
        $admin = User::factory()->create();
        $room1 = Room::create(['room_number' => '01', 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);
        $room2 = Room::create(['room_number' => '02', 'monthly_price' => 850000, 'status' => Room::STATUS_AVAILABLE]);
        $tenant = Tenant::create(['name' => 'Andi', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'tenant-documents/ktp.jpg']);

        Rental::create([
            'room_id' => $room1->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-11-01',
            'due_day' => 1,
            'monthly_price' => 800000,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        $response = $this->actingAs($admin)
            ->from('/penyewaan/masuk')
            ->post('/penyewaan', [
                'room_id' => $room2->id,
                'tenant_id' => $tenant->id,
                'start_date' => '2026-12-01',
            ]);

        $response->assertRedirect('/penyewaan/masuk');
        $response->assertSessionHasErrors('tenant_id');
    }

    public function test_admin_can_checkout_with_unreturned_key_and_later_mark_key_returned(): void
    {
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '05', 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);
        $tenant = Tenant::create(['name' => 'Budi', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'tenant-documents/ktp-budi.jpg']);

        $rental = Rental::create([
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-11-01',
            'due_day' => 1,
            'monthly_price' => 800000,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        // Keluar kos tanpa mengembalikan kunci
        $this->actingAs($admin)->post("/penyewaan/{$rental->id}/keluar", [
            'end_date' => '2026-12-05',
            'key_returned' => '0',
        ])->assertRedirect("/kamar/{$room->id}");

        $this->assertDatabaseHas('rooms', [
            'id' => $room->id,
            'status' => Room::STATUS_AVAILABLE,
        ]);
        $this->assertDatabaseHas('rentals', [
            'id' => $rental->id,
            'status' => Rental::STATUS_ENDED,
            'key_returned' => false,
        ]);
        $this->assertSame(1, Rental::unreturnedKeys()->count());

        // Kemudian kunci dikembalikan
        $this->actingAs($admin)
            ->from("/kamar/{$room->id}")
            ->patch("/penyewaan/{$rental->id}/kunci-kembali")
            ->assertRedirect("/kamar/{$room->id}");

        $this->assertDatabaseHas('rentals', [
            'id' => $rental->id,
            'key_returned' => true,
        ]);
        $this->assertSame(0, Rental::unreturnedKeys()->count());
    }

    public function test_admin_can_move_tenant_to_another_available_room(): void
    {
        $admin = User::factory()->create();
        $oldRoom = Room::create(['room_number' => '01', 'monthly_price' => 750000, 'status' => Room::STATUS_OCCUPIED]);
        $newRoom = Room::create(['room_number' => '10', 'monthly_price' => 900000, 'status' => Room::STATUS_AVAILABLE]);
        $tenant = Tenant::create([
            'name' => 'Siti',
            'marital_status' => Tenant::MARITAL_MARRIED,
            'spouse_name' => 'Budi',
            'ktp_path' => 'tenant-documents/ktp.jpg',
            'kk_path' => 'tenant-documents/kk.jpg',
            'marriage_book_path' => 'tenant-documents/bn.jpg',
        ]);

        $oldRental = Rental::create([
            'room_id' => $oldRoom->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-10-15',
            'due_day' => 15,
            'monthly_price' => 750000,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        $this->actingAs($admin)->post("/penyewaan/{$oldRental->id}/pindah", [
            'new_room_id' => $newRoom->id,
            'move_date' => '2026-12-05',
            'keep_due_day' => '1',
            'old_key_returned' => '1',
        ])->assertRedirect("/kamar/{$newRoom->id}");

        $this->assertDatabaseHas('rooms', ['id' => $oldRoom->id, 'status' => Room::STATUS_AVAILABLE]);
        $this->assertDatabaseHas('rooms', ['id' => $newRoom->id, 'status' => Room::STATUS_OCCUPIED]);
        $this->assertDatabaseHas('rentals', [
            'id' => $oldRental->id,
            'status' => Rental::STATUS_ENDED,
            'key_returned' => true,
        ]);
        $this->assertDatabaseHas('rentals', [
            'room_id' => $newRoom->id,
            'tenant_id' => $tenant->id,
            'due_day' => 15,
            'monthly_price' => 900000,
            'status' => Rental::STATUS_ACTIVE,
        ]);
    }
}
