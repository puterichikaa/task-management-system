<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Task extends Model
{
    use HasFactory;

    protected $fillable = [
        'title',
        'description',
        'dev_note',
        'project_id',
        'assigned_to',
        'assigned_by',
        'status',
        'priority',
        'due_date',
        'started_at',
        'completed_at',
    ];

    protected $casts = [
        'due_date' => 'date',
        'started_at' => 'datetime',
        'completed_at' => 'datetime',
    ];

    /**
     * Get the project that owns the task.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the user assigned to the task.
     */
    public function assignedUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_to');
    }

    /**
     * Get the user who assigned the task.
     */
    public function assignedByUser(): BelongsTo
    {
        return $this->belongsTo(User::class, 'assigned_by');
    }

    /**
     * Get the comments for the task.
     */
    public function comments(): HasMany
    {
        return $this->hasMany(TaskComment::class)->orderBy('created_at', 'desc');
    }

    /**
     * Scope a query to only include tasks by status.
     */
    public function scopeByStatus($query, $status)
    {
        return $query->where('status', $status);
    }

    /**
     * Scope a query to only include tasks by priority.
     */
    public function scopeByPriority($query, $priority)
    {
        return $query->where('priority', $priority);
    }

    /**
     * Scope a query to only include overdue tasks.
     */
    public function scopeOverdue($query)
    {
        return $query->where('due_date', '<', now())
            ->whereNotIn('status', ['done', 'cancelled']);
    }

    /**
     * Check if task can be assigned by user.
     */
    public function canBeAssigned(User $user): bool
    {
        return $user->hasPermission('assign_tasks') &&
            ($user->role->name === 'Project Manager' ||
                $this->project->project_manager_id === $user->id);
    }

    /**
     * Check if task can be edited by user.
     */
    public function canBeEdited(User $user): bool
    {
        return $user->hasPermission('edit_tasks') &&
            ($user->role->name === 'Project Manager' ||
                $this->assigned_to === $user->id ||
                $this->project->project_manager_id === $user->id);
    }

    /**
     * Assign task to user.
     */
    public function assignTo(User $user, User $assignedBy): bool
    {
        if (!$this->canBeAssigned($assignedBy)) {
            return false;
        }

        $this->update([
            'assigned_to' => $user->id,
            'assigned_by' => $assignedBy->id,
        ]);

        // Add comment for assignment
        $this->comments()->create([
            'user_id' => $assignedBy->id,
            'comment' => "Task assigned to {$user->name}",
            'type' => 'assignment',
        ]);

        return true;
    }

    /**
     * Update task status.
     */
    public function updateStatus(string $status, User $user): bool
    {
        if (!$this->canBeEdited($user)) {
            return false;
        }

        $oldStatus = $this->status;
        $this->update(['status' => $status]);

        // Update timestamps based on status
        if ($status === 'done' && !$this->completed_at) {
            $this->update(['completed_at' => now()]);
        }

        // Add comment for status change
        $this->comments()->create([
            'user_id' => $user->id,
            'comment' => "Status changed from {$oldStatus} to {$status}",
            'type' => 'status_change',
        ]);

        return true;
    }

    /**
     * Check if task is overdue.
     */
    public function getIsOverdueAttribute(): bool
    {
        return $this->due_date &&
            $this->due_date->isPast() &&
            !in_array($this->status, ['done', 'cancelled']);
    }
}
