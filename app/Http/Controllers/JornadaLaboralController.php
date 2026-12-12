<?php

namespace App\Http\Controllers;

use App\Models\JornadaLaboral;
use App\Models\Manicurista;
use Illuminate\Http\Request;

class JornadaLaboralController extends Controller
{
    public function index()
    {
        $manicuristas = Manicurista::where('activa', true)
            ->orderBy('nombre')
            ->get();

        $jornadas = JornadaLaboral::with('manicurista')
            ->orderBy('dia_semana')
            ->orderBy('hora_inicio')
            ->get();

        return view('jornadas.index', compact(
            'manicuristas',
            'jornadas'
        ));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'manicurista_id' => 'required|exists:manicuristas,id',
            'dia_semana' => 'required|integer|between:1,7',
            'hora_inicio' => 'required|date_format:H:i',
            'hora_fin' => 'required|date_format:H:i|after:hora_inicio',
        ]);

        // Comprobar que no exista otra jornada
        // que se cruce con el horario seleccionado.
        $horarioOcupado = JornadaLaboral::where(
            'manicurista_id',
            $datos['manicurista_id']
        )
        ->where('dia_semana', $datos['dia_semana'])
        ->where('hora_inicio', '<', $datos['hora_fin'])
        ->where('hora_fin', '>', $datos['hora_inicio'])
        ->exists();

        if ($horarioOcupado) {
            return back()
                ->withInput()
                ->withErrors([
                    'hora_inicio' => 'Este horario se cruza con otra jornada de la manicurista.'
                ]);
        }

        JornadaLaboral::create($datos);

        return redirect()
            ->route('jornadas.index')
            ->with('success', 'Jornada laboral registrada correctamente.');
    }
}
