<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Columnas estándar: id, created_at, created_by (FK users, nullable),
 * is_active (true = activo) y updated_at solo donde el registro se edita.
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. Ejercicios
        Schema::create('exercises', function (Blueprint $table) {
            $table->id();
            $table->string('slug', 120)->unique();
            $table->string('name', 120);
            $table->string('environments');
            $table->enum('objective', ['strength', 'endurance', 'mobility', 'cardio', 'balance', 'relaxation']);
            $table->string('muscle_group', 60)->nullable();
            $table->string('target_zone', 60)->nullable();
            $table->string('equipment', 200)->nullable();
            $table->enum('difficulty', ['beginner', 'intermediate', 'advanced'])->default('beginner');
            $table->enum('intensity', ['low', 'medium', 'high'])->default('medium');
            $table->text('instructions');
            $table->text('common_mistakes')->nullable();
            $table->string('responsible_use_note', 255)->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 2. Alternativas de ejercicios (solo se crean/borran: sin updated_at)
        Schema::create('exercise_alternatives', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exercise_id');
            $table->unsignedBigInteger('alternative_exercise_id');
            $table->string('note', 200)->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('exercise_id')->references('id')->on('exercises')->onDelete('cascade');
            $table->foreign('alternative_exercise_id')->references('id')->on('exercises')->onDelete('cascade');
        });

        // 3. Media de ejercicios (is_validated y sort_order se editan)
        Schema::create('exercise_media', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('exercise_id');
            $table->enum('media_type', ['image', 'sequence', 'avatar_animation']);
            $table->string('url');
            $table->string('alt_text', 200)->nullable();
            $table->unsignedSmallInteger('sort_order')->default(0);
            $table->boolean('is_validated')->default(false);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('exercise_id')->references('id')->on('exercises')->onDelete('cascade');
        });

        // 4. Rutinas
        Schema::create('routines', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('owner_user_id')->nullable();
            $table->string('name', 120);
            $table->text('description')->nullable();
            $table->enum('environment', ['home', 'outdoor', 'gym']);
            $table->enum('objective', ['strength', 'endurance', 'mobility', 'cardio', 'balance', 'relaxation'])->nullable();
            $table->enum('difficulty', ['beginner', 'intermediate', 'advanced'])->default('beginner');
            $table->unsignedSmallInteger('estimated_minutes')->nullable();
            $table->enum('source', ['preset', 'suggested', 'user'])->default('user');
            $table->enum('visibility', ['private', 'community'])->default('private');
            $table->enum('publication_status', ['not_published', 'pending_review', 'published', 'rejected'])->default('not_published');
            $table->timestamp('published_at')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->foreign('owner_user_id')->references('id')->on('users')->onDelete('cascade');
        });

        // 5. Ejercicios por rutina
        //    Lleva created_at y updated_at: la relación belongsToMany(...)->withTimestamps() los exige.
        Schema::create('routine_exercises', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('routine_id');
            $table->unsignedBigInteger('exercise_id');
            $table->unsignedSmallInteger('position');
            $table->unsignedTinyInteger('sets')->nullable();
            $table->unsignedSmallInteger('reps')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->unsignedInteger('distance_meters')->nullable();
            $table->unsignedSmallInteger('rest_seconds')->nullable();
            $table->string('load_note', 120)->nullable();
            $table->string('notes', 200)->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->foreign('routine_id')->references('id')->on('routines')->onDelete('cascade');
            $table->foreign('exercise_id')->references('id')->on('exercises');
        });

        // 6. Sesiones de entrenamiento
        Schema::create('workout_sessions', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('routine_id')->nullable();
            $table->unsignedBigInteger('schedule_item_id')->nullable();
            $table->enum('environment', ['home', 'outdoor', 'gym'])->nullable();
            $table->enum('status', ['in_progress', 'completed', 'abandoned'])->default('in_progress');
            $table->dateTime('started_at');
            $table->dateTime('ended_at')->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->unsignedTinyInteger('perceived_effort')->nullable();
            $table->enum('tolerance', ['easy', 'adequate', 'hard', 'too_hard'])->nullable();
            $table->string('notes', 500)->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('routine_id')->references('id')->on('routines')->onDelete('set null');
        });

        // 7. Logs de series (registro histórico: sin updated_at)
        Schema::create('workout_set_logs', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('session_id');
            $table->unsignedBigInteger('exercise_id');
            $table->unsignedTinyInteger('set_number');
            $table->unsignedSmallInteger('reps')->nullable();
            $table->decimal('weight_kg', 6, 2)->nullable();
            $table->unsignedInteger('duration_seconds')->nullable();
            $table->unsignedInteger('distance_meters')->nullable();
            $table->string('notes', 200)->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();

            $table->foreign('session_id')->references('id')->on('workout_sessions')->onDelete('cascade');
            $table->foreign('exercise_id')->references('id')->on('exercises');
        });

        // 8. Propuestas de progresión (el cambio de estado se registra en responded_at)
        Schema::create('progression_proposals', function (Blueprint $table) {
            $table->id();
            $table->unsignedBigInteger('user_id');
            $table->unsignedBigInteger('routine_id');
            $table->unsignedBigInteger('exercise_id')->nullable();
            $table->string('proposal', 300);
            $table->enum('status', ['pending', 'accepted', 'kept', 'reduced'])->default('pending');
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('responded_at')->nullable();

            $table->foreign('user_id')->references('id')->on('users')->onDelete('cascade');
            $table->foreign('routine_id')->references('id')->on('routines')->onDelete('cascade');
            $table->foreign('exercise_id')->references('id')->on('exercises')->onDelete('set null');
        });

        // ==========================================
        // TABLAS DE DEIVER (Módulo Quest)
        // ==========================================
        Schema::create('quest_routines', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->string('goal', 30);
            $table->string('experience', 20);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        Schema::create('quest_exercises', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('quest_routine_id')->constrained()->cascadeOnDelete();
            $table->string('name', 80);
            $table->unsignedTinyInteger('day_of_week');
            $table->unsignedTinyInteger('sets');
            $table->unsignedTinyInteger('reps');
            $table->unsignedSmallInteger('rest_seconds');
            $table->unsignedTinyInteger('position');
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->index(['quest_routine_id', 'day_of_week']);
        });

        Schema::create('quest_exercise_completions', function (Blueprint $table): void {
            $table->id();
            $table->foreignId('user_id')->constrained()->cascadeOnDelete();
            $table->foreignId('quest_exercise_id')->constrained()->cascadeOnDelete();
            $table->date('completed_on');
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
            $table->unique(['user_id', 'quest_exercise_id', 'completed_on'], 'quest_completion_once_per_day');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('quest_exercise_completions');
        Schema::dropIfExists('quest_exercises');
        Schema::dropIfExists('quest_routines');
        Schema::dropIfExists('progression_proposals');
        Schema::dropIfExists('workout_set_logs');
        Schema::dropIfExists('workout_sessions');
        Schema::dropIfExists('routine_exercises');
        Schema::dropIfExists('routines');
        Schema::dropIfExists('exercise_media');
        Schema::dropIfExists('exercise_alternatives');
        Schema::dropIfExists('exercises');
    }
};
