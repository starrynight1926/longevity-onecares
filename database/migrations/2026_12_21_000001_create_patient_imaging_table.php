<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patient_imaging', function (Blueprint $table) {
            $table->id();
            $table->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $table->string('code', 20)->nullable();
            $table->string('group', 40)->nullable();
            $table->string('name');
            $table->text('description')->nullable();
            $table->text('conclusion')->nullable();
            $table->string('doctor_name', 150)->nullable();
            $table->string('image_path')->nullable();
            $table->unsignedSmallInteger('order_no')->default(0);
            $table->timestamps();
            $table->index(['patient_id', 'order_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_imaging');
    }
};
