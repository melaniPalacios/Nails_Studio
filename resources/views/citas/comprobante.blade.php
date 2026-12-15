<!DOCTYPE html>
<html lang="es">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Comprobante de Cita {{ $cita->codigo_reserva }} | Nails Studio</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
</head>
<body class="bg-[#F9F5EF] text-[#514238] min-h-screen flex flex-col">
    <header class="bg-white border-b border-[#E9DED0]">
        <div class="max-w-2xl mx-auto px-4 py-4 flex items-center justify-between">
            <a href="{{ route('inicio') }}" class="text-lg sm:text-xl font-bold tracking-[3px] uppercase text-[#B89561] focus:outline-none focus:ring-2 focus:ring-[#B89561] rounded">
                Nails Studio
            </a>
        </div>
    </header>

    <main class="max-w-2xl w-full mx-auto px-4 py-8 flex-1">
        <div class="bg-white rounded-2xl border border-[#E9DED0] shadow-sm overflow-hidden">
            <div class="bg-[#514238] px-6 py-5 text-white">
                <p class="text-xs uppercase tracking-[2px] font-semibold text-[#E9DED0]">
                    Reserva confirmada
                </p>
                <h1 class="text-xl sm:text-2xl font-bold mt-1">
                    ¡Tu cita ha sido agendada!
                </h1>
                <div class="mt-3 inline-flex items-center gap-2 bg-[#B89561]/25 border border-[#B89561]/50 px-3.5 py-1.5 rounded-lg">
                    <span class="text-xs text-[#E9DED0]">Código de reserva:</span>
                    <span class="font-mono text-base sm:text-lg font-bold tracking-wide text-white">{{ $cita->codigo_reserva }}</span>
                </div>
            </div>

            <div class="p-6 space-y-5">
                <dl class="grid grid-cols-1 sm:grid-cols-2 gap-4 text-sm">
                    <div class="bg-[#F9F5EF] rounded-xl p-3.5 border border-[#E9DED0]">
                        <dt class="text-[#84776B] text-xs">Servicio</dt>
                        <dd class="font-semibold text-[#514238] mt-0.5">{{ $cita->servicio->nombre }}</dd>
                    </div>
                    <div class="bg-[#F9F5EF] rounded-xl p-3.5 border border-[#E9DED0]">
                        <dt class="text-[#84776B] text-xs">Valor y duración</dt>
                        <dd class="font-semibold text-[#B89561] mt-0.5">
                            ${{ number_format((int) $cita->precio, 0, ',', '.') }} COP • {{ $cita->duracion_minutos }} min
                        </dd>
                    </div>
                    <div class="bg-[#F9F5EF] rounded-xl p-3.5 border border-[#E9DED0]">
                        <dt class="text-[#84776B] text-xs">Manicurista asignada</dt>
                        <dd class="font-semibold text-[#514238] mt-0.5">{{ $cita->manicurista->nombre }}</dd>
                    </div>
                    <div class="bg-[#F9F5EF] rounded-xl p-3.5 border border-[#E9DED0]">
                        <dt class="text-[#84776B] text-xs">Fecha y hora</dt>
                        <dd class="font-semibold text-[#514238] mt-0.5">
                            {{ \Carbon\Carbon::parse($cita->fecha)->format('d/m/Y') }} •
                            {{ \Carbon\Carbon::parse($cita->hora_inicio)->format('h:i A') }} -
                            {{ \Carbon\Carbon::parse($cita->hora_fin)->format('h:i A') }}
                        </dd>
                    </div>
                    <div class="bg-[#F9F5EF] rounded-xl p-3.5 border border-[#E9DED0]">
                        <dt class="text-[#84776B] text-xs">Nombre del cliente</dt>
                        <dd class="font-semibold text-[#514238] mt-0.5">{{ $cita->cliente_nombre }}</dd>
                    </div>
                    <div class="bg-[#F9F5EF] rounded-xl p-3.5 border border-[#E9DED0]">
                        <dt class="text-[#84776B] text-xs">Contacto registrado</dt>
                        <dd class="font-semibold text-[#514238] mt-0.5">
                            {{ $cita->cliente_celular }}<br>
                            <span class="font-normal text-[#84776B]">{{ $cita->cliente_correo }}</span>
                        </dd>
                    </div>
                </dl>

                <!-- PBI-18 CA-2: Aviso obligatorio de cancelación por contacto directo -->
                <div role="note" class="rounded-xl border border-[#B89561]/50 bg-[#E9DED0]/50 p-4 text-sm text-[#514238]">
                    <p class="font-semibold">¿Necesitas cancelar o reprogramar tu cita?</p>
                    <p class="mt-1 text-[#84776B]">
                        Por favor escribe o comunícate directamente con el salón indicando tu código de reserva
                        <strong class="text-[#514238]">{{ $cita->codigo_reserva }}</strong> para gestionar el cambio.
                    </p>
                </div>

                <div class="pt-2 flex flex-col sm:flex-row gap-3 justify-between">
                    <a href="{{ route('servicios.index') }}#servicios" class="w-full sm:w-auto text-center rounded-xl border border-[#B89561] px-5 py-2.5 text-sm font-semibold text-[#514238] hover:bg-[#E9DED0] focus:outline-none focus:ring-2 focus:ring-[#B89561] transition">
                        Volver al catálogo
                    </a>
                    <a href="{{ route('citas.create') }}" class="w-full sm:w-auto text-center rounded-xl bg-[#B89561] px-5 py-2.5 text-sm font-semibold text-white hover:bg-[#514238] focus:outline-none focus:ring-2 focus:ring-[#B89561] transition">
                        Agendar otra cita
                    </a>
                </div>
            </div>
        </div>
    </main>
</body>
</html>

