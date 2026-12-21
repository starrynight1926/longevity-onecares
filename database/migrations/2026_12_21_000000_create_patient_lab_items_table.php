<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('patient_lab_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $t->string('group', 40);                  // cbc, lipid, glucose, liver, kidney, electrolyte, other
            $t->string('code', 40);                   // short key eg "rbc", "hba1c"
            $t->string('name', 200);                  // display name (VN)
            $t->string('unit', 40)->nullable();
            $t->string('reference_range', 200)->nullable();
            $t->string('value', 100)->nullable();
            $t->char('grade', 1)->nullable();         // A/B/C/D, null = chưa đánh giá
            $t->string('note', 255)->nullable();
            $t->unsignedInteger('order_no')->default(0);
            $t->timestamps();
            $t->index(['patient_id', 'group', 'order_no']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('patient_lab_items');
    }
};
