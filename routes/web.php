<?php

use App\Http\Controllers\PinkoController;
use Illuminate\Support\Facades\Route;
use App\Http\Controllers\DuenoController;
use App\Http\Controllers\DelitoController;

Route::get('/', function () {
    return view('welcome');
});

Route::get('/pinkos', [PinkoController::class, 'index']);
Route::get('/pinkos/create', [PinkoController::class, 'create']);
Route::post('/pinkos', [PinkoController::class, 'store']);
Route::get('/pinkos/{pinko}', [PinkoController::class, 'show']);
Route::get('/pinkos/{pinko}/edit', [PinkoController::class, 'edit']);
Route::put('/pinkos/{pinko}', [PinkoController::class, 'update']);
Route::delete('/pinkos/{pinko}', [PinkoController::class, 'destroy']);
Route::get('/duenos/create', [DuenoController::class, 'create']);
Route::post('/duenos', [DuenoController::class, 'store']);

Route::get('/delitos/create', [DelitoController::class, 'create']);
Route::post('/delitos', [DelitoController::class, 'store']);