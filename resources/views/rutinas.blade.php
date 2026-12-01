@extends('layouts.quest')

@section('title', 'Rutinas | FamFit Quest')

@section('content')
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: {
                colors: { brand: { primary: '#2864F0', surface: '#FFFFFF', 'surface-muted': '#EEF2F8', 'text-primary': '#172033', 'text-secondary': '#64748B', border: '#DCE4EF', success: '#A7E66D', habit: '#19C6B0', warning: '#F2B85B', danger: '#E45865' } },
                fontFamily: { sans: ['Inter', 'sans-serif'] }
            } }
        }
    </script>

    @php
        /* Identidad por entorno: Casa → Warning | Gym → Primary | Aire Libre → Habit */
        $themes = [
            'home' => [
                'label' => 'Casa', 'icon' => 'fa-house-chimney', 'chip' => 'Sin equipo necesario',
                'tagline' => 'Tu sala es el gym. Rutinas con peso corporal y objetos cotidianos.',
                'tip' => 'Usa una silla firme como banco para sentadillas y zancadas, y una mochila con libros como carga extra.',
                'accent' => '#F2B85B', 'onAccent' => '#172033',
                'image' => 'https://images.unsplash.com/photo-1571019613454-1cb2e9a3bb89?auto=format&fit=crop&w=1600&q=80',
                'imageTip' => asset('img/rutinas/img2.png'),
            ],
            'gym' => [
                'label' => 'Gym', 'icon' => 'fa-dumbbell', 'chip' => 'Equipo completo',
                'tagline' => 'Barra, mancuernas y máquinas. Progresión de cargas y volumen de entrenamiento.',
                'tip' => 'Registra tus cargas cada semana. La sobrecarga progresiva es la clave del gimnasio.',
                'accent' => '#2864F0', 'onAccent' => '#FFFFFF',
                'image' => 'https://images.unsplash.com/photo-1540497077202-7c8a3999166f?auto=format&fit=crop&w=1600&q=80',
                'imageTip' => asset('img/rutinas/img4.png'),
            ],
            'outdoor' => [
                'label' => 'Aire Libre', 'icon' => 'fa-mountain-sun', 'chip' => 'Espacio abierto',
                'tagline' => 'Corre, salta y aprovecha el parque y el mobiliario urbano.',
                'tip' => 'El terreno irregular activa más estabilizadores. Lleva agua y protector solar.',
                'accent' => '#19C6B0', 'onAccent' => '#172033',
                'image' => 'https://images.unsplash.com/photo-1508672019048-805c876b67e2?auto=format&fit=crop&w=1600&q=80',
                'imageTip' => asset('img/rutinas/img6.png'),
            ],
        ];

        $envKey = strtolower($entorno ?? '');
        $theme = match (true) {
            str_contains($envKey, 'gym')                                      => $themes['gym'],
            str_contains($envKey, 'aire') || str_contains($envKey, 'outdoor') => $themes['outdoor'],
            default                                                           => $themes['home'],
        };
        $icon = $theme['icon'];

        $totalRutinas  = $todasLasRutinas->count();
        $totalRecom    = $rutinasRecomendadas->count();
        $duracionMedia = round($todasLasRutinas->avg('estimated_minutes') ?? 0);
        $recomIds      = $rutinasRecomendadas->pluck('id')->flip(); // búsqueda O(1)

        $levels = [
            'beginner'     => ['Principiante', 'bg-green-100 text-green-700'],
            'intermediate' => ['Intermedio',   'bg-orange-100 text-orange-700'],
            'advanced'     => ['Avanzado',     'bg-red-100 text-red-700'],
        ];
        $levelDefault = ['General', 'bg-gray-100 text-gray-700'];

        $stats = [
            ['fa-list-check',         "{$totalRutinas} rutinas"],
            ['fa-wand-magic-sparkles', "{$totalRecom} para ti"],
            ['fa-regular fa-clock',    "{$duracionMedia} min promedio"],
        ];

        $filters = [
            'all'         => "Todas ({$totalRutinas})",
            'recommended' => 'Recomendadas',
            'community'   => 'Comunidad (Famosas)',
            'mine'        => 'Mis rutinas',
        ];

        // Solo los datos que el modal necesita (payload mucho más liviano)
        $rutinasJs = $todasLasRutinas->mapWithKeys(fn ($r) => [
            $r->id => [
                'name'        => $r->name,
                'description' => $r->description,
                'exercises'   => $r->exercises->map(fn ($e) => [
                    'name'    => $e->name,
                    'muscle'  => $e->muscle_group,
                    'sets'    => $e->pivot->sets,
                    'reps'    => $e->pivot->reps,
                    'seconds' => $e->pivot->duration_seconds,
                    'rest'    => $e->pivot->rest_seconds,
                ])->values(),
            ],
        ]);
    @endphp

    <style>
        :root {
            --env-accent: {{ $theme['accent'] }};
            --env-on-accent: {{ $theme['onAccent'] }};
            --env-soft: color-mix(in srgb, var(--env-accent) 16%, white);
            --env-dark: #172033;
        }
        .env-bg   { background: var(--env-accent); color: var(--env-on-accent); }
        .env-text { color: var(--env-accent); }
        .env-soft { background: var(--env-soft); }
        .env-grad { background: linear-gradient(150deg, var(--env-accent), var(--env-dark)); }

        .filter-btn.is-active { background: var(--env-accent); color: var(--env-on-accent); box-shadow: 0 8px 18px -8px var(--env-accent); }

        .routine-row:hover { background: var(--env-soft); }
        .routine-row:hover .routine-name { color: var(--env-accent); }
        .btn-routine:hover { background: var(--env-accent); border-color: var(--env-accent); color: var(--env-on-accent); }
        .back-link:hover .back-icon { background: var(--env-accent); color: var(--env-on-accent); }

        /* Hero: el gradiente actúa como fallback si la imagen no carga */
        .env-hero { background: linear-gradient(120deg, var(--env-accent), var(--env-dark) 90%); }
        .env-hero-overlay { background: linear-gradient(90deg, rgba(23,32,51,.92) 0%, rgba(23,32,51,.55) 50%, rgba(23,32,51,.15) 100%); }
        .env-hero-tint { background: linear-gradient(290deg, var(--env-accent) 0%, transparent 55%); opacity: .45; }
        .env-tip-media { background: linear-gradient(160deg, var(--env-accent), var(--env-dark)); }
    </style>

    <main class="relative w-full min-h-screen font-sans text-brand-text-primary p-4 md:p-6 bg-[#F5F7FB]">

        <!-- Fondo ambiental -->
        <div class="fixed inset-0 -z-10 pointer-events-none"
             style="background: radial-gradient(720px 300px at 88% -60px, var(--env-soft), transparent 70%);"></div>

        <div class="max-w-6xl mx-auto w-full">

            <!-- Volver -->
            <a href="{{ route('entrenamientos') }}"
               class="back-link group inline-flex items-center gap-2 pl-1.5 pr-4 py-1.5 mb-4 rounded-full bg-brand-surface border border-brand-border text-sm font-bold text-brand-text-secondary hover:text-brand-text-primary hover:border-brand-primary/40 hover:shadow-md transition-all">
                <span class="back-icon w-7 h-7 rounded-full bg-brand-surface-muted flex items-center justify-center transition-colors">
                    <i class="fa-solid fa-arrow-left text-xs"></i>
                </span>
                Volver a Entornos
            </a>

            <!-- Hero -->
            <section class="env-hero relative rounded-2xl overflow-hidden shadow-xl mb-5">
                <img src="{{ $theme['image'] }}" alt="Ambiente {{ $theme['label'] }}"
                     class="absolute inset-0 w-full h-full object-cover" decoding="async" onerror="this.remove()">
                <div class="env-hero-overlay absolute inset-0"></div>
                <div class="env-hero-tint absolute inset-0"></div>

                <div class="relative p-5 md:p-7 flex flex-col gap-5 min-h-44 md:min-h-52 justify-between text-white">
                    <div>
                        <span class="inline-flex items-center gap-2 px-3 py-1 mb-2 rounded-full text-[11px] font-extrabold uppercase tracking-widest bg-white/15 border border-white/25 backdrop-blur-sm">
                            <i class="fa-solid {{ $icon }}"></i> Entorno {{ $theme['label'] }}
                        </span>
                        <h1 class="text-3xl md:text-4xl font-black drop-shadow">Rutinas: {{ $theme['label'] }}</h1>
                        <p class="mt-1 max-w-xl text-white/85 text-sm font-medium">{{ $theme['tagline'] }}</p>
                    </div>

                    <div class="flex flex-wrap items-end justify-between gap-4">
                        <div class="flex flex-wrap gap-2">
                            @foreach ($stats as [$statIcon, $statText])
                                <div class="flex items-center gap-2 px-3 py-1.5 rounded-lg bg-white/10 border border-white/20 backdrop-blur-sm">
                                    <i class="fa-solid {{ $statIcon }} text-xs"></i>
                                    <span class="text-xs font-bold">{{ $statText }}</span>
                                </div>
                            @endforeach
                        </div>
                        <a href="{{ route('entrenamientos.crear', ['entorno' => $entorno]) }}"
                           class="env-bg shrink-0 px-5 py-2.5 font-extrabold rounded-xl shadow-lg text-sm hover:brightness-105 hover:-translate-y-0.5 transition-all">
                            <i class="fa-solid fa-plus mr-2"></i>Crear mi rutina
                        </a>
                    </div>
                </div>
            </section>

            <!-- Contenido -->
            <div class="grid grid-cols-1 lg:grid-cols-4 gap-5">

                <!-- Columna izquierda (fija al hacer scroll en escritorio) -->
                <aside class="lg:col-span-1 flex flex-col gap-4 lg:sticky lg:top-6 lg:self-start">

                    <!-- Perfil -->
                    <div class="env-grad relative overflow-hidden rounded-2xl p-5 shadow-lg">
                        <i class="fa-solid {{ $icon }} absolute top-3 right-3 text-5xl text-white opacity-10"></i>
                        <h3 class="font-extrabold text-lg mb-1 text-white">Tu perfil</h3>
                        <p class="text-xs text-white/75 mb-3">Basado en tu Test Inicial.</p>

                        <div class="bg-white/10 rounded-xl p-3 backdrop-blur-sm border border-white/20 space-y-2 text-sm font-bold text-white">
                            <p class="flex items-center"><i class="fa-solid fa-bullseye w-6"></i> {{ ucfirst(str_replace('_', ' ', $perfil?->goals ?? 'General')) }}</p>
                            <p class="flex items-center"><i class="fa-solid fa-chart-line w-6"></i> {{ ucfirst($perfil?->experience ?? 'Principiante') }}</p>
                        </div>

                        <p class="mt-4 border-t border-white/20 pt-3 text-xs text-white/85 leading-relaxed">
                            Tenemos <strong class="text-white">{{ $totalRecom }} rutinas</strong> que FamFit ha acomodado para tu objetivo.
                        </p>
                    </div>

                    <!-- Tip -->
                    <div class="rounded-2xl overflow-hidden border border-brand-border shadow-sm bg-brand-surface">
                        <div class="env-tip-media relative h-20">
                            <img src="{{ $theme['image'] }}" alt="" loading="lazy" decoding="async"
                                 class="absolute inset-0 w-full h-full object-cover" onerror="this.remove()">
                            <div class="absolute inset-0 bg-gradient-to-t from-brand-text-primary/85 to-transparent"></div>
                            <span class="absolute bottom-2 left-4 flex items-center gap-2 text-white font-extrabold text-xs uppercase tracking-widest">
                                <i class="fa-solid {{ $icon }}"></i> {{ $theme['label'] }}
                            </span>
                        </div>
                        <div class="p-4">
                            <p class="env-text text-xs font-extrabold uppercase tracking-wider mb-1"><i class="fa-solid fa-lightbulb mr-1"></i> Tip del entorno</p>
                            <p class="text-sm text-brand-text-secondary leading-relaxed">{{ $theme['tip'] }}</p>
                            <div class="env-soft env-text mt-3 inline-flex items-center gap-2 px-3 py-1.5 rounded-lg text-xs font-bold">
                                <i class="fa-solid fa-tag"></i> {{ $theme['chip'] }}
                            </div>
                        </div>
                    </div>
                </aside>

                <!-- Columna derecha -->
                <section class="lg:col-span-3 min-w-0">

                    <!-- Filtros -->
                    <div class="flex flex-wrap gap-2 border-b border-brand-border pb-3 mb-4" id="filterButtons">
                        @foreach ($filters as $key => $text)
                            <button type="button" data-filter="{{ $key }}"
                                    class="filter-btn px-4 py-2 font-bold text-sm rounded-lg transition-all duration-200 {{ $loop->first ? 'is-active' : 'text-brand-text-secondary hover:bg-brand-surface-muted hover:text-brand-text-primary' }}">
                                {{ $text }}
                            </button>
                        @endforeach
                    </div>

                    <!-- Tabla -->
                    <div class="bg-brand-surface rounded-2xl border border-brand-border overflow-hidden shadow-sm">
                        <table class="w-full text-left border-collapse">
                            <thead class="bg-brand-surface-muted">
                                <tr class="text-brand-text-secondary text-xs uppercase tracking-wider">
                                    <th class="p-4 font-bold"><i class="fa-solid {{ $icon }} mr-2 env-text"></i>Rutina</th>
                                    <th class="p-4 font-bold">Nivel</th>
                                    <th class="p-4 font-bold hidden sm:table-cell">Duración</th>
                                    <th class="p-4 font-bold text-center">Acción</th>
                                </tr>
                            </thead>
                            <tbody class="divide-y divide-brand-border" id="routineTableBody">
                                @forelse ($todasLasRutinas as $rutina)
                                    @php [$badgeText, $badgeColor] = $levels[$rutina->difficulty] ?? $levelDefault; @endphp
                                    <tr class="routine-row transition-colors"
                                        data-type="{{ $rutina->source === 'user' ? 'mine' : 'community' }}"
                                        data-recommended="{{ $recomIds->has($rutina->id) ? 'true' : 'false' }}">
                                        <td class="p-4">
                                            <div class="flex items-center gap-3">
                                                <span class="env-soft env-text shrink-0 w-10 h-10 rounded-xl flex items-center justify-center text-lg">
                                                    <i class="fa-solid {{ $icon }}"></i>
                                                </span>
                                                <div class="min-w-0">
                                                    <span class="routine-name font-bold text-base block text-brand-text-primary transition-colors">{{ $rutina->name }}</span>
                                                    <span class="text-xs text-brand-text-secondary block mt-0.5 line-clamp-1">{{ $rutina->description }}</span>
                                                </div>
                                            </div>
                                        </td>
                                        <td class="p-4">
                                            <span class="px-2.5 py-1 {{ $badgeColor }} text-xs font-bold rounded-md whitespace-nowrap">{{ $badgeText }}</span>
                                        </td>
                                        <td class="p-4 text-sm font-medium whitespace-nowrap hidden sm:table-cell">
                                            <i class="fa-regular fa-clock text-brand-text-secondary mr-1"></i>{{ $rutina->estimated_minutes }} min
                                        </td>
                                        <td class="p-4 text-center">
                                            <button type="button" data-routine="{{ $rutina->id }}"
                                                    class="btn-routine px-4 py-2 bg-brand-surface border border-brand-border text-brand-primary font-bold text-sm rounded-lg transition-all shadow-sm whitespace-nowrap">
                                                Ver Detalles
                                            </button>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="4" class="p-8 text-center text-brand-text-secondary">
                                            <i class="fa-solid {{ $icon }} text-5xl mb-4 opacity-30 env-text"></i>
                                            <p class="text-lg font-bold text-brand-text-primary">No hay rutinas aún</p>
                                            <p class="text-sm mt-1">Vuelve a ejecutar los seeders o crea tu propia rutina.</p>
                                        </td>
                                    </tr>
                                @endforelse
                                <tr id="emptyFilterMessage" class="hidden">
                                    <td colspan="4" class="p-8 text-center text-sm text-brand-text-secondary">
                                        No se encontraron rutinas en esta categoría.
                                    </td>
                                </tr>
                            </tbody>
                        </table>
                    </div>
                </section>
            </div>
        </div>
    </main>

    <!-- MODAL (el overlay es lo único que hace scroll si el contenido es muy largo) -->
    <div id="routineDetailModal" class="fixed inset-0 z-50 hidden overflow-y-auto bg-brand-text-primary/60 backdrop-blur-sm" role="dialog" aria-modal="true">
        <div class="min-h-full flex items-center justify-center p-4">
            <div class="bg-brand-surface rounded-2xl border border-brand-border shadow-2xl max-w-2xl w-full overflow-hidden">
                <div class="env-soft px-6 py-4 border-b border-brand-border flex items-center justify-between gap-3">
                    <div class="flex items-center gap-3">
                        <span class="env-grad w-11 h-11 rounded-xl flex items-center justify-center text-xl shadow-md shrink-0" style="color: var(--env-on-accent);">
                            <i class="fa-solid {{ $icon }}"></i>
                        </span>
                        <div>
                            <h3 id="modalRoutineName" class="text-xl font-extrabold text-brand-text-primary"></h3>
                            <p id="modalRoutineDesc" class="text-sm text-brand-text-secondary mt-0.5"></p>
                        </div>
                    </div>
                    <button type="button" data-close aria-label="Cerrar"
                            class="w-10 h-10 rounded-full bg-brand-surface border border-brand-border flex items-center justify-center text-brand-text-secondary hover:text-brand-danger hover:border-brand-danger transition-all shrink-0">
                        <i class="fa-solid fa-xmark text-lg"></i>
                    </button>
                </div>

                <div class="p-6">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="text-xs uppercase tracking-wider text-brand-text-secondary border-b border-brand-border">
                                <th class="pb-3 font-bold">Ejercicio</th>
                                <th class="pb-3 font-bold text-center">Series</th>
                                <th class="pb-3 font-bold text-center">Reps / Tiempo</th>
                                <th class="pb-3 font-bold text-center">Descanso</th>
                            </tr>
                        </thead>
                        <tbody id="modalExerciseList" class="divide-y divide-brand-border/50"></tbody>
                    </table>
                </div>

                <div class="px-6 py-4 border-t border-brand-border flex flex-wrap items-center justify-between gap-3 bg-brand-surface-muted">
                    <span class="text-sm font-bold text-brand-text-secondary">Entorno: <span class="uppercase env-text">{{ $theme['label'] }}</span></span>
                    <button type="button" class="env-bg px-6 py-2.5 font-bold text-sm rounded-xl shadow-md hover:brightness-105 transition-all">
                        Comenzar Entrenamiento <i class="fa-solid fa-play ml-2"></i>
                    </button>
                </div>
            </div>
        </div>
    </div>

    <script>
        (() => {
            const routines = @json($rutinasJs);

            const $ = (id) => document.getElementById(id);
            const modal = $('routineDetailModal');
            const list = $('modalExerciseList');
            const emptyMsg = $('emptyFilterMessage');
            const rows = [...document.querySelectorAll('.routine-row')];
            const filterBtns = [...document.querySelectorAll('.filter-btn')];

            const esc = (s) => String(s ?? '').replace(/[&<>"']/g, (c) => ({ '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c]));

            /* ---------- Filtros ---------- */
            const matchers = {
                all:         () => true,
                recommended: (r) => r.dataset.recommended === 'true',
                community:   (r) => r.dataset.type === 'community',
                mine:        (r) => r.dataset.type === 'mine',
            };

            $('filterButtons').addEventListener('click', (e) => {
                const btn = e.target.closest('.filter-btn');
                if (!btn) return;

                filterBtns.forEach((b) => b.classList.toggle('is-active', b === btn));

                const match = matchers[btn.dataset.filter];
                let visible = 0;
                rows.forEach((row) => {
                    const show = match(row);
                    row.hidden = !show;
                    visible += show;
                });
                emptyMsg.classList.toggle('hidden', visible > 0 || rows.length === 0);
            });

            /* ---------- Modal ---------- */
            const openModal = (id) => {
                const r = routines[id];
                if (!r) return;

                $('modalRoutineName').textContent = r.name;
                $('modalRoutineDesc').textContent = r.description ?? '';

                list.innerHTML = r.exercises.length
                    ? r.exercises.map((ex, i) => `
                        <tr class="hover:bg-brand-surface-muted/30 transition-colors">
                            <td class="py-3">
                                <span class="font-bold text-sm text-brand-text-primary">${i + 1}. ${esc(ex.name)}</span>
                                <span class="block text-xs text-brand-text-secondary mt-0.5">${esc(ex.muscle || 'General')}</span>
                            </td>
                            <td class="py-3 text-center text-sm font-bold env-text">${esc(ex.sets || '-')}</td>
                            <td class="py-3 text-center text-sm font-medium">${ex.seconds ? `${esc(ex.seconds)} seg` : ex.reps ? `${esc(ex.reps)} reps` : '-'}</td>
                            <td class="py-3 text-center text-sm text-brand-text-secondary"><i class="fa-regular fa-clock mr-1"></i>${ex.rest ? `${esc(ex.rest)} seg` : '-'}</td>
                        </tr>`).join('')
                    : '<tr><td colspan="4" class="py-6 text-center text-brand-text-secondary">Esta rutina no tiene ejercicios asignados.</td></tr>';

                modal.classList.replace('hidden', 'block');
                document.body.classList.add('overflow-hidden');
            };

            const closeModal = () => {
                modal.classList.replace('block', 'hidden');
                document.body.classList.remove('overflow-hidden');
            };

            // Delegación de eventos: un solo listener para todos los botones
            $('routineTableBody').addEventListener('click', (e) => {
                const btn = e.target.closest('[data-routine]');
                if (btn) openModal(btn.dataset.routine);
            });

            modal.addEventListener('click', (e) => {
                if (e.target.closest('[data-close]') || e.target === modal.firstElementChild) closeModal();
            });

            document.addEventListener('keydown', (e) => {
                if (e.key === 'Escape' && !modal.classList.contains('hidden')) closeModal();
            });
        })();
    </script>
@endsection