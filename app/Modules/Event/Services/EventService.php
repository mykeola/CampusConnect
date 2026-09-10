<?php

declare(strict_types=1);

namespace App\Modules\Event\Services;

use App\Modules\Event\Models\Event;
use App\Modules\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final readonly class EventService
{
    /**
     * Get paginated events with eager loading and optional filtering.
     *
     * @param array<string, mixed> $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $safePerPage = max(1, min(100, $perPage));

        $query = Event::with('creator');

        if (!empty($filters['location'])) {
            $query->where('location', 'like', '%' . (string)$filters['location'] . '%');
        }

        if (!empty($filters['starts_after'])) {
            $query->where('starts_at', '>=', (string)$filters['starts_after']);
        }

        if (!empty($filters['starts_before'])) {
            $query->where('starts_at', '<=', (string)$filters['starts_before']);
        }

        if (!empty($filters['search'])) {
            $search = (string)$filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('description', 'like', "%{$search}%");
            });
        }

        return $query->orderBy('starts_at', 'asc')->paginate($safePerPage);
    }

    /**
     * Retrieve single event with creator eager loaded.
     *
     * @param int $id
     * @return Event
     */
    public function getById(int $id): Event
    {
        return Event::with('creator')->findOrFail($id);
    }

    /**
     * Create a new campus event.
     *
     * @param array<string, mixed> $data
     * @param User $creator
     * @return Event
     */
    public function create(array $data, User $creator): Event
    {
        return DB::transaction(function () use ($data, $creator): Event {
            $data['created_by'] = $creator->id;
            $event = Event::create($data);
            $event->load('creator');
            return $event;
        });
    }

    /**
     * Update an existing event.
     *
     * @param Event $event
     * @param array<string, mixed> $data
     * @return Event
     */
    public function update(Event $event, array $data): Event
    {
        return DB::transaction(function () use ($event, $data): Event {
            $event->update($data);
            $event->load('creator');
            return $event;
        });
    }

    /**
     * Delete an event.
     *
     * @param Event $event
     * @return bool
     */
    public function delete(Event $event): bool
    {
        return (bool)DB::transaction(function () use ($event): bool {
            return (bool)$event->delete();
        });
    }

    /**
     * Retrieve upcoming events for dashboard aggregation.
     *
     * @param int $limit
     * @return Collection<int, Event>
     */
    public function getUpcomingEvents(int $limit = 5): Collection
    {
        return Event::with('creator')
            ->where('starts_at', '>=', now())
            ->orderBy('starts_at', 'asc')
            ->limit($limit)
            ->get();
    }
}
