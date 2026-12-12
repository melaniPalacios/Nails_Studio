<?php

namespace App\Http\Controllers;

use App\Models\Manicurista;
use Illuminate\Http\Request;

class ManicuristaController extends Controller
{
    public function index()
    {
        $manicuristas = Manicurista::all();

        return view('manicuristas.index', compact('manicuristas'));
    }

    public function store(Request $request)
    {
        $datos = $request->validate([
            'nombre' => 'required|string|max:255',
            'celular' => 'required|string|max:20',
            'correo' => 'required|email|unique:manicuristas,correo',
        ]);

        Manicurista::create($datos);

        return redirect()->route('manicuristas.index')
            ->with('success', 'Manicurista registrada correctamente.');
    }
}
