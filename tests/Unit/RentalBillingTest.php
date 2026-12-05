<?php

namespace Tests\Unit;

use App\Models\Payment;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Database\Eloquent\Collection;
use PHPUnit\Framework\TestCase;

class RentalBillingTest extends TestCase
{
    public function test_due_date_clamps_to_last_day_of_shorter_month(): void
    {
        $rental = new Rental(['due_day' => 31]);

        $this->assertSame('2026-02-28', $rental->dueDateFor(2026, 2)->toDateString());
        $this->assertSame('2028-02-29', $rental->dueDateFor(2028, 2)->toDateString());
        $this->assertSame('2026-04-30', $rental->dueDateFor(2026, 4)->toDateString());
        $this->assertSame('2026-12-31', $rental->dueDateFor(2026, 12)->toDateString());
    }

    public function test_billing_status_reflects_paid_overdue_due_soon_and_upcoming(): void
    {
        $rental = new Rental(['due_day' => 10]);
        $rental->setRelation('payments', new Collection());

        // 5 hari sebelum jatuh tempo -> upcoming
        $this->assertSame('upcoming', $rental->billingStatusFor(2026, 12, Carbon::parse('2026-12-05')));

        // H-3 sampai Hari H -> due_soon
        $this->assertSame('due_soon', $rental->billingStatusFor(2026, 12, Carbon::parse('2026-12-07')));
        $this->assertSame('due_soon', $rental->billingStatusFor(2026, 12, Carbon::parse('2026-12-10')));

        // Lewat jatuh tempo -> overdue
        $this->assertSame('overdue', $rental->billingStatusFor(2026, 12, Carbon::parse('2026-12-11')));

        // Jika sudah ada pembayaran di bulan tersebut -> paid
        $rental->setRelation('payments', new Collection([
            new Payment(['billing_year' => 2026, 'billing_month' => 12]),
        ]));
        $this->assertSame('paid', $rental->billingStatusFor(2026, 12, Carbon::parse('2026-12-15')));
    }
}
