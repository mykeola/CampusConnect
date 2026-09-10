<?php

declare(strict_types=1);

namespace App\Modules\Event\Policies;

use App\Modules\Event\Models\Event;
use App\Modules\User\Models\User;

final class EventPolicy
{
    /**
     * Anyone can list events.
     */
    public function viewAny(?User $user): bool
    {
        return true;
    }

    /**
     * Anyone can view single event.
     */
    public function view(?User $user, Event $event): bool
    {
        return true;
    }

    /**
     * Staff and Admin can create events.
     */
    public function create(User $user): bool
    {
        return $user->isStaff();
    }

    /**
     * Creator or Admin can update event.
     */
    public function update(User $user, Event $event): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $event->created_by === $user->id);
    }

    /**
     * Creator or Admin can delete event.
     */
    public function delete(User $user, Event $event): bool
    {
        return $user->isAdmin() || ($user->isStaff() && $event->created_by === $user->id);
    }
}
