@extends('layouts.quest')

@section('title', 'Perfil | FamFit Quest')

@push('styles')
    <link rel="stylesheet" href="{{ asset('estilos/perfil.css') }}">
@endpush

@section('content')
    <div class="fq-profile-page">
        <header class="fq-profile-topbar">
            <label class="fq-profile-search">
                <i class="fa-solid fa-magnifying-glass" aria-hidden="true"></i>
                <input type="search" aria-label="Buscar misiones o amigos" placeholder="Buscar misiones o amigos..." autocomplete="off">
            </label>
            <div class="fq-profile-top-actions">
                <button type="button" class="fq-profile-icon-button" aria-label="Mensajes no disponibles" disabled>
                    <i class="fa-regular fa-comment-dots" aria-hidden="true"></i>
                </button>
                <button type="button" class="fq-profile-icon-button" aria-label="Notificaciones no disponibles" disabled>
                    <i class="fa-regular fa-bell" aria-hidden="true"></i>
                </button>
                <span class="fq-profile-top-avatar" role="img" aria-label="Avatar de {{ $user->name }}">
                    @if($profilePhotoUrl)
                        <img src="{{ $profilePhotoUrl }}" alt="">
                    @elseif($hasStoredAvatar)
                        <span class="fq-profile-top-avatar-character">{{ $avatar['animal'] }}</span>
                    @else
                        <i class="fa-regular fa-user" aria-hidden="true"></i>
                    @endif
                </span>
            </div>
        </header>

        <section class="fq-profile-hero" aria-labelledby="fq-profile-name">
            <div class="fq-profile-banner">
                <div class="fq-profile-banner-copy">
                    <span>MUÉVETE · CONECTA · SUPÉRATE</span>
                    <h1>FamFit Quest</h1>
                    <p>Tu aventura de bienestar comienza aquí</p>
                </div>
                <div class="fq-profile-banner-art" aria-hidden="true">
                    <i class="fa-solid fa-person-running"></i>
                    <i class="fa-solid fa-dumbbell"></i>
                    <i class="fa-solid fa-person-biking"></i>
                    <span></span>
                </div>
            </div>

            <div class="fq-profile-identity">
                <div class="fq-profile-avatar {{ $profilePhotoUrl ? 'has-photo' : ($hasStoredAvatar ? 'fq-avatar-art' : '') }}" role="img" aria-label="{{ $profilePhotoUrl ? 'Foto de perfil de '.$user->name : ($hasStoredAvatar ? 'Avatar personalizado de '.$user->name : 'No hay una fotografía de perfil guardada') }}" @if(!$profilePhotoUrl && $hasStoredAvatar) style="--fq-outfit: {{ $avatar['outfit'] }}" @endif>
                    @if($profilePhotoUrl)
                        <img src="{{ $profilePhotoUrl }}" alt="Foto de perfil de {{ $user->name }}">
                    @elseif($hasStoredAvatar)
                        <span class="fq-avatar-character">{{ $avatar['animal'] }}</span>
                        @if($avatar['accessory_symbol'])<span class="fq-avatar-accessory">{{ $avatar['accessory_symbol'] }}</span>@endif
                    @else
                        <i class="fa-regular fa-user" aria-hidden="true"></i>
                    @endif
                </div>
                <div class="fq-profile-person">
                    <h2 id="fq-profile-name">{{ $user->name }}</h2>
                    <span class="fq-profile-level"><i class="fa-solid fa-star" aria-hidden="true"></i> Nivel {{ $level }}</span>
                    <p>{{ $user->username ? '@'.$user->username : $user->email }}</p>
                    <a href="{{ route('menu') }}" class="fq-profile-avatar-link">
                        <i class="fa-regular fa-pen-to-square" aria-hidden="true"></i> Personalizar avatar
                    </a>
                </div>
                <div class="fq-profile-social-stats" aria-label="Resumen social">
                    <div class="fq-profile-social-stat">
                        <strong data-profile-stat="missions">{{ $missionCount === null ? '—' : number_format($missionCount) }}</strong>
                        <span>Misiones</span>
                    </div>
                    <div class="fq-profile-social-stat">
                        <strong data-profile-stat="followers">{{ $followersCount === null ? '—' : number_format($followersCount) }}</strong>
                        <span>Seguidores</span>
                    </div>
                    <div class="fq-profile-social-stat">
                        <strong data-profile-stat="friends">{{ $friendsCount === null ? '—' : number_format($friendsCount) }}</strong>
                        <span>Amigos</span>
                    </div>
                </div>
                <button class="fq-profile-edit-button" type="button" data-profile-edit-trigger>
                    <i class="fa-solid fa-pen" aria-hidden="true"></i> Editar perfil
                </button>
            </div>

            <div class="fq-profile-bio">
                <i class="fa-solid fa-quote-left" aria-hidden="true"></i>
                <p>{{ $profile?->bio ?: 'Añade una breve descripción sobre ti.' }}</p>
            </div>
        </section>

        <section class="fq-profile-dashboard" aria-label="Resumen de actividad">
            <div class="fq-profile-left-column">
                <article class="fq-profile-card fq-profile-weekly-card">
                    <header class="fq-profile-card-heading">
                        <div>
                            <span class="fq-profile-eyebrow">TU ACTIVIDAD</span>
                            <h2>Métricas de la semana</h2>
                        </div>
                        <span class="fq-profile-heading-icon"><i class="fa-solid fa-chart-simple" aria-hidden="true"></i></span>
                    </header>
                    <div class="fq-profile-metrics">
                        <div class="fq-profile-metric">
                            <span class="fq-profile-metric-icon fq-metric-blue"><i class="fa-solid fa-shoe-prints" aria-hidden="true"></i></span>
                            <strong data-profile-stat="steps">{{ $weeklySteps === null ? '—' : number_format($weeklySteps) }}</strong>
                            <span>Pasos</span>
                            <small>{{ $weeklySteps === null ? 'Sin registro de pasos' : 'Esta semana' }}</small>
                        </div>
                        <div class="fq-profile-metric">
                            <span class="fq-profile-metric-icon fq-metric-orange"><i class="fa-solid fa-fire" aria-hidden="true"></i></span>
                            <strong data-profile-stat="calories">{{ $weeklyCalories === null ? '—' : number_format($weeklyCalories) }}</strong>
                            <span>Calorías</span>
                            <small>{{ $weeklyCalories === null ? 'Sin calorías registradas' : 'Consumidas en comidas' }}</small>
                        </div>
                        <div class="fq-profile-metric">
                            <span class="fq-profile-metric-icon fq-metric-green"><i class="fa-solid fa-dumbbell" aria-hidden="true"></i></span>
                            <strong data-profile-stat="training">{{ $weeklyTrainingCount === null ? '—' : number_format($weeklyTrainingCount) }}</strong>
                            <span>Entrenamientos</span>
                            <small>{{ $trainingAvailable ? 'Sesiones completadas' : 'Sin registro disponible' }}</small>
                        </div>
                    </div>
                </article>

                <article class="fq-profile-card fq-profile-sleep-card">
                    <header class="fq-profile-card-heading">
                        <div>
                            <span class="fq-profile-eyebrow">DESCANSO</span>
                            <h2>Horas de sueño</h2>
                        </div>
                        @if($averageSleepHours !== null)
                            <span class="fq-profile-average"><i class="fa-solid fa-moon" aria-hidden="true"></i> Prom. {{ number_format($averageSleepHours, 1) }} h</span>
                        @else
                            <span class="fq-profile-average fq-profile-no-data">Sin datos</span>
                        @endif
                    </header>
                    <div class="fq-profile-sleep-chart" role="img" aria-label="Horas de sueño registradas durante los últimos siete días">
                        @foreach($sleepDays as $day)
                            <div class="fq-profile-sleep-day">
                                <span class="fq-profile-sleep-value">{{ $day['minutes'] === null ? '—' : number_format($day['minutes'] / 60, 1).'h' }}</span>
                                <div class="fq-profile-sleep-track">
                                    <span class="{{ $day['minutes'] === null ? 'is-empty' : '' }}" style="height: {{ $day['barHeight'] }}%"></span>
                                </div>
                                <span class="fq-profile-sleep-label">{{ $day['label'] }}</span>
                            </div>
                        @endforeach
                    </div>
                </article>
            </div>

            <article class="fq-profile-card fq-profile-adventurer-card">
                <header class="fq-profile-card-heading">
                    <div>
                        <span class="fq-profile-eyebrow">SIGUE AVANZANDO</span>
                        <h2>Estadísticas de aventurero</h2>
                    </div>
                    <span class="fq-profile-heading-icon fq-icon-violet"><i class="fa-solid fa-compass" aria-hidden="true"></i></span>
                </header>
                <div class="fq-profile-level-panel">
                    <div class="fq-profile-level-mark"><i class="fa-solid fa-shield-halved" aria-hidden="true"></i><strong>{{ $level }}</strong></div>
                    <div>
                        <span class="fq-profile-small-label">Nivel actual</span>
                        <h3>{{ $levelTitle ?: 'Nivel '.$level }} <span>· Nivel {{ $level }}</span></h3>
                    </div>
                </div>
                <div class="fq-profile-xp-copy">
                    <span>Experiencia</span>
                    <strong>{{ $xpProgress }}<small> / 100 XP</small></strong>
                </div>
                <div class="fq-profile-xp-track" role="progressbar" aria-label="Progreso de experiencia hacia el siguiente nivel" aria-valuenow="{{ $xpProgress }}" aria-valuemin="0" aria-valuemax="100">
                    <span style="width: {{ $xpProgress }}%"></span>
                </div>
                <div class="fq-profile-xp-foot"><span>{{ number_format($xp) }} XP acumulados</span><span>{{ $xpRemaining }} XP para el siguiente nivel</span></div>

                <div class="fq-profile-adventurer-stats">
                    <div class="fq-profile-adventurer-stat">
                        <span class="fq-profile-small-icon fq-small-green"><i class="fa-solid fa-fire-flame-curved" aria-hidden="true"></i></span>
                        <div><strong>{{ $trainingStreak === null ? '—' : $trainingStreak }}</strong><span>Racha de entrenamientos</span></div>
                    </div>
                    <div class="fq-profile-adventurer-stat">
                        <span class="fq-profile-small-icon fq-small-gold"><i class="fa-solid fa-trophy" aria-hidden="true"></i></span>
                        <div><strong>{{ $achievementsCount === null ? '—' : number_format($achievementsCount) }}</strong><span>Logros desbloqueados</span></div>
                    </div>
                </div>
                @if($routine)
                    <div class="fq-profile-routine-note">
                        <i class="fa-solid fa-list-check" aria-hidden="true"></i>
                        <span>Rutina actual: <strong>{{ $routine->name }}</strong></span>
                    </div>
                @endif
            </article>

            <article class="fq-profile-card fq-profile-calendar-card" id="profile-calendar">
                <header class="fq-profile-card-heading">
                    <div>
                        <span class="fq-profile-eyebrow">TU PROGRESO</span>
                        <h2>Calendario de misiones</h2>
                    </div>
                    <a class="fq-profile-calendar-link" href="{{ route('calendario') }}" aria-label="Abrir calendario completo">
                        <i class="fa-solid fa-arrow-up-right-from-square" aria-hidden="true"></i>
                    </a>
                </header>
                <div class="fq-profile-calendar-month">
                    <i class="fa-regular fa-calendar" aria-hidden="true"></i>
                    <strong>{{ ucfirst($monthLabel) }}</strong>
                </div>
                <div class="fq-profile-calendar-grid" role="grid" aria-label="Misiones completadas en {{ $monthLabel }}">
                    @foreach(['L', 'M', 'X', 'J', 'V', 'S', 'D'] as $weekday)
                        <span class="fq-profile-calendar-weekday" role="columnheader">{{ $weekday }}</span>
                    @endforeach
                    @foreach($calendarDays as $day)
                        @if($day->month !== $monthStart->month)
                            <span class="fq-profile-calendar-empty" role="gridcell" aria-hidden="true"></span>
                        @else
                            @php
                                $dayKey = $day->toDateString();
                                $hasMission = in_array($dayKey, $missionDates, true);
                                $isSpecialMission = in_array($dayKey, $specialMissionDates, true);
                            @endphp
                            <a class="fq-profile-calendar-day {{ $hasMission ? 'is-complete' : '' }} {{ $day->isToday() ? 'is-today' : '' }}"
                               href="{{ route('calendario', ['date' => $dayKey]) }}"
                               role="gridcell"
                               aria-label="{{ $day->locale('es')->translatedFormat('j \d\e F') }}{{ $hasMission ? ', misión completada' : '' }}{{ $day->isToday() ? ', hoy' : '' }}"
                               @if($day->isToday()) aria-current="date" @endif>
                                <span>{{ $day->day }}</span>
                                @if($isSpecialMission)<i class="fa-solid fa-star" aria-label="Misión especial"></i>@endif
                            </a>
                        @endif
                    @endforeach
                </div>
                <div class="fq-profile-calendar-legend">
                    <span><i class="fq-legend-dot fq-legend-green"></i> Misión completada</span>
                    <span><i class="fq-legend-dot fq-legend-blue"></i> Hoy</span>
                </div>
                <div class="fq-profile-today-mission">
                    <span class="fq-profile-today-icon"><i class="fa-solid fa-bullseye" aria-hidden="true"></i></span>
                    <div><small>Misión de hoy</small><strong>{{ $todayMission ?: 'No hay una misión registrada para hoy' }}</strong></div>
                </div>
            </article>
        </section>

        <section class="fq-profile-assessment-section" aria-labelledby="profile-assessment-title">
            <article class="fq-profile-card fq-profile-assessment-card">
                <header class="fq-profile-card-heading">
                    <div>
                        <span class="fq-profile-eyebrow">SOLO PARA TI</span>
                        <h2 id="profile-assessment-title">Información personal y test inicial</h2>
                    </div>
                    @if($currentAssessment)
                        <a class="fq-profile-retake-link" href="{{ route('onboarding', ['retake' => 1]) }}" data-retake-open>
                            <i class="fa-solid fa-rotate" aria-hidden="true"></i> Repetir test
                        </a>
                    @else
                        <a class="fq-profile-retake-link" href="{{ route('onboarding') }}">
                            <i class="fa-solid fa-clipboard-question" aria-hidden="true"></i> Realizar test
                        </a>
                    @endif
                </header>
                @if($currentAssessment)
                    <p class="fq-profile-assessment-note">
                        <span class="fq-profile-readonly-badge"><i class="fa-solid fa-lock" aria-hidden="true"></i> Solo lectura</span>
                        <span><i class="fa-regular fa-calendar" aria-hidden="true"></i> Evaluación del {{ $currentAssessment->completed_at?->locale('es')->translatedFormat('j \d\e F \d\e Y') ?? 'fecha no registrada' }}</span>
                    </p>
                @endif
                <div class="fq-profile-assessment-layout">
                    <div>
                        @if($currentAssessment || $hasAssessmentResults)
                            <div class="fq-profile-assessment-subheading">
                                <span><i class="fa-solid fa-clipboard-check" aria-hidden="true"></i></span>
                                <h3>{{ $currentAssessment ? 'Respuestas del test' : 'Información registrada' }}</h3>
                            </div>
                            <dl class="fq-profile-results-grid" aria-label="Respuestas registradas del test inicial">
                                @foreach($assessmentResults as $result)
                                    @if(filled($result['value']))
                                        @php
                                            $resultLabels = [
                                                'ganar_musculo' => 'Ganar músculo',
                                                'perder_grasa' => 'Perder grasa',
                                                'resistencia' => 'Mejorar resistencia',
                                                'flexibilidad' => 'Flexibilidad',
                                                'principiante' => 'Principiante',
                                                'intermedio' => 'Intermedio',
                                                'avanzado' => 'Avanzado',
                                                'si' => 'Sí',
                                                'no' => 'No',
                                                'mujer' => 'Mujer',
                                                'hombre' => 'Hombre',
                                                'femenino' => 'Femenino',
                                                'masculino' => 'Masculino',
                                                'ganar_masa_muscular' => 'Ganar músculo',
                                                'mejorar_resistencia' => 'Mejorar resistencia',
                                            ];
                                            $resultValue = is_scalar($result['value']) ? (string) $result['value'] : '';
                                            $displayResult = $resultLabels[mb_strtolower($resultValue, 'UTF-8')] ?? $resultValue;
                                        @endphp
                                        <div><dt>{{ $result['label'] }}</dt><dd>{{ $displayResult }}</dd></div>
                                    @endif
                                @endforeach
                            </dl>
                        @else
                            <div class="fq-profile-no-assessment">
                                <i class="fa-regular fa-clipboard" aria-hidden="true"></i>
                                <p>Aún no hay respuestas de un test inicial guardadas para esta cuenta.</p>
                            </div>
                        @endif
                    </div>
                    <div class="fq-profile-availability">
                        <div class="fq-profile-assessment-subheading">
                            <span><i class="fa-regular fa-calendar-days" aria-hidden="true"></i></span>
                            <h3>Disponibilidad semanal</h3>
                        </div>
                        <table>
                            <tbody>
                                @foreach($weeklyAvailability as $day)
                                    <tr>
                                        <th scope="row">{{ $day['day'] }}</th>
                                        <td>{{ $day['slots']->isEmpty() ? 'Sin disponibilidad registrada' : $day['slots']->implode(' · ') }}</td>
                                    </tr>
                                @endforeach
                            </tbody>
                        </table>
                    </div>
                </div>
                @if($assessmentHistory->isNotEmpty())
                    <details class="fq-profile-history">
                        <summary>Evaluaciones anteriores ({{ $assessmentHistory->count() }} recientes)</summary>
                        <ul>
                            @foreach($assessmentHistory as $pastAssessment)
                                <li>
                                    <span>{{ $pastAssessment->completed_at?->locale('es')->translatedFormat('j \d\e F \d\e Y') ?? 'Fecha no registrada' }}</span>
                                    <span>{{ $pastAssessment->answers['objetivo'] ?? $pastAssessment->main_goal ?? 'Objetivo no registrado' }}</span>
                                    <span>{{ $pastAssessment->answers['experiencia_ejercicio'] ?? $pastAssessment->experience_level ?? 'Experiencia no registrada' }}</span>
                                </li>
                            @endforeach
                        </ul>
                    </details>
                @endif
            </article>
        </section>

        <dialog class="fq-profile-edit-dialog" data-profile-edit-dialog @if($errors->hasAny(['name', 'username', 'email', 'bio', 'profile_photo'])) data-open-on-load @endif>
            <form action="{{ route('perfil.update') }}" method="POST" enctype="multipart/form-data" class="fq-profile-edit-form">
                @csrf
                @method('PUT')
                <header class="fq-profile-edit-dialog-heading">
                    <div>
                        <span class="fq-profile-eyebrow">TU CUENTA</span>
                        <h2>Editar perfil</h2>
                    </div>
                    <button type="button" class="fq-profile-dialog-close" data-profile-edit-close aria-label="Cerrar edición">
                        <i class="fa-solid fa-xmark" aria-hidden="true"></i>
                    </button>
                </header>
                @if($profilePhotoStorageAvailable)
                    <div class="fq-profile-photo-editor">
                        <div class="fq-profile-photo-preview">
                            <img src="{{ $profilePhotoUrl ?? '' }}" alt="Vista previa de la foto de perfil" data-profile-photo-preview data-original-src="{{ $profilePhotoUrl ?? '' }}" @if(!$profilePhotoUrl) hidden @endif>
                            <span data-profile-photo-placeholder @if($profilePhotoUrl) hidden @endif>
                                @if($hasStoredAvatar)
                                    <span>{{ $avatar['animal'] }}</span>
                                @else
                                    <i class="fa-regular fa-user" aria-hidden="true"></i>
                                @endif
                            </span>
                        </div>
                        <div class="fq-profile-photo-fields">
                            <label for="profilePhotoInput">Foto de perfil</label>
                            <input id="profilePhotoInput" type="file" name="profile_photo" accept="image/jpeg,image/png,image/webp" aria-describedby="profilePhotoHelp" data-profile-photo-input>
                            <small id="profilePhotoHelp">JPG, PNG o WebP · máximo 5 MB</small>
                        </div>
                    </div>
                @else
                    <p class="fq-profile-readonly-note">La carga de fotos estará disponible después de actualizar la base de datos.</p>
                @endif
                <div class="fq-profile-account-grid">
                    <div>
                        <label for="profileName">Nombre</label>
                        <input id="profileName" name="name" value="{{ old('name', $user->name) }}" maxlength="255" autocomplete="name" required>
                    </div>
                    <div>
                        <label for="profileUsername">Nombre de usuario</label>
                        <input id="profileUsername" name="username" value="{{ old('username', $user->username) }}" minlength="3" maxlength="20" pattern="[A-Za-z0-9_]+" autocomplete="username" required>
                    </div>
                    <div class="fq-profile-account-wide">
                        <label for="profileEmail">Correo electrónico</label>
                        <input id="profileEmail" type="email" name="email" value="{{ old('email', $user->email) }}" maxlength="190" autocomplete="email" required>
                    </div>
                </div>
                <div class="fq-profile-edit-bio">
                    <label for="profileBio">Biografía</label>
                    <textarea id="profileBio" name="bio" maxlength="300" rows="4" placeholder="Cuéntanos un poco sobre ti">{{ old('bio', $profile?->bio) }}</textarea>
                    <small>Hasta 300 caracteres.</small>
                </div>
                <p class="fq-profile-readonly-note"><i class="fa-solid fa-lock" aria-hidden="true"></i> Las respuestas del test inicial son de consulta. Para actualizarlas, usa «Repetir test».</p>
                <div class="fq-profile-edit-actions">
                    <button type="button" class="fq-profile-button-light" data-profile-edit-close>Cancelar</button>
                    <button type="submit" class="fq-profile-button-primary">Guardar cambios</button>
                </div>
            </form>
        </dialog>
    </div>

    <dialog class="fq-profile-retake-dialog" data-retake-dialog>
        <form method="dialog">
            <span class="fq-profile-dialog-icon"><i class="fa-solid fa-clipboard-question" aria-hidden="true"></i></span>
            <h2>¿Repetir el test inicial?</h2>
            <p>Las respuestas actuales se conservarán en el historial y el nuevo test pasará a ser el vigente.</p>
            <div class="fq-profile-dialog-actions">
                <button type="submit" class="fq-profile-button-light">Cancelar</button>
                <a class="fq-profile-button-primary" href="{{ route('onboarding', ['retake' => 1]) }}">Continuar</a>
            </div>
        </form>
    </dialog>
@endsection

@push('scripts')
    <script type="module" src="{{ asset('js/perfil.js') }}"></script>
@endpush
