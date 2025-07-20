<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Project extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'start_date',
        'end_date',
        'status',
        'priority',
        'budget',
        'created_by',
        'project_manager_id',
    ];

    protected $casts = [
        'start_date' => 'date',
        'end_date' => 'date',
        'budget' => 'decimal:2',
    ];

    /**
     * Get the user who created the project.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the project manager.
     */
    public function projectManager(): BelongsTo
    {
        return $this->belongsTo(User::class, 'project_manager_id');
    }

    /**
     * The users assigned to the project.
     */
    public function assignedUsers(): BelongsToMany
    {
        return $this->belongsToMany(User::class, 'project_users')
                    ->withPivot(['assigned_by', 'assigned_at'])
                    ->withTimestamps();
    }

    /**
     * Get the tasks for the project.
     */
    public function tasks(): HasMany
    {
        return $this->hasMany(Task::class);
    }

    /**
     * Scope a query to only include projects by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include projects by priority.
     */
    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Check if user can manage this project.
     */
    public function canBeManaged(User $user): bool
    {
        return $user->hasPermission('edit_projects') && 
               ($user->role->name === 'Project Manager' || $user->role->name === 'Manager Operasional');
    }

    /**
     * Check if user can assign team members to this project.
     */
    public function canAssignUsers(User $user): bool
    {
        return $user->hasPermission('assign_project_users') && 
               $user->role->name === 'Project Manager';
    }

    /**
     * Check if user can create tasks in this project.
     */
    public function canCreateTasks(User $user): bool
    {
        return $user->hasPermission('create_tasks') && 
               ($user->role->name === 'Project Manager' || 
                $this->project_manager_id === $user->id);
    }

    /**
     * Assign user to project.
     */
    public function assignUser(User $user, User $assignedBy): bool
    {
        if (!$this->canAssignUsers($assignedBy)) {
            return false;
        }

        $this->assignedUsers()->syncWithoutDetaching([
            $user->id => [
                'assigned_by' => $assignedBy->id,
                'assigned_at' => now(),
            ]
        ]);

        return true;
    }

    /**
     * Remove user from project.
     */
    public function removeUser(User $user, User $removedBy): bool
    {
        if (!$this->canAssignUsers($removedBy)) {
            return false;
        }

        $this->assignedUsers()->detach($user->id);
        return true;
    }

    /**
     * Get project completion percentage.
     */
    public function getCompletionPercentageAttribute(): float
    {
        $totalTasks = $this->tasks()->count();
        
        if ($totalTasks === 0) {
            return 0;
        }
        
        $completedTasks = $this->tasks()->where('status', 'done')->count();
        
        return round(($completedTasks / $totalTasks) * 100, 2);
    }

    /**
     * Get overdue tasks count.
     */
    public function getOverdueTasksCountAttribute(): int
    {
        return $this->tasks()->overdue()->count();
    }
}