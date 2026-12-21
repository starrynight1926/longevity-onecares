<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patient_imaging_images', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_imaging_id')->constrained('patient_imaging')->cascadeOnDelete();
            $table->string('path');
            $table->unsignedSmallInteger('order_no')->default(0);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_imaging_images');
    }
};
