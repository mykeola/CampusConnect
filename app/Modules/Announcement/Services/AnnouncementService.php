<?php

declare(strict_types=1);

namespace App\Modules\Announcement\Services;

use App\Modules\Announcement\Models\Announcement;
use App\Modules\User\Models\User;
use Illuminate\Contracts\Pagination\LengthAwarePaginator;
use Illuminate\Database\Eloquent\Collection;
use Illuminate\Support\Facades\DB;

final readonly class AnnouncementService
{
    /**
     * Get paginated announcements with creator eager loaded.
     *
     * @param array<string, mixed> $filters
     * @param int $perPage
     * @return LengthAwarePaginator
     */
    public function paginate(array $filters = [], int $perPage = 15): LengthAwarePaginator
    {
        $safePerPage = max(1, min(100, $perPage));

        $query = Announcement::with('creator');

        if (!empty($filters['search'])) {
            $search = (string)$filters['search'];
            $query->where(function ($q) use ($search) {
                $q->where('title', 'like', "%{$search}%")
                    ->orWhere('content', 'like', "%{$search}%");
            });
        }

        if (isset($filters['published_only']) && $filters['published_only']) {
            $query->whereNotNull('published_at')
                ->where('published_at', '<=', now());
        }

        return $query->orderBy('published_at', 'desc')->paginate($safePerPage);
    }

    /**
     * Retrieve single announcement with creator eager loaded.
     *
     * @param int $id
     * @return Announcement
     */
    public function getById(int $id): Announcement
    {
        return Announcement::with('creator')->findOrFail($id);
    }

    /**
     * Create a new announcement.
     *
     * @param array<string, mixed> $data
     * @param User $creator
     * @return Announcement
     */
    public function create(array $data, User $creator): Announcement
    {
        return DB::transaction(function () use ($data, $creator): Announcement {
            $data['created_by'] = $creator->id;
            if (!isset($data['published_at'])) {
                $data['published_at'] = now();
            }
            $announcement = Announcement::create($data);
            $announcement->load('creator');
            return $announcement;
        });
    }

    /**
     * Update an announcement.
     *
     * @param Announcement $announcement
     * @param array<string, mixed> $data
     * @return Announcement
     */
    public function update(Announcement $announcement, array $data): Announcement
    {
        return DB::transaction(function () use ($announcement, $data): Announcement {
            $announcement->update($data);
            $announcement->load('creator');
            return $announcement;
        });
    }

    /**
     * Delete an announcement.
     *
     * @param Announcement $announcement
     * @return bool
     */
    public function delete(Announcement $announcement): bool
    {
        return (bool)DB::transaction(function () use ($announcement): bool {
            return (bool)$announcement->delete();
        });
    }

    /**
     * Retrieve recent announcements for dashboard aggregation.
     *
     * @param int $limit
     * @return Collection<int, Announcement>
     */
    public function getRecentAnnouncements(int $limit = 5): Collection
    {
        return Announcement::with('creator')
            ->orderBy('published_at', 'desc')
            ->limit($limit)
            ->get();
    }
}
