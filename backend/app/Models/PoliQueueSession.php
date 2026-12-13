<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Attributes\Fillable;
use Illuminate\Database\Eloquent\Model;

#[Fillable([
    'poli_id',
    'queue_date',
    'is_open',
    'quota_override',
    'opened_at',
    'closed_at',
])]
class PoliQueueSession extends Model
{
    protected function casts(): array
    {
        return [
            'queue_date' => 'date',
            'is_open' => 'boolean',
            'quota_override' => 'integer',
            'opened_at' => 'datetime',
            'closed_at' => 'datetime',
        ];
    }

    public function poli()
    {
        return $this->belongsTo(Poli::class);
    }
}
