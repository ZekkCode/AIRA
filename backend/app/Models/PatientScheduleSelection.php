<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'patient_id',
    'doctor_schedule_id',
    'appointment_date',
    'queue_estimate',
    'is_priority',
    'priority_note',
    'registration_channel',
    'patient_type',
    'qr_token',
    'qr_issued_at',
    'qr_verified_at',
    'status',
    'called_at',
    'started_at',
    'finished_at',
])]
class PatientScheduleSelection extends Model
{
    protected function casts(): array
    {
        return [
            'appointment_date' => 'date',
            'queue_estimate' => 'integer',
            'is_priority' => 'boolean',
            'qr_issued_at' => 'datetime',
            'qr_verified_at' => 'datetime',
            'called_at' => 'datetime',
            'started_at' => 'datetime',
            'finished_at' => 'datetime',
        ];
    }

    public function patient()
    {
        return $this->belongsTo(Patient::class);
    }

    public function doctorSchedule()
    {
        return $this->belongsTo(DoctorSchedule::class);
    }

    public function screening()
    {
        return $this->hasOne(Screening::class, 'patient_schedule_selection_id');
    }

    public function medicalRecord()
    {
        return $this->hasOne(MedicalRecord::class, 'patient_schedule_selection_id');
    }
}

