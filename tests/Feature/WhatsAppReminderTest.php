<?php

namespace Tests\Feature;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\Room;
use App\Models\Tenant;
use App\Models\User;
use App\Models\WhatsAppReminderLog;
use App\Models\WhatsAppSetting;
use App\Services\WhatsAppReminderService;
use Carbon\Carbon;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Support\Facades\Http;
use Tests\TestCase;

class WhatsAppReminderTest extends TestCase
{
    use RefreshDatabase;

    public function test_admin_can_view_and_update_whatsapp_reminder_settings(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->get('/pengingat-wa')
            ->assertOk()
            ->assertSee('Pengingat WA Otomatis');

        $response = $this->actingAs($user)->put('/pengingat-wa', [
            'is_enabled' => '1',
            'driver' => WhatsAppSetting::DRIVER_FONNTE,
            'send_h_minus_3' => '1',
            'send_due_day' => '1',
            'send_overdue' => '1',
            'overdue_days' => 2,
            'send_time' => '09:00',
            'min_delay_seconds' => 12,
            'max_delay_seconds' => 25,
            'message_template' => 'Halo {nama}, tagihan Kamar {kamar} Rp {nominal}.',
        ]);

        $response->assertRedirect('/pengingat-wa');

        $setting = WhatsAppSetting::current();
        $this->assertTrue($setting->is_enabled);
        $this->assertSame(WhatsAppSetting::DRIVER_FONNTE, $setting->driver);
        $this->assertTrue($setting->send_overdue);
        $this->assertSame(2, $setting->overdue_days);
        $this->assertSame('09:00', $setting->send_time);
        $this->assertSame(12, $setting->min_delay_seconds);
        $this->assertSame(25, $setting->max_delay_seconds);
    }

    public function test_scheduler_sends_h_minus_3_via_fonnte_and_prevents_duplicates(): void
    {
        config()->set('services.fonnte.token', 'secret-test-token');
        config()->set('services.fonnte.endpoint', 'https://api.fonnte.com/send');

        Http::fake([
            'https://api.fonnte.com/send' => Http::response(['status' => true, 'detail' => 'success'], 200),
        ]);

        $setting = WhatsAppSetting::current();
        $setting->update([
            'is_enabled' => true,
            'driver' => WhatsAppSetting::DRIVER_FONNTE,
            'send_h_minus_3' => true,
            'send_due_day' => true,
            'send_overdue' => false,
        ]);

        $roomDueIn3 = Room::create(['room_number' => 1, 'monthly_price' => 750000, 'status' => Room::STATUS_OCCUPIED]);
        $tenantDueIn3 = Tenant::create(['name' => 'Budi Santoso', 'phone' => '081234567890', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'documents/ktp/budi.jpg']);
        Rental::create([
            'room_id' => $roomDueIn3->id,
            'tenant_id' => $tenantDueIn3->id,
            'start_date' => '2026-11-20',
            'due_day' => 20,
            'monthly_price' => 750000,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        // Penyewa yang sudah lunas bulan ini harus dilewati
        $roomPaid = Room::create(['room_number' => 2, 'monthly_price' => 800000, 'status' => Room::STATUS_OCCUPIED]);
        $tenantPaid = Tenant::create(['name' => 'Siti Aminah', 'phone' => '081299998888', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'documents/ktp/siti.jpg']);
        $paidRental = Rental::create([
            'room_id' => $roomPaid->id,
            'tenant_id' => $tenantPaid->id,
            'start_date' => '2026-11-20',
            'due_day' => 20,
            'monthly_price' => 800000,
            'status' => Rental::STATUS_ACTIVE,
        ]);
        Payment::create([
            'rental_id' => $paidRental->id,
            'billing_year' => 2026,
            'billing_month' => 12,
            'amount' => 800000,
            'paid_at' => '2026-12-15',
        ]);

        $today = Carbon::create(2026, 12, 17, 8, 0, 0, 'Asia/Jakarta');
        $service = app(WhatsAppReminderService::class);

        $firstRun = $service->runScheduled(today: $today, skipDelay: true);
        $this->assertSame(1, $firstRun['sent']);
        $this->assertSame(0, $firstRun['failed']);

        Http::assertSentCount(1);
        Http::assertSent(function ($request) {
            return $request->hasHeader('Authorization', 'secret-test-token')
                && $request['target'] === '6281234567890'
                && str_contains($request['message'], 'Budi Santoso')
                && str_contains($request['message'], '750.000');
        });

        // Jalankan lagi di hari yang sama -> tidak boleh kirim dobel!
        $secondRun = $service->runScheduled(today: $today, skipDelay: true);
        $this->assertSame(0, $secondRun['total']);
        $this->assertSame(1, WhatsAppReminderLog::count());
    }

    public function test_simulation_mode_logs_without_calling_fonnte(): void
    {
        Http::fake();

        $setting = WhatsAppSetting::current();
        $setting->update([
            'is_enabled' => true,
            'driver' => WhatsAppSetting::DRIVER_LOG,
            'send_due_day' => true,
        ]);

        $room = Room::create(['room_number' => 5, 'monthly_price' => 700000, 'status' => Room::STATUS_OCCUPIED]);
        $tenant = Tenant::create(['name' => 'Andi', 'phone' => '081200001111', 'marital_status' => Tenant::MARITAL_SINGLE, 'ktp_path' => 'documents/ktp/andi.jpg']);
        Rental::create([
            'room_id' => $room->id,
            'tenant_id' => $tenant->id,
            'start_date' => '2026-11-17',
            'due_day' => 17,
            'monthly_price' => 700000,
            'status' => Rental::STATUS_ACTIVE,
        ]);

        $this->artisan('minikos:send-whatsapp-reminders', [
            '--date' => '2026-12-17',
            '--no-delay' => true,
        ])->assertSuccessful();

        Http::assertNothingSent();
        $this->assertDatabaseHas('whatsapp_reminder_logs', [
            'phone' => '6281200001111',
            'reminder_type' => WhatsAppReminderLog::TYPE_DUE_DAY,
            'status' => WhatsAppReminderLog::STATUS_SIMULATED,
        ]);
    }
}
