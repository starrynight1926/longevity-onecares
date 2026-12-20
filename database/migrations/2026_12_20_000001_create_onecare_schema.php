<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration {
    public function up(): void
    {
        Schema::create('gene_catalog', function (Blueprint $t) {
            $t->id();
            $t->string('code', 64)->unique();
            $t->string('name_vi', 191);
            $t->char('category', 1);
            $t->unsignedInteger('order_no')->default(0);
            $t->timestamps();
            $t->index(['category', 'order_no']);
        });

        Schema::create('cancer_catalog', function (Blueprint $t) {
            $t->id();
            $t->string('code', 64)->unique();
            $t->string('name_vi', 191);
            $t->unsignedInteger('order_no')->default(0);
            $t->timestamps();
        });

        Schema::create('lab_catalog', function (Blueprint $t) {
            $t->id();
            $t->string('code', 64)->unique();
            $t->string('name', 191);
            $t->string('unit', 32)->nullable();
            $t->decimal('ref_low', 12, 4)->nullable();
            $t->decimal('ref_high', 12, 4)->nullable();
            $t->string('group', 64)->nullable();
            $t->timestamps();
        });

        Schema::create('section_catalog', function (Blueprint $t) {
            $t->id();
            $t->string('code', 64)->unique();
            $t->string('name_vi', 191);
            $t->string('name_en', 191)->nullable();
            $t->unsignedInteger('order_no');
            $t->string('icon_slug', 64)->nullable();
            $t->timestamps();
            $t->index('order_no');
        });

        // patients table is created by the earlier patients migration (CRUD base).
        // Adding only the extra columns the new schema needs on top of it.
        Schema::table('patients', function (Blueprint $t) {
            if (! Schema::hasColumn('patients', 'phone')) {
                $t->string('phone', 32)->nullable();
            }
            if (! Schema::hasColumn('patients', 'email')) {
                $t->string('email', 191)->nullable();
            }
            if (! Schema::hasColumn('patients', 'address')) {
                $t->string('address', 255)->nullable();
            }
            if (! Schema::hasColumn('patients', 'deleted_at')) {
                $t->softDeletes();
            }
        });

        Schema::create('family_history_items', function (Blueprint $t) {
            $t->id();
            $t->foreignId('patient_id')->constrained()->cascadeOnDelete();
            $t->string('condition', 191);
            $t->string('status', 16);
            $t->string('detail', 255)->nullable();
            $t->timestamps();
        });

        Schema::create('reports', function (Blueprint $t) {
            $t->id();
            $t->foreignId('patient_id')->constrained();
            $t->string('record_code', 64)->unique();
            $t->date('report_date');
            $t->unsignedTinyInteger('overall_score')->nullable();
            $t->char('overall_grade', 1)->nullable();
            $t->decimal('biological_age', 4, 1)->nullable();
            $t->decimal('chronological_age', 4, 1)->nullable();
            $t->decimal('sleep_hours', 3, 1)->nullable();
            $t->unsignedInteger('steps_per_day')->nullable();
            $t->unsignedInteger('aerobic_minutes_week')->nullable();
            $t->text('diet_note')->nullable();
            $t->text('alcohol_note')->nullable();
            $t->string('smoking_status', 32)->nullable();
            $t->text('symptoms_text')->nullable();
            $t->string('status', 16)->default('draft');
            $t->unsignedBigInteger('created_by')->nullable();
            $t->timestamps();
            $t->softDeletes();
            $t->index('report_date');
        });

        Schema::create('report_gene_results', function (Blueprint $t) {
            $t->id();
            $t->foreignId('report_id')->constrained()->cascadeOnDelete();
            $t->foreignId('gene_id')->constrained('gene_catalog');
            $t->string('risk_level', 32);
            $t->timestamps();
            $t->unique(['report_id', 'gene_id']);
        });

        Schema::create('report_cancer_results', function (Blueprint $t) {
            $t->id();
            $t->foreignId('report_id')->constrained()->cascadeOnDelete();
            $t->foreignId('cancer_id')->constrained('cancer_catalog');
            $t->string('risk_level', 32);
            $t->timestamps();
            $t->unique(['report_id', 'cancer_id']);
        });

        Schema::create('report_lab_results', function (Blueprint $t) {
            $t->id();
            $t->foreignId('report_id')->constrained()->cascadeOnDelete();
            $t->foreignId('lab_id')->constrained('lab_catalog');
            $t->decimal('value_num', 12, 4)->nullable();
            $t->string('value_text', 191)->nullable();
            $t->string('note', 255)->nullable();
            $t->timestamps();
            $t->unique(['report_id', 'lab_id']);
        });

        Schema::create('report_sections', function (Blueprint $t) {
            $t->id();
            $t->foreignId('report_id')->constrained()->cascadeOnDelete();
            $t->foreignId('section_id')->constrained('section_catalog');
            $t->unsignedTinyInteger('score')->nullable();
            $t->char('grade', 1)->nullable();
            $t->string('status_text', 191)->nullable();
            $t->text('interpretation_md')->nullable();
            $t->text('next_action_md')->nullable();
            $t->timestamps();
            $t->unique(['report_id', 'section_id']);
        });

        Schema::create('section_indicators', function (Blueprint $t) {
            $t->id();
            $t->foreignId('report_section_id')->constrained('report_sections')->cascadeOnDelete();
            $t->string('label', 191);
            $t->string('baseline', 191)->nullable();
            $t->string('threshold', 191)->nullable();
            $t->string('target_12m', 191)->nullable();
            $t->unsignedInteger('order_no')->default(0);
            $t->timestamps();
        });

        Schema::create('report_priorities', function (Blueprint $t) {
            $t->id();
            $t->foreignId('report_id')->constrained()->cascadeOnDelete();
            $t->unsignedTinyInteger('rank');
            $t->string('title', 191);
            $t->string('description', 255)->nullable();
            $t->string('priority_level', 16);
            $t->string('icon_slug', 64)->nullable();
            $t->timestamps();
            $t->unique(['report_id', 'rank']);
        });

        Schema::create('monitoring_milestones', function (Blueprint $t) {
            $t->id();
            $t->foreignId('report_id')->constrained()->cascadeOnDelete();
            $t->string('milestone_code', 16);
            $t->string('label_vi', 64);
            $t->text('action_md')->nullable();
            $t->text('deliverables_md')->nullable();
            $t->unsignedInteger('order_no');
            $t->timestamps();
            $t->unique(['report_id', 'milestone_code']);
        });

        Schema::create('doctor_notes', function (Blueprint $t) {
            $t->id();
            $t->foreignId('report_id')->unique()->constrained()->cascadeOnDelete();
            $t->string('doctor_name', 191)->nullable();
            $t->date('consulted_at')->nullable();
            $t->text('summary_md')->nullable();
            $t->text('disclaimer_md')->nullable();
            $t->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('doctor_notes');
        Schema::dropIfExists('monitoring_milestones');
        Schema::dropIfExists('report_priorities');
        Schema::dropIfExists('section_indicators');
        Schema::dropIfExists('report_sections');
        Schema::dropIfExists('report_lab_results');
        Schema::dropIfExists('report_cancer_results');
        Schema::dropIfExists('report_gene_results');
        Schema::dropIfExists('reports');
        Schema::dropIfExists('family_history_items');
        // patients table is owned by the earlier patients migration; drop only the extra columns we added.
        if (Schema::hasTable('patients')) {
            Schema::table('patients', function (Blueprint $t) {
                foreach (['phone', 'email', 'address', 'deleted_at'] as $col) {
                    if (Schema::hasColumn('patients', $col)) {
                        $t->dropColumn($col);
                    }
                }
            });
        }
        Schema::dropIfExists('section_catalog');
        Schema::dropIfExists('lab_catalog');
        Schema::dropIfExists('cancer_catalog');
        Schema::dropIfExists('gene_catalog');
    }
};
