<?php

use App\Http\Controllers\VeiculoController;
use App\Http\Controllers\ServicoController;
use App\Http\Controllers\ClienteController;
use App\Http\Controllers\ReservaController;

Route::apiResource('veiculos', VeiculoController::class);
Route::apiResource('servicos', ServicoController::class);
Route::apiResource('clientes', ClienteController::class);
Route::apiResource('reservas', ReservaController::class);