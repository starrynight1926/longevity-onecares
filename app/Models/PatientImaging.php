<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class PatientImaging extends Model
{
    protected $table = 'patient_imaging';
    protected $guarded = ['id'];

    public function patient(): BelongsTo
    {
        return $this->belongsTo(Patient::class);
    }

    public function images(): HasMany
    {
        return $this->hasMany(PatientImagingImage::class, 'patient_imaging_id')->orderBy('order_no')->orderBy('id');
    }

    /** Gộp ảnh: nếu còn image_path cũ, trả về cả nó + ảnh con. */
    public function allImagePaths(): array
    {
        $paths = $this->images->pluck('path')->all();
        if ($this->image_path && ! in_array($this->image_path, $paths, true)) {
            array_unshift($paths, $this->image_path);
        }
        return $paths;
    }
}
