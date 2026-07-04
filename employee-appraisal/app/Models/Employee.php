<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Employee extends Model
{
    protected $fillable = [
        'nip',
        'nama',
        'email',
        'jabatan',
        'departemen',
        'status',
    ];

    public function appraisals(): HasMany
    {
        return $this->hasMany(Appraisal::class);
    }
}
