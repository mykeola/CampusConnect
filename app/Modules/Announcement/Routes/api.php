<?php

declare(strict_types=1);

use App\Modules\Announcement\Controllers\AnnouncementController;
use Illuminate\Support\Facades\Route;

Route::prefix('announcements')->group(function () {
    Route::get('/', [AnnouncementController::class, 'index']);
    Route::get('/{announcement}', [AnnouncementController::class, 'show'])->whereNumber('announcement');

    Route::middleware('auth:sanctum')->group(function () {
        Route::post('/', [AnnouncementController::class, 'store']);
        Route::patch('/{announcement}', [AnnouncementController::class, 'update'])->whereNumber('announcement');
        Route::delete('/{announcement}', [AnnouncementController::class, 'destroy'])->whereNumber('announcement');
    });
});
