<?php

namespace App\Http\Controllers;

use App\Models\Permission;
use Illuminate\Http\Request;
use Illuminate\Support\Str;
use Illuminate\Validation\Rule;

class PermissionController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
    }

    /**
     * Display a listing of the permissions.
     */
    public function index(Request $request)
    {
        $this->authorize('viewAny', Permission::class);

        $query = Permission::query();

        // Search functionality
        if ($request->filled('search')) {
            $search = $request->search;
            $query->where(function ($q) use ($search) {
                $q->where('name', 'like', "%{$search}%")
                  ->orWhere('display_name', 'like', "%{$search}%")
                  ->orWhere('description', 'like', "%{$search}%")
                  ->orWhere('group', 'like', "%{$search}%");
            });
        }

        // Filter by group
        if ($request->filled('group')) {
            $query->where('group', $request->group);
        }

        $permissions = $query->orderBy('group')
                           ->orderBy('display_name')
                           ->paginate(15)
                           ->withQueryString();

        $groups = Permission::distinct('group')
                          ->orderBy('group')
                          ->pluck('group');

        return view('settings.permissions.index', compact('permissions', 'groups'));
    }

    /**
     * Show the form for creating a new permission.
     */
    public function create()
    {
        $this->authorize('create', Permission::class);

        $groups = Permission::distinct('group')
                          ->orderBy('group')
                          ->pluck('group');

        return view('settings.permissions.create', compact('groups'));
    }

    /**
     * Store a newly created permission in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Permission::class);

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z_]+$/',
                'unique:permissions,name'
            ],
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'group' => 'required|string|max:100',
        ], [
            'name.regex' => 'Nama izin harus menggunakan huruf kecil dan underscore saja.',
            'name.unique' => 'Nama izin sudah digunakan.',
        ]);

        // Ensure name is in snake_case
        $validated['name'] = Str::snake($validated['name']);

        Permission::create($validated);

        return redirect()->route('settings.permissions.index')
                        ->with('success', 'Izin berhasil dibuat.');
    }

    /**
     * Display the specified permission.
     */
    public function show(Permission $permission)
    {
        $this->authorize('view', $permission);

        $rolesWithPermission = $permission->roles()
                                        ->with('users')
                                        ->get();

        return view('settings.permissions.show', compact('permission', 'rolesWithPermission'));
    }

    /**
     * Show the form for editing the specified permission.
     */
    public function edit(Permission $permission)
    {
        $this->authorize('update', $permission);

        // Prevent editing system permissions
        if ($permission->is_system) {
            return redirect()->route('settings.permissions.index')
                           ->with('error', 'Izin sistem tidak dapat diubah.');
        }

        $groups = Permission::distinct('group')
                          ->orderBy('group')
                          ->pluck('group');

        return view('settings.permissions.edit', compact('permission', 'groups'));
    }

    /**
     * Update the specified permission in storage.
     */
    public function update(Request $request, Permission $permission)
    {
        $this->authorize('update', $permission);

        // Prevent updating system permissions
        if ($permission->is_system) {
            return redirect()->route('settings.permissions.index')
                           ->with('error', 'Izin sistem tidak dapat diubah.');
        }

        $validated = $request->validate([
            'name' => [
                'required',
                'string',
                'max:255',
                'regex:/^[a-z_]+$/',
                Rule::unique('permissions', 'name')->ignore($permission->id)
            ],
            'display_name' => 'required|string|max:255',
            'description' => 'nullable|string|max:500',
            'group' => 'required|string|max:100',
        ], [
            'name.regex' => 'Nama izin harus menggunakan huruf kecil dan underscore saja.',
            'name.unique' => 'Nama izin sudah digunakan.',
        ]);

        // Ensure name is in snake_case
        $validated['name'] = Str::snake($validated['name']);

        $permission->update($validated);

        return redirect()->route('settings.permissions.index')
                        ->with('success', 'Izin berhasil diperbarui.');
    }

    /**
     * Remove the specified permission from storage.
     */
    public function destroy(Permission $permission)
    {
        $this->authorize('delete', $permission);

        // Prevent deleting system permissions
        if ($permission->is_system) {
            return redirect()->route('settings.permissions.index')
                           ->with('error', 'Izin sistem tidak dapat dihapus.');
        }

        // Check if permission is assigned to any roles
        if ($permission->roles()->count() > 0) {
            return redirect()->route('settings.permissions.index')
                           ->with('error', 'Izin tidak dapat dihapus karena masih digunakan oleh peran.');
        }

        $permission->delete();

        return redirect()->route('settings.permissions.index')
                        ->with('success', 'Izin berhasil dihapus.');
    }

    /**
     * Get permissions by group for AJAX requests.
     */
    public function getByGroup(Request $request)
    {
        $group = $request->get('group');
        
        $permissions = Permission::where('group', $group)
                                ->orderBy('display_name')
                                ->get(['id', 'name', 'display_name']);

        return response()->json($permissions);
    }
}