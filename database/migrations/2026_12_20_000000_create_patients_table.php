<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patients', function (Blueprint $table) {
            $table->id();

            // A. Hành chính
            $table->string('record_code', 50)->unique();
            $table->string('pid', 50)->nullable();
            $table->string('full_name', 150);
            $table->date('dob');
            $table->string('gender', 10);
            $table->string('job', 100)->nullable();
            $table->string('ethnicity', 50)->nullable();
            $table->string('expat', 50)->nullable();
            $table->string('address', 255)->nullable();
            $table->string('phone', 32)->nullable();
            $table->string('insurance', 100)->nullable();
            $table->string('family_contact_name', 150)->nullable();
            $table->string('family_contact_phone', 32)->nullable();
            $table->date('exam_date')->nullable();
            $table->date('report_date')->nullable();

            // B. Hỏi bệnh
            $table->text('chief_complaint')->nullable();
            $table->text('present_illness')->nullable();
            $table->text('past_history')->nullable();
            $table->text('family_history')->nullable();

            // Sinh hiệu
            $table->unsignedSmallInteger('vital_pulse')->nullable();     // lần/phút
            $table->decimal('vital_temp', 4, 1)->nullable();              // °C
            $table->string('vital_bp', 20)->nullable();                   // "126/76"
            $table->unsignedSmallInteger('vital_br')->nullable();         // lần/phút
            $table->decimal('vital_weight', 5, 2)->nullable();            // kg
            $table->decimal('vital_height', 5, 2)->nullable();            // cm

            // C. Khám LS
            $table->text('exam_general')->nullable();
            $table->text('exam_systems')->nullable();

            // E/F. Kết luận
            $table->text('diagnosis')->nullable();
            $table->text('treatment')->nullable();
            $table->date('followup_date')->nullable();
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
