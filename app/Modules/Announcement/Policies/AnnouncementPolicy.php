<?php

declare(strict_types=1);

namespace App\Modules\Announcement\Policies;

use App\Modules\Announcement\Models\Announcement;
use App\Modules\User\Models\User;

final class AnnouncementPolicy
{
    /**
     * Anyone can list announcements.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Anyone can view single announcement.
     */
    public function view(?User $user, Announcement $announcement): bool
    {
        return true;
    }

    /**
     * Staff and Admin can create announcements.
     */
    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    /**
     * Creator or Admin can update announcement.
     */
    public function update(User $user, Announcement $announcement): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $announcement->created_by === $user->id);
    }

    /**
     * Creator or Admin can delete announcement.
     */
    public function delete(User $user, Announcement $announcement): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $announcement->created_by === $user->id);
    }
}
