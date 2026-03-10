<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        // ── TRYOUT PACKETS ──────────────────────────────────────
        Schema::create('tryouts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->string('slug')->unique();
            $table->text('description')->nullable();
            $table->enum('type', ['skd', 'skb', 'psikotes', 'akademik', 'kesamaptaan'])->default('skd');
            $table->enum('sub_type', ['twk', 'tiu', 'tkp', 'full', 'other'])->default('full');
            $table->integer('duration_minutes')->default(100);
            $table->integer('total_questions')->default(110);
            $table->decimal('passing_grade', 5, 2)->nullable();
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('max_attempts')->default(3);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['program_id', 'type', 'is_active']);
        });

        // ── QUESTIONS ──────────────────────────────────────────
        Schema::create('questions', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tryout_id')->constrained()->cascadeOnDelete();
            $table->text('question_text');
            $table->string('question_image')->nullable();
            $table->json('options');           // [{key:'A',text:'...',image:null}, ...]
            $table->string('correct_answer');  // 'A','B','C','D','E'
            $table->text('explanation')->nullable();
            $table->string('explanation_image')->nullable();
            $table->enum('difficulty', ['easy', 'medium', 'hard'])->default('medium');
            $table->string('topic')->nullable();
            $table->integer('sort_order')->default(0);
            $table->integer('score_value')->default(5);
            $table->timestamps();

            $table->index(['tryout_id', 'difficulty']);
        });

        // ── ATTEMPTS (User Tryout Sessions) ────────────────────
        Schema::create('tryout_attempts', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tryout_id')->constrained()->cascadeOnDelete();
            $table->integer('attempt_number')->default(1);
            $table->json('answers')->nullable();     // {question_id: 'A', ...}
            $table->integer('score')->default(0);
            $table->integer('score_twk')->default(0);
            $table->integer('score_tiu')->default(0);
            $table->integer('score_tkp')->default(0);
            $table->integer('correct_count')->default(0);
            $table->integer('wrong_count')->default(0);
            $table->integer('empty_count')->default(0);
            $table->integer('time_spent_seconds')->nullable();
            $table->enum('status', ['in_progress', 'completed', 'expired'])->default('in_progress');
            $table->timestamp('started_at')->useCurrent();
            $table->timestamp('submitted_at')->nullable();
            $table->timestamps();

            $table->index(['user_id', 'tryout_id', 'status']);
            $table->index(['tryout_id', 'score']);
        });

        // ── RANKINGS ────────────────────────────────────────────
        Schema::create('rankings', function (Blueprint $table) {
            $table->id();
            $table->foreignId('tryout_attempt_id')->constrained()->cascadeOnDelete();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('tryout_id')->constrained()->cascadeOnDelete();
            $table->integer('rank')->default(0);
            $table->integer('score')->default(0);
            $table->string('percentile', 10)->nullable();
            $table->timestamps();

            $table->unique(['user_id', 'tryout_id']);
            $table->index(['tryout_id', 'rank']);
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('rankings');
        Schema::dropIfExists('tryout_attempts');
        Schema::dropIfExists('questions');
        Schema::dropIfExists('tryouts');
    }
};