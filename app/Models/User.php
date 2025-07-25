<?php

namespace App\Models;

// use Illuminate\Contracts\Auth\MustVerifyEmail;
use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Foundation\Auth\User as Authenticatable;
use Illuminate\Notifications\Notifiable;
use Illuminate\Database\Eloquent\Relations\BelongsTo;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;
use Illuminate\Support\Collection;

class User extends Authenticatable
{
    /** @use HasFactory<\Database\Factories\UserFactory> */
    use HasFactory, Notifiable;

    /**
     * The attributes that are mass assignable.
     *
     * @var list<string>
     */
    protected $fillable = [
        'name',
        'email',
        'password',
        'role_id',
        'primary_role_id', // Tambahan untuk menyimpan role utama
        // Hapus 'team_id' karena sudah tidak digunakan
    ];

    /**
     * The attributes that should be hidden for serialization.
     *
     * @var list<string>
     */
    protected $hidden = [
        'password',
        'remember_token',
    ];

    /**
     * Get the attributes that should be cast.
     *
     * @return array<string, string>
     */
    protected function casts(): array
    {
        return [
            'email_verified_at' => 'datetime',
            'password' => 'hashed',
        ];
    }

    /**
     * Get the role that owns the user.
     */
    public function role(): BelongsTo
    {
        return $this->belongsTo(Role::class);
    }

    /**
     * Get the primary role (permission role) that owns the user.
     */
    public function primaryRole(): BelongsTo
    {
        return $this->belongsTo(Role::class, 'primary_role_id');
    }

    /**
     * Get current role/team
     */
    public function getCurrentRole()
    {
        return $this->role;
    }

    /**
     * Get permission role
     */
    public function getPermissionRole()
    {
        return $this->primary_role_id ? $this->primaryRole : $this->role;
    }

    /**
     * Check if user is in a team
     */
    public function isInTeam(): bool
    {
        return $this->role && $this->role->isTeam();
    }

    /**
     * Check if user is in a team
     */
    public function isManager(): bool
    {
        return $this->role && $this->role->isManager();
    }

    /**
     * Get team name if user is in a team
     */
    public function getTeamName(): ?string
    {
        return $this->isInTeam() ? $this->role->name : null;
    }

    /**
     * Projects created by this user.
     */
    public function createdProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'created_by');
    }

    /**
     * Projects managed by this user.
     */
    public function managedProjects(): HasMany
    {
        return $this->hasMany(Project::class, 'project_manager_id');
    }

    /**
     * Projects assigned to this user.
     */
    public function assignedProjects(): BelongsToMany
    {
        return $this->belongsToMany(Project::class, 'project_users')
            ->withPivot(['assigned_by', 'assigned_at'])
            ->withTimestamps();
    }

    /**
     * Tasks assigned to this user.
     */
    public function assignedTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_to');
    }

    /**
     * Tasks created by this user.
     */
    public function createdTasks(): HasMany
    {
        return $this->hasMany(Task::class, 'assigned_by');
    }

    /**
     * Task comments by this user.
     */
    public function taskComments(): HasMany
    {
        return $this->hasMany(TaskComment::class);
    }

    /**
     * Check if user has permission.
     */
    public function hasPermission(string $permission): bool
    {
        return $this->role?->hasPermission($permission) ?? false;
    }

    /**
     * Check if user has access to menu.
     */
    public function hasMenu(string $menuName): bool
    {
        return $this->role?->hasMenu($menuName) ?? false;
    }

    /**
     * Get user's accessible menus.
     */
    public function getAccessibleMenus(): Collection
    {
        if (!$this->role) {
            return collect();
        }
        // Ambil semua menu parent yang aktif dan diakses oleh role
        $parentMenus = $this->role->menus()->active()->parent()->orderBy('sort_order')->get();
        // Ambil semua menu id yang diakses oleh role (dari tabel role_menu)
        $accessibleMenuIds = $this->role->menus()->pluck('menus.id')->toArray();
        // Untuk setiap parent, ambil children yang juga diakses oleh role
        foreach ($parentMenus as $parent) {
            $children = $parent->children()->active()->orderBy('sort_order')->get();
            // Filter hanya child yang id-nya ada di role_menu
            $parent->setRelation('children', $children->filter(function ($child) use ($accessibleMenuIds) {
                return in_array($child->id, $accessibleMenuIds);
            })->values());
        }
        return $parentMenus;
    }

    /**
     * Get user's permissions.
     */
    public function getPermissions(): Collection
    {
        return $this->role?->permissions ?? collect();
    }

    /**
     * Check if user can manage projects.
     */
    public function canManageProjects(): bool
    {
        return $this->hasPermission('edit_projects') &&
            in_array($this->role->name, ['Project Manager', 'Manager Operasional']);
    }

    /**
     * Check if user can assign project users.
     */
    public function canAssignProjectUsers(): bool
    {
        return $this->hasPermission('assign_project_users') &&
            $this->role->name === 'Project Manager';
    }

    /**
     * Check if user can create tasks.
     */
    public function canCreateTasks(): bool
    {
        return $this->hasPermission('create_tasks') &&
            $this->role->name === 'Project Manager';
    }

    /**
     * Check if user can assign tasks.
     */
    public function canAssignTasks(): bool
    {
        return $this->hasPermission('assign_tasks') &&
            $this->role->name === 'Project Manager';
    }

    /**
     * Get user's pending tasks.
     */
    public function getPendingTasks(): Collection
    {
        return $this->assignedTasks()
            ->whereNotIn('status', ['done', 'cancelled'])
            ->orderBy('due_date')
            ->get();
    }

    /**
     * Get user's overdue tasks.
     */
    public function getOverdueTasks(): Collection
    {
        return $this->assignedTasks()->overdue()->get();
    }
}
