<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\MotoristaController;
use App\Http\Controllers\CarroController;

Route::get('/', function () {
    return redirect()->route('motoristas.index');
});

Route::resource('motoristas', MotoristaController::class)
     ->only(['index', 'create', 'store', 'destroy']);

Route::resource('carros', CarroController::class)
     ->only(['index', 'create', 'store', 'destroy']);
