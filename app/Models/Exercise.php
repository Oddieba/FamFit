<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Builder;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Exercise extends Model
{
    use HasFactory;

    // Entornos válidos (mismas claves que usa Routine->environment)
    public const ENVIRONMENTS = ['home', 'gym', 'outdoor'];

    // Clave interna => slug que se usa en la URL de rutinas (/entrenamientos/{slug})
    public const ENVIRONMENT_SLUGS = ['home' => 'casa', 'gym' => 'gym', 'outdoor' => 'aire'];

    // Permitimos la asignación masiva de estos campos
    protected $fillable = [
        'slug', 
        'name', 
        'environments', 
        'objective', 
        'muscle_group', 
        'target_zone', 
        'equipment', 
        'difficulty', 
        'intensity', 
        'instructions', 
        'common_mistakes', 
        'responsible_use_note', 
        'is_active', 
        'created_by'
    ];

    /**
     * Ejercicios disponibles en un entorno.
     * La columna `environments` guarda uno o varios entornos separados por coma
     * (ej. "gym", "home,outdoor"), así un mismo ejercicio puede servir en varios.
     *
     * Uso: Exercise::forEnvironment('gym')->get();
     */
    public function scopeForEnvironment(Builder $query, string $environment): Builder
    {
        return $query->whereRaw('FIND_IN_SET(?, environments) > 0', [$environment]);
    }

    /**
     * Convierte lo que llegue por la URL ("gym", "gimnasio", "aire libre"...)
     * en una de las claves válidas, o null si no es reconocible.
     */
    public static function normalizeEnvironment(?string $value): ?string
    {
        $map = [
            'home' => 'home', 'casa' => 'home', 'en casa' => 'home',
            'gym' => 'gym', 'gimnasio' => 'gym',
            'outdoor' => 'outdoor', 'aire' => 'outdoor', 'aire libre' => 'outdoor', 'al aire libre' => 'outdoor',
            'aire-libre' => 'outdoor', 'aire_libre' => 'outdoor',
        ];

        return $map[mb_strtolower(trim((string) $value))] ?? null;
    }

    // Relación inversa: Un ejercicio puede estar en muchas rutinas
    public function routines()
    {
        return $this->belongsToMany(Routine::class, 'routine_exercises')
                    ->withPivot('position', 'sets', 'reps', 'duration_seconds', 'rest_seconds')
                    ->withTimestamps();
    }
}