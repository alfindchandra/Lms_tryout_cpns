<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

return new class extends Migration
{
    public function up(): void
    {
        Schema::create('programs', function (Blueprint $table) {
            $table->id();
            $table->string('name');
            $table->string('slug')->unique();
            $table->string('short_desc', 255)->nullable();
            $table->text('description')->nullable();
            $table->string('icon', 10)->default('📋');
            $table->string('color_from')->default('#f59e0b');
            $table->string('color_to')->default('#d97706');
            $table->enum('category', [
                'stin_bin', 'cpns_pppk', 'tni', 'polri',
                'kedinasan', 'bumn'
            ]);
            $table->json('sub_tests')->nullable();    // ['TWK','TIU','TKP']
            $table->json('features')->nullable();     // list of feature strings
            $table->json('requirements')->nullable(); // persyaratan
            $table->integer('total_questions')->default(0);
            $table->integer('total_tryouts')->default(0);
            $table->integer('duration_minutes')->default(90);
            $table->boolean('is_premium')->default(false);
            $table->boolean('is_active')->default(true);
            $table->integer('sort_order')->default(0);
            $table->timestamps();

            $table->index(['category', 'is_active']);
        });

        Schema::create('program_modules', function (Blueprint $table) {
            $table->id();
            $table->foreignId('program_id')->constrained()->cascadeOnDelete();
            $table->string('title');
            $table->text('description')->nullable();
            $table->enum('type', ['materi', 'tryout', 'video', 'pdf'])->default('materi');
            $table->integer('sort_order')->default(0);
            $table->boolean('is_free')->default(false);
            $table->timestamps();
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('program_modules');
        Schema::dropIfExists('programs');
    }
};