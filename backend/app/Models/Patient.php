<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'user_id',
    'nik',
    'name',
    'date_of_birth',
    'gender',
    'phone',
    'address',
    'blood_type',
])]
class Patient extends Model
{
    public function user()
    {
        return $this->belongsTo(User::class);
    }

    public function scheduleSelections()
    {
        return $this->hasMany(PatientScheduleSelection::class);
    }
}
