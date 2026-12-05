<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class PaymentAndDashboardTest extends TestCase
{
    use RefreshDatabase;

    public function test_guest_cannot_access_payments_or_private_proof(): void
    {
        Storage::fake('local');
        $room = Room::create(['room_number' => '01', 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);
        $tenant = Tenant::create(['name' => 'Andi', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'tenant-documents/ktp.jpg']);
        $rental = Rental::create([
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-11-01',
            'due_day' => 1,
            'monthly_price' => 800000,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        $proofPath = Storage::disk('local')->putFile('payment-proofs', UploadedFile::fake()->image('tf.jpg'));
        $payment = Payment::create([
            'rental_id' => $rental->id,
            'billing_year' => 2026,
            'billing_month' => 12,
            'amount' => 800000,
            'paid_at' => '2026-12-01',
            'proof_path' => $proofPath,
        ]);

        $this->get('/pembayaran')->assertRedirect('/masuk');
        $this->get("/pembayaran/{$payment->id}/bukti")->assertRedirect('/masuk');
    }

    public function test_admin_can_record_payment_with_private_proof_and_view_it(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '03', 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);
        $tenant = Tenant::create(['name' => 'Andi', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'tenant-documents/ktp.jpg']);
        $rental = Rental::create([
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-11-05',
            'due_day' => 5,
            'monthly_price' => 800000,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        $response = $this->actingAs($admin)->post('/pembayaran', [
            'rental_id' => $rental->id,
            'billing_year' => 2026,
            'billing_month' => 12,
            'amount' => 800000,
            'paid_at' => '2026-12-05',
            'proof_file' => UploadedFile::fake()->image('bukti-tf.jpg'),
            'notes' => 'TF BCA',
        ]);

        $response->assertRedirect('/pembayaran?tahun=2026&bulan=12&tab=paid');

        $payment = Payment::firstOrFail();
        $this->assertSame(800000, $payment->amount);
        Storage::disk('local')->assertExists($payment->proof_path);

        $this->actingAs($admin)
            ->get("/pembayaran/{$payment->id}/bukti")
            ->assertOk()
            ->assertHeader('X-Content-Type-Options', 'nosniff');
    }

    public function test_duplicate_payment_for_same_rental_and_month_is_prevented(): void
    {
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '04', 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);
        $tenant = Tenant::create(['name' => 'Rina', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'tenant-documents/ktp.jpg']);
        $rental = Rental::create([
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-11-05',
            'due_day' => 5,
            'monthly_price' => 800000,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        Payment::create([
            'rental_id' => $rental->id,
            'billing_year' => 2026,
            'billing_month' => 12,
            'amount' => 800000,
            'paid_at' => '2026-12-05',
        ]);

        $this->actingAs($admin)->post('/pembayaran', [
            'rental_id' => $rental->id,
            'billing_year' => 2026,
            'billing_month' => 12,
            'amount' => 800000,
            'paid_at' => '2026-12-06',
        ])->assertSessionHas('error');

        $this->assertSame(1, Payment::count());
    }

    public function test_admin_can_cancel_payment_and_delete_proof_file(): void
    {
        Storage::fake('local');
        $admin = User::factory()->create();
        $room = Room::create(['room_number' => '06', 'monthly_price' => 750000, 'status' => Room::STATUS_OCCUPIED]);
        $tenant = Tenant::create(['name' => 'Dedi', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'tenant-documents/ktp.jpg']);
        $rental = Rental::create([
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-11-01',
            'due_day' => 1,
            'monthly_price' => 750000,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        $proofPath = Storage::disk('local')->putFile('payment-proofs', UploadedFile::fake()->image('tf.jpg'));
        $payment = Payment::create([
            'rental_id' => $rental->id,
            'billing_year' => 2026,
            'billing_month' => 12,
            'amount' => 750000,
            'paid_at' => '2026-12-01',
            'proof_path' => $proofPath,
        ]);

        $this->actingAs($admin)
            ->delete("/pembayaran/{$payment->id}")
            ->assertRedirect('/pembayaran?tahun=2026&bulan=12&tab=unpaid');

        $this->assertDatabaseMissing('payments', ['id' => $payment->id]);
        Storage::disk('local')->assertMissing($proofPath);
    }

    public function test_dashboard_shows_overdue_due_soon_unreturned_keys_and_monthly_income(): void
    {
        Carbon::setTestNow(Carbon::create(2026, 12, 10, 9, 0, 0, 'Asia/Jakarta'));

        try {
            $admin = User::factory()->create();

            // 1. Penghuni telat bayar (jatuh tempo tgl 5, hari ini tgl 10 -> telat 5 hari)
            $room1 = Room::create(['room_number' => '01', 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);
            $tenant1 = Tenant::create(['name' => 'Andi Telat', 'phone' => '081200000001', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'tenant-documents/ktp1.jpg']);
            Rental::create([
                'room_id' => $room1->id,
                'tenant_id' => $tenant1->id,
                'start_date' => '2026-10-05',
                'due_day' => 5,
                'monthly_price' => 800000,
                'status' => Rental::STATUS_ACTIVE,
            ]);

            // 2. Penghuni jatuh tempo dekat (jatuh tempo tgl 12 -> 2 hari lagi)
            $room2 = Room::create(['room_number' => '02', 'monthly_price' => 750000, 'status' => Room::STATUS_OCCUPIED]);
            $tenant2 = Tenant::create(['name' => 'Rina Dekat', 'phone' => '081200000002', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'tenant-documents/ktp2.jpg']);
            Rental::create([
                'room_id' => $room2->id,
                'tenant_id' => $tenant2->id,
                'start_date' => '2026-10-12',
                'due_day' => 12,
                'monthly_price' => 750000,
                'status' => Rental::STATUS_ACTIVE,
            ]);

            // 3. Penghuni sudah lunas bulan Des 2026 (pemasukan 900.000)
            $room3 = Room::create(['room_number' => '03', 'monthly_price' => 900000, 'status' => Room::STATUS_OCCUPIED]);
            $tenant3 = Tenant::create([
                'name' => 'Siti Lunas',
                'marital_status' => Tenant::MARITAL_MARRIED,
                'spouse_name' => 'Hadi',
                'ktp_path' => 'tenant-documents/ktp3.jpg',
                'kk_path' => 'tenant-documents/kk3.jpg',
                'marriage_book_path' => 'tenant-documents/bn3.jpg',
            ]);
            $rental3 = Rental::create([
                'room_id' => $room3->id,
                'tenant_id' => $tenant3->id,
                'start_date' => '2026-10-02',
                'due_day' => 2,
                'monthly_price' => 900000,
                'status' => Rental::STATUS_ACTIVE,
            ]);
            Payment::create([
                'rental_id' => $rental3->id,
                'billing_year' => 2026,
                'billing_month' => 12,
                'amount' => 900000,
                'paid_at' => '2026-12-02',
            ]);

            // 4. Mantan penghuni belum mengembalikan kunci
            $room4 = Room::create(['room_number' => '04', 'monthly_price' => 700000, 'status' => Room::STATUS_AVAILABLE]);
            $tenant4 = Tenant::create(['name' => 'Budi Eks', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'tenant-documents/ktp4.jpg']);
            Rental::create([
                'room_id' => $room4->id,
                'tenant_id' => $tenant4->id,
                'start_date' => '2026-09-01',
                'end_date' => '2026-12-01',
                'due_day' => 1,
                'monthly_price' => 700000,
                'status' => Rental::STATUS_ENDED,
                'key_returned' => false,
            ]);

            $this->actingAs($admin)
                ->get('/beranda')
                ->assertOk()
                ->assertSee('Rp 900.000')
                ->assertSee('Andi Telat')
                ->assertSee('Telat 5 Hari')
                ->assertSee('Rina Dekat')
                ->assertSee('Jatuh Tempo 2 Hari Lagi')
                ->assertSee('Budi Eks')
                ->assertSee('Kunci Belum Kembali')
                ->assertDontSee('Siti Lunas');
        } finally {
            Carbon::setTestNow();
        }
    }
}
