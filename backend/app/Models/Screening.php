<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'patient_schedule_selection_id',
    'nurse_id',
    'blood_pressure',
    'temperature_c',
    'oxygen_saturation',
    'height_cm',
    'weight_kg',
    'chief_complaint',
    'notes',
])]
class Screening extends Model
{
    protected function casts(): array
    {
        return [
            'temperature_c' => 'float',
            'oxygen_saturation' => 'integer',
        ];
    }

    public function queueSelection()
    {
        return $this->belongsTo(PatientScheduleSelection::class, 'patient_schedule_selection_id');
    }

    public function nurse()
    {
        return $this->belongsTo(User::class, 'nurse_id');
    }
}
