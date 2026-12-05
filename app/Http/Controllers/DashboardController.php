<?php

namespace App\Http\Controllers;

use App\Models\Payment;
use App\Models\Rental;
use App\Models\Room;
use Illuminate\View\View;

class DashboardController extends Controller
{
    public function index(): View
    {
        $today = now()->startOfDay();
        $year = $today->year;
        $month = $today->month;

        $totalRooms = Room::count();
        $occupiedRooms = Room::where('status', Room::STATUS_OCCUPIED)->count();
        $availableRooms = Room::where('status', Room::STATUS_AVAILABLE)->count();

        $activeRentals = Rental::active()
            ->with([
                'room',
                'tenant',
                'payments' => fn ($query) => $query
                    ->where('billing_year', $year)
                    ->where('billing_month', $month),
            ])
            ->get();

        $overdueItems = collect();
        $dueSoonItems = collect();
        $paidActiveCount = 0;

        foreach ($activeRentals as $rental) {
            $status = $rental->billingStatusFor($year, $month, $today);
            $dueDate = $rental->dueDateFor($year, $month);

            if ($status === 'paid') {
                $paidActiveCount++;
            } elseif ($status === 'overdue') {
                $overdueItems->push([
                    'rental' => $rental,
                    'due_date' => $dueDate,
                    'days_late' => (int) $dueDate->diffInDays($today),
                ]);
            } elseif ($status === 'due_soon') {
                $dueSoonItems->push([
                    'rental' => $rental,
                    'due_date' => $dueDate,
                    'days_left' => (int) $today->diffInDays($dueDate),
                ]);
            }
        }

        $overdueItems = $overdueItems->sortByDesc('days_late')->values();
        $dueSoonItems = $dueSoonItems->sortBy('days_left')->values();

        $unreturnedKeys = Rental::unreturnedKeys()
            ->with(['room', 'tenant'])
            ->latest('end_date')
            ->get();

        $monthlyIncome = (int) Payment::where('billing_year', $year)
            ->where('billing_month', $month)
            ->sum('amount');

        $totalActiveRentals = $activeRentals->count();

        return view('dashboard', compact(
            'today',
            'year',
            'month',
            'totalRooms',
            'occupiedRooms',
            'availableRooms',
            'monthlyIncome',
            'paidActiveCount',
            'totalActiveRentals',
            'overdueItems',
            'dueSoonItems',
            'unreturnedKeys'
        ));
    }
}
