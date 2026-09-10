<?php

declare(strict_types=1);

namespace App\Modules\Dashboard\Controllers;

use App\Infrastructure\Traits\ApiResponseTrait;
use App\Modules\Dashboard\Services\DashboardService;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

final readonly class DashboardController
{
    use ApiResponseTrait;

    public function __construct(
        private DashboardService $dashboardService
    ) {}

    /**
     * Display the aggregated campus dashboard.
     */
    public function index(Request $request): JsonResponse
    {
        $lat = $request->query('latitude') !== null ? (float)$request->query('latitude') : null;
        $lon = $request->query('longitude') !== null ? (float)$request->query('longitude') : null;

        $aggregated = $this->dashboardService->getAggregatedDashboard($lat, $lon);

        return $this->successResponse(
            data: $aggregated['data'],
            message: 'Dashboard aggregated successfully.',
            statusCode: Response::HTTP_OK,
            meta: $aggregated['meta']
        );
    }
}
