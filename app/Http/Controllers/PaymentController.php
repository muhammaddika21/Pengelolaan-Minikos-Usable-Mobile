<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Rental;
use Carbon\Carbon;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\View\View;
use Symfony\Component\HttpFoundation\StreamedResponse;

class PaymentController extends Controller
{
    public function index(Request $request): View
    {
        $now = now();
        $year = $request->integer('tahun', $now->year);
        $month = $request->integer('bulan', $now->month);

        if ($year < 2020 || $year > 2100) {
            $year = $now->year;
        }
        if ($month < 1 || $month > 12) {
            $month = $now->month;
        }

        $tab = $request->query('tab') === 'paid' ? 'paid' : 'unpaid';

        $periodStart = Carbon::createFromDate($year, $month, 1)->startOfDay();
        $periodEnd = $periodStart->copy()->endOfMonth();

        $rentals = Rental::with([
            'room',
            'tenant',
            'payments' => fn ($query) => $query
                ->where('billing_year', $year)
                ->where('billing_month', $month),
        ])
            ->whereDate('start_date', '<=', $periodEnd->toDateString())
            ->where(function ($query) use ($periodStart) {
                $query->whereNull('end_date')
                    ->orWhereDate('end_date', '>=', $periodStart->toDateString());
            })
            ->get();

        $statusPriority = [
            'overdue' => 1,
            'due_soon' => 2,
            'upcoming' => 3,
        ];

        $unpaidItems = collect();
        $paidItems = collect();

        foreach ($rentals as $rental) {
            $payment = $rental->paymentFor($year, $month);

            if ($payment) {
                $paidItems->push([
                    'rental' => $rental,
                    'payment' => $payment,
                    'due_date' => $rental->dueDateFor($year, $month),
                ]);
            } elseif ($rental->status === Rental::STATUS_ACTIVE) {
                $billingStatus = $rental->billingStatusFor($year, $month);
                $unpaidItems->push([
                    'rental' => $rental,
                    'billing_status' => $billingStatus,
                    'due_date' => $rental->dueDateFor($year, $month),
                    'priority' => $statusPriority[$billingStatus] ?? 4,
                ]);
            }
        }

        $unpaidItems = $unpaidItems->sortBy([
            ['priority', 'asc'],
            fn ($item) => $item['due_date']->timestamp,
        ])->values();

        $paidItems = $paidItems->sortByDesc(
            fn ($item) => $item['payment']->paid_at->timestamp
        )->values();

        $totalIncome = $paidItems->sum(fn ($item) => $item['payment']->amount);

        $prevPeriod = $periodStart->copy()->subMonth();
        $nextPeriod = $periodStart->copy()->addMonth();

        $viewName = $request->ajax() ? 'payments._content' : 'payments.index';

        return view($viewName, compact(
            'year',
            'month',
            'tab',
            'periodStart',
            'prevPeriod',
            'nextPeriod',
            'unpaidItems',
            'paidItems',
            'totalIncome'
        ));
    }

    public function create(Request $request, Rental $rental): View|RedirectResponse
    {
        $now = now();
        $year = $request->integer('tahun', $now->year);
        $month = $request->integer('bulan', $now->month);

        if ($year < 2020 || $year > 2100) {
            $year = $now->year;
        }
        if ($month < 1 || $month > 12) {
            $month = $now->month;
        }

        $rental->load(['room', 'tenant']);

        $existingPayment = $rental->paymentFor($year, $month);
        if ($existingPayment) {
            return redirect()->route('payments.index', [
                'tahun' => $year,
                'bulan' => $month,
                'tab' => 'paid',
            ])->with('success', "Pembayaran Kamar {$rental->room->room_number} bulan ini sudah tercatat lunas.");
        }

        $periodDate = Carbon::createFromDate($year, $month, 1);
        $dueDate = $rental->dueDateFor($year, $month);

        return view('payments.create', compact(
            'rental',
            'year',
            'month',
            'periodDate',
            'dueDate'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'rental_id' => ['required', 'integer', 'exists:rentals,id'],
            'billing_year' => ['required', 'integer', 'min:2020', 'max:2100'],
            'billing_month' => ['required', 'integer', 'min:1', 'max:12'],
            'amount' => ['required', 'integer', 'min:300000', 'max:100000000'],
            'paid_at' => ['required', 'date'],
            'proof_file' => ['nullable', 'file', 'mimes:jpg,jpeg,png,webp,pdf', 'max:5120'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'amount.required' => 'Nominal pembayaran wajib diisi.',
            'amount.integer' => 'Nominal harus berupa angka tanpa titik.',
            'amount.min' => 'Nominal pembayaran minimal Rp 300.000.',
            'paid_at.required' => 'Tanggal transfer wajib diisi.',
            'proof_file.mimes' => 'Bukti transfer harus berupa gambar (JPG/PNG/WEBP) atau PDF.',
            'proof_file.max' => 'Ukuran bukti transfer maksimal 5 MB.',
        ]);

        $rental = Rental::with(['room', 'tenant'])->findOrFail($data['rental_id']);

        $alreadyPaid = Payment::where('rental_id', $rental->id)
            ->where('billing_year', $data['billing_year'])
            ->where('billing_month', $data['billing_month'])
            ->exists();

        if ($alreadyPaid) {
            return redirect()->route('payments.index', [
                'tahun' => $data['billing_year'],
                'bulan' => $data['billing_month'],
                'tab' => 'paid',
            ])->with('error', "Pembayaran Kamar {$rental->room->room_number} untuk bulan ini sudah tercatat lunas sebelumnya.");
        }

        $proofPath = null;
        if ($request->hasFile('proof_file')) {
            $proofPath = Storage::disk('local')->putFile('payment-proofs', $request->file('proof_file'));
        }

        Payment::create([
            'rental_id' => $rental->id,
            'billing_year' => $data['billing_year'],
            'billing_month' => $data['billing_month'],
            'amount' => $data['amount'],
            'paid_at' => $data['paid_at'],
            'proof_path' => $proofPath,
            'notes' => $data['notes'] ?? null,
        ]);

        $periodName = Carbon::createFromDate($data['billing_year'], $data['billing_month'], 1)
            ->locale('id')
            ->translatedFormat('F Y');

        return redirect()->route('payments.index', [
            'tahun' => $data['billing_year'],
            'bulan' => $data['billing_month'],
            'tab' => 'paid',
        ])->with('success', "Pembayaran Kamar {$rental->room->room_number} ({$rental->tenant->name}) untuk {$periodName} berhasil dicatat lunas.");
    }

    public function proof(Payment $payment): StreamedResponse
    {
        abort_if(
            blank($payment->proof_path) || ! Storage::disk('local')->exists($payment->proof_path),
            404
        );

        return Storage::disk('local')->response($payment->proof_path, null, [
            'X-Content-Type-Options' => 'nosniff',
            'Cache-Control' => 'private, no-store, max-age=0',
        ]);
    }

    public function destroy(Payment $payment): RedirectResponse
    {
        $year = $payment->billing_year;
        $month = $payment->billing_month;

        $payment->load(['rental.room', 'rental.tenant']);

        if ($payment->proof_path && Storage::disk('local')->exists($payment->proof_path)) {
            Storage::disk('local')->delete($payment->proof_path);
        }

        $roomNumber = $payment->rental->room->room_number;
        $payment->delete();

        return redirect()->route('payments.index', [
            'tahun' => $year,
            'bulan' => $month,
            'tab' => 'unpaid',
        ])->with('success', "Catatan pembayaran Kamar {$roomNumber} dibatalkan.");
    }
}
