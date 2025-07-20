@extends('layouts.app')

@section('title', 'Projects')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="d-flex justify-content-between align-items-center mb-4">
                <h1 class="h3 mb-0">Manajemen Project</h1>
                @can('create', App\Models\Project::class)
                    <a href="{{ route('projects.create') }}" class="btn btn-primary">
                        <i class="fas fa-plus me-2"></i>Tambah Project
                    </a>
                @endcan
            </div>
            
            <div class="card">
                <div class="card-body">
                    @if($projects->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-hover">
                                <thead>
                                    <tr>
                                        <th>Nama Project</th>
                                        <th>Project Manager</th>
                                        <th>Status</th>
                                        <th>Prioritas</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Tanggal Selesai</th>
                                        <th>Progress</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($projects as $project)
                                        <tr>
                                            <td>
                                                <div>
                                                    <strong>{{ $project->name }}</strong>
                                                    @if($project->description)
                                                        <br><small class="text-muted">{{ Str::limit($project->description, 50) }}</small>
                                                    @endif
                                                </div>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center">
                                                    <div class="avatar-sm bg-primary rounded-circle d-flex align-items-center justify-content-center me-2">
                                                        <i class="fas fa-user text-white"></i>
                                                    </div>
                                                    <div>
                                                        <div class="fw-medium">{{ $project->projectManager->name ?? 'N/A' }}</div>
                                                        <small class="text-muted">{{ $project->projectManager->team->name ?? '' }}</small>
                                                    </div>
                                                </div>
                                            </td>
                                            <td>
                                                @php
                                                    $statusColors = [
                                                        'planning' => 'secondary',
                                                        'active' => 'primary',
                                                        'on_hold' => 'warning',
                                                        'completed' => 'success',
                                                        'cancelled' => 'danger'
                                                    ];
                                                @endphp
                                                <span class="badge bg-{{ $statusColors[$project->status] ?? 'secondary' }}">
                                                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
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
                                                @endphp
                                                <span class="badge bg-{{ $priorityColors[$project->priority] ?? 'secondary' }}">
                                                    {{ ucfirst($project->priority) }}
                                                </span>
                                            </td>
                                            <td>{{ $project->start_date->format('d M Y') }}</td>
                                            <td>{{ $project->end_date->format('d M Y') }}</td>
                                            <td>
                                                @php
                                                    $percentage = $project->completion_percentage;
                                                @endphp
                                                <div class="progress" style="height: 8px;">
                                                    <div class="progress-bar" role="progressbar" 
                                                         style="width: {{ $percentage }}%" 
                                                         aria-valuenow="{{ $percentage }}" 
                                                         aria-valuemin="0" 
                                                         aria-valuemax="100">
                                                    </div>
                                                </div>
                                                <small class="text-muted">{{ $percentage }}%</small>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    @can('view', $project)
                                                        <a href="{{ route('projects.show', $project) }}" 
                                                           class="btn btn-sm btn-outline-primary" 
                                                           title="Lihat Detail">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @endcan
                                                    
                                                    @can('update', $project)
                                                        <a href="{{ route('projects.edit', $project) }}" 
                                                           class="btn btn-sm btn-outline-warning" 
                                                           title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endcan
                                                    
                                                    @can('delete', $project)
                                                        <form action="{{ route('projects.destroy', $project) }}" 
                                                              method="POST" 
                                                              class="d-inline"
                                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus project ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" 
                                                                    class="btn btn-sm btn-outline-danger" 
                                                                    title="Hapus">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        <div class="d-flex justify-content-center mt-4">
                            {{ $projects->links() }}
                        </div>
                    @else
                        <div class="text-center py-5">
                            <i class="fas fa-project-diagram fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada project</h5>
                            <p class="text-muted">Mulai dengan membuat project pertama Anda.</p>
                            @can('create', App\Models\Project::class)
                                <a href="{{ route('projects.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus me-2"></i>Tambah Project
                                </a>
                            @endcan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection