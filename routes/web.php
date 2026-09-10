<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

Route::get('/', function () {
    return response()->json([
        'name' => 'CampusConnect RESTful API Gateway',
        'version' => '1.0.0',
        'status' => 'operational',
        'architecture' => 'Modular Monolith + MVCS',
        'endpoints' => [
            'dashboard' => url('/api/v1/dashboard'),
            'events' => url('/api/v1/events'),
            'announcements' => url('/api/v1/announcements'),
            'auth' => [
                'register' => url('/api/v1/auth/register'),
                'login' => url('/api/v1/auth/login'),
                'me' => url('/api/v1/auth/me'),
            ],
            'integrations' => [
                'weather' => url('/api/v1/integrations/weather'),
                'github' => url('/api/v1/integrations/github/repositories'),
                'jsonplaceholder' => url('/api/v1/integrations/jsonplaceholder/posts'),
                'x' => url('/api/v1/integrations/x/posts'),
                'google_calendar' => url('/api/v1/integrations/google/calendar/events'),
            ],
        ],
    ]);
});
