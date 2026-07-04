<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class Appraisal extends Model
{
    protected $fillable = [
        'employee_id',
        'periode',
        'skor',
        'predikat',
        'catatan',
    ];

    protected function casts(): array
    {
        return [
            'periode' => 'date',
            'skor' => 'integer',
        ];
    }

    public function employee(): BelongsTo
    {
        return $this->belongsTo(Employee::class);
    }
}
