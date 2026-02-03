<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\ClientController;
use App\Http\Controllers\OrderController;

Route::post('/client', [ClientController::class, 'search'])
    ->middleware('api.token');

Route::post('/orders', [OrderController::class, 'search'])
    ->middleware('api.token');
