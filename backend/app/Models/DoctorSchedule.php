<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'doctor_id',
    'poli_id',
    'day_of_week',
    'start_time',
    'end_time',
    'default_quota',
    'is_active',
])]
class DoctorSchedule extends Model
{
    protected function casts(): array
    {
        return [
            'day_of_week' => 'integer',
            'default_quota' => 'integer',
            'is_active' => 'boolean',
        ];
    }

    public function doctor()
    {
        return $this->belongsTo(User::class, 'doctor_id');
    }

    public function poli()
    {
        return $this->belongsTo(Poli::class);
    }

    public function selections()
    {
        return $this->hasMany(PatientScheduleSelection::class);
    }
}

