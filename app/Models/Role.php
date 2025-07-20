<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\Relations\BelongsToMany;
use Illuminate\Database\Eloquent\Relations\HasMany;

class Role extends Model
{
    use HasFactory;

    protected $fillable = [
        'name',
        'description',
        'team_type',
        'is_active',
    ];

    protected $casts = [
        'is_active' => 'boolean',
    ];

    /**
     * Get the users for the role.
     */
    public function users(): HasMany
    {
        return $this->hasMany(User::class);
    }

    /**
     * The permissions that belong to the role.
     */
    public function permissions(): BelongsToMany
    {
        return $this->belongsToMany(Permission::class, 'role_permissions');
    }

    /**
     * The menus that belong to the role.
     */
    public function menus(): BelongsToMany
    {
        return $this->belongsToMany(Menu::class, 'role_menus');
    }

    /**
     * Check if role has permission.
     */
    public function hasPermission(string $permission): bool
    {
        return $this->permissions()->where('name', $permission)->exists();
    }

    /**
     * Check if role has access to menu.
     */
    public function hasMenu(string $menuName): bool
    {
        return $this->menus()->where('name', $menuName)->exists();
    }

    /**
     * Scope untuk role saja (bukan team)
     */
    public function scopeRoleOnly($query)
    {
        return $query->where('team_type', 'role');
    }

    /**
     * Scope untuk team saja (bukan role)
     */
    public function scopeTeamOnly($query)
    {
        return $query->where('team_type', 'team');
    }

    /**
     * Scope untuk role/team yang aktif
     */
    public function scopeActive($query)
    {
        return $query->where('is_active', true);
    }

    /**
     * Check if this is a team
     */
    public function isTeam(): bool
    {
        return $this->team_type === 'team';
    }

    /**
     * Check if this is a role
     */
    public function isRole(): bool
    {
        return $this->team_type === 'role';
    }
}