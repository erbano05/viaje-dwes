<?php

use App\Http\Controllers\TarifasController;
use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return view('landing.welcome');
})->name('inicio');

Route::get('/tarifas', [TarifasController::class, 'index'])->name('tarifas');
