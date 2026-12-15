<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\ManicuristaController;
use App\Http\Controllers\JornadaLaboralController;
use App\Http\Controllers\AuthController;
use App\Http\Controllers\CitaController;

// --- VISTAS PÚBLICAS (CLIENTES) ---

// Página principal y catálogo público: delegan en ServicioController@index
Route::get('/', [ServicioController::class, 'index'])
    ->name('inicio');

// Lista los servicios estándar activos del catálogo
Route::get('/servicios', [ServicioController::class, 'index'])
    ->name('servicios.index');

// Muestra el formulario público para seleccionar servicio, manicurista, fecha y hora
Route::get('/reservar', [CitaController::class, 'create'])
    ->name('citas.create');

// Muestra el comprobante visual de la cita confirmada a partir de su código único
Route::get('/comprobante/{codigo}', [CitaController::class, 'comprobante'])
    ->name('citas.comprobante');


// --- MOTOR DE DISPONIBILIDAD Y RESERVAS ---

// Devuelve en JSON los bloques libres según manicurista, servicio y fecha
Route::get('/disponibilidad', [CitaController::class, 'disponibilidad'])
    ->name('citas.disponibilidad');

// Valida datos del cliente, reconfirma disponibilidad en servidor y guarda la cita
Route::post('/citas', [CitaController::class, 'store'])
    ->name('citas.store');


// --- AUTENTICACIÓN DEL PANEL PRIVADO ---

Route::redirect('/admin', '/admin/login');
Route::redirect('/login', '/admin/login');
Route::get('/admin/login', [AuthController::class, 'showLogin'])
    ->name('login');
Route::post('/admin/login', [AuthController::class, 'login'])
    ->name('login.attempt');

Route::post('/admin/logout', [AuthController::class, 'logout'])
    ->middleware('auth')
    ->name('logout');


// --- PANEL PRIVADO (EMPLEADAS - PROTEGIDO POR SESIÓN) ---

Route::middleware(['auth', 'can:administrar'])->group(function () {
    // Muestra el listado de manicuristas y el formulario para registrar nuevas
    Route::get('/equipoNails', [ManicuristaController::class, 'index'])
        ->name('manicuristas.index');

    // Valida y guarda una nueva manicurista en la base de datos
    Route::post('/equipoNails', [ManicuristaController::class, 'store'])
        ->name('manicuristas.store');

    // Activa o desactiva una manicurista existente
    Route::patch('/equipoNails/{manicurista}/estado', [ManicuristaController::class, 'toggleEstado'])
        ->name('manicuristas.toggleEstado');

    // Lista los turnos configurados y muestra el formulario para asignar jornadas
    Route::get('/jornadas', [JornadaLaboralController::class, 'index'])
        ->name('jornadas.index');

    // Valida que no exista cruce de turnos y guarda la jornada de la manicurista
    Route::post('/jornadas', [JornadaLaboralController::class, 'store'])
        ->name('jornadas.store');

    // Actualiza una jornada laboral existente sin generar cruces
    Route::put('/jornadas/{jornada}', [JornadaLaboralController::class, 'update'])
        ->name('jornadas.update');

    // Elimina una jornada laboral registrada
    Route::delete('/jornadas/{jornada}', [JornadaLaboralController::class, 'destroy'])
        ->name('jornadas.destroy');

    // Consulta la agenda de citas agendadas por manicurista y fecha
    Route::get('/agenda', [CitaController::class, 'agenda'])
        ->name('agenda.index');

    // Cancela una cita desde el panel privado y libera el bloque horario
    Route::patch('/agenda/{cita}/cancelar', [CitaController::class, 'cancelar'])
        ->name('agenda.cancelar');
});
