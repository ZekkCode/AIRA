<?php

namespace App\Http\Controllers;

use App\Models\SystemConfig;
use Illuminate\Http\Request;

class SystemConfigController extends Controller
{
    private const OPERATIONAL_KEY = 'operational_settings';

    public function show()
    {
        $config = SystemConfig::query()->firstOrCreate(
            ['key' => self::OPERATIONAL_KEY],
            ['value' => $this->defaultConfig()]
        );

        return response()->json([
            'message' => 'Konfigurasi sistem berhasil diambil.',
            'data' => $config->value,
        ]);
    }

    public function update(Request $request)
    {
        $validated = $request->validate([
            'operational_hours_start' => ['required', 'date_format:H:i'],
            'operational_hours_end' => ['required', 'date_format:H:i', 'after:operational_hours_start'],
            'default_quota_per_session' => ['required', 'integer', 'min:1', 'max:500'],
            'notification_threshold_minutes' => ['required', 'integer', 'min:1', 'max:240'],
            'sms_enabled' => ['required', 'boolean'],
            'push_enabled' => ['required', 'boolean'],
        ]);

        $config = SystemConfig::query()->updateOrCreate(
            ['key' => self::OPERATIONAL_KEY],
            ['value' => $validated]
        );

        return response()->json([
            'message' => 'Konfigurasi sistem berhasil disimpan.',
            'data' => $config->value,
        ]);
    }

    private function defaultConfig(): array
    {
        return [
            'operational_hours_start' => '07:00',
            'operational_hours_end' => '16:00',
            'default_quota_per_session' => 30,
            'notification_threshold_minutes' => 30,
            'sms_enabled' => false,
            'push_enabled' => false,
        ];
    }
}
