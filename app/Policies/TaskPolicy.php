<?php

namespace App\Policies;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class TaskPolicy
{
    use HandlesAuthorization;
    
    /**
     * Determine whether the user can create tasks.
     */
    public function create(User $user, Project $project)
    {
        return $user->hasPermission('create_tasks') && 
               ($project->canBeManaged($user) || 
                $project->assignedUsers()->where('user_id', $user->id)->exists());
    }
    
    /**
     * Determine whether the user can update the task.
     */
    public function update(User $user, Task $task)
    {
        if (!$user->hasPermission('edit_tasks')) {
            return false;
        }
        
        $project = $task->project;
        
        // Project Manager atau Manager Operasional bisa edit semua tasks
        if ($project->canBeManaged($user)) {
            return true;
        }
        
        // User bisa edit task yang assigned ke mereka
        return $task->assigned_to === $user->id;
    }
    
    /**
     * Determine whether the user can delete the task.
     */
    public function delete(User $user, Task $task)
    {
        if (!$user->hasPermission('delete_tasks')) {
            return false;
        }
        
        $project = $task->project;
        
        // Hanya Project Manager atau Manager Operasional yang bisa delete
        return $project->canBeManaged($user);
    }
}