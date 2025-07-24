<?php

namespace App\Http\Controllers;

use App\Models\Task;
use App\Models\Project;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;

class TaskController extends Controller
{
    /**
     * Display a listing of tasks for team members.
     */
    public function index()
    {
        $user = Auth::user();

        // Hanya team members yang bisa mengakses halaman ini
        if (!$user->role || $user->role->role_type !== 'team') {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk anggota tim.');
        }

        // Ambil semua task yang ditugaskan kepada user ini, dikelompokkan berdasarkan project
        $projects = Project::whereHas('tasks', function ($query) use ($user) {
            $query->where('assigned_to', $user->id);
        })
            ->with([
                'tasks' => function ($query) use ($user) {
                    $query->where('assigned_to', $user->id)
                        ->orderByRaw("FIELD(priority, 'urgent', 'high', 'medium', 'low')")
                        ->orderBy('due_date', 'asc');
                },
                'tasks.project',
                'projectManager'
            ])
            ->get();

        // Hitung statistik untuk setiap project
        $projectStats = [];
        foreach ($projects as $project) {
            $totalTasks = $project->tasks->count();
            $completedTasks = $project->tasks->where('status', 'done')->count();
            $completionPercentage = $totalTasks > 0 ? round(($completedTasks / $totalTasks) * 100, 2) : 0;

            $projectStats[$project->id] = [
                'total_tasks' => $totalTasks,
                'completed_tasks' => $completedTasks,
                'pending_tasks' => $totalTasks - $completedTasks,
                'completion_percentage' => $completionPercentage,
                'overdue_tasks' => $project->tasks->filter(function ($task) {
                    return $task->due_date && $task->due_date->isPast() && $task->status !== 'done';
                })->count()
            ];
        }

        return view('tasks.index', compact('projects', 'projectStats'));
    }

    public function create(Project $project)
    {
        $this->authorize('create', [Task::class, $project]);
        $users = $project->assignedUsers()->get();
        return view('tasks.create', compact('project', 'users'));
    }

    public function edit(Project $project, Task $task)
    {
        $this->authorize('update', $task);
        $users = $project->assignedUsers()->get();
        return view('tasks.edit', compact('project', 'task', 'users'));
    }

    /**
     * Update task status via AJAX for team members.
     */
    public function updateStatus(Request $request, Task $task)
    {
        $user = Auth::user();

        // Pastikan user adalah pemilik task
        if ($task->assigned_to !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'status' => 'required|in:todo,done'
        ]);

        $oldStatus = $task->status;

        // Update timestamps berdasarkan status
        $updateData = ['status' => $validated['status']];

        if ($validated['status'] === 'done' && $oldStatus !== 'done') {
            $updateData['completed_at'] = now();
        } elseif ($validated['status'] !== 'done' && $oldStatus === 'done') {
            $updateData['completed_at'] = null;
        }

        $task->update($updateData);

        // Tambahkan komentar untuk perubahan status
        $task->comments()->create([
            'user_id' => $user->id,
            'comment' => "Status changed from {$oldStatus} to {$validated['status']}",
            'type' => 'status_change',
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Status task berhasil diperbarui!',
            'new_status' => $validated['status']
        ]);
    }

    /**
     * Store a newly created task in storage.
     */
    public function store(Request $request, Project $project)
    {
        $this->authorize('create', [Task::class, $project]);

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'nullable|date|after:today',
            'estimated_hours' => 'nullable|numeric|min:0.5|max:999',
        ]);

        if (isset($validated['assigned_to'])) {
            $assignedUser = User::find($validated['assigned_to']);
            if (!$project->assignedUsers()->where('user_id', $assignedUser->id)->exists()) {
                return back()->withErrors(['assigned_to' => 'User yang dipilih bukan anggota project ini.']);
            }
        }

        $validated['project_id'] = $project->id;
        $validated['assigned_by'] = Auth::id();
        $validated['status'] = 'todo';

        $task = Task::create($validated);

        if (isset($validated['assigned_to'])) {
            $assignedUser = User::find($validated['assigned_to']);
            $task->comments()->create([
                'user_id' => Auth::id(),
                'comment' => "Task assigned to {$assignedUser->name}",
                'type' => 'assignment',
            ]);
        }

        return redirect()->route('projects.show', $project)->with('success', 'Task berhasil dibuat!');
    }

    /**
     * Update the specified task in storage.
     */
    public function update(Request $request, Project $project, Task $task)
    {
        $this->authorize('update', $task);

        if ($task->project_id !== $project->id) {
            abort(404);
        }

        $validated = $request->validate([
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'assigned_to' => 'nullable|exists:users,id',
            'status' => 'required|in:todo,done,cancelled',
            'priority' => 'required|in:low,medium,high,urgent',
            'due_date' => 'nullable|date',
            'estimated_hours' => 'nullable|numeric|min:0.5|max:999',
        ]);

        if (isset($validated['assigned_to'])) {
            $assignedUser = User::find($validated['assigned_to']);
            if (!$project->assignedUsers()->where('user_id', $assignedUser->id)->exists()) {
                return back()->withErrors(['assigned_to' => 'User yang dipilih bukan anggota project ini.']);
            }
        }

        $oldStatus = $task->status;
        $oldAssignedTo = $task->assigned_to;

        if ($validated['status'] === 'done' && $oldStatus !== 'done') {
            $validated['completed_at'] = now();
        } elseif ($validated['status'] !== 'done' && $oldStatus === 'done') {
            $validated['completed_at'] = null;
        }

        $task->update($validated);

        if ($oldStatus !== $validated['status']) {
            $task->comments()->create([
                'user_id' => Auth::id(),
                'comment' => "Status changed from {$oldStatus} to {$validated['status']}",
                'type' => 'status_change',
            ]);
        }

        if ($oldAssignedTo !== $validated['assigned_to']) {
            if ($validated['assigned_to']) {
                $assignedUser = User::find($validated['assigned_to']);
                $task->comments()->create([
                    'user_id' => Auth::id(),
                    'comment' => "Task reassigned to {$assignedUser->name}",
                    'type' => 'assignment',
                ]);
            } else {
                $task->comments()->create([
                    'user_id' => Auth::id(),
                    'comment' => "Task unassigned",
                    'type' => 'assignment',
                ]);
            }
        }

        return redirect()->route('projects.show', $project)->with('success', 'Task berhasil diperbarui!');
    }

    /**
     * Remove the specified task from storage.
     */
    public function destroy(Project $project, Task $task)
    {
        $this->authorize('delete', $task);

        if ($task->project_id !== $project->id) {
            abort(404);
        }

        DB::transaction(function () use ($task) {
            $task->comments()->delete();
            $task->delete();
        });

        return redirect()->route('projects.show', $project)->with('success', 'Task berhasil dihapus!');
    }

    /**
     * Update dev_note via AJAX for team members.
     */
    public function updateDevNote(Request $request, Task $task)
    {
        $user = Auth::user();

        if ($task->assigned_to !== $user->id) {
            return response()->json(['error' => 'Unauthorized'], 403);
        }

        $validated = $request->validate([
            'dev_note' => 'nullable|string|max:1000'
        ]);

        $task->update([
            'dev_note' => $validated['dev_note']
        ]);

        return response()->json([
            'success' => true,
            'message' => 'Catatan developer berhasil disimpan!'
        ]);
    }
}
