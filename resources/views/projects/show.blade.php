@extends('layouts.app')

@section('title', 'Detail Project')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <h1 class="h3 mb-1">{{ $project->name }}</h1>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('projects.index') }}">Project</a></li>
                            <li class="breadcrumb-item active">{{ $project->name }}</li>
                        </ol>
                    </nav>
                </div>
                <div class="btn-group" role="group">
                    @can('update', $project)
                        <a href="{{ route('projects.edit', $project) }}" class="btn btn-warning">
                            <i class="fas fa-edit me-2"></i>Edit Project
                        </a>
                    @endcan
                    @can('delete', $project)
                        <form action="{{ route('projects.destroy', $project) }}" method="POST" class="d-inline"
                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus project ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-danger">
                                <i class="fas fa-trash me-2"></i>Hapus
                            </button>
                        </form>
                    @endcan
                </div>
            </div>

            <div class="row">
                <!-- Project Info Card -->
                <div class="col-lg-8">
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-info-circle me-2"></i>Informasi Project</h5>
                        </div>
                        <div class="card-body">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Nama Project</label>
                                        <p class="mb-0">{{ $project->name }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Status</label>
                                        <div>
                                            @php
                                                $statusColors = [
                                                    'planning' => 'secondary',
                                                    'active' => 'primary',
                                                    'on_hold' => 'warning',
                                                    'completed' => 'success',
                                                    'cancelled' => 'danger'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $statusColors[$project->status] ?? 'secondary' }} fs-6">
                                                {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                                            </span>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Prioritas</label>
                                        <div>
                                            @php
                                                $priorityColors = [
                                                    'low' => 'success',
                                                    'medium' => 'warning',
                                                    'high' => 'danger',
                                                    'urgent' => 'dark'
                                                ];
                                            @endphp
                                            <span class="badge bg-{{ $priorityColors[$project->priority] ?? 'secondary' }} fs-6">
                                                {{ ucfirst($project->priority) }}
                                            </span>
                                        </div>
                                    </div>
                                    @if($project->budget)
                                        <div class="mb-3">
                                            <label class="form-label fw-bold">Budget</label>
                                            <p class="mb-0">Rp {{ number_format($project->budget, 0, ',', '.') }}</p>
                                        </div>
                                    @endif
                                </div>
                                <div class="col-md-6">
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Project Manager</label>
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-medium">{{ $project->projectManager->name ?? 'N/A' }}</div>
                                                <small class="text-muted">{{ $project->projectManager->email ?? '' }}</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tanggal Mulai</label>
                                        <p class="mb-0">{{ $project->start_date->format('d M Y') }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Tanggal Selesai</label>
                                        <p class="mb-0">{{ $project->end_date->format('d M Y') }}</p>
                                    </div>
                                    <div class="mb-3">
                                        <label class="form-label fw-bold">Dibuat Oleh</label>
                                        <p class="mb-0">{{ $project->creator->name ?? 'N/A' }}</p>
                                        <small class="text-muted">{{ $project->created_at->format('d M Y H:i') }}</small>
                                    </div>
                                </div>
                            </div>
                            @if($project->description)
                                <div class="mt-3">
                                    <label class="form-label fw-bold">Deskripsi</label>
                                    <p class="mb-0">{{ $project->description }}</p>
                                </div>
                            @endif
                        </div>
                    </div>

                    <!-- Tasks Section -->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Daftar Tugas</h5>
                            @can('create', [App\Models\Task::class, $project])
                                <a href="{{ route('projects.tasks.create', $project) }}" class="btn btn-sm btn-primary">
                                    <i class="fas fa-plus me-1"></i>Tambah Tugas
                                </a>
                            @endcan
                        </div>
                        <div class="card-body">
                            @if($project->tasks->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>Tugas</th>
                                                <th>Assigned To</th>
                                                <th>Status</th>
                                                <th>Prioritas</th>
                                                <th>Due Date</th>
                                                <th>Aksi</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($tasks as $task)
                                                <tr>
                                                    <td>
                                                        <div>
                                                            <strong>{{ $task->title }}</strong>
                                                            @if($task->description)
                                                                <br><small class="text-muted">{{ Str::limit($task->description, 50) }}</small>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @if($task->assignedUser)
                                                            <div class="d-flex align-items-center">
                                                                <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                                    <i class="fas fa-user text-white"></i>
                                                                </div>
                                                                <div>
                                                                    <div class="fw-medium">{{ $task->assignedUser->name }}</div>
                                                                    <small class="text-muted">{{ $task->assignedUser->role->name ?? 'N/A' }}</small>
                                                                </div>
                                                            </div>
                                                        @else
                                                            <span class="text-muted">Belum ditugaskan</span>
                                                        @endif
                                                    </td>
                                                    <td>
                                                        @php
                                                            $statusColors = [
                                                                'todo' => 'secondary',
                                                                'in_progress' => 'primary',
                                                                'review' => 'warning',
                                                                'done' => 'success'
                                                            ];
                                                            $statusLabels = [
                                                                'todo' => 'To Do',
                                                                'in_progress' => 'In Progress',
                                                                'review' => 'Review',
                                                                'done' => 'Done'
                                                            ];
                                                        @endphp
                                                        <span class="badge bg-{{ $statusColors[$task->status] ?? 'secondary' }}">
                                                            {{ $statusLabels[$task->status] ?? $task->status }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $priorityColors = [
                                                                'low' => 'success',
                                                                'medium' => 'warning',
                                                                'high' => 'danger',
                                                                'urgent' => 'dark'
                                                            ];
                                                            $priorityLabels = [
                                                                'low' => 'Rendah',
                                                                'medium' => 'Sedang',
                                                                'high' => 'Tinggi',
                                                                'urgent' => 'Urgent'
                                                            ];
                                                        @endphp
                                                        <span class="badge bg-{{ $priorityColors[$task->priority] ?? 'secondary' }}">
                                                            {{ ucfirst($task->priority) }}
                                                        </span>
                                                    </td>
                                                    <td>{{ $task->due_date ? $task->due_date->format('d M Y') : 'N/A' }}</td>
                                                    <td>
                                                        @can('update', $task)
                                                            <a href="{{ route('projects.tasks.edit', [$project, $task]) }}" class="btn btn-sm btn-warning">
                                                                <i class="fas fa-edit"></i>
                                                            </a>
                                                        @endcan
                                                        @can('delete', $task)
                                                            <form action="{{ route('projects.tasks.destroy', [$project, $task]) }}" method="POST" class="d-inline" onsubmit="return confirm('Yakin ingin menghapus tugas ini?')">
                                                                @csrf
                                                                @method('DELETE')
                                                                <button type="submit" class="btn btn-sm btn-danger">
                                                                    <i class="fas fa-trash"></i>
                                                                </button>
                                                            </form>
                                                        @endcan
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                                    <h6 class="text-muted">Belum ada tugas</h6>
                                    <p class="text-muted">Mulai dengan menambahkan tugas pertama untuk project ini.</p>
                                    @can('create', [App\Models\Task::class, $project])
                                        <button class="btn btn-primary" data-bs-toggle="modal" data-bs-target="#createTaskModal">
                                            <i class="fas fa-plus me-2"></i>Tambah Task Pertama
                                        </button>
                                    @endcan
                                </div>
                            @endif
                        </div>
                    </div>
                </div>

                <!-- Sidebar -->
                <div class="col-lg-4">
                    <!-- Progress Card -->
                    <div class="card mb-4">
                        <div class="card-header">
                            <h5 class="mb-0"><i class="fas fa-chart-pie me-2"></i>Progress Project</h5>
                        </div>
                        <div class="card-body">
                            <div class="text-center mb-3">
                                <div class="progress mx-auto" style="width: 120px; height: 120px; border-radius: 50%; position: relative;">
                                    <div class="progress-bar" role="progressbar" 
                                         style="width: {{ $stats['completion_percentage'] }}%" 
                                         aria-valuenow="{{ $stats['completion_percentage'] }}" 
                                         aria-valuemin="0" 
                                         aria-valuemax="100">
                                    </div>
                                    <div class="position-absolute top-50 start-50 translate-middle">
                                        <h4 class="mb-0">{{ $stats['completion_percentage'] }}%</h4>
                                        <small class="text-muted">Selesai</small>
                                    </div>
                                </div>
                            </div>
                            
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h5 class="text-primary mb-0">{{ $stats['total_tasks'] }}</h5>
                                        <small class="text-muted">Total Tugas</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h5 class="text-success mb-0">{{ $stats['completed_tasks'] }}</h5>
                                    <small class="text-muted">Selesai</small>
                                </div>
                            </div>
                            
                            <hr>
                            
                            <div class="row text-center">
                                <div class="col-6">
                                    <div class="border-end">
                                        <h6 class="text-warning mb-0">{{ $stats['pending_tasks'] }}</h6>
                                        <small class="text-muted">Pending</small>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <h6 class="text-danger mb-0">{{ $stats['overdue_tasks'] }}</h6>
                                    <small class="text-muted">Terlambat</small>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Team Members Card -->
                    <div class="card">
                        <div class="card-header d-flex justify-content-between align-items-center">
                            <h5 class="mb-0"><i class="fas fa-users me-2"></i>Tim Project</h5>
                            @if(Auth::user()->canAssignProjectUsers() && $project->canBeManaged(Auth::user()))
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#assignUserModal">
                                    <i class="fas fa-plus"></i>
                                </button>
                            @endif
                        </div>
                        <div class="card-body">
                            @if($project->assignedUsers->count() > 0)
                                @foreach($project->assignedUsers as $user)
                                    <div class="d-flex align-items-center justify-content-between mb-3">
                                        <div class="d-flex align-items-center">
                                            <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-3">
                                                <i class="fas fa-user text-white"></i>
                                            </div>
                                            <div>
                                                <div class="fw-medium">{{ $user->name }}</div>
                                                <small class="text-muted">{{ $user->role->name ?? 'N/A' }}</small>
                                            </div>
                                        </div>
                                        @if(Auth::user()->canAssignProjectUsers() && $project->canBeManaged(Auth::user()))
                                            <form action="{{ route('projects.remove-user', $project) }}" method="POST" class="d-inline">
                                                @method('DELETE')
                                                @csrf
                                                <input type="hidden" name="user_id" value="{{ $user->id }}">
                                                <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                        onclick="return confirm('Hapus {{ $user->name }} dari project?')">
                                                    <i class="fas fa-times"></i>
                                                </button>
                                            </form>
                                        @endif
                                    </div>
                                @endforeach
                            @else
                                <div class="text-center py-3">
                                    <i class="fas fa-users fa-2x text-muted mb-2"></i>
                                    <p class="text-muted mb-0">Belum ada anggota tim</p>
                                </div>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Assign User Modal -->
@if(Auth::user()->canAssignProjectUsers() && $project->canBeManaged(Auth::user()) && $availableUsers->count() > 0)
<div class="modal fade" id="assignUserModal" tabindex="-1">
    <div class="modal-dialog">
        <div class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Tugaskan Anggota Tim</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal"></button>
            </div>
            <form action="{{ route('projects.assign-user', $project) }}" method="POST">
                @csrf
                <div class="modal-body">
                    <div class="mb-3">
                        <label for="user_id" class="form-label">Pilih Anggota Tim</label>
                        <select name="user_id" id="user_id" class="form-select" required>
                            <option value="">-- Pilih Anggota --</option>
                            @foreach($availableUsers as $user)
                                <option value="{{ $user->id }}">{{ $user->name }} ({{ $user->role->name ?? 'N/A' }})</option>
                            @endforeach
                        </select>
                    </div>
                </div>
                <div class="modal-footer">
                    <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Batal</button>
                    <button type="submit" class="btn btn-primary">Tugaskan</button>
                </div>
            </form>
        </div>
    </div>
</div>
@endif

@endsection

@push('styles')
<style>
.avatar-sm {
    width: 32px;
    height: 32px;
    font-size: 14px;
}

.progress {
    background-color: #e9ecef;
}

.progress-bar {
    background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
}

.card {
    transition: all 0.3s ease;
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0, 0, 0, 0.15);
}
</style>
@endpush