<?php

declare(strict_types=1);

use App\Modules\Event\Controllers\EventController;
use Illuminate\Support\Facades\Route;

Route::prefix('events')->group(function () {
    Route::get('/', [EventController::class, 'index']);
    Route::get('/{event}', [EventController::class, 'show'])->whereNumber('event');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [EventController::class, 'store']);
        Route::patch('/{event}', [EventController::class, 'update'])->whereNumber('event');
        Route::delete('/{event}', [EventController::class, 'destroy'])->whereNumber('event');
    });
});
