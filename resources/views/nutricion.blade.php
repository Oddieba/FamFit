@extends('layouts.quest')

@section('title', 'Nutrición | FamFit Quest')

@section('content')
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: { extend: { colors: { brand: { primary: '#2864F0', surface: '#FFFFFF', 'surface-muted': '#EEF2F8', 'text-primary': '#172033', 'text-secondary': '#64748B', border: '#DCE4EF', success: '#A7E66D', habit: '#19C6B0', warning: '#F2B85B', danger: '#E45865' } }, fontFamily: { sans: ['Inter', 'sans-serif'] } } }
        }
    </script>

    <style>
        body { overflow: hidden !important; height: 100vh !important; margin: 0; padding: 0; background-color: #F5F7FB; }
        .custom-scroll::-webkit-scrollbar { width: 6px; }
        .custom-scroll::-webkit-scrollbar-track { background: transparent; }
        .custom-scroll::-webkit-scrollbar-thumb { background: #CBD5E1; border-radius: 6px; }
    </style>

    <!-- Contenedor Principal -->
    <div class="w-full h-full flex flex-col font-sans text-brand-text-primary p-4 md:p-6 overflow-hidden">
        
        <!-- Header -->
        <div class="flex-none flex flex-col md:flex-row items-start md:items-center justify-between mb-6">
            <div>
                <h1 class="text-3xl font-extrabold text-brand-text-primary tracking-tight flex items-center gap-3">
                    <i class="fa-solid fa-apple-whole text-emerald-500"></i> Nutrición
                </h1>
                <p class="text-brand-text-secondary text-sm mt-1">Registra tus comidas y mantén el control de tus hábitos alimenticios.</p>
            </div>
            <button class="mt-4 md:mt-0 px-6 py-2.5 bg-brand-primary text-white font-bold rounded-xl shadow-md hover:bg-brand-primary/90 transition-all flex items-center gap-2">
                <i class="fa-solid fa-plus"></i> Registrar Comida
            </button>
        </div>

        <!-- Contenido (Grid de 3 Columnas) -->
        <div class="flex-1 flex flex-col lg:flex-row gap-6 min-h-0 overflow-hidden">
            
            <!-- Columna Principal: Registro de Comidas (Ocupa 2/3) -->
            <div class="w-full lg:w-2/3 flex flex-col gap-4 overflow-y-auto custom-scroll pr-2">
                
                <!-- Resumen de Macros (Prototipo) -->
                <div class="grid grid-cols-2 md:grid-cols-4 gap-4 shrink-0">
                    <div class="bg-white p-4 rounded-2xl border border-brand-border shadow-sm flex flex-col items-center justify-center">
                        <span class="text-[10px] font-bold text-brand-text-secondary uppercase mb-1">Calorías</span>
                        <span class="text-2xl font-black text-brand-text-primary">1,850 <span class="text-xs text-gray-400 font-medium">/ 2200</span></span>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-brand-border shadow-sm flex flex-col items-center justify-center">
                        <span class="text-[10px] font-bold text-brand-text-secondary uppercase mb-1">Proteína</span>
                        <span class="text-2xl font-black text-brand-text-primary">120g</span>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-brand-border shadow-sm flex flex-col items-center justify-center">
                        <span class="text-[10px] font-bold text-brand-text-secondary uppercase mb-1">Carbohidratos</span>
                        <span class="text-2xl font-black text-brand-text-primary">180g</span>
                    </div>
                    <div class="bg-white p-4 rounded-2xl border border-brand-border shadow-sm flex flex-col items-center justify-center">
                        <span class="text-[10px] font-bold text-brand-text-secondary uppercase mb-1">Grasas</span>
                        <span class="text-2xl font-black text-brand-text-primary">55g</span>
                    </div>
                </div>

                <!-- Historial de Comidas del Día -->
                <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-5 mt-2">
                    <div class="flex items-center justify-between mb-4 border-b border-brand-border pb-3">
                        <h2 class="text-lg font-extrabold flex items-center gap-2"><i class="fa-regular fa-calendar text-brand-primary"></i> Hoy, 12 de Diciembre</h2>
                        <span class="text-sm font-bold text-brand-text-secondary">Total: 1,850 kcal</span>
                    </div>

                    <div class="space-y-4">
                        <!-- Desayuno -->
                        <div class="flex items-start gap-4 p-4 rounded-xl border border-brand-border hover:bg-brand-surface-muted/30 transition-colors group">
                            <div class="w-12 h-12 rounded-xl bg-orange-100 text-orange-600 flex items-center justify-center text-xl shrink-0">
                                <i class="fa-solid fa-mug-hot"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold text-base">Desayuno</h3>
                                        <p class="text-xs text-brand-text-secondary mt-1">Avena con frutas, huevos revueltos y café negro.</p>
                                    </div>
                                    <span class="font-black text-brand-text-primary text-lg">450 <span class="text-[10px] text-gray-400">kcal</span></span>
                                </div>
                            </div>
                            <button class="opacity-0 group-hover:opacity-100 text-brand-text-secondary hover:text-brand-primary transition-all ml-2">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                        </div>

                        <!-- Almuerzo -->
                        <div class="flex items-start gap-4 p-4 rounded-xl border border-brand-border hover:bg-brand-surface-muted/30 transition-colors group">
                            <div class="w-12 h-12 rounded-xl bg-emerald-100 text-emerald-600 flex items-center justify-center text-xl shrink-0">
                                <i class="fa-solid fa-utensils"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold text-base">Almuerzo</h3>
                                        <p class="text-xs text-brand-text-secondary mt-1">Pechuga de pollo a la plancha, arroz integral y ensalada.</p>
                                    </div>
                                    <span class="font-black text-brand-text-primary text-lg">850 <span class="text-[10px] text-gray-400">kcal</span></span>
                                </div>
                            </div>
                            <button class="opacity-0 group-hover:opacity-100 text-brand-text-secondary hover:text-brand-primary transition-all ml-2">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                        </div>

                        <!-- Snack -->
                        <div class="flex items-start gap-4 p-4 rounded-xl border border-brand-border hover:bg-brand-surface-muted/30 transition-colors group">
                            <div class="w-12 h-12 rounded-xl bg-blue-100 text-blue-600 flex items-center justify-center text-xl shrink-0">
                                <i class="fa-solid fa-apple-whole"></i>
                            </div>
                            <div class="flex-1">
                                <div class="flex justify-between items-start">
                                    <div>
                                        <h3 class="font-bold text-base">Snack (Merienda)</h3>
                                        <p class="text-xs text-brand-text-secondary mt-1">Yogurt griego natural con nueces.</p>
                                    </div>
                                    <span class="font-black text-brand-text-primary text-lg">250 <span class="text-[10px] text-gray-400">kcal</span></span>
                                </div>
                            </div>
                            <button class="opacity-0 group-hover:opacity-100 text-brand-text-secondary hover:text-brand-primary transition-all ml-2">
                                <i class="fa-solid fa-pen-to-square"></i>
                            </button>
                        </div>

                        <!-- Cena (Vacía) -->
                        <div class="flex items-center justify-between p-4 rounded-xl border-2 border-dashed border-brand-border hover:border-brand-primary/50 transition-colors cursor-pointer group">
                            <div class="flex items-center gap-4">
                                <div class="w-12 h-12 rounded-xl bg-gray-100 text-gray-400 flex items-center justify-center text-xl shrink-0 group-hover:bg-brand-primary/10 group-hover:text-brand-primary transition-colors">
                                    <i class="fa-solid fa-moon"></i>
                                </div>
                                <div>
                                    <h3 class="font-bold text-base text-brand-text-secondary group-hover:text-brand-primary transition-colors">Cena</h3>
                                    <p class="text-xs text-gray-400 mt-0.5">Aún no has registrado tu cena.</p>
                                </div>
                            </div>
                            <span class="text-brand-text-secondary group-hover:text-brand-primary font-bold text-sm">Agregar +</span>
                        </div>

                    </div>
                </div>
            </div>

            <!-- Columna Derecha: Panel Informativo (Ocupa 1/3) -->
            <div class="w-full lg:w-1/3 flex flex-col gap-4 shrink-0">
                
                <!-- Tip Nutricional del día -->
                <div class="bg-gradient-to-br from-emerald-500 to-teal-700 rounded-2xl p-6 text-white shadow-lg relative overflow-hidden">
                    <i class="fa-solid fa-leaf absolute top-0 right-0 text-8xl opacity-10 -mr-4 -mt-4"></i>
                    <h3 class="font-extrabold text-lg mb-2 relative z-10">Tip de Nutrición</h3>
                    <p class="text-sm text-emerald-50 leading-relaxed relative z-10">
                        Recuerda que la hidratación es clave. Intenta beber al menos 2 litros de agua al día y evita las bebidas azucaradas después de entrenar.
                    </p>
                </div>

                <!-- Restricciones / Alergias -->
                <div class="bg-white rounded-2xl border border-brand-border shadow-sm p-5 flex-1">
                    <div class="flex items-center justify-between mb-4">
                        <h3 class="font-extrabold text-brand-text-primary">Mis Restricciones</h3>
                        <button class="text-brand-primary text-xs font-bold hover:underline">Editar</button>
                    </div>
                    
                    <div class="flex flex-wrap gap-2">
                        <span class="px-3 py-1.5 bg-red-50 text-red-600 border border-red-200 rounded-lg text-xs font-bold flex items-center gap-1">
                            <i class="fa-solid fa-triangle-exclamation"></i> Alergia: Nueces
                        </span>
                        <span class="px-3 py-1.5 bg-orange-50 text-orange-600 border border-orange-200 rounded-lg text-xs font-bold flex items-center gap-1">
                            <i class="fa-solid fa-ban"></i> Intolerancia: Lactosa
                        </span>
                        <span class="px-3 py-1.5 bg-blue-50 text-blue-600 border border-blue-200 rounded-lg text-xs font-bold flex items-center gap-1">
                            <i class="fa-solid fa-leaf"></i> Preferencia: Vegano
                        </span>
                    </div>
                    <p class="text-[10px] text-brand-text-secondary mt-4 leading-tight">
                        * FamFit Quest usará estas restricciones para advertirte si registras una comida que contenga alérgenos.
                    </p>
                </div>
            </div>
            
        </div>
    </div>
@endsection