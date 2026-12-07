<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Tests\TestCase;

class AjaxInteractionTest extends TestCase
{
    use RefreshDatabase;

    private const AJAX_HEADER = ['X-Requested-With' => 'XMLHttpRequest'];

    public function test_tenants_live_search_returns_partial_html_via_ajax(): void
    {
        $admin = User::factory()->create();

        Tenant::create([
            'name' => 'Doni Saputra',
            'phone' => '081234567890',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_path' => 'tenant-documents/ktp-doni.jpg',
        ]);
        Tenant::create([
            'name' => 'Rudi Hartono',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_path' => 'tenant-documents/ktp-rudi.jpg',
        ]);

        $response = $this->actingAs($admin)
            ->withHeaders(self::AJAX_HEADER)
            ->get('/penghuni?cari=Doni');

        $response->assertOk()
            ->assertSee('Doni Saputra')
            ->assertDontSee('Rudi Hartono')
            ->assertDontSee('<!DOCTYPE html>', false);
    }

    public function test_rooms_status_filter_returns_partial_html_via_ajax(): void
    {
        $admin = User::factory()->create();

        Room::create(['room_number' => '1', 'monthly_price' => 700000, 'status' => Room::STATUS_AVAILABLE]);
        Room::create(['room_number' => '2', 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);

        $response = $this->actingAs($admin)
            ->withHeaders(self::AJAX_HEADER)
            ->get('/kamar?status=available');

        $response->assertOk()
            ->assertSee('Kamar 1')
            ->assertDontSee('Kamar 2')
            ->assertDontSee('<!DOCTYPE html>', false);
    }

    public function test_payments_tab_and_month_switch_returns_partial_html_via_ajax(): void
    {
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '1', 'monthly_price' => 750000, 'status' => Room::STATUS_OCCUPIED]);
        $tenant = Tenant::create([
            'name' => 'Doni',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_path' => 'tenant-documents/ktp-doni.jpg',
        ]);
        $rental = Rental::create([
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-11-05',
            'due_day' => 5,
            'monthly_price' => 750000,
            'status' => Rental::STATUS_ACTIVE,
        ]);
        Payment::create([
            'rental_id' => $rental->id,
            'billing_year' => 2026,
            'billing_month' => 11,
            'amount' => 750000,
            'paid_at' => '2026-11-05',
        ]);

        $response = $this->actingAs($admin)
            ->withHeaders(self::AJAX_HEADER)
            ->get('/pembayaran?tahun=2026&bulan=11&tab=paid');

        $response->assertOk()
            ->assertSee('Doni')
            ->assertSee('Lunas ✓')
            ->assertDontSee('<!DOCTYPE html>', false);
    }

    public function test_mark_key_returned_returns_json_when_called_via_ajax(): void
    {
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '5', 'monthly_price' => 750000, 'status' => Room::STATUS_AVAILABLE]);
        $tenant = Tenant::create([
            'name' => 'Rudi',
            'marital_status' => Tenant::MARITAL_SINGLE,
            'ktp_path' => 'tenant-documents/ktp-rudi.jpg',
        ]);
        $rental = Rental::create([
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-10-01',
            'end_date' => '2026-12-01',
            'due_day' => 1,
            'monthly_price' => 750000,
            'status' => Rental::STATUS_ENDED,
            'key_returned' => false,
        ]);

        $response = $this->actingAs($admin)
            ->withHeaders([
                'X-Requested-With' => 'XMLHttpRequest',
                'Accept' => 'application/json',
            ])
            ->patch("/penyewaan/{$rental->id}/kunci-kembali");

        $response->assertOk()
            ->assertJson([
                'ok' => true,
            ]);

        $this->assertDatabaseHas('rentals', [
            'id' => $rental->id,
            'key_returned' => true,
        ]);
    }
}
