<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        $rooms = DB::table('rooms')->select('id', 'room_number')->get();

        foreach ($rooms as $room) {
            if (preg_match('/^0+([1-9][0-9]?)$/', $room->room_number, $matches)) {
                $normalized = $matches[1];

                $exists = DB::table('rooms')
                    ->where('room_number', $normalized)
                    ->where('id', '!=', $room->id)
                    ->exists();

                if (! $exists) {
                    DB::table('rooms')
                        ->where('id', $room->id)
                        ->update(['room_number' => $normalized]);
                }
            }
        }
    }

    public function down(): void
    {
        // Tidak mengembalikan awalan 0 karena penomoran baru adalah 1-99 tanpa 0 di depan.
    }
};
