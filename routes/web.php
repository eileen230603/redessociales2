<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\OngController;
use App\Http\Controllers\EmpresaController;
use App\Http\Controllers\EventoController;
use App\Http\Controllers\InvitadoController;

Route::get('/', function () {
    return view('welcome'); // resources/views/welcome.blade.php
})->name('home');

Route::resources([
    'usuarios'  => UsuarioController::class,
    'ongs'      => OngController::class,
    'empresas'  => EmpresaController::class,
    'eventos'   => EventoController::class,
    'invitados' => InvitadoController::class,
]);

// Ruta de prueba rápida: http://127.0.0.1:8000/ping
Route::get('/ping', fn() => 'pong');
