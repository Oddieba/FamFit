@extends('layouts.quest')

@section('title', 'Mi vestuario | FamFit Quest')

@push('styles')
    <link rel="stylesheet" href="{{ asset('estilos/estiloavatar.css') }}">
@endpush

@section('content')
    @php
        $categorias = [
            'cabello' => 'Cabello',
            'ropa' => 'Ropa',
            'accesorios' => 'Accesorios',
            'colores' => 'Colores',
        ];

        $prendas = [
            'ropa_superior' => ['Superior', $ropa_superior],
            'ropa_inferior' => ['Inferior', $ropa_inferior],
            'calzado' => ['Calzado', $calzado],
        ];
    @endphp

    <section class="vestuario" aria-labelledby="titulo-vestuario">
        <header class="fq-page-heading">
            <h1 id="titulo-vestuario">Mi vestuario</h1>

            <button
                type="submit"
                form="avatar-form"
                id="btn-guardar"
                class="fq-button fq-button-primary"
            >
                Aplicar cambios
            </button>
        </header>

        @if (session('estado') && ! $errors->any())
            <p class="fq-alert fq-alert-success" role="status">
                Selección aplicada en esta vista.
            </p>
        @endif

        <div class="mesa">
            {{-- Aquí se montará el modelo 3D. --}}
            <figure class="fq-card probador">
                <div id="avatar-visor" data-config=""></div>

                <figcaption>
                    <strong>Vista del avatar</strong>
                    <span>Modelo 3D pendiente</span>
                </figcaption>
            </figure>

            <form
                id="avatar-form"
                class="fq-card"
                method="POST"
                action="{{ route('avatar.guardar') }}"
            >
                @csrf

                <fieldset class="categorias">
                    <legend class="sr">Categoría que quieres editar</legend>

                    @foreach ($categorias as $clave => $nombre)
                        <label>
                            <input
                                type="radio"
                                name="pestana-avatar"
                                id="tab-{{ $clave }}"
                                value="{{ $clave }}"
                                @checked($loop->first)
                            >
                            {{ $nombre }}
                        </label>
                    @endforeach
                </fieldset>

                <section class="grupo-edicion cabello" aria-label="Cabello">
                    <fieldset class="medidas">
                        <legend>Ajustes del cabello</legend>

                        @foreach (['largura_cabello' => 'Longitud', 'volumen_cabello' => 'Volumen'] as $campo => $nombre)
                            <div class="medida">
                                <label for="{{ $campo }}">{{ $nombre }}</label>

                                <output for="{{ $campo }}">
                                    {{ old($campo, $config[$campo]) }}%
                                </output>

                                <input
                                    type="range"
                                    id="{{ $campo }}"
                                    name="{{ $campo }}"
                                    min="0"
                                    max="100"
                                    step="5"
                                    value="{{ old($campo, $config[$campo]) }}"
                                >
                            </div>
                        @endforeach
                    </fieldset>

                    @include('avatar.partials.opciones', [
                        'campo' => 'cabello',
                        'tipo' => 'radio',
                        'titulo' => 'Peinados',
                        'opciones' => $cabellos,
                        'seleccionados' => [old('cabello', $config['cabello'])],
                    ])
                </section>

                <section class="grupo-edicion ropa" aria-label="Ropa">
                    <fieldset class="subcategorias">
                        <legend class="sr">Tipo de prenda</legend>

                        @foreach ($prendas as $campo => [$nombre, $opciones])
                            <label>
                                <input
                                    type="radio"
                                    name="subpestana-ropa"
                                    id="sub-{{ $campo }}"
                                    value="{{ $campo }}"
                                    @checked($loop->first)
                                >
                                {{ $nombre }}
                            </label>
                        @endforeach
                    </fieldset>

                    @foreach ($prendas as $campo => [$nombre, $opciones])
                        <div class="subpanel {{ $campo }}">
                            @include('avatar.partials.opciones', [
                                'campo' => $campo,
                                'tipo' => 'radio',
                                'titulo' => $nombre,
                                'opciones' => $opciones,
                                'seleccionados' => [old($campo, $config[$campo])],
                            ])
                        </div>
                    @endforeach
                </section>

                <section class="grupo-edicion accesorios" aria-label="Accesorios">
                    @include('avatar.partials.opciones', [
                        'campo' => 'accesorios',
                        'tipo' => 'checkbox',
                        'titulo' => 'Accesorios disponibles',
                        'opciones' => $accesorios,
                        'seleccionados' => (array) old('accesorios', $config['accesorios']),
                    ])
                </section>

                <section class="grupo-edicion colores" aria-label="Colores">
                    @foreach (['color_cabello' => 'Color del cabello', 'color_ropa' => 'Color de la ropa'] as $campo => $nombre)
                        @include('avatar.partials.paleta', [
                            'campo' => $campo,
                            'titulo' => $nombre,
                            'colores' => $colores,
                            'seleccionado' => old($campo, $config[$campo]),
                        ])
                    @endforeach
                </section>
            </form>
        </div>
    </section>
@endsection

@push('scripts')
    <script src="{{ asset('js/avatar.js') }}" defer></script>
@endpush