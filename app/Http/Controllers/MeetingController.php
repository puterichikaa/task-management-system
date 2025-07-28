<?php

namespace App\Http\Controllers;

use App\Models\Meeting;
use App\Models\Project;
use App\Models\Task;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Carbon\Carbon;

class MeetingController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth');
        $this->middleware('permission:view_meetings');
    }

    /**
     * Display a listing of meetings.
     */
    public function index(Request $request)
    {
        $query = Meeting::with(['project', 'creator'])
            ->forProjectManager(Auth::id())
            ->orderBy('meeting_date', 'desc');

        // Filter by project
        if ($request->filled('project_id')) {
            $query->where('project_id', $request->project_id);
        }

        // Filter by status
        if ($request->filled('status')) {
            $query->where('status', $request->status);
        }

        // Filter by date range
        if ($request->filled('start_date')) {
            $query->whereDate('meeting_date', '>=', $request->start_date);
        }
        if ($request->filled('end_date')) {
            $query->whereDate('meeting_date', '<=', $request->end_date);
        }

        $meetings = $query->paginate(15)->withQueryString();

        // Get projects for filter dropdown
        $projects = Project::where(function ($q) {
            $q->Where('created_by', Auth::id());
        })->orderBy('name')->get();

        return view('meetings.index', compact('meetings', 'projects'));
    }

    /**
     * Show the form for creating a new meeting.
     */
    public function create(Request $request)
    {
        $this->authorize('create', Meeting::class);

        // Get projects managed by current user
        $projects = Project::where(function ($q) {
            $q->Where('created_by', Auth::id());
        })->orderBy('name')->get();

        $selectedProject = null;
        $tasks = collect();

        if ($request->filled('project_id')) {
            $selectedProject = $projects->find($request->project_id);
            if ($selectedProject) {
                $tasks = $selectedProject->tasks()->orderBy('title')->get();
            }
        }

        return view('meetings.create', compact('projects', 'selectedProject', 'tasks'));
    }

    /**
     * Store a newly created meeting.
     */
    public function store(Request $request)
    {
        $this->authorize('create', Meeting::class);

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'meeting_date' => 'required|date|after:now',
            'meeting_period' => 'required|integer|min:1',
            'agenda' => 'nullable|string',
            'task_ids' => 'nullable|array',
            'task_ids.*' => 'exists:tasks,id'
        ]);

        // Verify user can manage this project
        $project = Project::findOrFail($validated['project_id']);
        if ($project->created_by !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $validated['created_by'] = Auth::id();
        $meeting = Meeting::create($validated);

        // Attach selected tasks
        if (!empty($validated['task_ids'])) {
            $meeting->tasks()->attach($validated['task_ids']);
        }

        return redirect()->route('meetings.index')
            ->with('success', 'Rapat berhasil dibuat.');
    }

    /**
     * Display the specified meeting.
     */
    public function show(Meeting $meeting)
    {
        $this->authorize('view', $meeting);

        $meeting->load(['project', 'creator', 'tasks']);

        return view('meetings.show', compact('meeting'));
    }

    /**
     * Show the form for editing the specified meeting.
     */
    public function edit(Meeting $meeting)
    {
        $this->authorize('update', $meeting);

        $projects = Project::where(function ($q) {
            $q->where('created_by', Auth::id());
        })->orderBy('name')->get();

        $tasks = $meeting->project->tasks()->orderBy('title')->get();
        $selectedTaskIds = $meeting->tasks->pluck('id')->toArray();

        return view('meetings.edit', compact('meeting', 'projects', 'tasks', 'selectedTaskIds'));
    }

    /**
     * Update the specified meeting.
     */
    public function update(Request $request, Meeting $meeting)
    {
        $this->authorize('update', $meeting);

        $validated = $request->validate([
            'project_id' => 'required|exists:projects,id',
            'title' => 'required|string|max:255',
            'description' => 'nullable|string',
            'meeting_date' => 'required|date',
            'meeting_period' => 'required|integer|min:1',
            'agenda' => 'nullable|string',
            'minutes' => 'nullable|string',
            'status' => 'required|in:scheduled,ongoing,completed,cancelled',
            'task_ids' => 'nullable|array',
            'task_ids.*' => 'exists:tasks,id'
        ]);

        // Verify user can manage this project
        $project = Project::findOrFail($validated['project_id']);
        if ($project->created_by !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $meeting->update($validated);

        // Sync selected tasks
        if (isset($validated['task_ids'])) {
            $meeting->tasks()->sync($validated['task_ids']);
        } else {
            $meeting->tasks()->detach();
        }

        return redirect()->route('meetings.index')
            ->with('success', 'Rapat berhasil diperbarui.');
    }

    /**
     * Remove the specified meeting.
     */
    public function destroy(Meeting $meeting)
    {
        $this->authorize('delete', $meeting);

        $meeting->delete();

        return redirect()->route('meetings.index')
            ->with('success', 'Rapat berhasil dihapus.');
    }

    /**
     * Get tasks for a specific project (AJAX)
     */
    public function getProjectTasks(Project $project)
    {
        // Verify user can access this project
        if ($project->created_by !== Auth::id()) {
            abort(403, 'Unauthorized');
        }

        $tasks = $project->tasks()->orderBy('title')->get(['id', 'title', 'status']);

        return response()->json($tasks);
    }
}
