<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\compiladorController;

Route::get('/', function () {
    $tabla = collect();
    $codigo = "";
    $errores = "";
    return view('welcome', compact("tabla", "codigo", "errores"));
});

Route::post('/', [compiladorController::class, 'Lexico'])->name('compilar');