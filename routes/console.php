<?php

use App\Models\WhatsAppSetting;
use Illuminate\Foundation\Inspiring;
use Illuminate\Support\Facades\Artisan;
use Illuminate\Support\Facades\Schedule;
use Illuminate\Support\Facades\Schema;

Artisan::command('inspire', function () {
    $this->comment(Inspiring::quote());
})->purpose('Display an inspiring quote');

Schedule::command('minikos:send-whatsapp-reminders')
    ->everyMinute()
    ->timezone('Asia/Jakarta')
    ->withoutOverlapping()
    ->when(function (): bool {
        if (! Schema::hasTable('whatsapp_settings')) {
            return false;
        }

        $setting = WhatsAppSetting::current();

        return $setting->is_enabled
            && now('Asia/Jakarta')->format('H:i') === $setting->send_time;
    });
