<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();
            $table->string('full_name', 150);
            $table->date('dob');
            $table->string('gender', 10);
            $table->string('record_code', 50)->unique();
            $table->date('report_date')->nullable();
            $table->string('family_hypertension', 255)->nullable();
            $table->string('family_diabetes', 255)->nullable();
            $table->string('family_stroke', 255)->nullable();
            $table->string('family_cancer', 255)->nullable();
            $table->string('family_heart_disease', 255)->nullable();
            $table->string('lifestyle_sleep', 255)->nullable();
            $table->string('lifestyle_exercise', 255)->nullable();
            $table->string('lifestyle_nutrition', 255)->nullable();
            $table->string('lifestyle_alcohol', 255)->nullable();
            $table->string('lifestyle_smoking', 255)->nullable();
            $table->text('symptoms')->nullable();
            $table->text('notes')->nullable();
            $table->timestamps();
            $table->index('full_name');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patients');
    }
};
