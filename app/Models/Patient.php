<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;

class Patient extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'dob' => 'date',
        'report_date' => 'date',
    ];

    public function getAgeAttribute(): ?int
    {
        return $this->dob?->age;
    }
}
