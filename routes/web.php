<?php

use App\Models\Servicio;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\ManicuristaController;
use App\Http\Controllers\JornadaLaboralController;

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
//reguistro de manicuristas//
Route::get('/equipoNails',[ManicuristaController::class,'index'])
    ->name('manicuristas.index');
Route::post('/equipoNails',[ManicuristaController::class,'store'])
    ->name('manicuristas.store');
//jornadas laborales//
Route::get('/jornadas',[JornadaLaboralController::class,'index'])
    ->name('jornadas.index');
Route::post('/jornadas',[JornadaLaboralController::class,'store'])
    ->name('jornadas.store');