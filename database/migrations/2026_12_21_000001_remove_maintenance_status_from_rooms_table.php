<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

return new class extends Migration
{
    public function up(): void
    {
        DB::table('rooms')
            ->where('status', 'maintenance')
            ->update(['status' => 'available']);

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE rooms ADD CONSTRAINT rooms_status_check CHECK (status IN ('available', 'occupied'))"
            );
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE rooms DROP CHECK rooms_status_check');
        }
    }
};
