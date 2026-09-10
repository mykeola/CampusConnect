<?php

declare(strict_types=1);

use Illuminate\Support\Facades\Route;

/*
|--------------------------------------------------------------------------
| CampusConnect RESTful API Gateway - Versioned Routes (/api/v1)
|--------------------------------------------------------------------------
|
| All public endpoints are mounted under the /api/v1 prefix, loading
| routes isolated inside their respective application domain modules.
|
*/

Route::prefix('v1')->group(function () {
    require __DIR__ . '/../app/Modules/Auth/Routes/api.php';
    require __DIR__ . '/../app/Modules/Event/Routes/api.php';
    require __DIR__ . '/../app/Modules/Announcement/Routes/api.php';
    require __DIR__ . '/../app/Modules/Integration/Routes/api.php';
    require __DIR__ . '/../app/Modules/Dashboard/Routes/api.php';
});
