<?php

namespace App\Http\Controllers;

use App\Models\Rental;
use App\Models\Room;
use App\Models\Tenant;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\Rule;
use Illuminate\Validation\ValidationException;
use Illuminate\View\View;

class RentalController extends Controller
{
    public function create(Request $request): View
    {
        $availableRooms = Room::where('status', Room::STATUS_AVAILABLE)
            ->orderByNumber()
            ->get();

        $availableTenants = Tenant::whereDoesntHave('activeRental')
            ->orderBy('name')
            ->get();

        $selectedRoomId = $request->integer('room_id') ?: null;
        $selectedTenantId = $request->integer('tenant_id') ?: null;

        return view('rentals.create', compact(
            'availableRooms',
            'availableTenants',
            'selectedRoomId',
            'selectedTenantId'
        ));
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'room_id' => ['required', 'integer', 'exists:rooms,id'],
            'tenant_id' => ['required', 'integer', 'exists:tenants,id'],
            'start_date' => ['required', 'date'],
            'monthly_price' => ['nullable', 'integer', 'min:300000', 'max:100000000'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'room_id.required' => 'Kamar wajib dipilih.',
            'tenant_id.required' => 'Penghuni wajib dipilih.',
            'start_date.required' => 'Tanggal mulai masuk wajib diisi.',
            'monthly_price.integer' => 'Harga sewa harus berupa angka tanpa titik.',
            'monthly_price.min' => 'Harga sewa minimal Rp 300.000.',
        ]);

        $rental = DB::transaction(function () use ($data) {
            $room = Room::whereKey($data['room_id'])->lockForUpdate()->firstOrFail();

            if (! $room->isAvailable() || $room->activeRental()->exists()) {
                throw ValidationException::withMessages([
                    'room_id' => "Kamar {$room->room_number} sedang tidak kosong. Pilih kamar lain.",
                ]);
            }

            $tenant = Tenant::whereKey($data['tenant_id'])->lockForUpdate()->firstOrFail();

            if ($tenant->activeRental()->exists()) {
                throw ValidationException::withMessages([
                    'tenant_id' => "{$tenant->name} sedang menempati kamar lain. Akhiri atau pindahkan sewa sebelumnya dulu.",
                ]);
            }

            $startDate = Carbon::parse($data['start_date']);
            $price = $data['monthly_price'] ?? $room->monthly_price;

            $createdRental = Rental::create([
                'room_id' => $room->id,
                'tenant_id' => $tenant->id,
                'start_date' => $startDate->toDateString(),
                'due_day' => $startDate->day,
                'monthly_price' => $price,
                'status' => Rental::STATUS_ACTIVE,
                'key_returned' => false,
                'notes' => $data['notes'] ?? null,
            ]);

            $room->update(['status' => Room::STATUS_OCCUPIED]);

            return $createdRental;
        });

        $rental->load(['room', 'tenant']);

        return redirect()->route('rooms.show', $rental->room)
            ->with('success', "{$rental->tenant->name} berhasil dimasukkan ke Kamar {$rental->room->room_number}. Jatuh tempo setiap tanggal {$rental->due_day}.");
    }

    public function showCheckout(Rental $rental): View|RedirectResponse
    {
        if ($rental->status !== Rental::STATUS_ACTIVE) {
            return redirect()->route('rooms.show', $rental->room_id)
                ->with('error', 'Penyewaan ini sudah diakhiri sebelumnya.');
        }

        $rental->load(['room', 'tenant']);

        return view('rentals.checkout', compact('rental'));
    }

    public function checkout(Request $request, Rental $rental): RedirectResponse
    {
        if ($rental->status !== Rental::STATUS_ACTIVE) {
            return redirect()->route('rooms.show', $rental->room_id)
                ->with('error', 'Penyewaan ini sudah diakhiri sebelumnya.');
        }

        $data = $request->validate([
            'end_date' => ['required', 'date', 'after_or_equal:'.$rental->start_date->toDateString()],
            'key_returned' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'end_date.required' => 'Tanggal keluar wajib diisi.',
            'end_date.after_or_equal' => 'Tanggal keluar tidak boleh lebih awal dari tanggal masuk.',
        ]);

        $keyReturned = $request->boolean('key_returned');

        DB::transaction(function () use ($rental, $data, $keyReturned) {
            $lockedRental = Rental::whereKey($rental->id)->lockForUpdate()->firstOrFail();

            $lockedRental->update([
                'end_date' => $data['end_date'],
                'status' => Rental::STATUS_ENDED,
                'key_returned' => $keyReturned,
                'notes' => $data['notes'] ?? $lockedRental->notes,
            ]);

            $lockedRental->room()->update(['status' => Room::STATUS_AVAILABLE]);
        });

        $rental->load(['room', 'tenant']);

        $keyNote = $keyReturned
            ? 'Kunci sudah dikembalikan.'
            : 'Pengingat: kunci kamar belum dikembalikan.';

        return redirect()->route('rooms.show', $rental->room)
            ->with('success', "{$rental->tenant->name} sudah keluar dari Kamar {$rental->room->room_number}. {$keyNote}");
    }

    public function showMove(Rental $rental): View|RedirectResponse
    {
        if ($rental->status !== Rental::STATUS_ACTIVE) {
            return redirect()->route('rooms.show', $rental->room_id)
                ->with('error', 'Hanya penyewaan yang masih aktif yang bisa pindah kamar.');
        }

        $rental->load(['room', 'tenant']);

        $availableRooms = Room::where('status', Room::STATUS_AVAILABLE)
            ->where('id', '!=', $rental->room_id)
            ->orderByNumber()
            ->get();

        return view('rentals.move', compact('rental', 'availableRooms'));
    }

    public function move(Request $request, Rental $rental): RedirectResponse
    {
        if ($rental->status !== Rental::STATUS_ACTIVE) {
            return redirect()->route('rooms.show', $rental->room_id)
                ->with('error', 'Hanya penyewaan yang masih aktif yang bisa pindah kamar.');
        }

        $data = $request->validate([
            'new_room_id' => ['required', 'integer', 'exists:rooms,id', Rule::notIn([$rental->room_id])],
            'move_date' => ['required', 'date', 'after_or_equal:'.$rental->start_date->toDateString()],
            'monthly_price' => ['nullable', 'integer', 'min:300000', 'max:100000000'],
            'keep_due_day' => ['nullable', 'boolean'],
            'old_key_returned' => ['nullable', 'boolean'],
            'notes' => ['nullable', 'string', 'max:1000'],
        ], [
            'new_room_id.required' => 'Kamar tujuan wajib dipilih.',
            'move_date.required' => 'Tanggal pindah wajib diisi.',
            'move_date.after_or_equal' => 'Tanggal pindah tidak boleh lebih awal dari tanggal masuk sebelumnya.',
            'monthly_price.min' => 'Harga sewa minimal Rp 300.000.',
        ]);

        $keepDueDay = $request->boolean('keep_due_day', true);
        $oldKeyReturned = $request->boolean('old_key_returned', true);

        $newRental = DB::transaction(function () use ($rental, $data, $keepDueDay, $oldKeyReturned) {
            $oldRental = Rental::whereKey($rental->id)->lockForUpdate()->firstOrFail();
            $newRoom = Room::whereKey($data['new_room_id'])->lockForUpdate()->firstOrFail();

            if (! $newRoom->isAvailable() || $newRoom->activeRental()->exists()) {
                throw ValidationException::withMessages([
                    'new_room_id' => "Kamar {$newRoom->room_number} sedang tidak kosong. Pilih kamar lain.",
                ]);
            }

            $moveDate = Carbon::parse($data['move_date']);

            $oldRental->update([
                'end_date' => $moveDate->toDateString(),
                'status' => Rental::STATUS_ENDED,
                'key_returned' => $oldKeyReturned,
            ]);

            $oldRental->room()->update(['status' => Room::STATUS_AVAILABLE]);

            $created = Rental::create([
                'room_id' => $newRoom->id,
                'tenant_id' => $oldRental->tenant_id,
                'start_date' => $moveDate->toDateString(),
                'due_day' => $keepDueDay ? $oldRental->due_day : $moveDate->day,
                'monthly_price' => $data['monthly_price'] ?? $newRoom->monthly_price,
                'status' => Rental::STATUS_ACTIVE,
                'key_returned' => false,
                'notes' => $data['notes'] ?? null,
            ]);

            $newRoom->update(['status' => Room::STATUS_OCCUPIED]);

            return $created;
        });

        $newRental->load(['room', 'tenant']);

        return redirect()->route('rooms.show', $newRental->room)
            ->with('success', "{$newRental->tenant->name} berhasil dipindahkan ke Kamar {$newRental->room->room_number}.");
    }

    public function markKeyReturned(Request $request, Rental $rental): RedirectResponse|JsonResponse
    {
        $rental->load(['room', 'tenant']);

        $rental->update(['key_returned' => true]);

        $message = "Kunci Kamar {$rental->room->room_number} dari {$rental->tenant->name} sudah ditandai kembali.";

        if ($request->expectsJson() || $request->ajax()) {
            return response()->json([
                'ok' => true,
                'message' => $message,
            ]);
        }

        return back()->with('success', $message);
    }
}
