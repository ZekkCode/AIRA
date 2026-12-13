<?php

namespace Database\Seeders;

use App\Models\DoctorSchedule;
use App\Models\Poli;
use App\Models\PoliQueueSession;
use App\Models\User;
use Carbon\Carbon;
use Illuminate\Database\Seeder;

class PoliAndScheduleSeeder extends Seeder
{
    public function run(): void
    {
        $polis = [
            ['code' => 'P001', 'name' => 'Poli Umum', 'floor' => '1'],
            ['code' => 'P002', 'name' => 'Poli Gigi', 'floor' => '2'],
            ['code' => 'P003', 'name' => 'Poli Kandungan', 'floor' => '2'],
            ['code' => 'P004', 'name' => 'Poli Anak', 'floor' => '1'],
            ['code' => 'P005', 'name' => 'Poli Penyakit Dalam', 'floor' => '3'],
        ];

        $poliIds = [];
        foreach ($polis as $poli) {
            $created = Poli::updateOrCreate(
                ['code' => $poli['code']],
                $poli
            );
            $poliIds[$poli['code']] = $created->id;
        }

        $doctors = User::where('role', 'dokter')->get()->keyBy('email');

        $schedules = [
            [
                'doctor_email' => 'dokter@demo.com',
                'poli_code' => 'P001',
                'day_of_week' => Carbon::now()->dayOfWeek,
                'start_time' => '08:00:00',
                'end_time' => '14:00:00',
                'default_quota' => 30,
            ],
            [
                'doctor_email' => 'dokter@demo.com',
                'poli_code' => 'P005',
                'day_of_week' => Carbon::now()->dayOfWeek,
                'start_time' => '14:00:00',
                'end_time' => '18:00:00',
                'default_quota' => 20,
            ],
            [
                'doctor_email' => 'dokter2@demo.com',
                'poli_code' => 'P002',
                'day_of_week' => Carbon::now()->dayOfWeek,
                'start_time' => '08:00:00',
                'end_time' => '14:00:00',
                'default_quota' => 25,
            ],
            [
                'doctor_email' => 'dokter3@demo.com',
                'poli_code' => 'P004',
                'day_of_week' => Carbon::now()->dayOfWeek,
                'start_time' => '09:00:00',
                'end_time' => '15:00:00',
                'default_quota' => 20,
            ],
            [
                'doctor_email' => 'dokter@demo.com',
                'poli_code' => 'P001',
                'day_of_week' => (Carbon::now()->dayOfWeek + 1) % 7,
                'start_time' => '08:00:00',
                'end_time' => '14:00:00',
                'default_quota' => 30,
            ],
        ];

        foreach ($schedules as $schedule) {
            $doctor = $doctors[$schedule['doctor_email']] ?? null;
            if (! $doctor) continue;

            DoctorSchedule::updateOrCreate(
                [
                    'doctor_id' => $doctor->id,
                    'poli_id' => $poliIds[$schedule['poli_code']],
                    'day_of_week' => $schedule['day_of_week'],
                    'start_time' => $schedule['start_time'],
                ],
                [
                    'end_time' => $schedule['end_time'],
                    'default_quota' => $schedule['default_quota'],
                    'is_active' => true,
                ]
            );
        }

        foreach ($poliIds as $poliId) {
            PoliQueueSession::updateOrCreate(
                [
                    'poli_id' => $poliId,
                    'queue_date' => now()->toDateString(),
                ],
                [
                    'is_open' => true,
                    'opened_at' => now(),
                ]
            );
        }

        echo "  - Poli & jadwal dokter berhasil di-seed.\n";
    }
}
