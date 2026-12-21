<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Patient extends Model
{
    protected $guarded = ['id'];

    protected $casts = [
        'dob' => 'date',
        'report_date' => 'date',
        'exam_date' => 'date',
        'followup_date' => 'date',
    ];

    public function labItems(): HasMany
    {
        return $this->hasMany(PatientLabItem::class)->orderBy('order_no');
    }

    public function imaging(): HasMany
    {
        return $this->hasMany(PatientImaging::class)->orderBy('order_no')->orderBy('id');
    }

    public function getAgeAttribute(): ?int
    {
        return $this->dob?->age;
    }

    public function getBmiAttribute(): ?float
    {
        $w = (float) $this->vital_weight;
        $h = (float) $this->vital_height;
        if ($w <= 0 || $h <= 0) return null;
        return round($w / (($h / 100) ** 2), 2);
    }

    public function getBmiLabelAttribute(): ?string
    {
        $b = $this->bmi;
        if ($b === null) return null;
        return match (true) {
            $b < 18.5 => 'Gầy',
            $b < 25   => 'Bình thường',
            $b < 30   => 'Thừa cân',
            default   => 'Béo phì',
        };
    }
}
