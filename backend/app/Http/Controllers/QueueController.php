<?php

namespace App\Http\Controllers;

use App\Events\QueueUpdated;
use App\Models\ActivityLog;
use App\Models\DoctorSchedule;
use App\Models\Patient;
use App\Models\PatientScheduleSelection;
use App\Models\PoliQueueSession;
use App\Models\SystemConfig;
use App\Models\User;
use Illuminate\Http\Exceptions\HttpResponseException;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Str;

class QueueController extends Controller
{
    public function index(Request $request)
    {
        $validated = $request->validate([
            'appointment_date' => ['nullable', 'date'],
            'doctor_schedule_id' => ['nullable', 'integer', 'exists:doctor_schedules,id'],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
            'status' => ['nullable', 'string', 'in:registered,booked,called,in_progress,done,cancelled,skipped'],
            'search' => ['nullable', 'string', 'max:100'],
            'registration_channel' => ['nullable', 'string', 'in:walkin,online'],
            'only_open_session' => ['nullable', 'boolean'],
        ]);

        $appointmentDate = Carbon::parse($validated['appointment_date'] ?? now()->toDateString())->toDateString();
        $search = $validated['search'] ?? null;

        $user = $request->user();

        $rows = PatientScheduleSelection::query()
            ->with([
                'patient:id,name,nik,gender,date_of_birth',
                'doctorSchedule.doctor:id,name',
                'doctorSchedule.poli:id,name,code',
            ])
            ->whereDate('appointment_date', $appointmentDate)
            ->when($user && $user->role === 'dokter', fn ($q) => $q->whereHas('doctorSchedule', fn ($sq) => $sq->where('doctor_id', $user->id)))
            ->when(isset($validated['doctor_schedule_id']), fn ($q) => $q->where('doctor_schedule_id', $validated['doctor_schedule_id']))
            ->when(isset($validated['poli_id']), fn ($q) => $q->whereHas('doctorSchedule', fn ($sq) => $sq->where('poli_id', $validated['poli_id'])))
            ->when(isset($validated['status']), fn ($q) => $q->where('status', $validated['status']))
            ->when(isset($validated['registration_channel']), fn ($q) => $q->where('registration_channel', $validated['registration_channel']))
            ->when(
                ! empty($validated['only_open_session']),
                fn ($q) => $q->whereHas('doctorSchedule', fn ($sq) => $sq->whereHas('poli', fn ($pq) => $pq->whereHas(
                    'queueSessions',
                    fn ($qs) => $qs
                        ->whereDate('queue_date', $appointmentDate)
                        ->where('is_open', true)
                )))
            )
            ->when($search, function ($query) use ($search) {
                $query->where(function ($subQuery) use ($search) {
                    $subQuery
                        ->whereHas('patient', fn ($q) => $q->where('name', 'like', "%{$search}%"))
                        ->orWhereHas('doctorSchedule.poli', fn ($q) => $q->where('name', 'like', "%{$search}%"));
                });
            })
            ->orderBy('doctor_schedule_id')
            ->orderBy('queue_estimate')
            ->orderBy('id')
            ->get()
            ->map(fn ($row) => $this->transformQueueRow($row));

        return response()->json([
            'message' => 'Daftar antrean berhasil diambil.',
            'data' => $rows,
        ]);
    }

    public function openSession(Request $request)
    {
        $validated = $request->validate([
            'poli_id' => ['required', 'integer', 'exists:polis,id'],
            'queue_date' => ['nullable', 'date'],
            'quota_override' => ['nullable', 'integer', 'min:1', 'max:500'],
        ]);

        $queueDate = Carbon::parse($validated['queue_date'] ?? now()->toDateString())->toDateString();

        $session = PoliQueueSession::query()->updateOrCreate(
            [
                'poli_id' => $validated['poli_id'],
                'queue_date' => $queueDate,
            ],
            [
                'is_open' => true,
                'quota_override' => $validated['quota_override'] ?? null,
                'opened_at' => now(),
                'closed_at' => null,
            ]
        );

        $this->logActivity(
            'session_opened',
            "Sesi antrean poli dibuka",
            $request->user()?->id
        );

        return response()->json([
            'message' => 'Sesi antrean poli berhasil dibuka.',
            'data' => $session->fresh(),
        ]);
    }

    public function closeSession(Request $request)
    {
        $validated = $request->validate([
            'poli_id' => ['required', 'integer', 'exists:polis,id'],
            'queue_date' => ['nullable', 'date'],
        ]);

        $queueDate = Carbon::parse($validated['queue_date'] ?? now()->toDateString())->toDateString();

        $session = PoliQueueSession::query()->firstOrCreate(
            [
                'poli_id' => $validated['poli_id'],
                'queue_date' => $queueDate,
            ],
            [
                'is_open' => false,
            ]
        );

        $session->update([
            'is_open' => false,
            'closed_at' => now(),
        ]);

        $this->logActivity(
            'session_closed',
            "Sesi antrean poli ditutup",
            $request->user()?->id
        );

        return response()->json([
            'message' => 'Sesi antrean poli berhasil ditutup.',
            'data' => $session->fresh(),
        ]);
    }

    public function registerWalkIn(Request $request)
    {
        $validated = $request->validate([
            'nik' => ['required', 'digits:16'],
            'name' => ['nullable', 'string', 'max:255'],
            'doctor_schedule_id' => ['nullable', 'integer', 'exists:doctor_schedules,id'],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
            'appointment_date' => ['nullable', 'date', 'after_or_equal:today'],
            'is_priority' => ['nullable', 'boolean'],
            'priority_note' => ['nullable', 'string', 'max:255'],
            'patient_type' => ['nullable', 'string', 'max:20'],
            'date_of_birth' => ['nullable', 'date'],
            'gender' => ['nullable', 'string', 'in:L,P'],
            'phone' => ['nullable', 'string', 'max:20'],
            'address' => ['nullable', 'string', 'max:500'],
        ]);

        if (! isset($validated['doctor_schedule_id']) && ! isset($validated['poli_id'])) {
            return response()->json(['message' => 'doctor_schedule_id atau poli_id wajib diisi.'], 422);
        }

        $appointmentDate = Carbon::parse($validated['appointment_date'] ?? now()->toDateString())->toDateString();

        if (isset($validated['doctor_schedule_id'])) {
            $schedule = DoctorSchedule::query()->findOrFail($validated['doctor_schedule_id']);
        } else {
            $today = Carbon::parse($appointmentDate)->dayOfWeek;
            $schedule = DoctorSchedule::query()
                ->where('poli_id', $validated['poli_id'])
                ->where('day_of_week', $today)
                ->where('is_active', true)
                ->orderBy('start_time')
                ->first();

            if (! $schedule) {
                return response()->json([
                    'message' => 'Tidak ada jadwal dokter aktif untuk poli ini hari ini.',
                ], 404);
            }
        }

        $this->ensureSessionIsOpen((int) $schedule->poli_id, $appointmentDate);

        $patient = $this->findOrCreatePatientFromWalkIn(
            $validated['nik'],
            $validated['name'] ?? null,
            $validated['date_of_birth'] ?? null,
            $validated['gender'] ?? null,
            $validated['phone'] ?? null,
            $validated['address'] ?? null,
        );

        $patientType = strtolower($validated['patient_type'] ?? 'umum');
        if (! in_array($patientType, ['umum', 'bpjs'], true)) {
            $patientType = 'umum';
        }

        $selection = $this->createQueueSelection(
            schedule: $schedule,
            appointmentDate: $appointmentDate,
            patientId: (int) $patient->id,
            registrationChannel: 'walkin',
            isPriority: (bool) ($validated['is_priority'] ?? false),
            priorityNote: $validated['priority_note'] ?? null,
            patientType: $patientType,
        );

        $this->logActivity(
            'walkin_registered',
            "Pasien {$validated['name']} didaftarkan walk-in ke {$selection->doctorSchedule?->poli?->name}",
            $request->user()?->id
        );

        return response()->json([
            'message' => 'Pendaftaran walk-in berhasil.',
            'data' => $this->transformQueueRow(
                $selection->fresh(['patient:id,name,gender,date_of_birth', 'doctorSchedule.doctor:id,name', 'doctorSchedule.poli:id,name,code'])
            ),
        ], 201);
    }

    public function validateQr(Request $request)
    {
        $validated = $request->validate([
            'qr_token' => ['required', 'string', 'max:80'],
        ]);

        $selection = PatientScheduleSelection::query()
            ->where('qr_token', $validated['qr_token'])
            ->with(['patient:id,name,gender,date_of_birth', 'doctorSchedule.doctor:id,name', 'doctorSchedule.poli:id,name,code'])
            ->first();

        if (! $selection) {
            return response()->json([
                'message' => 'Data Tidak Valid.',
            ], 404);
        }

        if ($selection->qr_verified_at) {
            return response()->json([
                'message' => 'QR Code sudah digunakan.',
            ], 422);
        }

        if (now()->toDateString() !== optional($selection->appointment_date)->toDateString()) {
            return response()->json([
                'message' => 'QR Code kedaluwarsa.',
            ], 422);
        }

        if (in_array($selection->status, ['cancelled', 'done', 'skipped'], true)) {
            return response()->json([
                'message' => 'QR tidak bisa digunakan pada antrean yang sudah selesai/dibatalkan.',
            ], 422);
        }

        $selection = DB::transaction(function () use ($selection) {
            $row = PatientScheduleSelection::query()
                ->whereKey($selection->id)
                ->lockForUpdate()
                ->firstOrFail();

            if ($row->qr_verified_at) {
                throw new HttpResponseException(response()->json([
                    'message' => 'QR Code sudah digunakan.',
                ], 422));
            }

            $activeQuery = PatientScheduleSelection::query()
                ->where('doctor_schedule_id', $row->doctor_schedule_id)
                ->whereDate('appointment_date', optional($row->appointment_date)->toDateString())
                ->whereIn('status', ['booked', 'called', 'in_progress'])
                ->lockForUpdate();

            $queueEstimate = ((clone $activeQuery)->count()) + 1;

            if ($row->is_priority) {
                $priorityCount = (clone $activeQuery)->where('is_priority', true)->count();
                $queueEstimate = $priorityCount + 1;

                PatientScheduleSelection::query()
                    ->where('doctor_schedule_id', $row->doctor_schedule_id)
                    ->whereDate('appointment_date', optional($row->appointment_date)->toDateString())
                    ->whereIn('status', ['booked', 'called', 'in_progress'])
                    ->where('queue_estimate', '>=', $queueEstimate)
                    ->increment('queue_estimate');
            }

            $row->update([
                'qr_verified_at' => now(),
                'queue_estimate' => $queueEstimate,
                'status' => 'booked',
            ]);

            return $row->fresh(['patient:id,name,gender,date_of_birth', 'doctorSchedule.doctor:id,name', 'doctorSchedule.poli:id,name,code']);
        });

        event(new QueueUpdated($selection, 'qr_verified'));

        $this->logActivity(
            'qr_verified',
            "QR Code diverifikasi untuk pasien {$selection->patient?->name} - {$selection->doctorSchedule?->poli?->name}",
            $request->user()?->id
        );

        return response()->json([
            'message' => 'QR Code valid dan kehadiran berhasil diverifikasi.',
            'data' => $this->transformQueueRow($selection),
        ]);
    }

    public function stats(Request $request)
    {
        $validated = $request->validate([
            'appointment_date' => ['nullable', 'date'],
            'doctor_schedule_id' => ['nullable', 'integer', 'exists:doctor_schedules,id'],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
        ]);

        $appointmentDate = Carbon::parse($validated['appointment_date'] ?? now()->toDateString())->toDateString();

        $query = PatientScheduleSelection::query()
            ->whereDate('appointment_date', $appointmentDate)
            ->when(isset($validated['doctor_schedule_id']), fn ($q) => $q->where('doctor_schedule_id', $validated['doctor_schedule_id']))
            ->when(isset($validated['poli_id']), fn ($q) => $q->whereHas('doctorSchedule', fn ($sq) => $sq->where('poli_id', $validated['poli_id'])));

        $stats = [
            'total' => (clone $query)->count(),
            'registered' => (clone $query)->where('status', 'registered')->count(),
            'waiting' => (clone $query)->where('status', 'booked')->count(),
            'called' => (clone $query)->where('status', 'called')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'done' => (clone $query)->where('status', 'done')->count(),
            'cancelled' => (clone $query)->where('status', 'cancelled')->count(),
            'skipped' => (clone $query)->where('status', 'skipped')->count(),
            'walk_in' => (clone $query)->where('registration_channel', 'walkin')->count(),
            'online' => (clone $query)->where('registration_channel', 'online')->count(),
        ];

        return response()->json([
            'message' => 'Statistik antrean berhasil diambil.',
            'data' => $stats,
        ]);
    }

    public function doctorDailyRecap(Request $request)
    {
        $validated = $request->validate([
            'doctor_schedule_id' => ['required', 'integer', 'exists:doctor_schedules,id'],
            'appointment_date' => ['nullable', 'date'],
        ]);

        $date = $validated['appointment_date'] ?? now()->toDateString();

        $query = PatientScheduleSelection::query()
            ->where('doctor_schedule_id', $validated['doctor_schedule_id'])
            ->whereDate('appointment_date', $date);

        $data = [
            'date' => $date,
            'total' => (clone $query)->count(),
            'registered' => (clone $query)->where('status', 'registered')->count(),
            'waiting' => (clone $query)->where('status', 'booked')->count(),
            'called' => (clone $query)->where('status', 'called')->count(),
            'in_progress' => (clone $query)->where('status', 'in_progress')->count(),
            'done' => (clone $query)->where('status', 'done')->count(),
            'cancelled' => (clone $query)->where('status', 'cancelled')->count(),
            'skipped' => (clone $query)->where('status', 'skipped')->count(),
        ];

        return response()->json([
            'message' => 'Rekap antrean harian dokter berhasil diambil.',
            'data' => $data,
        ]);
    }

    public function patientCancelQueue(Request $request, PatientScheduleSelection $selection)
    {
        $user = $request->user();
        $patient = $user->patient;
        if (! $patient || (int) $selection->patient_id !== (int) $patient->id) {
            return response()->json(['message' => 'Akses ditolak. Anda hanya dapat membatalkan antrean Anda sendiri.'], 403);
        }

        if (in_array($selection->status, ['done', 'cancelled', 'skipped'], true)) {
            return response()->json(['message' => 'Antrean sudah selesai atau sudah dibatalkan.'], 422);
        }

        $selection->update([
            'status' => 'cancelled',
            'finished_at' => now(),
        ]);

        $freshSelection = $selection->fresh(['patient:id,name,gender,date_of_birth', 'doctorSchedule.doctor:id,name', 'doctorSchedule.poli:id,name,code']);
        event(new QueueUpdated($freshSelection, 'status_changed'));

        $this->logActivity(
            'queue_cancelled',
            "Antrean dibatalkan untuk pasien {$freshSelection->patient?->name}",
            $request->user()?->id
        );

        return response()->json([
            'message' => 'Antrean berhasil dibatalkan.',
            'data' => $this->transformQueueRow($freshSelection),
        ]);
    }

    public function printTicket(Request $request, PatientScheduleSelection $selection)
    {
        $user = $request->user();
        if ($user->role === 'pasien') {
            $patient = $user->patient;
            if (! $patient || (int) $selection->patient_id !== (int) $patient->id) {
                return response()->json(['message' => 'Akses ditolak. Anda hanya dapat mengunduh tiket Anda sendiri.'], 403);
            }
        }

        $selection->load(['patient:id,name,nik', 'doctorSchedule.doctor:id,name', 'doctorSchedule.poli:id,name']);

        return response()->json([
            'message' => 'Data tiket antrean berhasil diambil.',
            'data' => [
                'selection_id' => $selection->id,
                'patient_name' => $selection->patient?->name,
                'patient_nik' => $selection->patient?->nik,
                'doctor_name' => $selection->doctorSchedule?->doctor?->name,
                'poli_name' => $selection->doctorSchedule?->poli?->name,
                'appointment_date' => optional($selection->appointment_date)->toDateString(),
                'queue_number' => $selection->queue_estimate ? ($selection->patient_type === 'bpjs' ? 'B' : 'A').'-'.str_pad((string) $selection->queue_estimate, 3, '0', STR_PAD_LEFT) : null,
                'qr_token' => $selection->qr_token,
                'status' => $selection->status,
            ],
        ]);
    }

    public function displayBoard(Request $request)
    {
        $validated = $request->validate([
            'appointment_date' => ['nullable', 'date'],
            'doctor_schedule_id' => ['nullable', 'integer', 'exists:doctor_schedules,id'],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
        ]);

        $date = $validated['appointment_date'] ?? now()->toDateString();

        $baseQuery = PatientScheduleSelection::query()
            ->with(['doctorSchedule.poli:id,name,code', 'doctorSchedule.doctor:id,name'])
            ->whereDate('appointment_date', $date)
            ->when(isset($validated['doctor_schedule_id']), fn ($q) => $q->where('doctor_schedule_id', $validated['doctor_schedule_id']))
            ->when(isset($validated['poli_id']), fn ($q) => $q->whereHas('doctorSchedule', fn ($sq) => $sq->where('poli_id', $validated['poli_id'])));

        $current = (clone $baseQuery)
            ->whereIn('status', ['called', 'in_progress'])
            ->orderBy('updated_at')
            ->first();

        $nextWaiting = (clone $baseQuery)
            ->whereIn('status', ['registered', 'booked'])
            ->orderBy('queue_estimate')
            ->orderBy('id')
            ->first();

        $stats = [
            'total_waiting' => (clone $baseQuery)->whereIn('status', ['registered', 'booked'])->count(),
            'total_called' => (clone $baseQuery)->where('status', 'called')->count(),
            'total_in_progress' => (clone $baseQuery)->where('status', 'in_progress')->count(),
            'total_done' => (clone $baseQuery)->where('status', 'done')->count(),
        ];

        return response()->json([
            'message' => 'Data display antrean berhasil diambil.',
            'data' => [
                'date' => $date,
                'current' => $current ? $this->transformQueueRow($current) : null,
                'next' => $nextWaiting ? $this->transformQueueRow($nextWaiting) : null,
                'stats' => $stats,
            ],
        ]);
    }

    public function displayTv(Request $request)
    {
        $validated = $request->validate([
            'appointment_date' => ['nullable', 'date'],
            'poli_id' => ['nullable', 'integer', 'exists:polis,id'],
        ]);

        $date = $validated['appointment_date'] ?? now()->toDateString();

        $poliQuery = \App\Models\Poli::query()->where('is_active', true);
        if (isset($validated['poli_id'])) {
            $poliQuery->whereKey($validated['poli_id']);
        }

        $polis = $poliQuery->orderBy('name')->get();

        $boards = $polis->map(function ($poli) use ($date) {
            $baseQuery = PatientScheduleSelection::query()
                ->with(['patient:id,name', 'doctorSchedule.doctor:id,name', 'doctorSchedule.poli:id,name,code'])
                ->whereDate('appointment_date', $date)
                ->whereHas('doctorSchedule', fn ($q) => $q->where('poli_id', $poli->id));

            $current = (clone $baseQuery)
                ->whereIn('status', ['called', 'in_progress'])
                ->orderByDesc('updated_at')
                ->first();

            $next = (clone $baseQuery)
                ->whereIn('status', ['registered', 'booked'])
                ->orderBy('queue_estimate')
                ->orderBy('id')
                ->first();

            $currentRow = $current ? $this->transformQueueRow($current) : null;
            $nextRow = $next ? $this->transformQueueRow($next) : null;

            return [
                'poli_id' => $poli->id,
                'poli_code' => $poli->code,
                'poli_name' => $poli->name,
                'floor' => $poli->floor,
                'current_queue_number' => $currentRow['queue_number'] ?? null,
                'current_patient_name' => $currentRow['patient']['name'] ?? null,
                'current_doctor_name' => $currentRow['doctor_schedule']['doctor_name'] ?? null,
                'next_queue_number' => $nextRow['queue_number'] ?? null,
                'next_patient_name' => $nextRow['patient']['name'] ?? null,
                'waiting_count' => (clone $baseQuery)->whereIn('status', ['registered', 'booked'])->count(),
                'in_progress_count' => (clone $baseQuery)->where('status', 'in_progress')->count(),
                'done_count' => (clone $baseQuery)->where('status', 'done')->count(),
            ];
        })->values();

        return response()->json([
            'message' => 'Data display TV berhasil diambil.',
            'data' => [
                'hospital_name' => 'AIRA - Antrean Instan Rawat Jalan',
                'generated_at' => now()->toIso8601String(),
                'date' => $date,
                'refresh_interval_seconds' => 5,
                'boards' => $boards,
            ],
        ]);
    }

    public function callNext(Request $request)
    {
        $validated = $request->validate([
            'doctor_schedule_id' => ['required', 'integer', 'exists:doctor_schedules,id'],
            'appointment_date' => ['nullable', 'date'],
        ]);

        $appointmentDate = Carbon::parse($validated['appointment_date'] ?? now()->toDateString())->toDateString();
        $schedule = DoctorSchedule::query()->with('poli:id,name,code')->findOrFail($validated['doctor_schedule_id']);

        $called = DB::transaction(function () use ($validated, $appointmentDate) {
            $activeStatuses = ['called', 'in_progress'];

            $activeCount = PatientScheduleSelection::query()
                ->where('doctor_schedule_id', $validated['doctor_schedule_id'])
                ->whereDate('appointment_date', $appointmentDate)
                ->whereIn('status', $activeStatuses)
                ->lockForUpdate()
                ->count();

            if ($activeCount > 0) {
                return ['type' => 'busy', 'row' => null];
            }

            $nextRow = PatientScheduleSelection::query()
                ->where('doctor_schedule_id', $validated['doctor_schedule_id'])
                ->whereDate('appointment_date', $appointmentDate)
                ->where('status', 'booked')
                ->orderBy('queue_estimate')
                ->orderBy('id')
                ->lockForUpdate()
                ->first();

            if (! $nextRow) {
                return ['type' => 'empty', 'row' => null];
            }

            $nextRow->update([
                'status' => 'called',
                'called_at' => now(),
            ]);

            return ['type' => 'called', 'row' => $nextRow->fresh(['patient:id,name,gender,date_of_birth', 'doctorSchedule.doctor:id,name', 'doctorSchedule.poli:id,name,code'])];
        });

        if ($called['type'] === 'busy') {
            return response()->json([
                'message' => 'Masih ada pasien yang sedang dipanggil/diperiksa. Selesaikan atau skip terlebih dahulu.',
            ], 409);
        }

        if ($called['type'] === 'empty') {
            return response()->json([
                'message' => 'Tidak ada antrean menunggu untuk dipanggil.',
                'data' => null,
            ]);
        }

        event(new QueueUpdated($called['row'], 'called_next'));

        $this->logActivity(
            'patient_called',
            "Pasien {$called['row']->patient?->name} dipanggil di {$schedule->poli?->name}",
            $request->user()?->id
        );

        return response()->json([
            'message' => 'Pasien berikutnya berhasil dipanggil.',
            'data' => [
                ...$this->transformQueueRow($called['row']),
                'poli_name' => $schedule->poli?->name,
                'poli_code' => $schedule->poli?->code,
            ],
        ]);
    }

    public function updateStatus(Request $request, PatientScheduleSelection $selection)
    {
        $validated = $request->validate([
            'status' => ['required', 'string', 'in:registered,booked,called,in_progress,done,cancelled,skipped'],
        ]);

        $next = $validated['status'];
        if (! $this->isTransitionAllowed($selection->status, $next)) {
            return response()->json([
                'message' => "Perubahan status dari {$selection->status} ke {$next} tidak diizinkan.",
            ], 422);
        }

        $payload = ['status' => $next];

        if ($next === 'called') {
            $payload['called_at'] = now();
        }
        if ($next === 'in_progress') {
            $payload['started_at'] = now();
        }
        if (in_array($next, ['done', 'cancelled', 'skipped'], true)) {
            $payload['finished_at'] = now();
        }

        $selection->update($payload);
        $freshSelection = $selection->fresh(['patient:id,name,gender,date_of_birth', 'doctorSchedule.doctor:id,name', 'doctorSchedule.poli:id,name,code']);
        event(new QueueUpdated($freshSelection, 'status_changed'));

        $this->logActivity(
            'status_changed',
            "Status antrean {$freshSelection->patient?->name} berubah menjadi {$next}",
            $request->user()?->id
        );

        return response()->json([
            'message' => 'Status antrean berhasil diperbarui.',
            'data' => $this->transformQueueRow($freshSelection),
        ]);
    }

    private function createQueueSelection(
        DoctorSchedule $schedule,
        string $appointmentDate,
        int $patientId,
        string $registrationChannel = 'online',
        bool $isPriority = false,
        ?string $priorityNote = null,
        string $patientType = 'umum',
    ): PatientScheduleSelection {
        return DB::transaction(function () use ($schedule, $appointmentDate, $patientId, $registrationChannel, $isPriority, $priorityNote, $patientType) {
            $existingAny = PatientScheduleSelection::query()
                ->where('patient_id', $patientId)
                ->where('doctor_schedule_id', $schedule->id)
                ->whereDate('appointment_date', $appointmentDate)
                ->first();

            if ($existingAny) {
                if (in_array($existingAny->status, ['registered', 'booked', 'called', 'in_progress'], true)) {
                    return $existingAny;
                }

                $bookedCount = PatientScheduleSelection::query()
                    ->where('doctor_schedule_id', $schedule->id)
                    ->whereDate('appointment_date', $appointmentDate)
                    ->whereIn('status', ['registered', 'booked', 'called', 'in_progress'])
                    ->lockForUpdate()
                    ->count();

                $sessionQuota = PoliQueueSession::query()
                    ->where('poli_id', $schedule->poli_id)
                    ->whereDate('queue_date', $appointmentDate)
                    ->value('quota_override');

                $globalConfig = SystemConfig::query()->where('key', 'operational_settings')->first();
                $globalDefaultQuota = (int) ($globalConfig?->value['default_quota_per_session'] ?? 30);
                $quota = (int) ($sessionQuota ?: $schedule->default_quota ?: $globalDefaultQuota);

                if ($bookedCount >= $quota) {
                    throw new HttpResponseException(response()->json([
                        'message' => 'Kuota jadwal pada tanggal tersebut sudah penuh.',
                    ], 409));
                }

                $existingAny->update([
                    'status' => 'registered',
                    'queue_estimate' => $bookedCount + 1,
                    'qr_token' => Str::upper(Str::random(40)),
                    'qr_issued_at' => now(),
                    'finished_at' => null,
                    'is_priority' => $isPriority,
                    'priority_note' => $priorityNote,
                    'patient_type' => $patientType,
                ]);

                $refreshed = $existingAny->fresh();
                event(new QueueUpdated($refreshed, 'registered'));

                return $refreshed;
            }

            $sessionQuota = PoliQueueSession::query()
                ->where('poli_id', $schedule->poli_id)
                ->whereDate('queue_date', $appointmentDate)
                ->value('quota_override');

            $globalConfig = SystemConfig::query()->where('key', 'operational_settings')->first();
            $globalDefaultQuota = (int) ($globalConfig?->value['default_quota_per_session'] ?? 30);
            $quota = (int) ($sessionQuota ?: $schedule->default_quota ?: $globalDefaultQuota);

            $bookedCount = PatientScheduleSelection::query()
                ->where('doctor_schedule_id', $schedule->id)
                ->whereDate('appointment_date', $appointmentDate)
                ->whereIn('status', ['registered', 'booked', 'called', 'in_progress'])
                ->lockForUpdate()
                ->count();

            if ($bookedCount >= $quota) {
                throw new HttpResponseException(response()->json([
                    'message' => 'Kuota jadwal pada tanggal tersebut sudah penuh.',
                ], 409));
            }

            $created = PatientScheduleSelection::query()->create([
                'patient_id' => $patientId,
                'doctor_schedule_id' => $schedule->id,
                'appointment_date' => $appointmentDate,
                'queue_estimate' => $bookedCount + 1,
                'is_priority' => $isPriority,
                'priority_note' => $priorityNote,
                'registration_channel' => $registrationChannel,
                'patient_type' => $patientType,
                'qr_token' => Str::upper(Str::random(40)),
                'qr_issued_at' => now(),
                'status' => 'registered',
            ]);

            event(new QueueUpdated($created->fresh(), 'registered'));

            return $created;
        });
    }

    private function findOrCreatePatientFromWalkIn(string $nik, ?string $name = null, ?string $dateOfBirth = null, ?string $gender = null, ?string $phone = null, ?string $address = null): Patient
    {
        $existing = Patient::query()->where('nik', $nik)->first();
        if ($existing) {
            $updateData = [];
            if ($dateOfBirth) {
                $updateData['date_of_birth'] = $dateOfBirth;
            }
            if ($gender) {
                $updateData['gender'] = $gender;
            }
            if ($phone) {
                $updateData['phone'] = $phone;
            }
            if ($address) {
                $updateData['address'] = $address;
            }
            if (! empty($updateData)) {
                $existing->update($updateData);
            }
            return $existing;
        }

        $safeName = trim((string) $name) !== '' ? $name : 'Pasien Walk-in '.$nik;
        $email = 'walkin.'.$nik.'@aira.local';

        $user = User::query()->create([
            'name' => $safeName,
            'email' => $email,
            'password' => Str::random(32),
            'role' => 'pasien',
            'is_active' => true,
        ]);

        return Patient::query()->create([
            'user_id' => $user->id,
            'nik' => $nik,
            'name' => $safeName,
            'date_of_birth' => $dateOfBirth,
            'gender' => $gender,
            'phone' => $phone,
            'address' => $address,
        ]);
    }

    private function logActivity(string $action, string $description, ?int $userId = null): void
    {
        try {
            ActivityLog::query()->create([
                'user_id' => $userId,
                'action' => $action,
                'description' => $description,
            ]);
        } catch (\Throwable) {
        }
    }

    private function ensureSessionIsOpen(int $poliId, string $appointmentDate): void
    {
        $session = PoliQueueSession::query()
            ->where('poli_id', $poliId)
            ->whereDate('queue_date', $appointmentDate)
            ->first();

        if ($session && ! $session->is_open) {
            throw new HttpResponseException(response()->json([
                'message' => 'Sesi antrean poli sedang ditutup.',
            ], 409));
        }
    }

    private function isTransitionAllowed(string $from, string $to): bool
    {
        if ($from === $to) {
            return true;
        }

        $flow = [
            'registered' => ['booked', 'cancelled'],
            'booked' => ['called', 'cancelled', 'skipped'],
            'called' => ['in_progress', 'booked', 'cancelled', 'skipped'],
            'in_progress' => ['done', 'skipped', 'cancelled'],
            'done' => [],
            'cancelled' => [],
            'skipped' => [],
        ];

        return in_array($to, $flow[$from] ?? [], true);
    }

    private function transformQueueRow(PatientScheduleSelection $row): array
    {
        $estimate = (int) ($row->queue_estimate ?? 0);
        $schedule = $row->doctorSchedule;
        $patient = $row->patient;
        $age = $patient?->date_of_birth ? \Carbon\Carbon::parse($patient->date_of_birth)->age : null;
        $prefix = $row->patient_type === 'bpjs' ? 'B' : 'A';

        return [
            'id' => $row->id,
            'patient_type' => $row->patient_type ?? 'umum',
            'queue_estimate' => $estimate,
            'queue_number' => $estimate > 0 ? $prefix.'-'.str_pad((string) $estimate, 3, '0', STR_PAD_LEFT) : null,
            'status' => $row->status,
            'is_priority' => (bool) $row->is_priority,
            'priority_note' => $row->priority_note,
            'registration_channel' => $row->registration_channel,
            'created_at' => $row->created_at,
            'qr_token' => $row->qr_token,
            'qr_issued_at' => $row->qr_issued_at,
            'qr_verified_at' => $row->qr_verified_at,
            'appointment_date' => optional($row->appointment_date)->toDateString(),
            'called_at' => $row->called_at,
            'started_at' => $row->started_at,
            'finished_at' => $row->finished_at,
            'poli_name' => $schedule?->poli?->name,
            'start_time' => $schedule?->start_time,
            'patient' => [
                'id' => $patient?->id,
                'name' => $patient?->name,
                'nik' => $patient?->nik,
                'gender' => $patient?->gender,
                'date_of_birth' => $patient?->date_of_birth,
                'age' => $age,
            ],
            'doctor_schedule' => [
                'id' => $schedule?->id,
                'doctor_id' => $schedule?->doctor_id,
                'doctor_name' => $schedule?->doctor?->name,
                'poli_id' => $schedule?->poli_id,
                'poli_name' => $schedule?->poli?->name,
                'poli_code' => $schedule?->poli?->code,
                'start_time' => $schedule?->start_time,
                'end_time' => $schedule?->end_time,
            ],
        ];
    }
}
