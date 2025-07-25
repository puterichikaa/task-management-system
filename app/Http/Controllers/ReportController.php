<?php

namespace App\Http\Controllers;

use App\Models\Project;
use App\Models\Task;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\View;

class ReportController extends Controller
{
    /**
     * Menampilkan halaman laporan project
     */
    public function projectReport()
    {
        $user = Auth::user();

        // Hanya manager yang bisa mengakses laporan
        if (!$user->role || $user->role->role_type !== 'manager') {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk manager.');
        }

        // Query berdasarkan role
        $query = Project::with(['creator', 'projectManager', 'assignedUsers']);

        if ($user->role->name === 'Project Manager') {
            // Project Manager hanya bisa melihat project yang dia kelola atau buat
            $query->where(function ($q) use ($user) {
                $q->where('project_manager_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }
        // Manager Operasional bisa melihat semua project

        $projects = $query->latest()->get();

        // Hitung statistik untuk setiap project
        foreach ($projects as $project) {
            $tasks = $project->tasks;
            $project->stats = [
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
        }

        return view('reports.projects', compact('projects'));
    }

    /**
     * Menampilkan laporan tugas
     */
    public function taskReport()
    {
        $user = Auth::user();

        // Hanya manager yang bisa mengakses laporan
        if (!$user->role || $user->role->role_type !== 'manager') {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk manager.');
        }

        // Query berdasarkan role
        $query = Task::with(['project', 'assignedUser', 'assignedByUser']);

        if ($user->role->name === 'Project Manager') {
            // Project Manager hanya bisa melihat tugas dari project yang dia kelola
            $query->whereHas('project', function ($q) use ($user) {
                $q->where('project_manager_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }
        // Manager Operasional bisa melihat semua tugas

        $tasks = $query->latest()->get();

        // Kelompokkan tugas berdasarkan status
        $tasksByStatus = [
            'todo' => $tasks->where('status', 'todo'),
            'done' => $tasks->where('status', 'done'),
        ];

        // Kelompokkan tugas berdasarkan prioritas
        $tasksByPriority = [
            'urgent' => $tasks->where('priority', 'urgent'),
            'high' => $tasks->where('priority', 'high'),
            'medium' => $tasks->where('priority', 'medium'),
            'low' => $tasks->where('priority', 'low'),
        ];

        // Kelompokkan tugas berdasarkan project
        $tasksByProject = $tasks->groupBy('project_id');

        // Kelompokkan tugas berdasarkan user yang ditugaskan
        $tasksByUser = $tasks->groupBy('assigned_to');

        // Ambil semua project dan user untuk filter
        $projects = Project::all();
        $users = User::whereHas('role', function ($q) {
            $q->where('role_type', 'team');
        })->get();

        return view('reports.tasks', compact(
            'tasks',
            'tasksByStatus',
            'tasksByPriority',
            'tasksByProject',
            'tasksByUser',
            'projects',
            'users'
        ));
    }

    /**
     * Menghasilkan PDF laporan project
     */
    public function generateProjectPdf(Request $request)
    {
        $user = Auth::user();

        // Hanya manager yang bisa mengakses laporan
        if (!$user->role || $user->role->role_type !== 'manager') {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk manager.');
        }

        // Query berdasarkan role dan filter
        $query = Project::with(['creator', 'projectManager', 'assignedUsers', 'tasks']);

        if ($user->role->name === 'Project Manager') {
            // Project Manager hanya bisa melihat project yang dia kelola atau buat
            $query->where(function ($q) use ($user) {
                $q->where('project_manager_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        // Filter berdasarkan status jika ada
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan prioritas jika ada
        if ($request->has('priority') && $request->priority) {
            $query->where('priority', $request->priority);
        }

        $projects = $query->latest()->get();

        // Hitung statistik untuk setiap project
        foreach ($projects as $project) {
            $tasks = $project->tasks;
            $project->stats = [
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
        }

        // Buat view untuk PDF
        $html = View::make('reports.pdf.projects', compact('projects', 'user'))->render();

        // Gunakan library PDF (misalnya Dompdf)
        // Catatan: Anda perlu menginstal package dompdf terlebih dahulu
        // composer require barryvdh/laravel-dompdf

        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        return $pdf->download('laporan-project-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Menghasilkan PDF laporan tugas
     */
    public function generateTaskPdf(Request $request)
    {
        $user = Auth::user();

        // Hanya manager yang bisa mengakses laporan
        if (!$user->role || $user->role->role_type !== 'manager') {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk manager.');
        }

        // Query berdasarkan role dan filter
        $query = Task::with(['project', 'assignedUser', 'assignedByUser']);

        if ($user->role->name === 'Project Manager') {
            // Project Manager hanya bisa melihat tugas dari project yang dia kelola
            $query->whereHas('project', function ($q) use ($user) {
                $q->where('project_manager_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        // Filter berdasarkan project jika ada
        if ($request->has('project_id') && $request->project_id) {
            $query->where('project_id', $request->project_id);
        }

        // Filter berdasarkan status jika ada
        if ($request->has('status') && $request->status) {
            $query->where('status', $request->status);
        }

        // Filter berdasarkan prioritas jika ada
        if ($request->has('priority') && $request->priority) {
            $query->where('priority', $request->priority);
        }

        // Filter berdasarkan user yang ditugaskan jika ada
        if ($request->has('assigned_to') && $request->assigned_to) {
            $query->where('assigned_to', $request->assigned_to);
        }

        $tasks = $query->latest()->get();

        // Buat view untuk PDF
        $html = View::make('reports.pdf.tasks', compact('tasks', 'user'))->render();

        // Gunakan library PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        return $pdf->download('laporan-tugas-' . now()->format('Y-m-d') . '.pdf');
    }

    /**
     * Menghasilkan PDF laporan project terpilih dengan tugas per user
     */
    public function generateSelectedProjectsPdf(Request $request)
    {
        $user = Auth::user();

        // Hanya manager yang bisa mengakses laporan
        if (!$user->role || $user->role->role_type !== 'manager') {
            abort(403, 'Akses ditolak. Halaman ini hanya untuk manager.');
        }

        // Validasi input
        $request->validate([
            'project_ids' => 'required|array|min:1',
            'project_ids.*' => 'exists:projects,id'
        ], [
            'project_ids.required' => 'Silakan pilih minimal satu project untuk diekspor.',
            'project_ids.min' => 'Silakan pilih minimal satu project untuk diekspor.',
            'project_ids.*.exists' => 'Project yang dipilih tidak valid.'
        ]);

        $projectIds = $request->project_ids;

        // Query berdasarkan role dan project yang dipilih
        $query = Project::with([
            'creator',
            'projectManager',
            'assignedUsers',
            'tasks.assignedUser',
            'tasks.assignedByUser'
        ])->whereIn('id', $projectIds);

        if ($user->role->name === 'Project Manager') {
            // Project Manager hanya bisa melihat project yang dia kelola atau buat
            $query->where(function ($q) use ($user) {
                $q->where('project_manager_id', $user->id)
                    ->orWhere('created_by', $user->id);
            });
        }

        $projects = $query->latest()->get();

        // Cek apakah ada project yang tidak bisa diakses
        if ($projects->count() !== count($projectIds)) {
            return redirect()->back()->with('error', 'Beberapa project yang dipilih tidak dapat diakses.');
        }

        // Hitung statistik untuk setiap project dan kelompokkan tugas per user
        foreach ($projects as $project) {
            $tasks = $project->tasks;

            // Statistik project
            $project->stats = [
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

            // Kelompokkan tugas berdasarkan user yang ditugaskan
            $project->tasksByUser = $tasks->groupBy('assigned_to');
        }

        // Buat view untuk PDF
        $html = View::make('reports.pdf.projects_with_tasks', compact('projects', 'user'))->render();

        // Gunakan library PDF
        $pdf = \Barryvdh\DomPDF\Facade\Pdf::loadHTML($html);
        
        $filename = 'laporan-project-terpilih-' . count($projectIds) . '-projects-' . now()->format('Y-m-d') . '.pdf';
        
        return $pdf->download($filename);
    }
}
