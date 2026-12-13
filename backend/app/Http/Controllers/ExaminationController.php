<?php

namespace App\Http\Controllers;

use App\Events\QueueUpdated;
use App\Models\MedicalRecord;
use App\Models\PatientScheduleSelection;
use App\Models\Prescription;
use App\Models\Screening;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ExaminationController extends Controller
{
    public function nurseSaveScreening(Request $request, PatientScheduleSelection $selection)
    {
        $validated = $request->validate([
            'blood_pressure' => ['nullable', 'string', 'max:20'],
            'temperature_c' => ['nullable', 'numeric', 'between:30,45'],
            'oxygen_saturation' => ['nullable', 'integer', 'between:50,100'],
            'height_cm' => ['nullable', 'numeric', 'between:20,300'],
            'weight_kg' => ['nullable', 'numeric', 'between:1,500'],
            'chief_complaint' => ['nullable', 'string'],
            'notes' => ['nullable', 'string'],
        ]);

        if (! in_array($selection->status, ['called', 'in_progress'], true)) {
            return response()->json([
                'message' => 'Skrining hanya dapat diinput saat pasien dipanggil/diperiksa.',
            ], 422);
        }

        $nurseId = (int) Auth::id();

        $screening = Screening::query()->updateOrCreate(
            ['patient_schedule_selection_id' => $selection->id],
            [
                ...$validated,
                'nurse_id' => $nurseId,
            ]
        );

        $selection->update(['status' => 'in_progress']);
        event(new QueueUpdated($selection->fresh(), 'screening_saved'));

        return response()->json([
            'message' => 'Data skrining berhasil disimpan.',
            'data' => $screening->fresh(),
        ]);
    }

    public function doctorQueueDetail(Request $request, PatientScheduleSelection $selection)
    {
        if ((int) $selection->doctorSchedule->doctor_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'Akses ditolak: bukan pasien Anda.'], 403);
        }

        $selection->load([
            'patient:id,name,nik,date_of_birth,gender,phone,address',
            'doctorSchedule.doctor:id,name',
            'doctorSchedule.poli:id,name,code',
            'screening.nurse:id,name',
            'medicalRecord.prescriptions',
        ]);

        return response()->json([
            'message' => 'Detail pasien untuk dokter berhasil diambil.',
            'data' => $selection,
        ]);
    }

    public function doctorSaveExamination(Request $request, PatientScheduleSelection $selection)
    {
        if ((int) $selection->doctorSchedule->doctor_id !== (int) $request->user()->id) {
            return response()->json(['message' => 'Akses ditolak: bukan pasien Anda.'], 403);
        }

        $validated = $request->validate([
            'subjective' => ['required', 'string'],
            'objective' => ['required', 'string'],
            'icd10_code' => ['nullable', 'string', 'max:20'],
            'assessment' => ['required', 'string'],
            'plan' => ['required', 'string'],
            'prescriptions' => ['nullable', 'array'],
            'prescriptions.*.medicine_name' => ['required_with:prescriptions', 'string', 'max:120'],
            'prescriptions.*.dosage' => ['nullable', 'string', 'max:80'],
            'prescriptions.*.frequency' => ['nullable', 'string', 'max:80'],
            'prescriptions.*.duration' => ['nullable', 'string', 'max:80'],
            'prescriptions.*.instructions' => ['nullable', 'string'],
        ]);

        $doctorId = (int) Auth::id();

        $medicalRecord = DB::transaction(function () use ($validated, $selection, $doctorId) {
            $record = MedicalRecord::query()->updateOrCreate(
                ['patient_schedule_selection_id' => $selection->id],
                [
                    'doctor_id' => $doctorId,
                    'subjective' => $validated['subjective'],
                    'objective' => $validated['objective'],
                    'icd10_code' => $validated['icd10_code'] ?? null,
                    'assessment' => $validated['assessment'],
                    'plan' => $validated['plan'],
                ]
            );

            if (isset($validated['prescriptions'])) {
                Prescription::query()->where('medical_record_id', $record->id)->delete();

                foreach ($validated['prescriptions'] as $item) {
                    Prescription::query()->create([
                        'medical_record_id' => $record->id,
                        'medicine_name' => $item['medicine_name'],
                        'dosage' => $item['dosage'] ?? null,
                        'frequency' => $item['frequency'] ?? null,
                        'duration' => $item['duration'] ?? null,
                        'instructions' => $item['instructions'] ?? null,
                        'status' => 'sent_to_pharmacy',
                        'sent_at' => now(),
                    ]);
                }
            }

            $selection->update([
                'status' => 'done',
                'finished_at' => now(),
            ]);

            return $record->fresh(['prescriptions']);
        });

        event(new QueueUpdated($selection->fresh(), 'medical_record_saved'));

        return response()->json([
            'message' => 'Pemeriksaan dokter (SOAP) dan resep berhasil disimpan.',
            'data' => $medicalRecord,
        ]);
    }

    public function doctorPatients(Request $request)
    {
        $doctorId = (int) $request->user()->id;

        $queues = PatientScheduleSelection::query()
            ->with([
                'patient:id,name,nik,date_of_birth,gender,phone',
                'doctorSchedule.poli:id,name',
                'medicalRecord',
            ])
            ->whereHas('doctorSchedule', fn ($q) => $q->where('doctor_id', $doctorId))
            ->where('status', 'done')
            ->orderByDesc('updated_at')
            ->get()
            ->groupBy('patient_id')
            ->map(function ($visits) {
                $first = $visits->first();
                $p = $first->patient;
                return [
                    'id' => $p?->id,
                    'name' => $p?->name ?? '-',
                    'nik' => $p?->nik ?? '-',
                    'gender' => $p?->gender ?? '-',
                    'age' => $p?->date_of_birth ? \Carbon\Carbon::parse($p->date_of_birth)->age : '-',
                    'last_visit' => $first->appointment_date?->toDateString(),
                    'poli_name' => $first->doctorSchedule?->poli?->name ?? '-',
                    'visit_count' => $visits->count(),
                    'last_diagnosis' => $first->medicalRecord?->assessment ?? '-',
                ];
            })
            ->values();

        return response()->json([
            'message' => 'Daftar pasien dokter berhasil diambil.',
            'data' => $queues,
        ]);
    }

    public function doctorPatientHistory(Request $request, \App\Models\Patient $patient)
    {
        $doctorId = (int) $request->user()->id;

        $history = PatientScheduleSelection::query()
            ->with([
                'doctorSchedule.doctor:id,name',
                'doctorSchedule.poli:id,name',
                'screening',
                'medicalRecord.prescriptions',
            ])
            ->where('patient_id', $patient->id)
            ->where('status', 'done')
            ->whereHas('doctorSchedule', fn ($q) => $q->where('doctor_id', $doctorId))
            ->orderByDesc('appointment_date')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'message' => 'Riwayat kunjungan pasien berhasil diambil.',
            'data' => $history,
        ]);
    }

    public function patientVisitHistory(Request $request)
    {
        $validated = $request->validate([
            'patient_id' => ['nullable', 'integer', 'exists:patients,id'],
        ]);

        $patientId = $validated['patient_id'] ?? optional(Auth::user()?->patient)->id;
        if (! $patientId) {
            return response()->json([
                'message' => 'patient_id wajib dikirim jika user belum login sebagai pasien.',
            ], 422);
        }

        $history = PatientScheduleSelection::query()
            ->with([
                'doctorSchedule.doctor:id,name',
                'doctorSchedule.poli:id,name',
                'screening',
                'medicalRecord.prescriptions',
            ])
            ->where('patient_id', $patientId)
            ->where('status', 'done')
            ->orderByDesc('appointment_date')
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'message' => 'Riwayat kunjungan pasien berhasil diambil.',
            'data' => $history,
        ]);
    }

    public function nurseQueueDetail(Request $request, PatientScheduleSelection $selection)
    {
        $selection->load([
            'patient:id,name,nik,date_of_birth,gender,phone,address',
            'doctorSchedule.doctor:id,name',
            'doctorSchedule.poli:id,name,code',
            'screening.nurse:id,name',
            'medicalRecord.prescriptions',
        ]);

        return response()->json([
            'message' => 'Detail pasien untuk perawat berhasil diambil.',
            'data' => $selection,
        ]);
    }

    public function pharmacyQueue(Request $request)
    {
        $validated = $request->validate([
            'status' => ['nullable', 'string', 'in:sent_to_pharmacy,processed'],
        ]);

        $rows = Prescription::query()
            ->with([
                'medicalRecord.queueSelection.patient:id,name',
                'medicalRecord.doctor:id,name',
            ])
            ->when(isset($validated['status']), fn ($q) => $q->where('status', $validated['status']))
            ->orderByDesc('id')
            ->get();

        return response()->json([
            'message' => 'Daftar resep farmasi berhasil diambil.',
            'data' => $rows,
        ]);
    }

    public function pharmacyProcess(Prescription $prescription)
    {
        $prescription->update([
            'status' => 'processed',
            'processed_at' => now(),
        ]);

        return response()->json([
            'message' => 'Resep berhasil ditandai sudah diproses farmasi.',
            'data' => $prescription->fresh(),
        ]);
    }
}
