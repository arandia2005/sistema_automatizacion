<?php

use Illuminate\Support\Facades\Route;

use App\Http\Controllers\UsuarioController;
use App\Http\Controllers\Esp32Controller;
use App\Http\Controllers\AccionesController;

Route::apiResource('usuario', UsuarioController::class);

Route::apiResource('esp32', Esp32Controller::class);

Route::apiResource('acciones', AccionesController::class);