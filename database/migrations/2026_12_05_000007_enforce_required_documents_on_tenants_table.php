<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::table('tenants', function (Blueprint $table) {
            $table->string('ktp_path')->nullable(false)->change();
        });

        if (DB::getDriverName() === 'mysql') {
            DB::statement(
                "ALTER TABLE tenants ADD CONSTRAINT tenants_married_docs_check CHECK (
                    marital_status <> 'married'
                    OR (spouse_name IS NOT NULL AND kk_path IS NOT NULL AND marriage_book_path IS NOT NULL)
                )"
            );
        }
    }

    public function down(): void
    {
        if (DB::getDriverName() === 'mysql') {
            DB::statement('ALTER TABLE tenants DROP CHECK tenants_married_docs_check');
        }

        Schema::table('tenants', function (Blueprint $table) {
            $table->string('ktp_path')->nullable()->change();
        });
    }
};
