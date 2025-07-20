<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class ProjectController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $user = Auth::user();

        // Query berdasarkan role dan permission
        $query = Project::with(['creator', 'projectManager', 'assignedUsers']);

        if ($user->role->name === 'Project Manager') {
            // Project Manager bisa melihat project yang dia kelola atau buat
            $query->where(function ($q) use ($user) {
                $q->where('project_manager_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        } elseif ($user->role->name === 'Manager Operasional') {
            // Manager Operasional bisa melihat semua project
            // Query tetap sama (semua project)
        } else {
            // Tim hanya bisa melihat project yang ditugaskan kepada mereka
            $query->whereHas('assignedUsers', function ($q) use ($user) {
                $q->where('user_id', $user->id);
            });
        }

        $projects = $query->latest()->paginate(10);

        return view('projects.index', compact('projects'));
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $this->authorize('create', Project::class);

        $projectManagers = User::whereHas('role', function ($q) {
            $q->where('name', 'Project Manager');
        })->get();

        return view('projects.create', compact('projectManagers'));
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Project::class);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:planning,active,on_hold,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'budget' => 'nullable|numeric|min:0',
            'project_manager_id' => 'required|exists:users,id',
        ]);

        $validated['created_by'] = Auth::id();

        $project = Project::create($validated);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project berhasil dibuat!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Project $project)
    {
        $this->authorize('view', $project);

        $user = Auth::user();

        // Load relasi yang diperlukan
        $project->load([
            'creator',
            'projectManager',
            'tasks.assignedUser',
            'tasks.assignedByUser',
            'assignedUsers.role'
        ]);

        // Jika user adalah team member, filter tasks hanya milik user tersebut
        if ($user->role && $user->role->role_type === 'team') {
            $tasks = $project->tasks()->where('assigned_to', $user->id)->get();
        } else {
            $tasks = $project->tasks;
        }

        // Statistik project
        $stats = [
            'total_tasks' => $tasks->count(),
            'completed_tasks' => $tasks->where('status', 'done')->count(),
            'pending_tasks' => $tasks->whereIn('status', ['todo'])->count(),
            'overdue_tasks' => $tasks->filter(function ($task) {
                return $task->due_date && $task->due_date->isPast() && $task->status !== 'done';
            })->count(),
            'completion_percentage' => $tasks->count() > 0
                ? round(($tasks->where('status', 'done')->count() / $tasks->count()) * 100, 2)
                : 0
        ];

        // Ambil users yang belum ditugaskan ke project ini untuk modal assign user
        $assignedUserIds = $project->assignedUsers->pluck('id')->toArray();
        $availableUsers = User::whereHas('role', function ($q) {
            $q->where('role_type', 'team');
        })->whereNotIn('id', $assignedUserIds)->get();

        return view('projects.show', compact('project', 'stats', 'tasks', 'availableUsers'));
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Project $project)
    {
        $this->authorize('update', $project);

        $projectManagers = User::whereHas('role', function ($q) {
            $q->where('name', 'Project Manager');
        })->get();

        return view('projects.edit', compact('project', 'projectManagers'));
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Project $project)
    {
        $this->authorize('update', $project);

        $validated = $request->validate([
            'name' => 'required|string|max:255',
            'description' => 'nullable|string',
            'start_date' => 'required|date',
            'end_date' => 'required|date|after:start_date',
            'status' => 'required|in:planning,active,on_hold,completed,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'budget' => 'nullable|numeric|min:0',
            'project_manager_id' => 'required|exists:users,id',
        ]);

        $project->update($validated);

        return redirect()->route('projects.show', $project)
            ->with('success', 'Project berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Project $project)
    {
        $this->authorize('delete', $project);

        DB::transaction(function () use ($project) {
            // Hapus semua task dan relasi terkait
            $project->tasks()->delete();

            // Hapus assignment users
            $project->assignedUsers()->detach();

            // Hapus project
            $project->delete();
        });

        return redirect()->route('projects.index')
            ->with('success', 'Project berhasil dihapus!');
    }

    /**
     * Assign user to project
     */
    public function assignUser(Request $request, Project $project)
    {
        $this->authorize('assignUsers', $project);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::find($validated['user_id']);

        // Cek apakah user sudah ditugaskan
        if ($project->assignedUsers()->where('user_id', $user->id)->exists()) {
            return back()->with('error', 'User sudah ditugaskan ke project ini!');
        }

        $project->assignUser($user, Auth::user());

        return back()->with('success', "User {$user->name} berhasil ditugaskan ke project!");
    }

    /**
     * Remove user from project
     */
    public function removeUser(Request $request, Project $project)
    {
        $removedBy = Auth::user();
        $this->authorize('assignUsers', $project);

        $validated = $request->validate([
            'user_id' => 'required|exists:users,id',
        ]);

        $user = User::find($validated['user_id']);
        $project->removeUser($user, $removedBy);

        return back()->with('success', "User {$user->name} berhasil dihapus dari project!");
    }
}
