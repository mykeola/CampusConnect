<?php

declare(strict_types=1);

namespace App\Modules\Announcement\Controllers;

use App\Infrastructure\Traits\ApiResponseTrait;
use App\Modules\Announcement\Models\Announcement;
use App\Modules\Announcement\Requests\CreateAnnouncementRequest;
use App\Modules\Announcement\Requests\UpdateAnnouncementRequest;
use App\Modules\Announcement\Resources\AnnouncementResource;
use App\Modules\Announcement\Services\AnnouncementService;
use App\Modules\User\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

final readonly class AnnouncementController
{
    use ApiResponseTrait;

    public function __construct(
        private AnnouncementService $announcementService
    ) {}

    /**
     * Display a paginated listing of announcements.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int)$request->query('per_page', 15);
        $filters = $request->only(['search', 'published_only']);

        $announcements = $this->announcementService->paginate($filters, $perPage);

        return $this->successResponse(
            data: AnnouncementResource::collection($announcements),
            message: 'Announcements retrieved successfully.',
            statusCode: Response::HTTP_OK,
            meta: [
                'current_page' => $announcements->currentPage(),
                'last_page' => $announcements->lastPage(),
                'per_page' => $announcements->perPage(),
                'total' => $announcements->total(),
            ]
        );
    }

    /**
     * Store a newly created announcement.
     */
    public function store(CreateAnnouncementRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        Gate::authorize('create', Announcement::class);

        $announcement = $this->announcementService->create($request->validated(), $user);

        return $this->successResponse(
            data: new AnnouncementResource($announcement),
            message: 'Announcement created successfully.',
            statusCode: Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified announcement.
     */
    public function show(int $id): JsonResponse
    {
        $announcement = $this->announcementService->getById($id);

        return $this->successResponse(
            data: new AnnouncementResource($announcement),
            message: 'Announcement retrieved successfully.',
            statusCode: Response::HTTP_OK
        );
    }

    /**
     * Update the specified announcement.
     */
    public function update(UpdateAnnouncementRequest $request, int $id): JsonResponse
    {
        $announcement = $this->announcementService->getById($id);

        Gate::authorize('update', $announcement);

        $updated = $this->announcementService->update($announcement, $request->validated());

        return $this->successResponse(
            data: new AnnouncementResource($updated),
            message: 'Announcement updated successfully.',
            statusCode: Response::HTTP_OK
        );
    }

    /**
     * Remove the specified announcement.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $announcement = $this->announcementService->getById($id);

        Gate::authorize('delete', $announcement);

        $this->announcementService->delete($announcement);

        return $this->successResponse(
            data: [],
            message: 'Announcement deleted successfully.',
            statusCode: Response::HTTP_OK
        );
    }
}
