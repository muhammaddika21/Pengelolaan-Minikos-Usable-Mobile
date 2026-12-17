<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('whatsapp_settings', function (Blueprint $table) {
            $table->id();
            $table->boolean('is_enabled')->default(false);
            $table->string('driver', 20)->default('log');
            $table->boolean('send_h_minus_3')->default(true);
            $table->boolean('send_due_day')->default(true);
            $table->boolean('send_overdue')->default(false);
            $table->unsignedTinyInteger('overdue_days')->default(1);
            $table->string('send_time', 5)->default('08:00');
            $table->unsignedTinyInteger('min_delay_seconds')->default(10);
            $table->unsignedTinyInteger('max_delay_seconds')->default(20);
            $table->text('message_template');
            $table->timestamps();
        });

        Schema::create('whatsapp_reminder_logs', function (Blueprint $table) {
            $table->id();
            $table->foreignId('rental_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tenant_id')->constrained()->cascadeOnDelete();
            $table->unsignedSmallInteger('billing_year');
            $table->unsignedTinyInteger('billing_month');
            $table->string('reminder_type', 20);
            $table->string('phone', 30);
            $table->text('message');
            $table->string('driver', 20);
            $table->string('status', 20);
            $table->text('provider_response')->nullable();
            $table->timestamp('sent_at')->nullable();
            $table->timestamps();

            $table->index(
                ['rental_id', 'billing_year', 'billing_month', 'reminder_type'],
                'wa_logs_rental_period_type_idx'
            );
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('whatsapp_reminder_logs');
        Schema::dropIfExists('whatsapp_settings');
    }
};
