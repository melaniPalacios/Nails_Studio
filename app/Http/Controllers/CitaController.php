<?php

namespace App\Http\Controllers;

use App\Models\Cita;
use App\Models\Manicurista;
use App\Models\Servicio;
use App\Services\AgendaService;
use Carbon\Carbon;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Route;
use InvalidArgumentException;
use RuntimeException;

class CitaController extends Controller
{
    /**
     * Inyecta el motor de agenda encargado de calcular disponibilidad y evitar cruces.
     */
    public function __construct(private AgendaService $agendaService)
    {
    }

    /**
     * Consulta en tiempo real los bloques horarios libres para una manicurista,
     * un servicio y una fecha específica, devolviendo la respuesta en formato JSON.
     */
    public function disponibilidad(Request $request): JsonResponse
    {
        $validados = $request->validate([
            'manicurista_id' => ['required', 'integer', 'exists:manicuristas,id'],
            'servicio_id' => ['required', 'integer', 'exists:servicios,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
        ]);

        $bloques = $this->agendaService->obtenerBloquesDisponibles(
            (int) $validados['manicurista_id'],
            (int) $validados['servicio_id'],
            $validados['fecha']
        );

        return response()->json([
            'fecha' => $validados['fecha'],
            'bloques' => $bloques,
        ]);
    }

    /**
     * Valida los datos del cliente, reconfirma disponibilidad en el servidor
     * bajo transacción y redirige al comprobante visual de la cita creada.
     */
    public function store(Request $request)
    {
        // Validación en servidor de campos obligatorios y formatos de contacto
        $validados = $request->validate([
            'servicio_id' => ['required', 'integer', 'exists:servicios,id'],
            'manicurista_id' => ['required', 'integer', 'exists:manicuristas,id'],
            'fecha' => ['required', 'date', 'after_or_equal:today'],
            'hora_inicio' => ['required', 'date_format:H:i'],
            'cliente_nombre' => ['required', 'string', 'min:3', 'max:120'],
            'cliente_celular' => ['required', 'string', 'regex:/^[0-9+\s\-]{7,20}$/'],
            'cliente_correo' => ['required', 'email', 'max:150'],
        ], [
            'cliente_nombre.required' => 'Ingresa tu nombre completo.',
            'cliente_celular.regex' => 'Ingresa un número de celular válido.',
            'cliente_correo.email' => 'Ingresa un correo electrónico válido.',
        ]);

        try {
            // Registra la cita con bloqueo pesimista para impedir reservas simultáneas
            $cita = $this->agendaService->reservarCita($validados);

            if ($request->expectsJson()) {
                return response()->json([
                    'mensaje' => 'Cita agendada correctamente.',
                    'cita' => $cita->load(['servicio', 'manicurista']),
                ], 201);
            }

            if (Route::has('citas.comprobante')) {
                return redirect()
                    ->route('citas.comprobante', $cita->codigo_reserva)
                    ->with('success', '¡Tu cita ha sido confirmada!');
            }

            return back()
                ->with('success', '¡Cita confirmada! Código: ' . $cita->codigo_reserva)
                ->with('cita_creada', $cita);
        } catch (InvalidArgumentException | RuntimeException $e) {
            // Si el horario se ocupó segundos antes, regresa conservando los datos escritos
            if ($request->expectsJson()) {
                return response()->json(['message' => $e->getMessage()], 422);
            }

            return back()
                ->withInput()
                ->withErrors(['hora_inicio' => $e->getMessage()]);
        }
    }

    /**
     * Carga servicios y manicuristas activos para mostrar el formulario público de reserva.
     * Acepta ?servicio_id=X opcional si el cliente llega desde el catálogo.
     */
    public function create(Request $request)
    {
        $servicios = Servicio::where('activo', true)
            ->orderBy('nombre')
            ->get();

        $manicuristas = Manicurista::where('activa', true)
            ->with('jornadas:manicurista_id,dia_semana')
            ->orderBy('nombre')
            ->get();

        $servicioPreseleccionado = null;
        $alertaServicio = null;

        // Comprueba que el servicio preseleccionado exista y siga activo
        if ($request->filled('servicio_id')) {
            $servicioPreseleccionado = $servicios->firstWhere('id', (int) $request->query('servicio_id'));

            if (!$servicioPreseleccionado) {
                $alertaServicio = 'El servicio seleccionado ya no está disponible. Por favor elige otro del catálogo.';
            }
        }

        return view('citas.reservar', [
            'servicios' => $servicios,
            'manicuristas' => $manicuristas,
            'servicioPreseleccionado' => $servicioPreseleccionado?->id,
            'alertaServicio' => $alertaServicio,
            'hoy' => now()->toDateString(),
        ]);
    }

    /**
     * Busca la cita por su código único (NS-XXXXXX) y muestra el comprobante visual al cliente.
     */
    public function comprobante(string $codigo)
    {
        $cita = Cita::with(['servicio', 'manicurista'])
            ->where('codigo_reserva', $codigo)
            ->firstOrFail();

        return view('citas.comprobante', compact('cita'));
    }

    /**
     * Muestra la agenda privada de citas agrupada por manicurista, con filtros por empleada, fecha y estado (PBI-13).
     */
    public function agenda(Request $request)
    {
        $manicuristas = Manicurista::orderBy('nombre')->get();

        $filtroManicurista = $request->filled('manicurista_id')
            ? (int) $request->query('manicurista_id')
            : null;

        $filtroFecha = null;
        if ($request->filled('fecha')) {
            try {
                $filtroFecha = Carbon::createFromFormat('Y-m-d', (string) $request->query('fecha'))->toDateString();
            } catch (\Throwable) {
                $filtroFecha = null;
            }
        }

        $estadoParam = (string) $request->query('estado', 'activa');
        $filtroEstado = in_array($estadoParam, ['activa', 'cancelada', 'todas'], true)
            ? $estadoParam
            : 'activa';

        $citas = Cita::with(['servicio', 'manicurista'])
            ->when($filtroManicurista, fn ($query) => $query->where('manicurista_id', $filtroManicurista))
            ->when($filtroFecha, fn ($query) => $query->whereDate('fecha', $filtroFecha))
            ->when($filtroEstado !== 'todas', fn ($query) => $query->where('estado', $filtroEstado))
            ->orderBy('fecha')
            ->orderBy('hora_inicio')
            ->get();

        $citasPorManicurista = $citas->groupBy('manicurista_id');

        return view('agenda.index', compact(
            'manicuristas',
            'citas',
            'citasPorManicurista',
            'filtroManicurista',
            'filtroFecha',
            'filtroEstado'
        ));
    }

    /**
     * Cancela una cita desde la página privada de empleadas y libera el bloque horario (PBI-14).
     */
    public function cancelar(Request $request, Cita $cita)
    {
        $this->agendaService->cancelarCita($cita->id);

        $filtros = array_filter(
            $request->only(['manicurista_id', 'fecha', 'estado']),
            fn ($valor) => $valor !== null && $valor !== ''
        );

        return redirect()
            ->route('agenda.index', $filtros)
            ->with('success', 'Cita cancelada correctamente. El bloque horario volvió a estar disponible.');
    }
}
