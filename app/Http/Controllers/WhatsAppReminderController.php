<?php

namespace App\Http\Controllers;

use App\Models\WhatsAppReminderLog;
use App\Models\WhatsAppSetting;
use App\Services\WhatsAppReminderService;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class WhatsAppReminderController extends Controller
{
    public function index(WhatsAppReminderService $service): View
    {
        $setting = WhatsAppSetting::current();
        $hasToken = WhatsAppSetting::hasFonnteToken();
        $dueToday = $service->findDueReminders($setting);
        $logs = WhatsAppReminderLog::query()
            ->with(['tenant', 'rental.room'])
            ->latest('sent_at')
            ->limit(15)
            ->get();

        return view('reminders.index', compact(
            'setting',
            'hasToken',
            'dueToday',
            'logs',
        ));
    }

    public function update(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'driver' => ['required', Rule::in([WhatsAppSetting::DRIVER_LOG, WhatsAppSetting::DRIVER_FONNTE])],
            'overdue_days' => ['required', 'integer', 'min:1', 'max:14'],
            'send_time' => ['required', 'regex:/^\d{2}:\d{2}$/'],
            'min_delay_seconds' => ['required', 'integer', 'min:5', 'max:60'],
            'max_delay_seconds' => ['required', 'integer', 'min:5', 'max:120', 'gte:min_delay_seconds'],
            'message_template' => ['required', 'string', 'max:1000'],
        ], [
            'max_delay_seconds.gte' => 'Jeda maksimal tidak boleh lebih kecil dari jeda minimal.',
            'message_template.required' => 'Template pesan wajib diisi.',
        ]);

        $setting = WhatsAppSetting::current();
        $setting->update([
            'is_enabled' => $request->boolean('is_enabled'),
            'driver' => $validated['driver'],
            'send_h_minus_3' => $request->boolean('send_h_minus_3'),
            'send_due_day' => $request->boolean('send_due_day'),
            'send_overdue' => $request->boolean('send_overdue'),
            'overdue_days' => (int) $validated['overdue_days'],
            'send_time' => $validated['send_time'],
            'min_delay_seconds' => (int) $validated['min_delay_seconds'],
            'max_delay_seconds' => (int) $validated['max_delay_seconds'],
            'message_template' => trim($validated['message_template']),
        ]);

        return redirect()
            ->route('reminders.index')
            ->with('success', 'Pengaturan pengingat WhatsApp berhasil disimpan.');
    }

    public function runNow(WhatsAppReminderService $service): RedirectResponse
    {
        $result = $service->runScheduled(force: true);

        if ($result['failed'] > 0) {
            return redirect()
                ->route('reminders.index')
                ->with('error', $result['message']);
        }

        return redirect()
            ->route('reminders.index')
            ->with('success', $result['message']);
    }
}
