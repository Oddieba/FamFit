<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;

class ExerciseSeeder extends Seeder
{
    public function run(): void
    {
        // `environments`: uno o varios entornos separados por coma (home, gym, outdoor).
        $exercises = [
            // --- SOLO GIMNASIO (máquinas / barra con discos) ---
            ['slug' => 'press-banca', 'name' => 'Press de Banca', 'environments' => 'gym', 'equipment' => 'Barra y banco', 'objective' => 'strength', 'muscle_group' => 'Pecho', 'difficulty' => 'intermediate', 'intensity' => 'high', 'instructions' => 'Acuéstate en el banco, baja la barra al pecho y empuja.'],
            ['slug' => 'sentadilla-barra', 'name' => 'Sentadilla con Barra', 'environments' => 'gym', 'equipment' => 'Barra', 'objective' => 'strength', 'muscle_group' => 'Piernas', 'difficulty' => 'intermediate', 'intensity' => 'high', 'instructions' => 'Flexiona las rodillas bajando la cadera con la barra en la espalda.'],
            ['slug' => 'peso-muerto', 'name' => 'Peso Muerto', 'environments' => 'gym', 'equipment' => 'Barra', 'objective' => 'strength', 'muscle_group' => 'Espalda/Piernas', 'difficulty' => 'advanced', 'intensity' => 'high', 'instructions' => 'Levanta la barra del suelo manteniendo la espalda recta.'],
            ['slug' => 'press-militar', 'name' => 'Press Militar', 'environments' => 'gym', 'equipment' => 'Barra', 'objective' => 'strength', 'muscle_group' => 'Hombros', 'difficulty' => 'intermediate', 'intensity' => 'medium', 'instructions' => 'Empuja la barra desde los hombros hacia arriba.'],

            // --- GIMNASIO + OTROS ---
            ['slug' => 'dominadas', 'name' => 'Dominadas', 'environments' => 'gym,outdoor', 'equipment' => 'Barra de dominadas', 'objective' => 'strength', 'muscle_group' => 'Espalda', 'difficulty' => 'advanced', 'intensity' => 'high', 'instructions' => 'Cuélgate de la barra y tira de tu cuerpo hacia arriba.'],
            ['slug' => 'curl-biceps', 'name' => 'Curl de Bíceps', 'environments' => 'gym,home', 'equipment' => 'Mancuernas', 'objective' => 'strength', 'muscle_group' => 'Bíceps', 'difficulty' => 'beginner', 'intensity' => 'low', 'instructions' => 'Flexiona los codos levantando las mancuernas.'],
            ['slug' => 'fondos-parque', 'name' => 'Fondos en Paralelas', 'environments' => 'gym,outdoor', 'equipment' => 'Paralelas', 'objective' => 'strength', 'muscle_group' => 'Tríceps', 'difficulty' => 'intermediate', 'intensity' => 'high', 'instructions' => 'Usa las barras del parque para subir y bajar tu peso.'],
            ['slug' => 'trote', 'name' => 'Trote Continuo', 'environments' => 'outdoor,gym', 'equipment' => 'Peso corporal', 'objective' => 'endurance', 'muscle_group' => 'Cardio', 'difficulty' => 'beginner', 'intensity' => 'medium', 'instructions' => 'Corre a un ritmo constante y moderado.'],

            // --- PESO CORPORAL: sirven en los tres entornos ---
            ['slug' => 'flexiones', 'name' => 'Flexiones de Pecho', 'environments' => 'home,gym,outdoor', 'equipment' => 'Peso corporal', 'objective' => 'strength', 'muscle_group' => 'Pecho', 'difficulty' => 'beginner', 'intensity' => 'medium', 'instructions' => 'Baja el pecho hasta casi tocar el suelo y empuja.'],
            ['slug' => 'sentadilla-aire', 'name' => 'Sentadilla al Aire', 'environments' => 'home,gym,outdoor', 'equipment' => 'Peso corporal', 'objective' => 'strength', 'muscle_group' => 'Piernas', 'difficulty' => 'beginner', 'intensity' => 'medium', 'instructions' => 'Baja la cadera como si te sentaras en una silla invisible.'],
            ['slug' => 'plancha', 'name' => 'Plancha Abdominal', 'environments' => 'home,gym,outdoor', 'equipment' => 'Peso corporal', 'objective' => 'strength', 'muscle_group' => 'Core', 'difficulty' => 'beginner', 'intensity' => 'low', 'instructions' => 'Mantén el cuerpo recto apoyado en antebrazos y pies.'],
            ['slug' => 'zancadas', 'name' => 'Zancadas', 'environments' => 'home,gym,outdoor', 'equipment' => 'Peso corporal', 'objective' => 'strength', 'muscle_group' => 'Piernas', 'difficulty' => 'beginner', 'intensity' => 'medium', 'instructions' => 'Da un paso al frente y flexiona ambas rodillas.'],
            ['slug' => 'jumping-jacks', 'name' => 'Jumping Jacks', 'environments' => 'home,outdoor', 'equipment' => 'Peso corporal', 'objective' => 'cardio', 'muscle_group' => 'Cuerpo Completo', 'difficulty' => 'beginner', 'intensity' => 'medium', 'instructions' => 'Salta abriendo piernas y brazos simultáneamente.'],

            // --- SOLO AIRE LIBRE ---
            ['slug' => 'sprints', 'name' => 'Sprints', 'environments' => 'outdoor', 'equipment' => 'Peso corporal', 'objective' => 'cardio', 'muscle_group' => 'Piernas', 'difficulty' => 'advanced', 'intensity' => 'high', 'instructions' => 'Corre a máxima velocidad por intervalos cortos.'],
        ];

        foreach ($exercises as $ex) {
            DB::table('exercises')->updateOrInsert(
                ['slug' => $ex['slug']],
                array_merge($ex, ['created_at' => now(), 'updated_at' => now()])
            );
        }
    }
}