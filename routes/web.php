<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ServicioController;
use App\Http\Controllers\ManicuristaController;

Route::get('/', function () {
    return view('welcome');
});
Route::get('/servicios',[ServicioController::class,'index']);
Route::get('/equipoNails',[ManicuristaController::class,'index'])
    ->name('manicuristas.index');
Route::post('/equipoNails',[ManicuristaController::class,'store'])
    ->name('manicuristas.store');;