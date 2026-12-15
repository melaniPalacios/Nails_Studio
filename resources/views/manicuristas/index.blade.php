@extends('layouts.admin')

@section('titulo', 'Equipo de trabajo | Nails Studio')

@section('contenido')

    <div class="titulo-pagina">
        <div>
            <span class="subtitulo">GESTIÓN DEL PERSONAL</span>
            <h1>Nuestro equipo</h1>
            <p>Administra la información de las manicuristas de Nails Studio.</p>
        </div>
    </div>

    @if (session('success'))
        <div class="mensaje-exito">
            {{ session('success') }}
        </div>
    @endif

    <div class="panel-equipo">

        <section class="tarjeta formulario-equipo">
            <h2>Registrar manicurista</h2>
            <p class="descripcion">
                Agrega una nueva integrante al equipo de trabajo.
            </p>

            <form action="{{ route('manicuristas.store') }}" method="POST">
                @csrf

                <label for="nombre">Nombre completo</label>
                <input
                    type="text"
                    id="nombre"
                    name="nombre"
                    value="{{ old('nombre') }}"
                    placeholder="Ej. María Rodríguez"
                    required
                >
                @error('nombre')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label for="celular">Número de celular</label>
                <input
                    type="text"
                    id="celular"
                    name="celular"
                    value="{{ old('celular') }}"
                    placeholder="Ej. 3001234567"
                    required
                >
                @error('celular')
                    <p class="error">{{ $message }}</p>
                @enderror

                <label for="correo">Correo electrónico</label>
                <input
                    type="email"
                    id="correo"
                    name="correo"
                    value="{{ old('correo') }}"
                    placeholder="Ej. correo@gmail.com"
                    required
                >
                @error('correo')
                    <p class="error">{{ $message }}</p>
                @enderror

                <button type="submit" class="btn-principal">
                    Registrar manicurista
                </button>
            </form>
        </section>

        <section class="tarjeta listado-equipo">
            <h2>Manicuristas registradas</h2>
            <p class="descripcion">
                Integrantes que forman parte de nuestro equipo.
            </p>

            @forelse ($manicuristas as $manicurista)

                <div class="integrante">
                    <div class="avatar">
                        {{ mb_strtoupper(mb_substr($manicurista->nombre, 0, 1)) }}
                    </div>

                    <div class="datos-integrante">
                        <h3>{{ $manicurista->nombre }}</h3>
                        <p>{{ $manicurista->celular }}</p>
                        <p>{{ $manicurista->correo }}</p>
                    </div>

                    <div class="acciones-integrante">
                        <span class="{{ $manicurista->activa ? 'estado-activa' : 'estado-inactiva' }}">
                            {{ $manicurista->activa ? 'Activa' : 'Inactiva' }}
                        </span>

                        <form action="{{ route('manicuristas.toggleEstado', $manicurista) }}" method="POST">
                            @csrf
                            @method('PATCH')
                            <button
                                type="submit"
                                class="btn-secundario"
                                aria-label="{{ $manicurista->activa ? 'Desactivar a ' . $manicurista->nombre : 'Activar a ' . $manicurista->nombre }}"
                            >
                                {{ $manicurista->activa ? 'Desactivar' : 'Activar' }}
                            </button>
                        </form>
                    </div>
                </div>

            @empty
                <p class="sin-registros">
                    Todavía no hay manicuristas registradas.
                </p>
            @endforelse
        </section>

    </div>

@endsection
