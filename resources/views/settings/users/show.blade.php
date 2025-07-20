@extends('layouts.app')

@section('title', 'Detail User')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user mr-2"></i>
                        Detail User
                    </h3>
                    <div>
                        @can('update', $user)
                            <a href="{{ route('settings.users.edit', $user) }}" class="btn btn-warning">
                                <i class="fas fa-edit mr-1"></i>
                                Edit
                            </a>
                        @endcan
                        <a href="{{ route('settings.users.index') }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-4 text-center mb-4">
                            <div class="avatar-lg bg-primary rounded-circle d-inline-flex align-items-center justify-content-center text-white mb-3">
                                {{ strtoupper(substr($user->name, 0, 1)) }}
                            </div>
                            <h4>{{ $user->name }}</h4>
                            <p class="text-muted">
                                <span class="badge bg-info">{{ $user->role->display_name }}</span>
                                @if($user->is_active)
                                    <span class="badge bg-success">Aktif</span>
                                @else
                                    <span class="badge bg-danger">Nonaktif</span>
                                @endif
                            </p>
                        </div>
                        
                        <div class="col-md-8">
                            <div class="table-responsive">
                                <table class="table table-bordered">
                                    <tbody>
                                        <tr>
                                            <th style="width: 30%">Email</th>
                                            <td>{{ $user->email }}</td>
                                        </tr>
                                        <tr>
                                            <th>Nomor Telepon</th>
                                            <td>{{ $user->phone ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Alamat</th>
                                            <td>{{ $user->address ?? '-' }}</td>
                                        </tr>
                                        <tr>
                                            <th>Tanggal Bergabung</th>
                                            <td>{{ $user->created_at->format('d F Y, H:i') }}</td>
                                        </tr>
                                        <tr>
                                            <th>Terakhir Diperbarui</th>
                                            <td>{{ $user->updated_at->format('d F Y, H:i') }}</td>
                                        </tr>
                                    </tbody>
                                </table>
                            </div>
                        </div>
                    </div>
                    
                    <hr class="my-4">
                    
                    <div class="row">
                        <div class="col-md-6">
                            <h5 class="mb-3">Project yang Dikelola</h5>
                            @if($user->managedProjects->count() > 0)
                                <div class="list-group">
                                    @foreach($user->managedProjects as $project)
                                        <a href="{{ route('projects.show', $project) }}" class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1">{{ $project->name }}</h6>
                                                <small>{{ $project->status }}</small>
                                            </div>
                                            <p class="mb-1 text-muted">{{ Str::limit($project->description, 100) }}</p>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">Tidak ada project yang dikelola.</p>
                            @endif
                        </div>
                        
                        <div class="col-md-6">
                            <h5 class="mb-3">Tugas yang Ditugaskan</h5>
                            @if($user->assignedTasks->count() > 0)
                                <div class="list-group">
                                    @foreach($user->assignedTasks as $task)
                                        <a href="{{ route('projects.show', $task->project_id) }}" class="list-group-item list-group-item-action">
                                            <div class="d-flex w-100 justify-content-between">
                                                <h6 class="mb-1">{{ $task->title }}</h6>
                                                <small class="badge {{ $task->status == 'done' ? 'bg-success' : ($task->status == 'in_progress' ? 'bg-primary' : 'bg-warning') }}">
                                                    {{ $task->status == 'to_do' ? 'To Do' : ($task->status == 'in_progress' ? 'In Progress' : 'Done') }}
                                                </small>
                                            </div>
                                            <p class="mb-1 text-muted">{{ Str::limit($task->description, 100) }}</p>
                                            <small>Project: {{ $task->project->name }}</small>
                                        </a>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">Tidak ada tugas yang ditugaskan.</p>
                            @endif
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.avatar-lg {
    width: 100px;
    height: 100px;
    font-size: 36px;
    font-weight: bold;
}
</style>
@endpush