<?php

namespace Tests\Feature;

use App\Models\FamFitActivity;
use App\Models\QuestExercise;
use App\Models\QuestExerciseCompletion;
use App\Models\QuestRoutine;
use App\Models\User;
use App\Support\AppearanceThemes;
use Illuminate\Database\Schema\Blueprint;
use Illuminate\Foundation\Testing\RefreshDatabase;
use Illuminate\Http\UploadedFile;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Tests\TestCase;

class QuestExperienceTest extends TestCase
{
    use RefreshDatabase;

    protected function setUp(): void
    {
        parent::setUp();
        DB::table('roles')->insertOrIgnore(['id' => 1, 'name' => 'Usuario']);
    }

    public function test_all_quest_sections_require_authentication(): void
    {
        foreach (['menu', 'entreno', 'calendario', 'social', 'perfil', 'configuracion'] as $route) {
            $this->get(route($route))->assertRedirect(route('login'));
        }
    }

    public function test_authenticated_user_can_open_each_quest_section(): void
    {
        $this->actingAs(User::factory()->create());

        foreach (['menu', 'entreno', 'calendario', 'social', 'perfil', 'configuracion'] as $route) {
            $this->get(route($route))->assertOk();
        }
    }

    public function test_famfit_calendar_routes_are_available_for_authenticated_users(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->get(route('famfit.calendar'))
            ->assertOk()
            ->assertSee('0.00 h')
            ->assertDontSee('data-day-create', false);

        $this->post(route('famfit.activities.store'), [
            'title' => 'Caminata matutina',
            'activity_type' => 'Caminata',
            'activity_date' => today()->toDateString(),
            'start_time' => '00:00',
            'end_time' => '01:00',
            'status' => 'planned',
        ])->assertRedirect();

        $activity = FamFitActivity::query()->firstOrFail();
        $this->assertSame('00:00', substr((string) $activity->start_time, 0, 5));

        $this->put(route('famfit.activities.update', $activity), [
            'title' => 'Caminata actualizada',
            'activity_type' => 'Caminata',
            'activity_date' => today()->toDateString(),
            'start_time' => '08:15',
            'end_time' => '09:15',
            'status' => 'completed',
        ])->assertRedirect();

        $this->delete(route('famfit.activities.destroy', $activity))->assertRedirect();
    }

    public function test_calendar_activities_are_isolated_by_user(): void
    {
        $owner = User::factory()->create();
        $otherUser = User::factory()->create();

        $this->actingAs($owner)->post(route('famfit.activities.store'), [
            'title' => 'Actividad privada',
            'activity_type' => 'Caminata',
            'activity_date' => today()->toDateString(),
            'start_time' => '09:00',
            'end_time' => '10:00',
            'status' => 'planned',
        ])->assertRedirect();

        $activity = FamFitActivity::query()->firstOrFail();
        $this->assertSame($owner->id, $activity->user_id);

        $this->actingAs($otherUser)
            ->get(route('famfit.calendar'))
            ->assertOk()
            ->assertDontSee('Actividad privada');

        $this->actingAs($otherUser)
            ->put(route('famfit.activities.update', $activity), [
                'title' => 'Actividad modificada',
                'activity_type' => 'Caminata',
                'activity_date' => today()->toDateString(),
                'start_time' => '10:00',
                'end_time' => '11:00',
                'status' => 'planned',
            ])
            ->assertForbidden();

        $this->actingAs($otherUser)
            ->delete(route('famfit.activities.destroy', $activity))
            ->assertForbidden();
    }

    public function test_weekly_availability_is_saved_and_restricts_activity_schedules(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->put(route('famfit.availability.update'), [
            'availability' => [
                'lunes' => ['mañana', 'noche'],
            ],
        ])->assertRedirect()->assertSessionHas('success');

        $this->assertSame(
            ['mañana', 'noche'],
            $user->profile()->firstOrFail()->availability['lunes']
        );

        $this->get(route('famfit.calendar'))
            ->assertOk()
            ->assertSee('Disponibilidad semanal')
            ->assertSee('Mañana · 06:00–12:00');

        $monday = now()->startOfWeek(\Carbon\Carbon::MONDAY)->toDateString();

        $this->from(route('famfit.calendar'))
            ->post(route('famfit.activities.store'), [
                'title' => 'Actividad fuera de disponibilidad',
                'activity_type' => 'Ejercicio',
                'activity_date' => $monday,
                'start_time' => '13:00',
                'end_time' => '14:00',
                'status' => 'planned',
            ])
            ->assertRedirect(route('famfit.calendar'))
            ->assertSessionHasErrors('start_time');

        $this->assertSame(0, FamFitActivity::query()->count());

        $this->post(route('famfit.activities.store'), [
            'title' => 'Actividad disponible',
            'activity_type' => 'Ejercicio',
            'activity_date' => $monday,
            'start_time' => '08:00',
            'end_time' => '09:00',
            'status' => 'planned',
        ])->assertRedirect()->assertSessionHasNoErrors();

        $activity = FamFitActivity::query()->firstOrFail();
        $this->from(route('famfit.calendar'))
            ->put(route('famfit.activities.update', $activity), [
                'title' => 'Actividad movida fuera de disponibilidad',
                'activity_type' => 'Ejercicio',
                'activity_date' => $monday,
                'start_time' => '13:00',
                'end_time' => '14:00',
                'status' => 'planned',
            ])
            ->assertRedirect(route('famfit.calendar'))
            ->assertSessionHasErrors('start_time');

        $this->assertSame(1, FamFitActivity::query()->count());
        $this->assertSame('08:00', substr((string) $activity->fresh()->start_time, 0, 5));
    }

    public function test_optional_sections_remain_available_when_quest_tables_are_missing(): void
    {
        Schema::dropIfExists('quest_exercise_completions');
        Schema::dropIfExists('quest_exercises');
        Schema::dropIfExists('quest_routines');

        $this->actingAs(User::factory()->create());

        $this->get(route('menu'))->assertOk();
        $this->get(route('entreno'))->assertOk()->assertSee('rutinas aún no está instalado');
        $this->from(route('entreno'))
            ->post(route('entreno.ejercicios.complete', 1), ['completed_on' => today()->toDateString()])
            ->assertRedirect(route('entreno'));
        $this->get(route('calendario'))
            ->assertOk()
            ->assertSee('Calendario inteligente')
            ->assertSee('Nueva actividad')
            ->assertSee('Reducir calendario')
            ->assertSee('Agrandar calendario');
        $this->get(route('perfil'))->assertOk();
    }

    public function test_settings_page_hides_database_preferences_when_the_column_is_missing(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('preferences');
        });

        $this->actingAs(User::factory()->create())
            ->get(route('configuracion'))
            ->assertOk()
            ->assertDontSee('Guardar preferencias')
            ->assertSee('Activar modo oscuro');

        $this->put(route('configuracion.theme'), ['dark_mode' => '1'])
            ->assertRedirect()
            ->assertSessionHas('status');
    }

    public function test_settings_page_renders_with_available_preferences(): void
    {
        $response = $this->actingAs(User::factory()->create())
            ->get(route('configuracion'))
            ->assertOk()
            ->assertSee('Guardar preferencias')
            ->assertSee('Activar modo oscuro')
            ->assertSee('Cambiar contraseña')
            ->assertSee('21 temas')
            ->assertSee('data-fq-theme="famfit-original"', false)
            ->assertSee('name="dark_mode" value="0"', false);

        foreach (array_keys(AppearanceThemes::all()) as $themeKey) {
            $response->assertSee('data-theme-apply="'.$themeKey.'"', false);
        }
    }

    public function test_appearance_theme_catalog_has_exactly_the_requested_groups(): void
    {
        $themes = AppearanceThemes::all();
        $categories = AppearanceThemes::categories();

        $this->assertCount(21, $themes);
        $this->assertCount(8, $categories['light']['themes']);
        $this->assertCount(12, $categories['dark']['themes']);
        $this->assertCount(1, $categories['original']['themes']);
        $lightPalette = [
            'blanco-clasico' => ['#FFFFFF', '#F5F5F5', '#202020', '#E5E5E5'],
            'gris-claro' => ['#F0F0F0', '#FFFFFF', '#292929', '#DADADA'],
            'gris-perla' => ['#E8EAED', '#F8F9FA', '#30343B', '#D5D9DE'],
            'azul-cielo' => ['#EAF4FF', '#FFFFFF', '#19324D', '#C9DFF5'],
            'azul-hielo' => ['#E8F1F8', '#F8FCFF', '#263D52', '#CDDFEC'],
            'verde-menta' => ['#E8F5EC', '#FFFFFF', '#244A35', '#CDE5D4'],
            'lavanda' => ['#F0ECFA', '#FFFFFF', '#40365C', '#DDD4F0'],
            'crema' => ['#F7F1E7', '#FFFCF6', '#453D32', '#E9DFD0'],
        ];
        foreach ($lightPalette as $key => [$background, $surface, $text, $border]) {
            $this->assertSame($background, $themes[$key]['background'], $key.' background');
            $this->assertSame($surface, $themes[$key]['surface'], $key.' surface');
            $this->assertSame($text, $themes[$key]['text'], $key.' text');
            $this->assertSame($border, $themes[$key]['border'], $key.' border');
        }
        $darkBackgrounds = [
            'gris-suave' => '#343434',
            'gris-profundo' => '#242424',
            'negro-clasico' => '#121212',
            'amoled' => '#000000',
            'azul-nocturno' => '#17212B',
            'azul-profundo' => '#101B2D',
            'morado-oscuro' => '#1C1825',
            'verde-bosque' => '#17231D',
            'rojo-oscuro' => '#251B1B',
            'cafe-oscuro' => '#24201A',
            'grafito' => '#20252A',
            'pizarra' => '#171B20',
        ];
        foreach ($darkBackgrounds as $key => $background) {
            $this->assertSame($background, $themes[$key]['background'], $key.' background');
        }
        $this->assertSame('#F5F7FB', $themes['famfit-original']['background']);
    }

    public function test_users_can_save_their_own_theme_and_invalid_themes_are_rejected(): void
    {
        $user = User::factory()->create();
        $anotherUser = User::factory()->create();

        $this->actingAs($user)
            ->putJson(route('configuracion.theme'), ['theme' => 'lavanda'])
            ->assertOk()
            ->assertJson(['theme' => 'lavanda', 'name' => 'Lavanda']);

        $this->assertSame('lavanda', $user->fresh()->theme);
        $this->assertFalse($user->fresh()->preferences['dark_mode']);
        $this->assertNull($anotherUser->fresh()->theme);
        $this->actingAs($anotherUser)
            ->get(route('configuracion'))
            ->assertOk()
            ->assertSee('data-fq-theme="famfit-original"', false);

        $this->actingAs($user);
        $this->putJson(route('configuracion.theme'), ['theme' => 'no-existe'])
            ->assertUnprocessable()
            ->assertJsonValidationErrors('theme');
        $this->assertSame('lavanda', $user->fresh()->theme);

        $this->putJson(route('configuracion.theme'), ['theme' => 'azul-nocturno'])
            ->assertOk();
        $this->assertSame('azul-nocturno', $user->fresh()->theme);
        $this->assertTrue($user->fresh()->preferences['dark_mode']);

        $this->get(route('configuracion'))
            ->assertOk()
            ->assertSee('data-fq-theme="azul-nocturno"', false);
    }

    public function test_every_registered_theme_can_be_saved(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        foreach (array_keys(AppearanceThemes::all()) as $themeKey) {
            $this->putJson(route('configuracion.theme'), ['theme' => $themeKey])
                ->assertOk()
                ->assertJsonPath('theme', $themeKey);
            $this->assertSame($themeKey, $user->fresh()->theme);
        }
    }

    public function test_existing_dark_mode_preference_maps_to_a_dark_theme_until_a_theme_is_selected(): void
    {
        $user = User::factory()->create();
        $user->forceFill(['preferences' => ['dark_mode' => true]])->save();

        $this->actingAs($user)
            ->get(route('configuracion'))
            ->assertOk()
            ->assertSee('data-fq-theme="grafito"', false)
            ->assertSee('data-theme-apply="grafito"', false);

        $this->putJson(route('configuracion.theme'), ['theme' => 'famfit-original'])
            ->assertOk();

        $this->get(route('configuracion'))
            ->assertOk()
            ->assertSee('data-fq-theme="famfit-original"', false);
    }

    public function test_theme_selector_falls_back_to_original_when_theme_migration_is_missing(): void
    {
        Schema::table('users', function (Blueprint $table): void {
            $table->dropColumn('theme');
        });

        $this->actingAs(User::factory()->create())
            ->get(route('configuracion'))
            ->assertOk()
            ->assertSee('data-fq-theme="famfit-original"', false)
            ->assertSee('data-theme-available="false"', false)
            ->assertSee('data-theme-apply="gris-suave"', false)
            ->assertSee('Ejecuta las migraciones pendientes')
            ->assertSee('disabled', false);
    }

    public function test_avatar_and_profile_preferences_are_persisted(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('avatar.update'), [
                'animal' => '🐼',
                'outfit' => '#A7E66D',
                'accessory' => 'Gafas',
            ])
            ->assertRedirect();

        $this->assertSame('🐼', $user->fresh()->avatar_settings['animal']);

        $this->put(route('configuracion.update'), [
            'notifications_habits' => '1',
            'notifications_challenges' => '0',
            'reminder_time' => '18:30',
            'dark_mode' => '1',
            'profile_visible' => '0',
            'water_goal_ml' => 1800,
            'sleep_goal_hours' => 7,
        ])->assertRedirect();

        $this->assertSame('18:30', $user->fresh()->preferences['reminder_time']);
        $this->assertTrue($user->fresh()->preferences['dark_mode']);
        $this->assertSame(1800, $user->fresh()->preferences['water_goal_ml']);
        $this->assertFalse($user->fresh()->profile_visible);
    }

    public function test_user_can_create_a_weekly_routine_and_completion_awards_xp_only_once(): void
    {
        $user = User::factory()->create();
        $this->actingAs($user);

        $this->post(route('entreno.rutinas.store'), [
            'name' => 'Rutina inicial',
            'goal' => 'Bienestar',
            'experience' => 'Inicial',
            'exercises' => [
                ['name' => 'Sentadillas', 'day_of_week' => 1, 'sets' => 3, 'reps' => 12, 'rest_seconds' => 60],
                ['name' => 'Marcha en el sitio', 'day_of_week' => 3, 'sets' => 2, 'reps' => 20, 'rest_seconds' => 45],
            ],
        ])->assertRedirect(route('entreno'));

        $exercise = $user->questRoutine()->firstOrFail()->exercises()->firstOrFail();
        $payload = ['completed_on' => today()->toDateString()];

        $this->post(route('entreno.ejercicios.complete', $exercise), $payload)->assertRedirect();
        $this->post(route('entreno.ejercicios.complete', $exercise), $payload)->assertRedirect();

        $this->get(route('calendario', ['date' => today()->toDateString()]))
            ->assertOk()
            ->assertSee('Calendario inteligente')
            ->assertSee('Nueva actividad');

        $this->assertSame(10, $user->fresh()->xp);
        $this->assertSame(1, QuestExerciseCompletion::query()->count());
    }

    public function test_profile_edit_validates_and_saves_only_account_fields(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('perfil.update'), [
                'name' => 'Campeona',
                'username' => 'campeona_1',
                'email' => $user->email,
            ])
            ->assertRedirect();

        $this->assertSame('Campeona', $user->fresh()->name);
        $this->assertSame('campeona_1', $user->fresh()->username);
    }

    public function test_profile_photo_can_be_uploaded_and_is_shown_on_the_profile(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->actingAs($user)
            ->get(route('perfil'))
            ->assertOk()
            ->assertSee('name="profile_photo"', false)
            ->assertSee('enctype="multipart/form-data"', false);

        $this->put(route('perfil.update'), [
            'profile_photo' => $this->fakeProfilePhoto('profile.png'),
        ])->assertRedirect()->assertSessionHasNoErrors();

        $photoPath = $user->fresh()->profile->profile_photo_path;
        $this->assertNotEmpty($photoPath);
        Storage::disk('public')->assertExists($photoPath);

        $this->get(route('perfil'))
            ->assertOk()
            ->assertSee(Storage::disk('public')->url($photoPath), false);
    }

    public function test_profile_photo_replaces_the_previous_file_and_rejects_invalid_images(): void
    {
        Storage::fake('public');
        $user = User::factory()->create();
        $this->actingAs($user)->put(route('perfil.update'), [
            'profile_photo' => $this->fakeProfilePhoto('first.png'),
        ])->assertRedirect();
        $oldPhotoPath = $user->fresh()->profile->profile_photo_path;
        Storage::disk('public')->assertExists($oldPhotoPath);

        $this->put(route('perfil.update'), [
            'profile_photo' => $this->fakeProfilePhoto('second.jpg'),
        ])->assertRedirect()->assertSessionHasNoErrors();
        $newPhotoPath = $user->fresh()->profile->profile_photo_path;
        $this->assertNotSame($oldPhotoPath, $newPhotoPath);
        Storage::disk('public')->assertMissing($oldPhotoPath);
        Storage::disk('public')->assertExists($newPhotoPath);

        $this->put(route('perfil.update'), [
            'profile_photo' => UploadedFile::fake()->create('invalid.svg', 10, 'image/svg+xml'),
        ])->assertSessionHasErrors('profile_photo');

        $this->assertSame($newPhotoPath, $user->fresh()->profile->profile_photo_path);
        Storage::disk('public')->assertExists($newPhotoPath);
    }

    public function test_profile_dashboard_uses_real_mission_friend_workout_sleep_and_calorie_records(): void
    {
        $user = User::factory()->create();
        $friend = User::factory()->create();
        $now = now();

        $missionId = DB::table('missions')->insertGetId([
            'code' => 'profile-test-mission',
            'name' => 'Paseo de prueba',
            'category' => 'active_break',
            'completion_mode' => 'button',
            'is_active' => true,
        ]);
        DB::table('mission_logs')->insert([
            'user_id' => $user->id,
            'mission_id' => $missionId,
            'completed_at' => $now->toDateTimeString(),
        ]);
        DB::table('friendships')->insert([
            'requester_id' => $user->id,
            'addressee_id' => $friend->id,
            'status' => 'accepted',
        ]);
        DB::table('workout_sessions')->insert([
            'user_id' => $user->id,
            'status' => 'completed',
            'started_at' => $now->copy()->subHour()->toDateTimeString(),
        ]);

        $wakeTime = $now->copy()->startOfHour();
        DB::table('sleep_logs')->insert([
            'user_id' => $user->id,
            'sleep_date' => $wakeTime->toDateString(),
            'bedtime' => $wakeTime->copy()->subHours(8)->toDateTimeString(),
            'wake_time' => $wakeTime->toDateTimeString(),
        ]);
        $mealId = DB::table('meal_logs')->insertGetId([
            'user_id' => $user->id,
            'meal_type' => 'breakfast',
            'eaten_at' => $now->toDateTimeString(),
        ]);
        DB::table('meal_log_items')->insert([
            'meal_log_id' => $mealId,
            'food_name' => 'Comida de prueba',
            'calories_kcal' => 450,
        ]);

        $this->actingAs($user)
            ->get(route('perfil'))
            ->assertOk()
            ->assertSee('data-profile-stat="missions">1</strong>', false)
            ->assertSee('data-profile-stat="friends">1</strong>', false)
            ->assertSee('data-profile-stat="followers">—</strong>', false)
            ->assertSee('data-profile-stat="steps">—</strong>', false)
            ->assertSee('data-profile-stat="calories">450</strong>', false)
            ->assertSee('data-profile-stat="training">1</strong>', false)
            ->assertSee('Prom. 8.0 h')
            ->assertSee('Paseo de prueba');
    }

    public function test_profile_shows_test_answers_read_only_edits_bio_and_retains_test_history(): void
    {
        $user = User::factory()->create();
        $user->profile()->create([
            'bio' => 'Me gusta caminar.',
            'age' => 24,
            'weight' => 68.5,
            'height' => 175,
            'gender' => 'masculino',
            'goals' => 'ganar_musculo',
            'experience' => 'principiante',
            'availability' => ['lunes' => 'tarde'],
            'has_injury' => 'no',
        ]);
        $previousAssessment = $user->initialAssessments()->create([
            'questionnaire_version' => '1.0',
            'main_goal' => 'endurance',
            'experience_level' => 'beginner',
            'answers' => ['objetivo' => 'resistencia'],
            'is_current' => false,
            'completed_at' => now()->subYear(),
        ]);
        $currentAssessment = $user->initialAssessments()->create([
            'questionnaire_version' => '1.0',
            'main_goal' => 'strength',
            'experience_level' => 'beginner',
            'answers' => [
                'edad' => 24,
                'peso' => 68.5,
                'altura' => 175,
                'genero' => 'masculino',
                'objetivo' => 'ganar_musculo',
                'experiencia_ejercicio' => 'principiante',
                'disponibilidad' => ['lunes' => 'tarde'],
                'tiene_lesion' => 'no',
            ],
            'is_current' => true,
            'completed_at' => now(),
        ]);

        $this->actingAs($user)
            ->get(route('perfil'))
            ->assertOk()
            ->assertSee('Ganar músculo')
            ->assertSee('Disponibilidad semanal')
            ->assertSee('Tarde')
            ->assertSee('Evaluaciones anteriores (1 recientes)')
            ->assertSee('data-profile-edit-dialog', false)
            ->assertSee('name="bio"', false)
            ->assertDontSee('fq-profile-account-edit', false)
            ->assertDontSee('name="edad"', false);

        $this->put(route('perfil.update'), ['bio' => 'Nueva descripción.'])
            ->assertRedirect();

        $this->assertSame('Nueva descripción.', $user->fresh()->profile->bio);
        $this->assertSame($currentAssessment->answers, $currentAssessment->fresh()->answers);

        $this->put(route('perfil.update'), ['edad' => 40])
            ->assertSessionHasErrors('profile');
        $this->assertSame(24, $currentAssessment->fresh()->answers['edad']);

        $this->post(route('onboarding.guardar'), [
            'edad' => 30,
            'peso' => 70,
            'altura' => 180,
            'genero' => 'masculino',
            'objetivo' => 'resistencia',
            'experiencia_ejercicio' => 'intermedio',
            'disponibilidad' => ['lunes' => 'noche'],
            'tiene_lesion' => 'no',
            'descripcion_lesion' => '',
        ])->assertRedirect(route('menu'));

        $this->assertFalse($currentAssessment->fresh()->is_current);
        $this->assertSame(3, $user->initialAssessments()->count());
        $this->assertSame(30, $user->currentAssessment()->firstOrFail()->answers['edad']);
        $this->assertSame('Nueva descripción.', $user->fresh()->profile->bio);
        $this->assertSame('noche', $user->fresh()->profile->availability['lunes']);
        $this->assertFalse($previousAssessment->fresh()->is_current);
    }

    public function test_password_change_is_hashed_and_saved_to_the_user_record(): void
    {
        $user = User::factory()->create(['password' => 'password']);

        $this->actingAs($user)
            ->put(route('configuracion.password'), [
                'current_password' => 'password',
                'password' => 'new-password-123',
                'password_confirmation' => 'new-password-123',
            ])
            ->assertRedirect();

        $savedPassword = $user->fresh()->getRawOriginal('password');
        $this->assertNotSame('new-password-123', $savedPassword);
        $this->assertTrue(Hash::check('new-password-123', $savedPassword));
    }

    public function test_dark_mode_preference_is_saved_to_the_user_record(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->put(route('configuracion.theme'), ['dark_mode' => '1'])
            ->assertRedirect();

        $this->assertTrue($user->fresh()->preferences['dark_mode']);
    }

    public function test_onboarding_saves_the_authenticated_users_profile(): void
    {
        $user = User::factory()->create();

        $this->actingAs($user)
            ->post(route('onboarding.guardar'), [
                'edad' => 24,
                'peso' => 68.5,
                'altura' => 175,
                'genero' => 'masculino',
                'objetivo' => 'perder_grasa',
                'experiencia_ejercicio' => 'principiante',
                'disponibilidad' => [
                    'lunes' => 'tarde',
                    'miercoles' => 'manana',
                ],
                'tiene_lesion' => 'si',
                'descripcion_lesion' => 'Molestia de rodilla',
            ])
            ->assertRedirect(route('menu'));

        $profile = $user->profile()->firstOrFail();

        $this->assertSame(24, $profile->age);
        $this->assertSame('tarde', $profile->availability['lunes']);
        $this->assertTrue($profile->has_injury);
        $this->assertSame('Molestia de rodilla', $profile->injury_description);
    }

    private function fakeProfilePhoto(string $filename): UploadedFile
    {
        return UploadedFile::fake()->createWithContent(
            $filename,
            base64_decode('iVBORw0KGgoAAAANSUhEUgAAAAEAAAABCAIAAACQd1PeAAAADUlEQVR4nGP4z8AAAAMBAQDJ/pLvAAAAAElFTkSuQmCC')
        );
    }
}
