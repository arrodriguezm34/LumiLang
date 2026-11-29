<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\compiladorController;
use Illuminate\Support\Str;

Route::get('/', function () {
    $tabla = collect();
    $codigo = "";
    $errores = "";
    $lineasError = []; // Agregamos esto
    return view('welcome', compact("tabla", "codigo", "errores", "lineasError"));
});

Route::post('/', [compiladorController::class, 'Lexico'])->name('compilar');

Route::get('/manual', function () {
    $contenidoMd = file_get_contents(public_path('Manual_de_Usuario.md'));
    $htmlManual = Str::markdown($contenidoMd);
    return view('manual', compact('htmlManual'));
})->name('manual');