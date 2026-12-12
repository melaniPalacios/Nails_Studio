<?php

use App\Models\Servicio;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\ManicuristaController;
use App\Http\Controllers\JornadaLaboralController;
use App\Http\Controllers\CitaController;

/* pagina bienvenidad
Route::get('/', function () {
    return view('welcome');
});
*/
// Página principal de Nails Studio
Route::get('/', function () {
    $servicios = Servicio::where('activo', true)->get();

    return view('servicios.welcome', compact('servicios'));
});

Route::get('/servicios',[ServicioController::class,'index']);
//registro de manicuristas//
Route::get('/equipoNails',[ManicuristaController::class,'index'])
    ->name('manicuristas.index');
Route::post('/equipoNails',[ManicuristaController::class,'store'])
    ->name('manicuristas.store');
//jornadas laborales//
Route::get('/jornadas',[JornadaLaboralController::class,'index'])
    ->name('jornadas.index');

Route::post('/jornadas',[JornadaLaboralController::class,'store'])
    ->name('jornadas.store');

// Disponibilidad y agendamiento de citas
Route::get('/disponibilidad', [CitaController::class, 'disponibilidad'])
    ->name('citas.disponibilidad');
Route::post('/citas', [CitaController::class, 'store'])
    ->name('citas.store');