<?php

namespace App\Http\Controllers;

use App\Models\QuestExercise;
use App\Models\QuestExerciseCompletion;
use App\Models\QuestRoutine;
use App\Models\InitialAssessment;
use App\Models\User;
use App\Support\AppearanceThemes;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Carbon;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\Storage;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class QuestController extends Controller
{
    private const AVATARS = ['🦊', '🐼', '🐸', '🐯', '🐨', '🐙', '🦁', '🐢'];

    private const OUTFITS = ['#2864F0', '#A7E66D', '#F3A847', '#B58BEA', '#F28BA8'];

    private const ACCESSORIES = ['Ninguno' => '', 'Gafas' => '🕶️', 'Gorra' => '🧢', 'Estrella' => '⭐'];

    private const EXERCISES = [
        'Sentadillas',
        'Flexiones en pared',
        'Puente de glúteos',
        'Marcha en el sitio',
        'Elevaciones de talones',
        'Plancha con rodillas',
        'Zancadas asistidas',
        'Estiramiento dinámico',
    ];

    private const DAYS = [
        1 => 'Lunes',
        2 => 'Martes',
        3 => 'Miércoles',
        4 => 'Jueves',
        5 => 'Viernes',
        6 => 'Sábado',
        7 => 'Domingo',
    ];

    public function home(Request $request): View
    {
        $user = $request->user();
        $routineStorageAvailable = Schema::hasTable('quest_routines') && Schema::hasTable('quest_exercises');
        $completionStorageAvailable = Schema::hasTable('quest_exercise_completions');
        $routine = $routineStorageAvailable ? $user->questRoutine()->with('exercises')->first() : null;
        $today = now()->dayOfWeekIso;
        $todaysExercises = $routine?->exercises->where('day_of_week', $today) ?? collect();
        $completed = $completionStorageAvailable
            ? $user->questCompletions()->whereDate('completed_on', today())->count()
            : 0;

        return view('menu', [
            'routine' => $routine,
            'routineStorageAvailable' => $routineStorageAvailable,
            'avatarStorageAvailable' => Schema::hasColumn('users', 'avatar_settings'),
            'todaysExercises' => $todaysExercises,
            'completedToday' => $completed,
            'avatar' => $this->avatarSettings(Schema::hasColumn('users', 'avatar_settings') ? $user->avatar_settings : null),
            'level' => intdiv((int) (Schema::hasColumn('users', 'xp') ? $user->xp : 0), 100) + 1,
            'xpProgress' => (int) (Schema::hasColumn('users', 'xp') ? $user->xp : 0) % 100,
        ]);
    }

    public function training(Request $request): View
    {
        $date = $request->validate([
            'date' => ['sometimes', 'date_format:Y-m-d'],
        ])['date'] ?? today()->toDateString();
        $selectedDate = Carbon::parse($date);
        $routineStorageAvailable = Schema::hasTable('quest_routines') && Schema::hasTable('quest_exercises');
        $completionStorageAvailable = Schema::hasTable('quest_exercise_completions');
        $routine = $routineStorageAvailable ? $request->user()->questRoutine()->with('exercises')->first() : null;
        $exercises = $routine?->exercises->where('day_of_week', $selectedDate->dayOfWeekIso)->values() ?? collect();
        $completedIds = $completionStorageAvailable
            ? $request->user()->questCompletions()
                ->whereDate('completed_on', $date)
                ->whereIn('quest_exercise_id', $exercises->pluck('id'))
                ->pluck('quest_exercise_id')
                ->all()
            : [];

        return view('entreno', [
            'routine' => $routine,
            'routineStorageAvailable' => $routineStorageAvailable,
            'exercises' => $exercises,
            'completedIds' => $completedIds,
            'selectedDate' => $selectedDate,
            'days' => self::DAYS,
            'exerciseChoices' => self::EXERCISES,
            'goalChoices' => ['Bienestar', 'Fuerza', 'Movilidad'],
            'experienceChoices' => ['Inicial', 'Intermedio'],
        ]);
    }

    public function storeRoutine(Request $request): RedirectResponse
    {
        if (! Schema::hasTable('quest_routines') || ! Schema::hasTable('quest_exercises')) {
            return back()->with('status', 'Las rutinas estarán disponibles después de instalar la actualización de la base de datos.');
        }

        $data = $request->validate([
            'name' => ['required', 'string', 'max:80'],
            'goal' => ['required', Rule::in(['Bienestar', 'Fuerza', 'Movilidad'])],
            'experience' => ['required', Rule::in(['Inicial', 'Intermedio'])],
            'exercises' => ['required', 'array', 'min:1', 'max:5'],
            'exercises.*.name' => ['required', Rule::in(self::EXERCISES)],
            'exercises.*.day_of_week' => ['required', 'integer', 'between:1,7'],
            'exercises.*.sets' => ['required', 'integer', 'between:1,10'],
            'exercises.*.reps' => ['required', 'integer', 'between:1,100'],
            'exercises.*.rest_seconds' => ['required', 'integer', 'between:15,300'],
        ]);

        $created = DB::transaction(function () use ($request, $data): bool {
            $user = User::query()->lockForUpdate()->findOrFail($request->user()->id);
            if ($user->questRoutine()->exists()) {
                return false;
            }

            $routine = QuestRoutine::create([
                'user_id' => $user->id,
                'name' => $data['name'],
                'goal' => $data['goal'],
                'experience' => $data['experience'],
            ]);

            foreach ($data['exercises'] as $position => $exercise) {
                $routine->exercises()->create($exercise + ['position' => $position]);
            }

            return true;
        });

        return redirect()->route('entreno')->with('status', $created
            ? 'Tu rutina quedó guardada. Puedes cambiar el día para consultar el plan semanal.'
            : 'Ya tienes una rutina activa. Puedes consultar sus ejercicios en esta sección.');
    }

    public function completeExercise(Request $request, string $exercise): RedirectResponse
    {
        if (! Schema::hasTable('quest_exercise_completions') || ! Schema::hasTable('quest_exercises')) {
            return back()->with('status', 'El registro de ejercicios aún no está disponible en esta base de datos.');
        }

        $exercise = QuestExercise::findOrFail($exercise);
        $data = $request->validate([
            'completed_on' => ['required', 'date_format:Y-m-d', 'before_or_equal:today'],
        ]);
        abort_unless($exercise->routine?->user_id === $request->user()->id, 404);

        DB::transaction(function () use ($request, $exercise, $data): void {
            $user = $request->user()->newQuery()->lockForUpdate()->findOrFail($request->user()->id);
            $exists = QuestExerciseCompletion::query()
                ->where('user_id', $user->id)
                ->where('quest_exercise_id', $exercise->id)
                ->whereDate('completed_on', $data['completed_on'])
                ->exists();

            if (! $exists) {
                QuestExerciseCompletion::create([
                    'user_id' => $user->id,
                    'quest_exercise_id' => $exercise->id,
                    'completed_on' => $data['completed_on'],
                ]);
                $user->increment('xp', 10);
            }
        });

        return back()->with('status', 'Ejercicio marcado como completado. ¡Sumaste XP!');
    }

    public function calendar(Request $request): View
    {
        $date = $request->validate([
            'date' => ['sometimes', 'date_format:Y-m-d'],
        ])['date'] ?? today()->toDateString();
        $selectedDate = Carbon::parse($date);
        $routineStorageAvailable = Schema::hasTable('quest_routines') && Schema::hasTable('quest_exercises');
        $completionStorageAvailable = Schema::hasTable('quest_exercise_completions');
        $routine = $routineStorageAvailable ? $request->user()->questRoutine()->with('exercises')->first() : null;
        $exercises = $routine?->exercises->where('day_of_week', $selectedDate->dayOfWeekIso)->values() ?? collect();
        $monthStart = $selectedDate->copy()->startOfMonth();
        $calendarStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $calendarDays = collect(range(0, 41))
            ->map(fn (int $offset) => $calendarStart->copy()->addDays($offset));
        $completedDates = $completionStorageAvailable
            ? $request->user()->questCompletions()
                ->whereBetween('completed_on', [$monthStart->toDateString(), $selectedDate->copy()->endOfMonth()->toDateString()])
                ->pluck('completed_on')
                ->map(fn ($completedOn) => Carbon::parse($completedOn)->toDateString())
                ->unique()
                ->all()
            : [];
        $completedIds = $completionStorageAvailable
            ? $request->user()->questCompletions()
                ->whereDate('completed_on', $date)
                ->whereIn('quest_exercise_id', $exercises->pluck('id'))
                ->pluck('quest_exercise_id')
                ->all()
            : [];

        return view('calendario', compact(
            'routine',
            'routineStorageAvailable',
            'selectedDate',
            'calendarDays',
            'completedDates',
            'exercises',
            'completedIds',
        ) + [
            'monthLabel' => $selectedDate->locale('es')->translatedFormat('F Y'),
        ]);
    }

    public function profile(Request $request): View
    {
        $user = $request->user();
        $today = today();
        $weekStart = $today->copy()->startOfWeek(Carbon::MONDAY);
        $weekEnd = $weekStart->copy()->addDays(6);
        $monthStart = $today->copy()->startOfMonth();
        $monthEnd = $today->copy()->endOfMonth();
        $calendarStart = $monthStart->copy()->startOfWeek(Carbon::MONDAY);
        $calendarDays = collect(range(0, 41))
            ->map(fn (int $offset) => $calendarStart->copy()->addDays($offset));
        $profile = Schema::hasTable('profiles') ? $user->profile()->first() : null;
        $profilePhotoStorageAvailable = Schema::hasTable('profiles')
            && Schema::hasColumn('profiles', 'profile_photo_path');
        $profilePhotoPath = $profilePhotoStorageAvailable ? $profile?->profile_photo_path : null;
        $profilePhotoUrl = filled($profilePhotoPath) && Storage::disk('public')->exists($profilePhotoPath)
            ? Storage::disk('public')->url($profilePhotoPath)
            : null;
        $routineStorageAvailable = Schema::hasTable('quest_routines');
        $completionStorageAvailable = Schema::hasTable('quest_exercise_completions');
        $hasStoredAvatar = Schema::hasColumn('users', 'avatar_settings')
            && is_array($user->avatar_settings)
            && isset($user->avatar_settings['animal']);
        $xp = Schema::hasColumn('users', 'xp') ? (int) $user->xp : 0;
        $missionCount = null;
        $missionDates = [];
        $specialMissionDates = [];
        $todayMission = null;

        if (Schema::hasTable('mission_logs')) {
            $missionLogs = DB::table('mission_logs')->where('user_id', $user->id);
            $missionCount = (clone $missionLogs)->count();
            $missionDates = (clone $missionLogs)
                ->whereBetween('completed_at', [$monthStart->toDateTimeString(), $monthEnd->toDateTimeString()])
                ->pluck('completed_at')
                ->map(fn ($date) => Carbon::parse($date)->toDateString())
                ->unique()
                ->values()
                ->all();

            if (Schema::hasTable('missions') && Schema::hasColumn('missions', 'is_special')) {
                $specialMissionDates = DB::table('mission_logs')
                    ->join('missions', 'missions.id', '=', 'mission_logs.mission_id')
                    ->where('mission_logs.user_id', $user->id)
                    ->where('missions.is_special', true)
                    ->whereBetween('mission_logs.completed_at', [$monthStart->toDateTimeString(), $monthEnd->toDateTimeString()])
                    ->pluck('mission_logs.completed_at')
                    ->map(fn ($date) => Carbon::parse($date)->toDateString())
                    ->unique()
                    ->values()
                    ->all();
            }
        }

        if (Schema::hasTable('habit_schedule_items')) {
            $todayMission = DB::table('habit_schedule_items')
                ->where('user_id', $user->id)
                ->where('item_type', 'mission')
                ->whereDate('scheduled_date', $today->toDateString())
                ->orderByRaw("CASE WHEN status = 'completed' THEN 0 ELSE 1 END")
                ->orderBy('start_time')
                ->value('title');
        }

        if (! $todayMission && Schema::hasTable('mission_logs') && Schema::hasTable('missions')) {
            $todayMission = DB::table('mission_logs')
                ->join('missions', 'missions.id', '=', 'mission_logs.mission_id')
                ->where('mission_logs.user_id', $user->id)
                ->whereDate('mission_logs.completed_at', $today->toDateString())
                ->orderByDesc('mission_logs.completed_at')
                ->value('missions.name');
        }

        $friendsCount = Schema::hasTable('friendships')
            ? DB::table('friendships')
                ->where('status', 'accepted')
                ->where(fn ($query) => $query
                    ->where('requester_id', $user->id)
                    ->orWhere('addressee_id', $user->id))
                ->count()
            : null;
        $achievementsCount = Schema::hasTable('user_achievements')
            ? DB::table('user_achievements')->where('user_id', $user->id)->count()
            : null;

        $weeklyTrainingCount = null;
        $trainingDates = collect();
        if (Schema::hasTable('workout_sessions')) {
            $workouts = DB::table('workout_sessions')
                ->where('user_id', $user->id)
                ->where('status', 'completed');
            $weeklyTrainingCount = (clone $workouts)
                ->whereBetween('started_at', [$weekStart->toDateTimeString(), $weekEnd->copy()->endOfDay()->toDateTimeString()])
                ->count();
            $trainingDates = (clone $workouts)
                ->pluck('started_at')
                ->map(fn ($date) => Carbon::parse($date)->toDateString());
        }

        if ($completionStorageAvailable) {
            $questCompletionDates = $user->questCompletions()
                ->pluck('completed_on')
                ->map(fn ($date) => Carbon::parse($date)->toDateString());
            if ($weeklyTrainingCount === null) {
                $weeklyTrainingCount = $questCompletionDates
                    ->filter(fn (string $date) => $date >= $weekStart->toDateString() && $date <= $weekEnd->toDateString())
                    ->unique()
                    ->count();
            }
            $trainingDates = $trainingDates->merge($questCompletionDates);
        }

        $trainingDateSet = array_fill_keys($trainingDates->unique()->all(), true);
        $trainingStreak = null;
        if (Schema::hasTable('workout_sessions') || $completionStorageAvailable) {
            $streakDate = $today->copy();
            if (! isset($trainingDateSet[$streakDate->toDateString()])) {
                $streakDate->subDay();
            }
            $trainingStreak = 0;
            while (isset($trainingDateSet[$streakDate->toDateString()])) {
                $trainingStreak++;
                $streakDate->subDay();
            }
        }

        $sleepLogs = Schema::hasTable('sleep_logs')
            ? DB::table('sleep_logs')
                ->where('user_id', $user->id)
                ->whereBetween('sleep_date', [$weekStart->toDateString(), $today->toDateString()])
                ->orderBy('sleep_date')
                ->get(['sleep_date', 'duration_minutes'])
            : collect();
        $sleepByDate = $sleepLogs->keyBy(fn ($log) => Carbon::parse($log->sleep_date)->toDateString());
        $dayLabels = [1 => 'Lun', 2 => 'Mar', 3 => 'Mié', 4 => 'Jue', 5 => 'Vie', 6 => 'Sáb', 7 => 'Dom'];
        $sleepDays = collect(range(0, 6))->map(function (int $offset) use ($weekStart, $sleepByDate, $dayLabels): array {
            $date = $weekStart->copy()->addDays($offset);
            $minutes = $sleepByDate->get($date->toDateString())?->duration_minutes;
            $minutes = $minutes === null ? null : (int) $minutes;

            return [
                'date' => $date,
                'label' => $dayLabels[$date->dayOfWeekIso],
                'minutes' => $minutes,
                'barHeight' => $minutes === null ? 0 : min(100, (int) round($minutes / 600 * 100)),
            ];
        });
        $averageSleepHours = $sleepLogs->isEmpty()
            ? null
            : round((float) $sleepLogs->avg('duration_minutes') / 60, 1);

        $weeklyCalories = null;
        if (Schema::hasTable('meal_logs') && Schema::hasTable('meal_log_items')) {
            $calorieRecords = DB::table('meal_log_items')
                ->join('meal_logs', 'meal_logs.id', '=', 'meal_log_items.meal_log_id')
                ->where('meal_logs.user_id', $user->id)
                ->whereBetween('meal_logs.eaten_at', [$weekStart->toDateTimeString(), $weekEnd->copy()->endOfDay()->toDateTimeString()])
                ->whereNotNull('meal_log_items.calories_kcal')
                ->selectRaw('COUNT(*) as entries, SUM(meal_log_items.calories_kcal) as total')
                ->first();
            if ((int) $calorieRecords->entries > 0) {
                $weeklyCalories = (int) $calorieRecords->total;
            }
        }

        $currentAssessment = Schema::hasTable('initial_assessments')
            ? InitialAssessment::query()
                ->where('user_id', $user->id)
                ->where('is_current', true)
                ->latest('completed_at')
                ->first()
            : null;
        $assessmentAnswers = is_array($currentAssessment?->answers) ? $currentAssessment->answers : [];
        $assessmentHistory = Schema::hasTable('initial_assessments')
            ? InitialAssessment::query()
                ->where('user_id', $user->id)
                ->where('is_current', false)
                ->latest('completed_at')
                ->limit(10)
                ->get()
            : collect();
        $availability = $assessmentAnswers['disponibilidad'] ?? $profile?->availability ?? [];
        if (is_string($availability)) {
            $availability = json_decode($availability, true) ?: [];
        }
        $availability = is_array($availability) ? $availability : [];
        $availabilityDays = [
            'lunes' => 'Lunes',
            'martes' => 'Martes',
            'miercoles' => 'Miércoles',
            'jueves' => 'Jueves',
            'viernes' => 'Viernes',
            'sabado' => 'Sábado',
            'domingo' => 'Domingo',
        ];
        $availabilitySlots = [
            'manana' => 'Mañana',
            'mañana' => 'Mañana',
            'tarde' => 'Tarde',
            'noche' => 'Noche',
        ];
        $weeklyAvailability = collect($availabilityDays)->map(function (string $label, string $key) use ($availability, $availabilitySlots): array {
            $slots = $availability[$key] ?? [];
            $slots = is_array($slots) ? $slots : [$slots];
            $formattedSlots = collect($slots)
                ->map(fn ($slot) => $availabilitySlots[mb_strtolower(trim((string) $slot), 'UTF-8')] ?? trim((string) $slot))
                ->filter()
                ->values();

            return ['day' => $label, 'slots' => $formattedSlots];
        })->values();
        $assessmentResults = [
            ['label' => 'Edad', 'value' => filled($assessmentAnswers['edad'] ?? $profile?->age) ? ($assessmentAnswers['edad'] ?? $profile?->age).' años' : null],
            ['label' => 'Peso', 'value' => filled($assessmentAnswers['peso'] ?? $profile?->weight) ? ($assessmentAnswers['peso'] ?? $profile?->weight).' kg' : null],
            ['label' => 'Altura', 'value' => filled($assessmentAnswers['altura'] ?? $profile?->height) ? ($assessmentAnswers['altura'] ?? $profile?->height).' cm' : null],
            ['label' => 'Género', 'value' => $assessmentAnswers['genero'] ?? $profile?->gender],
            ['label' => 'Objetivo', 'value' => $assessmentAnswers['objetivo'] ?? $profile?->goals],
            ['label' => 'Experiencia', 'value' => $assessmentAnswers['experiencia_ejercicio'] ?? $profile?->experience],
            ['label' => 'Lesiones', 'value' => $assessmentAnswers['tiene_lesion'] ?? $profile?->getRawOriginal('has_injury')],
            ['label' => 'Detalle de lesión', 'value' => $assessmentAnswers['descripcion_lesion'] ?? $profile?->injury_description],
        ];
        $hasAssessmentResults = collect($assessmentResults)->contains(fn (array $result) => filled($result['value']));
        $level = intdiv($xp, 100) + 1;
        $xpProgress = $xp % 100;
        $xpRemaining = 100 - $xpProgress;
        $levelTitle = null;
        if (Schema::hasTable('levels')) {
            $currentLevel = DB::table('levels')
                ->where('xp_required', '<=', $xp)
                ->orderByDesc('xp_required')
                ->first();
            $nextLevel = DB::table('levels')
                ->where('xp_required', '>', $xp)
                ->orderBy('xp_required')
                ->first();
            if ($currentLevel) {
                $level = (int) $currentLevel->id;
                $levelTitle = $currentLevel->title;
                $currentThreshold = (int) $currentLevel->xp_required;
                $nextThreshold = (int) ($nextLevel->xp_required ?? ($currentThreshold + 100));
                $xpProgress = min(100, (int) round(($xp - $currentThreshold) / max(1, $nextThreshold - $currentThreshold) * 100));
                $xpRemaining = max(0, $nextThreshold - $xp);
            }
        }
        $trainingAvailable = Schema::hasTable('workout_sessions') || $completionStorageAvailable;

        return view('perfil', [
            'user' => $user,
            'avatar' => $this->avatarSettings(Schema::hasColumn('users', 'avatar_settings') ? $user->avatar_settings : null),
            'hasStoredAvatar' => $hasStoredAvatar,
            'profile' => $profile,
            'profilePhotoStorageAvailable' => $profilePhotoStorageAvailable,
            'profilePhotoUrl' => $profilePhotoUrl,
            'level' => $level,
            'xpProgress' => $xpProgress,
            'xpRemaining' => $xpRemaining,
            'levelTitle' => $levelTitle,
            'xp' => $xp,
            'completedCount' => $completionStorageAvailable ? $user->questCompletions()->count() : 0,
            'routine' => $routineStorageAvailable ? $user->questRoutine()->first() : null,
            'missionCount' => $missionCount,
            'missionDates' => $missionDates,
            'specialMissionDates' => $specialMissionDates,
            'todayMission' => $todayMission,
            'friendsCount' => $friendsCount,
            'followersCount' => null,
            'achievementsCount' => $achievementsCount,
            'weeklyTrainingCount' => $weeklyTrainingCount,
            'trainingStreak' => $trainingStreak,
            'trainingAvailable' => $trainingAvailable,
            'sleepDays' => $sleepDays,
            'averageSleepHours' => $averageSleepHours,
            'weeklyCalories' => $weeklyCalories,
            'weeklySteps' => null,
            'currentAssessment' => $currentAssessment,
            'assessmentAnswers' => $assessmentAnswers,
            'assessmentResults' => $assessmentResults,
            'hasAssessmentResults' => $hasAssessmentResults,
            'assessmentHistory' => $assessmentHistory,
            'weeklyAvailability' => $weeklyAvailability,
            'calendarDays' => $calendarDays,
            'monthStart' => $monthStart,
            'monthLabel' => $monthStart->locale('es')->translatedFormat('F Y'),
        ]);
    }

    public function updateProfile(Request $request): RedirectResponse
    {
        $user = $request->user();
        $profilePhotoStorageAvailable = Schema::hasTable('profiles')
            && Schema::hasColumn('profiles', 'profile_photo_path');
        if ($request->hasFile('profile_photo') && ! $profilePhotoStorageAvailable) {
            return back()->withErrors(['profile_photo' => 'Actualiza la base de datos antes de guardar una foto de perfil.']);
        }

        $data = $request->validate([
            'name' => ['sometimes', 'required', 'string', 'max:255'],
            'username' => ['sometimes', 'required', 'string', 'min:3', 'max:20', 'regex:/^[a-zA-Z0-9_]+$/', Rule::unique('users')->ignore($user->id)],
            'email' => ['sometimes', 'required', 'email', 'max:190', Rule::unique('users')->ignore($user->id)],
            'bio' => ['sometimes', 'nullable', 'string', 'max:300'],
            'profile_photo' => ['sometimes', 'nullable', 'image', 'mimes:jpg,jpeg,png,webp', 'max:5120'],
        ]);
        $accountData = array_intersect_key($data, array_flip(['name', 'username', 'email']));
        $hasPhoto = $request->hasFile('profile_photo');
        if ($accountData === [] && ! array_key_exists('bio', $data) && ! $hasPhoto) {
            return back()->withErrors(['profile' => 'No se recibieron datos permitidos para actualizar.']);
        }

        $newPhotoPath = null;
        if ($hasPhoto) {
            $newPhotoPath = $request->file('profile_photo')->storePublicly('profile-photos/'.$user->id, 'public');
            if (! is_string($newPhotoPath)) {
                return back()->withErrors(['profile_photo' => 'No se pudo guardar la foto. Inténtalo de nuevo.']);
            }
        }

        if ($accountData !== []) {
            $user->update($accountData);
        }
        $profileData = [];
        if (array_key_exists('bio', $data) && Schema::hasTable('profiles') && Schema::hasColumn('profiles', 'bio')) {
            $profileData['bio'] = $data['bio'];
        }
        if ($newPhotoPath !== null) {
            $profileData['profile_photo_path'] = $newPhotoPath;
        }
        if ($profileData !== []) {
            $profile = $user->profile()->firstOrNew();
            $oldPhotoPath = $profile->profile_photo_path;
            $profile->fill($profileData)->save();

            if ($newPhotoPath !== null && filled($oldPhotoPath) && $oldPhotoPath !== $newPhotoPath) {
                Storage::disk('public')->delete($oldPhotoPath);
            }
        }

        return back()->with('status', $hasPhoto
            ? 'Tu perfil y foto se actualizaron correctamente.'
            : 'Tu perfil se actualizó correctamente.');
    }

    public function updateAvatar(Request $request): RedirectResponse
    {
        if (! Schema::hasColumn('users', 'avatar_settings')) {
            return back()->with('status', 'La personalización del avatar estará disponible después de instalar la actualización de la base de datos.');
        }

        $data = $request->validate([
            'animal' => ['required', Rule::in(self::AVATARS)],
            'outfit' => ['required', Rule::in(self::OUTFITS)],
            'accessory' => ['required', Rule::in(array_keys(self::ACCESSORIES))],
        ]);
        $data['accessory_symbol'] = self::ACCESSORIES[$data['accessory']];
        $request->user()->forceFill(['avatar_settings' => $data])->save();

        return back()->with('status', 'Tu avatar se guardó correctamente.');
    }

    public function settings(Request $request): View
    {
        $user = $request->user();
        $settingsAvailable = Schema::hasColumn('users', 'preferences')
            && Schema::hasColumn('users', 'profile_visible');
        $themeAvailable = Schema::hasColumn('users', 'theme');
        $legacyDarkMode = (bool) ($user->preferences['dark_mode'] ?? false);
        $theme = AppearanceThemes::resolve($themeAvailable ? $user->theme : null, $legacyDarkMode);
        $preferences = array_merge([
            'notifications_habits' => true,
            'notifications_challenges' => true,
            'reminder_time' => '19:00',
            'dark_mode' => false,
            'water_goal_ml' => 2000,
            'sleep_goal_hours' => 8,
        ], $settingsAvailable ? ($user->preferences ?? []) : []);
        $preferences['dark_mode'] = AppearanceThemes::isDark($theme);

        return view('configuracion', [
            'settingsAvailable' => $settingsAvailable,
            'preferences' => $preferences,
            'user' => $user,
            'theme' => $theme,
            'themeIsDark' => AppearanceThemes::isDark($theme),
            'themeAvailable' => $themeAvailable,
            'themes' => AppearanceThemes::all(),
            'themeCategories' => AppearanceThemes::categories(),
        ]);
    }

    public function updateSettings(Request $request): RedirectResponse
    {
        if (! Schema::hasColumn('users', 'preferences') || ! Schema::hasColumn('users', 'profile_visible')) {
            return back()->with('status', 'Las preferencias estarán disponibles después de instalar la actualización de la base de datos.');
        }

        $data = $request->validate([
            'notifications_habits' => ['required', 'boolean'],
            'notifications_challenges' => ['required', 'boolean'],
            'reminder_time' => ['required', 'date_format:H:i'],
            'dark_mode' => ['required', 'boolean'],
            'profile_visible' => ['required', 'boolean'],
            'water_goal_ml' => ['required', 'integer', 'between:1,10000'],
            'sleep_goal_hours' => ['required', 'integer', 'between:1,24'],
        ]);
        $user = $request->user();
        $preferences = collect($data)->except('profile_visible')->all();
        foreach (['notifications_habits', 'notifications_challenges', 'dark_mode'] as $key) {
            $preferences[$key] = $request->boolean($key);
        }
        $preferences['water_goal_ml'] = (int) $data['water_goal_ml'];
        $preferences['sleep_goal_hours'] = (int) $data['sleep_goal_hours'];

        $user->forceFill([
            'preferences' => $preferences,
            'profile_visible' => $request->boolean('profile_visible'),
        ])->save();

        return back()->with('status', 'Tus preferencias quedaron guardadas.');
    }

    public function updateTheme(Request $request): RedirectResponse|JsonResponse
    {
        if ($request->exists('theme')) {
            $data = $request->validate([
                'theme' => ['required', 'string', Rule::in(array_keys(AppearanceThemes::all()))],
            ]);
            $theme = $data['theme'];
        } else {
            $data = $request->validate([
                'dark_mode' => ['required', 'boolean'],
            ]);
            $theme = AppearanceThemes::legacyToggleTheme($request->boolean('dark_mode'));
        }

        if (! Schema::hasColumn('users', 'theme')) {
            $message = 'Instala las migraciones pendientes para guardar una apariencia por cuenta.';

            return $request->expectsJson()
                ? response()->json(['message' => $message], 422)
                : back()->with('status', $message);
        }

        $user = $request->user();
        $attributes = ['theme' => $theme];
        if (Schema::hasColumn('users', 'preferences')) {
            $preferences = $user->preferences ?? [];
            $preferences['dark_mode'] = AppearanceThemes::isDark($theme);
            $attributes['preferences'] = $preferences;
        }
        $user->forceFill($attributes)->save();

        if ($request->expectsJson()) {
            return response()->json([
                'theme' => $theme,
                'name' => AppearanceThemes::all()[$theme]['name'],
            ]);
        }

        return back()->with('status', 'Tu apariencia quedó guardada en tu cuenta.');
    }

    public function updatePassword(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);
       $request->user()->update(['password' => \Illuminate\Support\Facades\Hash::make($data['password'])]);

        return back()->with('status', 'Tu contraseña se actualizó correctamente.');
    }

    private function avatarSettings(?array $settings): array
    {
        return array_merge([
            'animal' => self::AVATARS[0],
            'outfit' => self::OUTFITS[0],
            'accessory' => 'Ninguno',
            'accessory_symbol' => '',
        ], $settings ?? []);
    }
}
