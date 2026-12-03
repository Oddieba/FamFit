<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Support\Facades\Schema;

/*
 * Columnas estándar: id, created_at, created_by (FK users, nullable),
 * is_active (true = activo) y updated_at (la actividad se edita).
 *
 * `status` ('planned', ...) es el estado del flujo de la actividad; el estado
 * activo/inactivo del registro es `is_active`.
 */
return new class extends Migration
{
    public function up(): void
    {
        $hasLegacyTable = Schema::hasTable('famfit_activities');
        $hasCalendarTable = Schema::hasTable('calendars');

        if ($hasLegacyTable && $hasCalendarTable) {
            throw new RuntimeException('Both famfit_activities and calendars exist; resolve the duplicate tables before migrating.');
        }

        if ($hasLegacyTable) {
            Schema::rename('famfit_activities', 'calendars');
        } elseif (! $hasCalendarTable) {
            Schema::create('calendars', function (Blueprint $table) {
                $table->id();
                $table->string('title', 100);
                $table->string('activity_type', 30);
                $table->date('activity_date');
                $table->time('start_time');
                $table->time('end_time');
                $table->unsignedSmallInteger('duration_minutes');
                $table->text('notes')->nullable();
                $table->string('status', 20)->default('planned');
                $table->unsignedInteger('points')->default(0);
                $table->boolean('is_active')->default(true);
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
                $table->timestamps();
                $table->index('activity_date');
            });

            return;
        }

        // La tabla ya existía (renombrada o creada antes): completar las columnas estándar que falten.
        Schema::table('calendars', function (Blueprint $table) {
            if (! Schema::hasColumn('calendars', 'is_active')) {
                $table->boolean('is_active')->default(true);
            }
            if (! Schema::hasColumn('calendars', 'created_by')) {
                $table->foreignId('created_by')->nullable()->constrained('users')->nullOnDelete();
            }
        });
    }

    public function down(): void
    {
        Schema::dropIfExists('calendars');
        Schema::dropIfExists('famfit_activities');
    }
};
