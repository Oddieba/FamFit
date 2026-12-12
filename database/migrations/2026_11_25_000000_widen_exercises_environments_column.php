<?php

use Illuminate\Database\Migrations\Migration;
use Illuminate\Support\Facades\DB;

/**
 * Permite guardar varios entornos separados por coma en exercises.environments
 * (ej. "home,gym,outdoor"). Si la columna ya es VARCHAR no cambia nada importante;
 * si era ENUM, la convierte para aceptar combinaciones.
 */
return new class extends Migration
{
    public function up(): void
    {
        DB::statement("UPDATE exercises SET environments = 'home' WHERE environments IS NULL");
        DB::statement("ALTER TABLE exercises MODIFY environments VARCHAR(100) NOT NULL DEFAULT 'home'");
    }

    public function down(): void
    {
        // Sin reversa: no sabemos si la columna original era ENUM o VARCHAR.
    }
};
