<?php

declare(strict_types=1);

use App\Modules\Integration\Controllers\IntegrationController;
use Illuminate\Support\Facades\Route;

Route::prefix('integrations')->group(function () {
    // 1. GitHub Integration
    Route::prefix('github')->group(function () {
        Route::get('/repositories', [IntegrationController::class, 'getGitHubRepositories']);
        Route::get('/users/{username}', [IntegrationController::class, 'getGitHubUser']);
    });

    // 2. Weather Integration (Open-Meteo)
    Route::get('/weather', [IntegrationController::class, 'getWeather']);

    // 3. X (Twitter) Integration
    Route::prefix('x')->group(function () {
        Route::get('/posts', [IntegrationController::class, 'getXPosts']);
    });

    // 4. Google Calendar Integration
    Route::prefix('google')->group(function () {
        Route::get('/calendar/events', [IntegrationController::class, 'getGoogleCalendarEvents']);
    });

    // 5. JSONPlaceholder Testing Integration
    Route::prefix('jsonplaceholder')->group(function () {
        Route::get('/posts', [IntegrationController::class, 'getJsonPlaceholderPosts']);
        Route::get('/posts/{id}', [IntegrationController::class, 'getJsonPlaceholderPost'])->whereNumber('id');
        Route::post('/posts', [IntegrationController::class, 'createJsonPlaceholderPost']);
        Route::patch('/posts/{id}', [IntegrationController::class, 'updateJsonPlaceholderPost'])->whereNumber('id');
        Route::delete('/posts/{id}', [IntegrationController::class, 'deleteJsonPlaceholderPost'])->whereNumber('id');
    });
});
