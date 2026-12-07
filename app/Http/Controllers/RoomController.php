<?php

namespace App\Http\Controllers;

use App\Http\Requests\RoomRequest;
use App\Models\Room;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\View\View;

class RoomController extends Controller
{
    public function index(Request $request): View
    {
        $statusFilter = $request->query('status');
        $allowedStatuses = [
            Room::STATUS_AVAILABLE,
            Room::STATUS_OCCUPIED,
            Room::STATUS_MAINTENANCE,
        ];

        $query = Room::with('activeRental.tenant')->orderByNumber();

        if (in_array($statusFilter, $allowedStatuses, true)) {
            $query->where('status', $statusFilter);
        } else {
            $statusFilter = null;
        }

        $rooms = $query->get();

        $counts = [
            'all' => Room::count(),
            Room::STATUS_OCCUPIED => Room::where('status', Room::STATUS_OCCUPIED)->count(),
            Room::STATUS_AVAILABLE => Room::where('status', Room::STATUS_AVAILABLE)->count(),
            Room::STATUS_MAINTENANCE => Room::where('status', Room::STATUS_MAINTENANCE)->count(),
        ];

        $viewName = $request->ajax() ? 'rooms._list' : 'rooms.index';

        return view($viewName, compact('rooms', 'statusFilter', 'counts'));
    }

    public function create(): View
    {
        return view('rooms.create');
    }

    public function store(RoomRequest $request): RedirectResponse
    {
        $data = $request->validated();

        $room = Room::create([
            'room_number' => trim($data['room_number']),
            'monthly_price' => $data['monthly_price'],
            'status' => $data['status'] ?? Room::STATUS_AVAILABLE,
            'notes' => $data['notes'] ?? null,
        ]);

        return redirect()->route('rooms.index')
            ->with('success', "Kamar {$room->room_number} berhasil ditambahkan.");
    }

    public function show(Room $room): View
    {
        $room->load([
            'activeRental.tenant',
            'rentals' => fn ($query) => $query->with('tenant')->latest('start_date'),
        ]);

        return view('rooms.show', compact('room'));
    }

    public function edit(Room $room): View
    {
        $room->load('activeRental.tenant');

        return view('rooms.edit', compact('room'));
    }

    public function update(RoomRequest $request, Room $room): RedirectResponse
    {
        $data = $request->validated();
        $activeRental = $room->activeRental()->with('tenant')->first();
        $applyToActiveRental = $activeRental !== null && $request->boolean('apply_to_active_rental');

        // Jika sedang ada penghuni aktif, status kamar tetap 'occupied'
        $newStatus = $activeRental !== null
            ? Room::STATUS_OCCUPIED
            : ($data['status'] ?? $room->status);

        DB::transaction(function () use ($room, $data, $newStatus, $activeRental, $applyToActiveRental) {
            $room->update([
                'room_number' => trim($data['room_number']),
                'monthly_price' => $data['monthly_price'],
                'status' => $newStatus,
                'notes' => $data['notes'] ?? null,
            ]);

            if ($applyToActiveRental) {
                $activeRental->update([
                    'monthly_price' => $data['monthly_price'],
                ]);
            }
        });

        $message = "Data Kamar {$room->room_number} berhasil diperbarui.";
        if ($applyToActiveRental) {
            $message .= " Tarif kontrak {$activeRental->tenant->name} juga diperbarui.";
        }

        return redirect()->route('rooms.show', $room)
            ->with('success', $message);
    }

    public function destroy(Room $room): RedirectResponse
    {
        $activeRental = $room->activeRental()->with('tenant')->first();
        if ($activeRental) {
            return redirect()->route('rooms.show', $room)
                ->with('error', "Kamar {$room->room_number} sedang ditempati oleh {$activeRental->tenant->name}. Akhiri sewa (Keluar Kos) terlebih dahulu sebelum menghapus kamar.");
        }

        $number = $room->room_number;

        if ($room->rentals()->exists()) {
            $room->delete();

            return redirect()->route('rooms.index')
                ->with('success', "Kamar {$number} berhasil dihapus dari daftar aktif. Riwayat penyewaan dan pembayaran sebelumnya tetap tersimpan aman.");
        }

        $room->forceDelete();

        return redirect()->route('rooms.index')
            ->with('success', "Kamar {$number} berhasil dihapus.");
    }
}
