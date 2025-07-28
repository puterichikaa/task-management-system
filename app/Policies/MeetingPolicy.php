<?php

namespace App\Policies;

use App\Models\Meeting;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class MeetingPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any meetings.
     */
    public function viewAny(User $user)
    {
        return $user->hasPermission('view_meetings');
    }

    /**
     * Determine whether the user can view the meeting.
     */
    public function view(User $user, Meeting $meeting)
    {
        return $user->hasPermission('view_meetings') &&
            ($meeting->project->created_by === $user->id);
    }

    /**
     * Determine whether the user can create meetings.
     */
    public function create(User $user)
    {
        return $user->hasPermission('create_meetings');
    }

    /**
     * Determine whether the user can update the meeting.
     */
    public function update(User $user, Meeting $meeting)
    {
        return $user->hasPermission('edit_meetings') &&
            ($meeting->project->created_by === $user->id);
    }

    /**
     * Determine whether the user can delete the meeting.
     */
    public function delete(User $user, Meeting $meeting)
    {
        return $user->hasPermission('delete_meetings') &&
            ($meeting->project->created_by === $user->id);
    }
}
