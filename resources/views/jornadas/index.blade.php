@extends('layouts.admin')

@section('titulo', 'Jornadas laborales | Nails Studio')

@section('contenido')

<div class="titulo-pagina">
    <div>
        <span class="subtitulo">ORGANIZACIÓN DEL EQUIPO</span>
        <h1>Jornadas laborales</h1>
        <p>Configura los días y horarios de atención de cada manicurista.</p>
    </div>
</div>

@if (session('success'))
    <div class="mensaje-exito">
        {{ session('success') }}
    </div>
@endif

<div class="panel-equipo">

    {{-- FORMULARIO --}}
    <section class="tarjeta formulario-equipo">

        <h2>{{ $jornadaEditando ? 'Editar jornada' : 'Asignar jornada' }}</h2>

        <p class="descripcion">
            {{ $jornadaEditando
                ? 'Actualiza el día o el rango horario de la jornada seleccionada.'
                : 'Selecciona una manicurista y establece su horario de trabajo.' }}
        </p>

        @if ($manicuristas->isEmpty())
            <p class="sin-registros">
                Primero debes registrar una manicurista activa.
            </p>
        @else

            @php
                $manicuristaValor = old('manicurista_id', $jornadaEditando?->manicurista_id);
                $diaValor = old('dia_semana', $jornadaEditando?->dia_semana);
                $inicioValor = old('hora_inicio', $jornadaEditando ? substr((string) $jornadaEditando->hora_inicio, 0, 5) : '');
                $finValor = old('hora_fin', $jornadaEditando ? substr((string) $jornadaEditando->hora_fin, 0, 5) : '');
            @endphp

            <form
                action="{{ $jornadaEditando ? route('jornadas.update', $jornadaEditando) : route('jornadas.store') }}"
                method="POST"
            >
                @csrf
                @if ($jornadaEditando)
                    @method('PUT')
                @endif

                <label for="manicurista_id">Manicurista</label>

                <select name="manicurista_id" id="manicurista_id" required>
                    <option value="">Seleccionar manicurista</option>

                    @foreach ($manicuristas as $manicurista)
                        <option
                            value="{{ $manicurista->id }}"
                            {{ (string) $manicuristaValor === (string) $manicurista->id ? 'selected' : '' }}
                        >
                            {{ $manicurista->nombre }}
                        </option>
                    @endforeach
                </select>

                @error('manicurista_id')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label for="dia_semana">Día de la semana</label>

                <select name="dia_semana" id="dia_semana" required>
                    <option value="">Seleccionar día</option>

                    @foreach ([
                        1 => 'Lunes',
                        2 => 'Martes',
                        3 => 'Miércoles',
                        4 => 'Jueves',
                        5 => 'Viernes',
                        6 => 'Sábado',
                        7 => 'Domingo'
                    ] as $numero => $dia)

                        <option
                            value="{{ $numero }}"
                            {{ (string) $diaValor === (string) $numero ? 'selected' : '' }}
                        >
                            {{ $dia }}
                        </option>

                    @endforeach
                </select>

                @error('dia_semana')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label for="hora_inicio">Hora de inicio</label>

                <input
                    type="time"
                    name="hora_inicio"
                    id="hora_inicio"
                    value="{{ $inicioValor }}"
                    required
                >

                @error('hora_inicio')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label for="hora_fin">Hora de finalización</label>

                <input
                    type="time"
                    name="hora_fin"
                    id="hora_fin"
                    value="{{ $finValor }}"
                    required
                >

                @error('hora_fin')
                    <p class="error">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn-principal">
                    {{ $jornadaEditando ? 'Guardar cambios' : 'Registrar jornada' }}
                </button>

                @if ($jornadaEditando)
                    <a href="{{ route('jornadas.index') }}" class="btn-secundario btn-cancelar-edicion">
                        Cancelar edición
                    </a>
                @endif

            </form>

        @endif

    </section>

    {{-- LISTADO --}}
    <section class="tarjeta listado-equipo">

        <h2>Horarios registrados</h2>

        <p class="descripcion">
            Consulta, filtra o actualiza las jornadas asignadas a cada integrante.
        </p>

        @if ($manicuristas->isNotEmpty())
            <form action="{{ route('jornadas.index') }}" method="GET" class="filtro-jornadas">
                <label for="filtro_manicurista_id" class="sr-only">Filtrar por manicurista</label>
                <select name="manicurista_id" id="filtro_manicurista_id">
                    <option value="">Todas las manicuristas</option>
                    @foreach ($manicuristas as $manicurista)
                        <option
                            value="{{ $manicurista->id }}"
                            {{ (string) $filtroManicurista === (string) $manicurista->id ? 'selected' : '' }}
                        >
                            {{ $manicurista->nombre }}
                        </option>
                    @endforeach
                </select>
                <button type="submit" class="btn-secundario">Filtrar</button>
                @if ($filtroManicurista)
                    <a href="{{ route('jornadas.index') }}" class="btn-secundario">Limpiar</a>
                @endif
            </form>
        @endif

        @forelse ($jornadas as $jornada)

            <div class="integrante">

                <div class="avatar">
                    {{ mb_strtoupper(mb_substr($jornada->manicurista->nombre, 0, 1)) }}
                </div>

                <div class="datos-integrante">

                    <h3>{{ $jornada->manicurista->nombre }}</h3>

                    <p>
                        {{ [
                            1 => 'Lunes',
                            2 => 'Martes',
                            3 => 'Miércoles',
                            4 => 'Jueves',
                            5 => 'Viernes',
                            6 => 'Sábado',
                            7 => 'Domingo'
                        ][$jornada->dia_semana] }}
                    </p>

                    <p>
                        {{ \Carbon\Carbon::parse($jornada->hora_inicio)->format('g:i A') }}
                        -
                        {{ \Carbon\Carbon::parse($jornada->hora_fin)->format('g:i A') }}
                    </p>

                </div>

                <div class="acciones-integrante">
                    <a
                        href="{{ route('jornadas.index', ['editar' => $jornada->id]) }}"
                        class="btn-secundario"
                        aria-label="Editar jornada de {{ $jornada->manicurista->nombre }}"
                    >
                        Editar
                    </a>

                    <form action="{{ route('jornadas.destroy', $jornada) }}" method="POST">
                        @csrf
                        @method('DELETE')
                        <button
                            type="submit"
                            class="btn-peligro"
                            aria-label="Eliminar jornada de {{ $jornada->manicurista->nombre }}"
                        >
                            Eliminar
                        </button>
                    </form>
                </div>

            </div>

        @empty

            <p class="sin-registros">
                Todavía no hay jornadas laborales registradas.
            </p>

        @endforelse

    </section>

</div>

@endsection