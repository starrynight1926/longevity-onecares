<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;

class PatientImagingImage extends Model
{
    protected $table = 'patient_imaging_images';
    protected $guarded = ['id'];

    public function imaging(): BelongsTo
    {
        return $this->belongsTo(PatientImaging::class, 'patient_imaging_id');
    }
}
