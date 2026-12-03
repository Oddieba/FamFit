<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Columnas estándar del proyecto (regla del instructor):
 *   id          → identificador
 *   created_at  → cuándo se creó
 *   created_by  → quién lo creó (FK a users, nullable: filas del sistema/seeders = NULL)
 *   is_active   → estado activo/inactivo (true = activo)
 *   updated_at  → solo en tablas cuyos registros se editan
 *
 * Excepciones: password_reset_tokens y sessions son tablas internas de Laravel
 * y no se modifican. users usa su columna `status` (active/suspended/pending_deletion)
 * como estado, por lo que no lleva is_active.
 */
return new class extends Migration
{
    public function up(): void
    {
        // 1. Roles
        Schema::create('roles', function (Blueprint $table) {
            $table->tinyIncrements('id');
            $table->string('name', 30)->unique();
            $table->string('description', 150)->nullable();
            $table->boolean('is_active')->default(true);
            // La FK a users se agrega al final de up(), porque users aún no existe aquí
            $table->unsignedBigInteger('created_by')->nullable();
            $table->timestamps();
        });

        // 2. Usuarios
        Schema::create('users', function (Blueprint $table) {
            $table->id();
            $table->unsignedTinyInteger('role_id')->default(1);
            $table->string('name')->nullable(); // <-- Agregado de Deiver
            $table->string('username', 30)->unique();
            $table->string('email', 190)->unique();
            $table->string('password');
            $table->timestamp('email_verified_at')->nullable();
            $table->dateTime('terms_accepted_at');
            $table->dateTime('privacy_accepted_at');
            $table->enum('status', ['active', 'suspended', 'pending_deletion'])->default('active');
            $table->string('timezone', 64)->default('UTC');
            $table->unsignedTinyInteger('failed_login_attempts')->default(0);
            $table->timestamp('locked_until')->nullable();
            $table->timestamp('last_login_at')->nullable();
            $table->rememberToken();
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete(); // autorreferencia
            $table->timestamps();
            $table->softDeletes();

            $table->foreign('role_id')->references('id')->on('roles');
        });

        // FK diferida de roles → users
        Schema::table('roles', function (Blueprint $table) {
            $table->foreign('created_by')->references('id')->on('users')->nullOnDelete();
        });

        // 3. Recuperación de contraseñas (tabla interna de Laravel, sin cambios)
        Schema::create('password_reset_tokens', function (Blueprint $table) {
            $table->id();
            $table->string('email', 190)->unique();
            $table->string('token');
            $table->timestamp('created_at')->nullable();
        });

        // 4. Sesiones (tabla interna de Laravel, sin cambios)
        Schema::create('sessions', function (Blueprint $table) {
            $table->string('id')->primary();
            $table->foreignId('user_id')->nullable()->index();
            $table->string('ip_address', 45)->nullable();
            $table->text('user_agent')->nullable();
            $table->longText('payload');
            $table->integer('last_activity')->index();
        });

        // 5. Perfiles
        Schema::create('profiles', function (Blueprint $table) {
            $table->id();
            $table->foreignId('user_id')->unique()->constrained('users')->onDelete('cascade');
            $table->string('display_name', 60)->nullable();
            $table->string('bio', 300)->nullable();
            $table->date('birth_date')->nullable();
            $table->string('goals', 300)->nullable();
            $table->integer('age')->nullable();
            $table->decimal('weight', 5, 2)->nullable();
            $table->integer('height')->nullable();
            $table->string('gender', 50)->nullable();
            $table->string('experience', 50)->nullable();
            $table->text('availability')->nullable();
            $table->string('has_injury', 10)->nullable();
            $table->text('injury_description')->nullable();
            $table->json('interests')->nullable();
            $table->json('avatar_config')->nullable();
            $table->enum('profile_visibility', ['private', 'friends', 'community'])->default('private');
            $table->enum('schedule_visibility', ['private', 'friends', 'community'])->default('private');
            $table->boolean('show_level')->default(false);
            $table->boolean('show_achievements')->default(false);
            $table->boolean('show_streak')->default(false);
            $table->boolean('show_progress')->default(false);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamps();
        });

        // 6. Configuración de usuario (id = id del usuario)
        Schema::create('user_settings', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->boolean('notify_reminders')->default(true);
            $table->boolean('notify_social')->default(true);
            $table->boolean('notify_challenges')->default(true);
            $table->boolean('high_contrast')->default(false);
            $table->boolean('reduced_motion')->default(false);
            $table->enum('text_size', ['normal', 'large'])->default('normal');
            $table->enum('preferred_environment', ['home', 'outdoor', 'gym'])->nullable();
            $table->unsignedSmallInteger('sleep_goal_minutes')->nullable();
            $table->unsignedSmallInteger('hydration_step_ml')->default(250);
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id')->references('id')->on('users')->onDelete('cascade');
        });

        // 7. Estadísticas (id = id del usuario)
        Schema::create('user_stats', function (Blueprint $table) {
            $table->unsignedBigInteger('id')->primary();
            $table->unsignedInteger('xp_total')->default(0);
            $table->unsignedSmallInteger('level')->default(1);
            $table->unsignedInteger('coins_balance')->default(0);
            $table->unsignedSmallInteger('current_streak')->default(0);
            $table->unsignedSmallInteger('longest_streak')->default(0);
            $table->date('last_activity_date')->nullable();
            $table->boolean('is_active')->default(true);
            $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            $table->timestamp('created_at')->useCurrent();
            $table->timestamp('updated_at')->useCurrent()->useCurrentOnUpdate();

            $table->foreign('id')->references('id')->on('users')->onDelete('cascade');
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('user_stats');
        Schema::dropIfExists('user_settings');
        Schema::dropIfExists('profiles');
        Schema::dropIfExists('sessions');
        Schema::dropIfExists('password_reset_tokens');

        // roles → users: hay que soltar la FK antes de borrar users
        if (Schema::hasTable('roles')) {
            Schema::table('roles', function (Blueprint $table) {
                $table->dropForeign(['created_by']);
            });
        }

        Schema::dropIfExists('users');
        Schema::dropIfExists('roles');
    }
};
