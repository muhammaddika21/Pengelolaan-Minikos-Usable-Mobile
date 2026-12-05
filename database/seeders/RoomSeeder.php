<?php

namespace Database\Seeders;

use App\Models\Room;
use Illuminate\Database\Seeder;

class RoomSeeder extends Seeder
{
    public function run(): void
    {
        $prices = [
            700000, 700000, 750000, 750000, 750000,
            800000, 800000, 800000, 800000, 850000,
            850000, 850000, 900000, 900000,
        ];

        foreach ($prices as $index => $price) {
            $roomNumber = str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT);

            Room::firstOrCreate(
                ['room_number' => $roomNumber],
                [
                    'monthly_price' => $price,
                    'status' => Room::STATUS_AVAILABLE,
                ]
            );
        }
    }
}
