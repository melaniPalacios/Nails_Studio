<?php

namespace App\Http\Controllers;

use App\Models\Manicurista;
use Illuminate\Http\Request;

class ManicuristaController extends Controller
{
    public function index()
    {
        $manicuristas = Manicurista::orderBy('nombre')->get();

        return view('manicuristas.index', compact('manicuristas'));
    }

    public function store(Request $request)
    {
        $request->merge([
            'nombre' => trim((string) $request->input('nombre')),
            'celular' => trim((string) $request->input('celular')),
            'correo' => trim((string) $request->input('correo')),
        ]);

        $datos = $request->validate([
            'nombre' => ['required', 'string', 'min:3', 'max:255'],
            'celular' => [
                'required',
                'string',
                'regex:/^[0-9+\s\-]{7,20}$/',
                function (string $attribute, mixed $value, \Closure $fail): void {
                    $digitos = preg_replace('/\D/', '', (string) $value);
                    if (strlen($digitos) < 7) {
                        $fail('El celular debe contener al menos 7 dígitos.');
                    }
                },
            ],
            'correo' => ['required', 'email', 'max:255', 'unique:manicuristas,correo'],
        ], [
            'nombre.min' => 'El nombre debe tener al menos 3 caracteres.',
            'celular.regex' => 'Ingresa un número de celular válido.',
        ]);

        $datos['activa'] = $request->boolean('activa', true);

        Manicurista::create($datos);

        return redirect()->route('manicuristas.index')
            ->with('success', 'Manicurista registrada correctamente.');
    }

    /**
     * Alterna el estado activo/inactivo de una manicurista (PBI-16 CA-3).
     */
    public function toggleEstado(Manicurista $manicurista)
    {
        $manicurista->update([
            'activa' => ! $manicurista->activa,
        ]);

        $mensaje = $manicurista->activa
            ? 'Manicurista marcada como activa.'
            : 'Manicurista marcada como inactiva.';

        return redirect()->route('manicuristas.index')
            ->with('success', $mensaje);
    }
}
