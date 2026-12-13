<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'patient_schedule_selection_id',
    'doctor_id',
    'subjective',
    'objective',
    'icd10_code',
    'assessment',
    'plan',
])]
class MedicalRecord extends Model
{
    public function queueSelection()
    {
        return $this->belongsTo(PatientScheduleSelection::class, 'patient_schedule_selection_id');
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function prescriptions()
    {
        return $this->hasMany(\App\Models\Prescription::class);
    }
}
