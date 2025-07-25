@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<div class="container-fluid">
    <!-- Welcome Section -->
    <div class="row mb-4">
        <div class="col-12">
            <div class="card bg-primary text-white">
                <div class="card-body">
                    <div class="row align-items-center">
                        <div class="col">
                            <h4 class="mb-1">Selamat datang, {{ $user->name }}!</h4>
                            <p class="mb-0">
                                @if($team)
                                    <i class="fas fa-users me-2"></i>{{ $team->name }}
                                    @if($role && $role->id !== $team->id)
                                        <span class="ms-3"><i class="fas fa-user-tag me-2"></i>{{ $role->name }}</span>
                                    @endif
                                @elseif($role)
                                    <i class="fas fa-user-tag me-2"></i>{{ $role->name }}
                                @endif
                            </p>
                        </div>
                        <div class="col-auto">
                            <i class="fas fa-tachometer-alt fa-3x opacity-50"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <!-- Stats Cards -->
    <div class="row mb-4">
        @if($user->canManageProjects())
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-project-diagram fa-2x text-primary mb-2"></i>
                        <h5 class="card-title">{{ $total_projects ?? 0 }}</h5>
                        <p class="card-text text-muted">Total Project</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-user-cog fa-2x text-success mb-2"></i>
                        <h5 class="card-title">{{ $managed_projects ?? 0 }}</h5>
                        <p class="card-text text-muted">Project Dikelola</p>
                    </div>
                </div>
            </div>
        @endif
        
        @if($user->isInTeam())
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-tasks fa-2x text-info mb-2"></i>
                        <h5 class="card-title">{{ $pending_tasks ?? 0 }}</h5>
                        <p class="card-text text-muted">Tugas Pending</p>
                    </div>
                </div>
            </div>
            
            <div class="col-md-3 mb-3">
                <div class="card text-center">
                    <div class="card-body">
                        <i class="fas fa-exclamation-triangle fa-2x text-warning mb-2"></i>
                        <h5 class="card-title">{{ $overdue_tasks ?? 0 }}</h5>
                        <p class="card-text text-muted">Tugas Terlambat</p>
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    <!-- Recent Activities -->
    <div class="row">
        @if($user->canManageProjects() && isset($recent_projects))
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-project-diagram me-2"></i>Project Terbaru</h5>
                        <a href="{{ route('projects.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        @forelse($recent_projects as $project)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <h6 class="mb-1">{{ $project->name }}</h6>
                                    <small class="text-muted">{{ $project->created_at->diffForHumans() }}</small>
                                </div>
                                <span class="badge bg-{{ $project->status === 'active' ? 'success' : ($project->status === 'completed' ? 'primary' : 'warning') }}">
                                    {{ ucfirst($project->status) }}
                                </span>
                            </div>
                        @empty
                            <p class="text-muted text-center py-3">Belum ada project</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif
        
        @if($user->isInTeam() && isset($recent_tasks))
            <div class="col-md-6 mb-4">
                <div class="card">
                    <div class="card-header d-flex justify-content-between align-items-center">
                        <h5 class="mb-0"><i class="fas fa-tasks me-2"></i>Tugas Terbaru</h5>
                        <a href="{{ route('tasks.index') }}" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
                    </div>
                    <div class="card-body">
                        @forelse($recent_tasks as $task)
                            <div class="d-flex justify-content-between align-items-center py-2 border-bottom">
                                <div>
                                    <h6 class="mb-1">{{ $task->title }}</h6>
                                    <small class="text-muted">{{ $task->project->name ?? 'No Project' }}</small>
                                </div>
                                <span class="badge bg-{{ $task->status === 'done' ? 'success' : 'danger' }}">
                                    {{ ucfirst(str_replace('_', ' ', $task->status)) }}
                                </span>
                            </div>
                        @empty
                            <p class="text-muted text-center py-3">Belum ada tugas</p>
                        @endforelse
                    </div>
                </div>
            </div>
        @endif
    </div>
    
    <!-- Quick Actions -->
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-bolt me-2"></i>Aksi Cepat</h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        @if($user->hasPermission('create_projects'))
                            <div class="col-md-3 mb-2">
                                <a href="{{ route('projects.create') }}" class="btn btn-outline-primary w-100">
                                    <i class="fas fa-plus me-2"></i>Buat Project
                                </a>
                            </div>
                        @endif
                        
                        @if($user->hasPermission('view_projects'))
                            <div class="col-md-3 mb-2">
                                <a href="{{ route('projects.index') }}" class="btn btn-outline-info w-100">
                                    <i class="fas fa-eye me-2"></i>Lihat Project
                                </a>
                            </div>
                        @endif
                        
                        @if($user->isInTeam())
                            <div class="col-md-3 mb-2">
                                <a href="{{ route('tasks.index') }}" class="btn btn-outline-success w-100">
                                    <i class="fas fa-tasks me-2"></i>Tugas Saya
                                </a>
                            </div>
                        @endif
                        
                        @if($user->isManager())
                            <div class="col-md-3 mb-2">
                                <a href="{{ route('reports.projects') }}" class="btn btn-outline-secondary w-100">
                                    <i class="fas fa-chart-bar me-2"></i>Laporan
                                </a>
                            </div>
                        @endif
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection