<?php

declare(strict_types=1);

namespace App\Modules\Event\Controllers;

use App\Infrastructure\Traits\ApiResponseTrait;
use App\Modules\Event\Models\Event;
use App\Modules\Event\Requests\CreateEventRequest;
use App\Modules\Event\Requests\UpdateEventRequest;
use App\Modules\Event\Resources\EventResource;
use App\Modules\Event\Services\EventService;
use App\Modules\User\Models\User;
use Illuminate\Http\JsonResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Gate;
use Symfony\Component\HttpFoundation\Response;

final readonly class EventController
{
    use ApiResponseTrait;

    public function __construct(
        private EventService $eventService
    ) {}

    /**
     * Display a paginated listing of events.
     */
    public function index(Request $request): JsonResponse
    {
        $perPage = (int)$request->query('per_page', 15);
        $filters = $request->only(['starts_after', 'starts_before', 'location', 'search']);

        $events = $this->eventService->paginate($filters, $perPage);

        return $this->successResponse(
            data: EventResource::collection($events),
            message: 'Events retrieved successfully.',
            statusCode: Response::HTTP_OK,
            meta: [
                'current_page' => $events->currentPage(),
                'last_page' => $events->lastPage(),
                'per_page' => $events->perPage(),
                'total' => $events->total(),
            ]
        );
    }

    /**
     * Store a newly created event.
     */
    public function store(CreateEventRequest $request): JsonResponse
    {
        /** @var User $user */
        $user = $request->user();

        Gate::authorize('create', Event::class);

        $event = $this->eventService->create($request->validated(), $user);

        return $this->successResponse(
            data: new EventResource($event),
            message: 'Event created successfully.',
            statusCode: Response::HTTP_CREATED
        );
    }

    /**
     * Display the specified event.
     */
    public function show(int $id): JsonResponse
    {
        $event = $this->eventService->getById($id);

        return $this->successResponse(
            data: new EventResource($event),
            message: 'Event retrieved successfully.',
            statusCode: Response::HTTP_OK
        );
    }

    /**
     * Update the specified event.
     */
    public function update(UpdateEventRequest $request, int $id): JsonResponse
    {
        $event = $this->eventService->getById($id);

        Gate::authorize('update', $event);

        $updated = $this->eventService->update($event, $request->validated());

        return $this->successResponse(
            data: new EventResource($updated),
            message: 'Event updated successfully.',
            statusCode: Response::HTTP_OK
        );
    }

    /**
     * Remove the specified event.
     */
    public function destroy(Request $request, int $id): JsonResponse
    {
        $event = $this->eventService->getById($id);

        Gate::authorize('delete', $event);

        $this->eventService->delete($event);

        return $this->successResponse(
            data: [],
            message: 'Event deleted successfully.',
            statusCode: Response::HTTP_OK
        );
    }
}
