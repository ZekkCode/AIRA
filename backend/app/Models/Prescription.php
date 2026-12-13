<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'medical_record_id',
    'medicine_name',
    'dosage',
    'frequency',
    'duration',
    'instructions',
    'status',
    'sent_at',
    'processed_at',
])]
class Prescription extends Model
{
    protected function casts(): array
    {
        return [
            'sent_at' => 'datetime',
            'processed_at' => 'datetime',
        ];
    }

    public function medicalRecord()
    {
        return $this->belongsTo(MedicalRecord::class);
    }
}
