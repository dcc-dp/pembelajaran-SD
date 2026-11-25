<?php

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\Admin\MidtransController;

Route::post('/midtrans/create', [
    MidtransController::class,
    'createTransaction'
])->middleware('auth:sanctum');

Route::post('/midtrans/notification', [
    MidtransController::class,
    'notification'
]);
