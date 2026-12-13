<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Cita {{ $cita->codigo_reserva }} | Nails Studio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-rose-50/50 text-slate-800 min-h-screen flex flex-col">
    <header class="bg-white border-b border-rose-100">
        <div class="max-w-2xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ url('/') }}" class="text-lg sm:text-xl font-bold tracking-tight text-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500 rounded">
                Nails Studio
            </a>
        </div>
    </header>

    <main class="max-w-2xl w-full mx-auto px-4 py-8 flex-1">
        <div class="bg-white rounded-2xl border border-rose-100 shadow-sm overflow-hidden">
            <div class="bg-emerald-600 px-6 py-5 text-white">
                <p class="text-xs uppercase tracking-wider font-semibold text-emerald-100">
                    Reserva confirmada
                </p>
                <h1 class="text-xl sm:text-2xl font-bold mt-1">
                    ¡Tu cita ha sido agendada!
                </h1>
                <div class="mt-3 inline-flex items-center gap-2 bg-white/15 px-3.5 py-1.5 rounded-lg">
                    <span class="text-xs text-emerald-100">Código de reserva:</span>
                    <span class="font-mono text-base sm:text-lg font-bold tracking-wide">{{ $cita->codigo_reserva }}</span>
                </div>
            </div>

            <div class="p-6 space-y-5">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                        <dt class="text-slate-500 text-xs">Servicio</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $cita->servicio->nombre }}</dd>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                        <dt class="text-slate-500 text-xs">Valor y duración</dt>
                        <dd class="font-semibold text-rose-700 mt-0.5">
                            ${{ number_format((int) $cita->precio, 0, ',', '.') }} COP • {{ $cita->duracion_minutos }} min
                        </dd>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                        <dt class="text-slate-500 text-xs">Manicurista asignada</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $cita->manicurista->nombre }}</dd>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                        <dt class="text-slate-500 text-xs">Fecha y hora</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">
                            {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }} •
                            {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('h:i A') }} -
                            {{ \Carbon\Carbon::parse($cita->hora_fin)->format('h:i A') }}
                        </dd>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                        <dt class="text-slate-500 text-xs">Nombre del cliente</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">{{ $cita->cliente_nombre }}</dd>
                    </div>
                    <div class="bg-slate-50 rounded-xl p-3.5 border border-slate-100">
                        <dt class="text-slate-500 text-xs">Contacto registrado</dt>
                        <dd class="font-semibold text-slate-900 mt-0.5">
                            {{ $cita->cliente_celular }}<br>
                            <span class="font-normal text-slate-600">{{ $cita->cliente_correo }}</span>
                        </dd>
                    </div>
                </dl>

                <!-- PBI-18 CA-2: Aviso obligatorio de cancelación por contacto directo -->
                <div role="note" class="rounded-xl border border-amber-200 bg-amber-50 p-4 text-sm text-amber-950">
                    <p class="font-semibold">¿Necesitas cancelar o reprogramar tu cita?</p>
                    <p class="mt-1 text-amber-900">
                        Por favor escribe o comunícate directamente con el salón indicando tu código de reserva
                        <strong>{{ $cita->codigo_reserva }}</strong> para gestionar el cambio.
                    </p>
                </div>

                <div class="pt-2 flex flex-col sm:flex-row gap-3 justify-between">
                    <a href="{{ url('/') }}" class="w-full sm:w-auto text-center rounded-xl border border-slate-300 px-5 py-2.5 text-sm font-semibold text-slate-700 hover:bg-slate-50 focus:outline-none focus:ring-2 focus:ring-rose-500">
                        Volver al catálogo
                    </a>
                    <a href="{{ route('citas.create') }}" class="w-full sm:w-auto text-center rounded-xl bg-rose-600 px-5 py-2.5 text-sm font-semibold text-white hover:bg-rose-700 focus:outline-none focus:ring-2 focus:ring-rose-500">
                        Agendar otra cita
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>
