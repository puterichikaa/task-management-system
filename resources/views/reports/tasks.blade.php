@extends('layouts.app')

@section('title', 'Laporan Tugas')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">Laporan Tugas</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Laporan Tugas</li>
                        </ol>
                    </nav>
                </div>
                <div class="btn-group" role="group">
                    <a href="{{ route('reports.tasks.pdf') }}" class="btn btn-primary" target="_blank">
                        <i class="fas fa-file-pdf me-2"></i>Cetak PDF
                    </a>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Laporan</h5>
                </div>
                <div class="card-body">
                    <form action="{{ route('reports.tasks') }}" method="GET" class="row g-3">
                        <div class="col-md-3">
                            <label for="project_id" class="form-label">Project</label>
                            <select name="project_id" id="project_id" class="form-select">
                                <option value="">Semua Project</option>
                                @foreach ($projects as $project)
                                <option value="{{ $project->id }}" {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                    {{ $project->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="todo" {{ request('status') == 'todo' ? 'selected' : '' }}>Todo</option>
                                <option value="done" {{ request('status') == 'done' ? 'selected' : '' }}>Done</option>
                            </select>
                        </div>
                        <div class="col-md-2">
                            <label for="priority" class="form-label">Prioritas</label>
                            <select name="priority" id="priority" class="form-select">
                                <option value="">Semua Prioritas</option>
                                <option value="low" {{ request('priority') == 'low' ? 'selected' : '' }}>Low</option>
                                <option value="medium" {{ request('priority') == 'medium' ? 'selected' : '' }}>Medium</option>
                                <option value="high" {{ request('priority') == 'high' ? 'selected' : '' }}>High</option>
                                <option value="urgent" {{ request('priority') == 'urgent' ? 'selected' : '' }}>Urgent</option>
                            </select>
                        </div>
                        <div class="col-md-3">
                            <label for="assigned_to" class="form-label">Ditugaskan Kepada</label>
                            <select name="assigned_to" id="assigned_to" class="form-select">
                                <option value="">Semua Anggota Tim</option>
                                @foreach ($users as $user)
                                <option value="{{ $user->id }}" {{ request('assigned_to') == $user->id ? 'selected' : '' }}>
                                    {{ $user->name }}
                                </option>
                                @endforeach
                            </select>
                        </div>
                        <div class="col-md-2 d-flex align-items-end">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('reports.tasks') }}" class="btn btn-secondary ms-2">Reset</a>
                        </div>
                    </form>
                </div>
            </div>

            <!-- Tasks Table -->
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Tugas</h5>
                </div>
                <div class="card-body">
                    <div class="table-responsive">
                        <table class="table table-hover table-striped">
                            <thead>
                                <tr>
                                    <th>Judul Tugas</th>
                                    <th>Project</th>
                                    <th>Ditugaskan Kepada</th>
                                    <th>Status</th>
                                    <th>Prioritas</th>
                                    <th>Tenggat Waktu</th>
                                    <th>Tanggal Selesai</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse ($tasks as $task)
                                <tr>
                                    <td>
                                        <a href="{{ route('projects.show', $task->project_id) }}" class="fw-bold text-decoration-none">
                                            {{ $task->title }}
                                        </a>
                                    </td>
                                    <td>{{ $task->project->name }}</td>
                                    <td>{{ $task->assignedUser->name ?? 'Tidak ada' }}</td>
                                    <td>
                                        @if ($task->status === 'todo')
                                            <span class="badge bg-warning">Todo</span>
                                        @elseif ($task->status === 'done')
                                            <span class="badge bg-success">Done</span>
                                        @else
                                            <span class="badge bg-secondary">{{ ucfirst($task->status) }}</span>
                                        @endif
                                    </td>
                                    <td>
                                        @php
                                            $priorityColors = [
                                                'low' => 'success',
                                                'medium' => 'warning',
                                                'high' => 'danger',
                                                'urgent' => 'dark'
                                            ];
                                        @endphp
                                        <span class="badge bg-{{ $priorityColors[$task->priority] ?? 'secondary' }}">
                                            {{ ucfirst($task->priority) }}
                                        </span>
                                    </td>
                                    <td>
                                        @if ($task->due_date)
                                            <span class="{{ $task->due_date->isPast() && $task->status !== 'done' ? 'text-danger' : '' }}">
                                                {{ $task->due_date->format('d M Y') }}
                                            </span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                    <td>
                                        @if ($task->completed_at)
                                            <span class="text-success">{{ $task->completed_at->format('d M Y H:i') }}</span>
                                        @else
                                            <span class="text-muted">-</span>
                                        @endif
                                    </td>
                                </tr>
                                @empty
                                <tr>
                                    <td colspan="7" class="text-center">Tidak ada tugas yang ditemukan</td>
                                </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>
                </div>
            </div>

            <!-- Statistics Cards -->
            <div class="row mt-4">
                <div class="col-md-3">
                    <div class="card bg-primary text-white">
                        <div class="card-body">
                            <h5 class="card-title">Total Tugas</h5>
                            <h2 class="display-4">{{ $tasks->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-success text-white">
                        <div class="card-body">
                            <h5 class="card-title">Tugas Selesai</h5>
                            <h2 class="display-4">{{ $tasksByStatus['done']->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-warning text-dark">
                        <div class="card-body">
                            <h5 class="card-title">Tugas Pending</h5>
                            <h2 class="display-4">{{ $tasksByStatus['todo']->count() }}</h2>
                        </div>
                    </div>
                </div>
                <div class="col-md-3">
                    <div class="card bg-danger text-white">
                        <div class="card-body">
                            <h5 class="card-title">Tugas Terlambat</h5>
                            <h2 class="display-4">
                                {{ $tasks->filter(function ($task) {
                                    return $task->due_date && $task->due_date->isPast() && $task->status !== 'done';
                                })->count() }}
                            </h2>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection