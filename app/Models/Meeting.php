<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;

class Meeting extends Model
{
    use HasFactory;

    protected $fillable = [
        'project_id',
        'created_by',
        'title',
        'description',
        'meeting_date',
        'meeting_period',
        'agenda',
        'minutes',
        'status'
    ];

    protected $casts = [
        'meeting_date' => 'datetime',
    ];

    /**
     * Get the project that owns the meeting.
     */
    public function project(): BelongsTo
    {
        return $this->belongsTo(Project::class);
    }

    /**
     * Get the user who created the meeting.
     */
    public function creator(): BelongsTo
    {
        return $this->belongsTo(User::class, 'created_by');
    }

    /**
     * Get the tasks discussed in this meeting.
     */
    public function tasks(): BelongsToMany
    {
        return $this->belongsToMany(Task::class, 'meeting_tasks')
            ->withPivot('discussion_notes')
            ->withTimestamps();
    }

    /**
     * Scope untuk filter berdasarkan project manager
     */
    public function scopeForProjectManager($query, $userId)
    {
        return $query->whereHas('project', function ($q) use ($userId) {
            $q->where('created_by', $userId);
        });
    }
}
