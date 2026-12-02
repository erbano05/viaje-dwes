<?php

use App\Http\Controllers\EncargoController;
use App\Http\Controllers\TarifasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing.welcome');
})->name('inicio');

Route::get('/tarifas', [TarifasController::class, 'index'])->name('tarifas');


Route::get('/encargo', [EncargoController::class, 'index'])->name('encargo.crear');
Route::post('/encargo', [EncargoController::class, 'create'])->name('encargo.guardar');
Route::get('/encargo/ok', [EncargoController::class, 'ok'])->name('encargo.ok');
