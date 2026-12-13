<?php

namespace App\Http\Controllers;

use App\Events\QueueUpdated;
use App\Models\ActivityLog;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\PatientScheduleSelection;
use App\Models\PoliQueueSession;
use App\Models\User;
use App\Models\SystemConfig;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Database\QueryException;
use Illuminate\Validation\Rule;
use Illuminate\Support\Str;

class DoctorScheduleController extends Controller
{
    public function adminDoctors()
    {
        $doctors = User::query()
            ->where('role', 'dokter')
            ->where('is_active', true)
            ->orderBy('name')
            ->get(['id', 'name', 'email']);

        return response()->json([
            'message' => 'Daftar dokter berhasil diambil.',
            'data' => $doctors,
        ]);
    }

    public function adminIndex(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => ['nullable', 'integer', 'exists:users,id'],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
            'day_of_week' => ['nullable', 'integer', 'between:0,6'],
            'is_active' => ['nullable', 'boolean'],
            'appointment_date' => ['nullable', 'date'],
        ]);

        $apptDate = isset($validated['appointment_date'])
            ? Carbon::parse($validated['appointment_date'])->toDateString()
            : now()->toDateString();

        $schedules = DoctorSchedule::query()
            ->with(['doctor:id,name,role', 'poli:id,code,name'])
            ->when(isset($validated['doctor_id']), fn ($q) => $q->where('doctor_id', $validated['doctor_id']))
            ->when(isset($validated['poli_id']), fn ($q) => $q->where('poli_id', $validated['poli_id']))
            ->when(isset($validated['day_of_week']), fn ($q) => $q->where('day_of_week', $validated['day_of_week']))
            ->when(array_key_exists('is_active', $validated), fn ($q) => $q->where('is_active', $validated['is_active']))
            ->orderBy('doctor_id')
            ->orderBy('poli_id')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
            ->map(function ($item) use ($apptDate) {
                $bookedCount = PatientScheduleSelection::query()
                    ->where('doctor_schedule_id', $item->id)
                    ->whereDate('appointment_date', $apptDate)
                    ->whereIn('status', ['registered', 'booked', 'called', 'in_progress'])
                    ->count();
                $remaining = max(0, (int) ($item->default_quota ?? 30) - $bookedCount);

                return [
                    'id' => $item->id,
                    'doctor_id' => $item->doctor_id,
                    'doctor_name' => $item->doctor->name,
                    'poli_id' => $item->poli_id,
                    'poli_code' => $item->poli->code,
                    'poli_name' => $item->poli->name,
                    'day_of_week' => $item->day_of_week,
                    'day_label' => $this->dayLabel($item->day_of_week),
                    'start_time' => $item->start_time,
                    'end_time' => $item->end_time,
                    'default_quota' => $item->default_quota,
                    'booked' => $bookedCount,
                    'remaining_quota' => $remaining,
                    'is_active' => $item->is_active,
                ];
            });

        return response()->json([
            'message' => 'Daftar jadwal dokter berhasil diambil.',
            'data' => $schedules,
        ]);
    }

    public function adminStore(Request $request)
    {
        $validated = $request->validate([
            'doctor_id' => [
                'required',
                'integer',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('role', 'dokter')),
            ],
            'poli_id' => ['required', 'integer', 'exists:polis,id'],
            'day_of_week' => ['required', 'integer', 'between:0,6'],
            'start_time' => ['required', 'date_format:H:i'],
            'end_time' => ['required', 'date_format:H:i', 'after:start_time'],
            'default_quota' => ['nullable', 'integer', 'min:1', 'max:500'],
            'is_active' => ['nullable', 'boolean'],
        ]);

        $this->checkOverlap(
            doctorId: $validated['doctor_id'],
            dayOfWeek: $validated['day_of_week'],
            startTime: $validated['start_time'],
            endTime: $validated['end_time'],
            excludeId: null,
        );

        try {
            $schedule = DoctorSchedule::create([
                ...$validated,
                'default_quota' => $validated['default_quota'] ?? 30,
                'is_active' => $validated['is_active'] ?? true,
            ]);
        } catch (QueryException $exception) {
            if ((int) $exception->getCode() === 23000) {
                return response()->json([
                    'message' => 'Jadwal bentrok: dokter sudah memiliki jadwal pada poli, hari, dan jam mulai tersebut.',
                ], 422);
            }

            throw $exception;
        }

        return response()->json([
            'message' => 'Jadwal dokter berhasil dibuat.',
            'data' => $schedule->load(['doctor:id,name', 'poli:id,code,name']),
        ], 201);
    }

    public function adminUpdate(Request $request, DoctorSchedule $doctorSchedule)
    {
        $validated = $request->validate([
            'doctor_id' => [
                'sometimes',
                'integer',
                Rule::exists('users', 'id')->where(fn ($q) => $q->where('role', 'dokter')),
            ],
            'poli_id' => ['sometimes', 'integer', 'exists:polis,id'],
            'day_of_week' => ['sometimes', 'integer', 'between:0,6'],
            'start_time' => ['sometimes', 'date_format:H:i'],
            'end_time' => ['sometimes', 'date_format:H:i'],
            'default_quota' => ['sometimes', 'integer', 'min:1', 'max:500'],
            'is_active' => ['sometimes', 'boolean'],
        ]);

        $nextStart = $validated['start_time'] ?? $doctorSchedule->start_time;
        $nextEnd = $validated['end_time'] ?? $doctorSchedule->end_time;
        if (strtotime($nextEnd) <= strtotime($nextStart)) {
            return response()->json([
                'message' => 'end_time harus lebih besar dari start_time.',
            ], 422);
        }

        $targetDoctorId = (int) ($validated['doctor_id'] ?? $doctorSchedule->doctor_id);
        $targetDay = (int) ($validated['day_of_week'] ?? $doctorSchedule->day_of_week);

        $this->checkOverlap(
            doctorId: $targetDoctorId,
            dayOfWeek: $targetDay,
            startTime: $nextStart,
            endTime: $nextEnd,
            excludeId: (int) $doctorSchedule->id,
        );

        try {
            $doctorSchedule->update($validated);
        } catch (QueryException $exception) {
            if ((int) $exception->getCode() === 23000) {
                return response()->json([
                    'message' => 'Perubahan bentrok dengan jadwal lain milik dokter tersebut.',
                ], 422);
            }

            throw $exception;
        }

        return response()->json([
            'message' => 'Jadwal dokter berhasil diperbarui.',
            'data' => $doctorSchedule->fresh()->load(['doctor:id,name', 'poli:id,code,name']),
        ]);
    }

    public function adminDestroy(DoctorSchedule $doctorSchedule)
    {
        $doctorSchedule->delete();

        return response()->json([
            'message' => 'Jadwal dokter berhasil dihapus.',
        ]);
    }

    public function index(Request $request)
    {
        $validated = $request->validate([
            'search' => ['nullable', 'string', 'max:100'],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
            'day_of_week' => ['nullable', 'integer', 'between:0,6'],
            'appointment_date' => ['nullable', 'date'],
        ]);

        $search = $validated['search'] ?? null;
        $apptDate = isset($validated['appointment_date'])
            ? Carbon::parse($validated['appointment_date'])->toDateString()
            : now()->toDateString();

        $schedules = DoctorSchedule::query()
            ->with(['doctor:id,name', 'poli:id,code,name'])
            ->where('is_active', true)
            ->when(isset($validated['poli_id']), function ($query) use ($validated) {
                $query->where('poli_id', $validated['poli_id']);
            })
            ->when(isset($validated['day_of_week']), function ($query) use ($validated) {
                $query->where('day_of_week', $validated['day_of_week']);
            })
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->whereHas('doctor', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('poli', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('poli_id')
            ->orderBy('doctor_id')
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
            ->groupBy(fn ($schedule) => $schedule->doctor_id.'-'.$schedule->poli_id)
            ->values()
            ->map(function ($group) use ($apptDate) {
                $first = $group->first();

                return [
                    'doctor_id' => $first->doctor_id,
                    'doctor_name' => $first->doctor->name,
                    'poli_id' => $first->poli_id,
                    'poli_code' => $first->poli->code,
                    'poli_name' => $first->poli->name,
                    'schedules' => $group->map(function ($item) use ($apptDate) {
                        $bookedCount = PatientScheduleSelection::query()
                            ->where('doctor_schedule_id', $item->id)
                            ->whereDate('appointment_date', $apptDate)
                            ->whereIn('status', ['registered', 'booked', 'called', 'in_progress'])
                            ->count();
                        $remaining = max(0, (int) ($item->default_quota ?? 30) - $bookedCount);

                        return [
                            'doctor_schedule_id' => $item->id,
                            'day_of_week' => $item->day_of_week,
                            'day_label' => $this->dayLabel($item->day_of_week),
                            'start_time' => $item->start_time,
                            'end_time' => $item->end_time,
                            'default_quota' => $item->default_quota,
                            'booked' => $bookedCount,
                            'remaining_quota' => $remaining,
                        ];
                    })->values(),
                ];
            });

        return response()->json([
            'message' => 'Jadwal dokter berhasil diambil.',
            'data' => $schedules,
        ]);
    }

    public function choose(Request $request)
    {
        $validated = $request->validate([
            'doctor_schedule_id' => ['required', 'integer', 'exists:doctor_schedules,id'],
            'appointment_date' => ['required', 'date', 'after_or_equal:today'],
            'is_priority' => ['nullable', 'boolean'],
            'priority_note' => ['nullable', 'string', 'max:255'],
            'patient_type' => ['nullable', 'string', 'in:umum,bpjs'],
        ]);

        $schedule = DoctorSchedule::query()->findOrFail($validated['doctor_schedule_id']);
        $appointmentDate = Carbon::parse($validated['appointment_date']);
        $incomingDayOfWeek = $appointmentDate->dayOfWeek;

        if ($incomingDayOfWeek !== (int) $schedule->day_of_week) {
            return response()->json([
                'message' => 'Tanggal yang dipilih tidak sesuai hari praktik dokter.',
                'expected_day' => $this->dayLabel((int) $schedule->day_of_week),
            ], 422);
        }

        $session = PoliQueueSession::query()
            ->where('poli_id', $schedule->poli_id)
            ->whereDate('queue_date', $appointmentDate->toDateString())
            ->first();

        if ($session && ! $session->is_open) {
            return response()->json([
                'message' => 'Sesi antrean poli sedang ditutup.',
            ], 409);
        }

        $patient = $request->user()->patient;
        if (! $patient) {
            return response()->json([
                'message' => 'Data pasien tidak ditemukan. Silakan lengkapi profil terlebih dahulu.',
            ], 422);
        }
        $patientId = (int) $patient->id;

        $selection = DB::transaction(function () use ($schedule, $appointmentDate, $patientId, $validated, $session) {
            $existingAny = PatientScheduleSelection::query()
                ->where('patient_id', $patientId)
                ->where('doctor_schedule_id', $schedule->id)
                ->whereDate('appointment_date', $appointmentDate->toDateString())
                ->first();

            if ($existingAny) {
                if (in_array($existingAny->status, ['registered', 'booked', 'called', 'in_progress'], true)) {
                    return ['type' => 'exists', 'data' => $existingAny];
                }

                $bookedCount = PatientScheduleSelection::query()
                    ->where('doctor_schedule_id', $schedule->id)
                    ->whereDate('appointment_date', $appointmentDate->toDateString())
                    ->whereIn('status', ['registered', 'booked', 'called', 'in_progress'])
                    ->lockForUpdate()
                    ->count();

                $globalConfig = SystemConfig::query()->where('key', 'operational_settings')->first();
                $globalDefaultQuota = (int) ($globalConfig?->value['default_quota_per_session'] ?? 30);
                $quota = (int) ($session?->quota_override ?: $schedule->default_quota ?: $globalDefaultQuota);
                if ($bookedCount >= $quota) {
                    return ['type' => 'full', 'data' => null];
                }

                $queueEstimate = $bookedCount + 1;

                $existingAny->update([
                    'status' => 'registered',
                    'queue_estimate' => $queueEstimate,
                    'qr_token' => Str::upper(Str::random(40)),
                    'qr_issued_at' => now(),
                    'finished_at' => null,
                    'is_priority' => (bool) ($validated['is_priority'] ?? false),
                    'priority_note' => $validated['priority_note'] ?? null,
                    'patient_type' => $validated['patient_type'] ?? 'umum',
                ]);

                $refreshed = $existingAny->fresh();
                event(new QueueUpdated($refreshed, 'registered'));

                return ['type' => 'reused', 'data' => $refreshed];
            }

            $bookedCount = PatientScheduleSelection::query()
                ->where('doctor_schedule_id', $schedule->id)
                ->whereDate('appointment_date', $appointmentDate->toDateString())
                ->whereIn('status', ['registered', 'booked', 'called', 'in_progress'])
                ->lockForUpdate()
                ->count();

            $globalConfig = SystemConfig::query()->where('key', 'operational_settings')->first();
            $globalDefaultQuota = (int) ($globalConfig?->value['default_quota_per_session'] ?? 30);
            $quota = (int) ($session?->quota_override ?: $schedule->default_quota ?: $globalDefaultQuota);
            if ($bookedCount >= $quota) {
                return ['type' => 'full', 'data' => null];
            }

            $queueEstimate = $bookedCount + 1;

            $created = PatientScheduleSelection::query()->create([
                'patient_id' => $patientId,
                'doctor_schedule_id' => $schedule->id,
                'appointment_date' => $appointmentDate->toDateString(),
                'queue_estimate' => $queueEstimate,
                'is_priority' => (bool) ($validated['is_priority'] ?? false),
                'priority_note' => $validated['priority_note'] ?? null,
                'registration_channel' => 'online',
                'patient_type' => $validated['patient_type'] ?? 'umum',
                'qr_token' => Str::upper(Str::random(40)),
                'qr_issued_at' => now(),
                'status' => 'registered',
            ]);

            event(new QueueUpdated($created->fresh(), 'registered'));

            return ['type' => 'created', 'data' => $created];
        });

        if ($selection['type'] === 'full') {
            return response()->json([
                'message' => 'Kuota jadwal pada tanggal tersebut sudah penuh.',
            ], 409);
        }

        if ($selection['type'] === 'exists') {
            return response()->json([
                'message' => 'Pasien sudah memilih jadwal ini pada tanggal tersebut.',
                'data' => $selection['data'],
            ]);
        }

        if ($selection['type'] === 'created' || $selection['type'] === 'reused') {
            try {
                ActivityLog::query()->create([
                    'user_id' => $request->user()?->id,
                    'action' => 'online_registered',
                    'description' => "Pasien {$request->user()?->name} mendaftar antrean online di {$schedule->poli?->name}",
                ]);
            } catch (\Throwable) {
            }
        }

        return response()->json([
            'message' => 'Jadwal berhasil dipilih.',
            'data' => $selection['data'],
        ], 201);
    }

    public function doctorMySchedules(Request $request)
    {
        $schedules = DoctorSchedule::query()
            ->with(['poli:id,name'])
            ->where('doctor_id', $request->user()->id)
            ->where('is_active', true)
            ->orderBy('day_of_week')
            ->orderBy('start_time')
            ->get()
            ->map(fn ($item) => [
                'id' => $item->id,
                'day_of_week' => $item->day_of_week,
                'day_label' => $this->dayLabel($item->day_of_week),
                'start_time' => $item->start_time,
                'end_time' => $item->end_time,
                'poli_name' => $item->poli->name,
                'poli_id' => $item->poli_id,
            ]);

        return response()->json([
            'message' => 'Jadwal praktik berhasil diambil.',
            'data' => $schedules,
        ]);
    }

    public function patientActiveQueue(Request $request)
    {
        $patient = $request->user()->patient;
        if (! $patient) {
            return response()->json([
                'message' => 'Data pasien tidak ditemukan. Silakan lengkapi profil terlebih dahulu.',
            ], 422);
        }
        $patientId = (int) $patient->id;

        $activeQueue = PatientScheduleSelection::query()
            ->with([
                'doctorSchedule.doctor:id,name',
                'doctorSchedule.poli:id,name',
            ])
            ->where('patient_id', $patientId)
            ->whereIn('status', ['registered', 'booked', 'called', 'in_progress'])
            ->orderByDesc('appointment_date')
            ->orderByDesc('id')
            ->first();

        if (! $activeQueue) {
            return response()->json([
                'message' => 'Belum ada antrean aktif.',
                'data' => null,
            ]);
        }

        $schedule = $activeQueue->doctorSchedule;
        $doctorName = $schedule?->doctor?->name;
        $poliName = $schedule?->poli?->name;

        $queueNumber = (int) ($activeQueue->queue_estimate ?? 0);

        $currentlyServedNumber = PatientScheduleSelection::query()
            ->where('doctor_schedule_id', $activeQueue->doctor_schedule_id)
            ->whereDate('appointment_date', optional($activeQueue->appointment_date)->toDateString())
            ->whereIn('status', ['called', 'in_progress'])
            ->max('queue_estimate');

        $currentNumber = (int) ($currentlyServedNumber ?? 0);

        return response()->json([
            'message' => 'Antrean aktif berhasil diambil.',
            'data' => [
                'id' => $activeQueue->id,
                'patient_type' => $activeQueue->patient_type ?? 'umum',
                'patient_name' => $activeQueue->patient?->name,
                'status' => $activeQueue->status,
                'appointment_date' => optional($activeQueue->appointment_date)->toDateString(),
                'queue_estimate' => $queueNumber,
                'queue_number' => $queueNumber > 0 ? ($activeQueue->patient_type === 'bpjs' ? 'B' : 'A').'-'.str_pad((string) $queueNumber, 3, '0', STR_PAD_LEFT) : null,
                'current_number' => $currentNumber,
                'current_queue_number' => $currentNumber > 0 ? ($activeQueue->patient_type === 'bpjs' ? 'B' : 'A').'-'.str_pad((string) $currentNumber, 3, '0', STR_PAD_LEFT) : null,
                'qr_token' => $activeQueue->qr_token,
                'doctor_schedule_id' => $activeQueue->doctor_schedule_id,
                'doctor_name' => $doctorName,
                'poli_name' => $poliName,
                'start_time' => $schedule?->start_time,
                'end_time' => $schedule?->end_time,
                'created_at' => $activeQueue->created_at,
            ],
        ]);
    }

    private function checkOverlap(int $doctorId, int $dayOfWeek, string $startTime, string $endTime, ?int $excludeId): void
    {
        $overlap = DoctorSchedule::query()
            ->where('doctor_id', $doctorId)
            ->where('day_of_week', $dayOfWeek)
            ->where('is_active', true)
            ->when($excludeId, fn ($q) => $q->where('id', '!=', $excludeId))
            ->where(function ($q) use ($startTime, $endTime) {
                $q->where(function ($sub) use ($startTime) {
                    $sub->where('start_time', '<', $startTime)
                        ->where('end_time', '>', $startTime);
                })->orWhere(function ($sub) use ($endTime) {
                    $sub->where('start_time', '<', $endTime)
                        ->where('end_time', '>', $endTime);
                })->orWhere(function ($sub) use ($startTime, $endTime) {
                    $sub->where('start_time', '>=', $startTime)
                        ->where('end_time', '<=', $endTime);
                });
            })
            ->exists();

        if ($overlap) {
            abort(response()->json([
                'message' => 'Jadwal bentrok: dokter sudah memiliki jadwal aktif di hari yang sama dengan jam kerja yang bertabrakan, meskipun di poli berbeda.',
            ], 422));
        }
    }

    private function dayLabel(int $dayOfWeek): string
    {
        return match ($dayOfWeek) {
            0 => 'Minggu',
            1 => 'Senin',
            2 => 'Selasa',
            3 => 'Rabu',
            4 => 'Kamis',
            5 => 'Jumat',
            6 => 'Sabtu',
            default => '-',
        };
    }
}
