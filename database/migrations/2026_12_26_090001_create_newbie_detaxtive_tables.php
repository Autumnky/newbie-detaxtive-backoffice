<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // 1. game_settings (singleton id = 1)
        Schema::create('game_settings', function (Blueprint $table) {
            $table->integer('id')->primary();
            $table->text('cheat_sheet_image_url');
            $table->timestampTz('updated_at')->useCurrent();
        });

        // 2. checklist_groups
        Schema::create('checklist_groups', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->text('name')->unique();
            $table->text('title');
            $table->timestampsTz();
        });

        // 3. checklist_items (max 7 items across steps 1-3 per group, enforced in app)
        Schema::create('checklist_items', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('group_id')->constrained('checklist_groups')->cascadeOnDelete();
            $table->smallInteger('step_number'); // 1, 2, 3
            $table->text('content');
            $table->smallInteger('sort_order')->default(0);
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['group_id', 'step_number']);
        });

        // 4. cases
        Schema::create('cases', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->text('case_code')->unique();
            $table->text('client_name');
            $table->smallInteger('client_age');
            $table->text('client_occupation');
            $table->text('client_avatar_url')->nullable();
            $table->foreignUuid('checklist_group_id')->constrained('checklist_groups');
            $table->text('question');
            $table->text('tax_form_answer')->default('ภ.ง.ด.90');
            $table->integer('total_gross_income')->default(0);
            $table->integer('total_expense_deduction')->default(0);
            $table->integer('personal_allowance')->default(60000);
            $table->integer('other_deduction')->default(0);
            $table->integer('net_income')->default(0);
            $table->boolean('is_multi_income')->default(false);
            $table->boolean('is_taxable')->default(false);
            $table->text('tax_explanation');
            $table->text('filing_reason');
            $table->boolean('is_deleted')->default(false);
            $table->timestampsTz();
            $table->index(['is_deleted', 'is_multi_income', 'is_taxable']);
        });

        // 5. case_income_sources
        Schema::create('case_income_sources', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('case_id')->constrained('cases')->cascadeOnDelete();
            $table->text('income_type'); // 40(1), 40(2), 40(8), ...
            $table->integer('gross_amount');
            $table->text('calc_mode'); // percent | fixed
            $table->decimal('calc_rate', 5, 2)->nullable();
            $table->integer('calc_cap')->nullable();
            $table->integer('calc_amount')->nullable();
            $table->text('expense_cap_group')->nullable(); // '40_1_2' | null
            $table->smallInteger('sort_order')->default(0);
            $table->index('case_id');
        });

        // 6. evidences (3 cards per case)
        Schema::create('evidences', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('case_id')->constrained('cases')->cascadeOnDelete();
            $table->smallInteger('slot_order'); // 1, 2, 3
            $table->text('category'); // expense | personal_allowance | other_deduction
            $table->text('title');
            $table->text('description');
            $table->text('image_url')->nullable();
            $table->integer('deduction_amount')->default(0);
            $table->unique(['case_id', 'slot_order']);
        });

        // 7. game_sessions
        Schema::create('game_sessions', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->bigInteger('detective_code')->unique();
            $table->text('player_name');
            $table->text('avatar_key');
            $table->text('drawn_case_ids'); // JSON array string of 5 case codes/ids
            $table->smallInteger('credibility')->default(100);
            $table->smallInteger('correct_count')->default(0);
            $table->integer('total_time_sec')->default(0);
            $table->text('department_key')->nullable(); // special | field | evidence | intern
            $table->timestampTz('reported_in_at')->nullable();
            $table->boolean('is_visible_on_tv')->default(true);
            $table->boolean('is_deleted')->default(false);
            $table->timestampTz('created_at')->useCurrent();
            $table->index(['reported_in_at', 'is_visible_on_tv', 'is_deleted']);
            $table->index(['department_key', 'total_time_sec']);
        });

        if (DB::getDriverName() === 'pgsql') {
            DB::statement('ALTER TABLE game_sessions ALTER COLUMN detective_code ADD GENERATED BY DEFAULT AS IDENTITY (START WITH 1001)');
        }

        // 8. session_answers
        Schema::create('session_answers', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('session_id')->constrained('game_sessions')->cascadeOnDelete();
            $table->foreignUuid('case_id')->constrained('cases');
            $table->boolean('submitted_taxable')->nullable(); // null = timeout
            $table->boolean('is_correct');
            $table->integer('time_spent_sec');
            $table->jsonb('case_snapshot'); // JSON snapshot of question/calculation/answer at submit time
            $table->timestampTz('answered_at')->useCurrent();
            $table->unique(['session_id', 'case_id']);
        });

        // 9. summary_answer (checklist snapshot image URLs)
        Schema::create('summary_answer', function (Blueprint $table) {
            $table->uuid('id')->primary();
            $table->foreignUuid('game_session_id')->constrained('game_sessions')->cascadeOnDelete();
            $table->foreignUuid('checklist_group_id')->nullable()->constrained('checklist_groups')->nullOnDelete();
            $table->text('snapshot'); // URL on Supabase Storage S3
            $table->timestampTz('created_at')->useCurrent();
            $table->index('game_session_id');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('summary_answer');
        Schema::dropIfExists('session_answers');
        Schema::dropIfExists('game_sessions');
        Schema::dropIfExists('evidences');
        Schema::dropIfExists('case_income_sources');
        Schema::dropIfExists('cases');
        Schema::dropIfExists('checklist_items');
        Schema::dropIfExists('checklist_groups');
        Schema::dropIfExists('game_settings');
    }
};
