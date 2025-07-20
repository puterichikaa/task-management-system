<?php

namespace App\Policies;

use App\Models\Project;
use App\Models\User;
use Illuminate\Auth\Access\HandlesAuthorization;

class ProjectPolicy
{
    use HandlesAuthorization;

    /**
     * Determine whether the user can view any models.
     */
    public function viewAny(User $user)
    {
        return $user->hasPermission('view_projects');
    }

    /**
     * Determine whether the user can view the model.
     */
    public function view(User $user, Project $project)
    {
        // Manager dapat melihat semua project
        if ($user->role && $user->role->role_type === 'manager') {
            return $user->hasPermission('view_projects');
        }
        
        // Team member hanya dapat melihat project yang ditugaskan kepada mereka
        if ($user->role && $user->role->role_type === 'team') {
            return $user->hasPermission('view_projects') && 
                   $project->assignedUsers()->where('user_id', $user->id)->exists();
        }
        
        return false;
    }

    /**
     * Determine whether the user can create models.
     */
    public function create(User $user)
    {
        return $user->hasPermission('create_projects') && 
               in_array($user->role->name, ['Project Manager', 'Manager Operasional']);
    }

    /**
     * Determine whether the user can update the model.
     */
    public function update(User $user, Project $project)
    {
        return $user->hasPermission('edit_projects') && 
               $project->canBeManaged($user);
    }

    /**
     * Determine whether the user can delete the model.
     */
    public function delete(User $user, Project $project)
    {
        return $user->hasPermission('delete_projects') && 
               $project->canBeManaged($user);
    }
    
    /**
     * Determine whether the user can assign users to project.
     */
    public function assignUsers(User $user, Project $project)
    {
        return $user->hasPermission('assign_project_users') && 
               $user->role->name === 'Project Manager' &&
               $project->project_manager_id === $user->id;
    }
}