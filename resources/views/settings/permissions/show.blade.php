@extends('layouts.app')

@section('title', 'Detail Akses')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">{{ $permission->display_name }}</h3>
                    <div>
                        @can('update', $permission)
                            @if(!$permission->is_system)
                                <a href="{{ route('settings.permissions.edit', $permission) }}" 
                                   class="btn btn-sm btn-warning">
                                    <i class="fas fa-edit"></i> Edit
                                </a>
                            @endif
                        @endcan
                        <a href="{{ route('settings.permissions.index') }}" class="btn btn-sm btn-secondary">
                            <i class="fas fa-arrow-left"></i> Kembali
                        </a>
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Informasi Akses</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>Nama:</strong></td>
                                    <td>{{ $permission->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Tampilan:</strong></td>
                                    <td>{{ $permission->display_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Deskripsi:</strong></td>
                                    <td>{{ $permission->description ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Grup:</strong></td>
                                    <td>
                                        <span class="badge bg-info">{{ ucfirst($permission->group) }}</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
                                    <td>
                                        @if($permission->is_system)
                                            <span class="badge bg-warning">
                                                <i class="fas fa-shield-alt"></i> Sistem
                                            </span>
                                        @else
                                            <span class="badge bg-success">
                                                <i class="fas fa-user-cog"></i> Custom
                                            </span>
                                        @endif
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Dibuat:</strong></td>
                                    <td>{{ $permission->created_at->format('d F Y, H:i') }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Diperbarui:</strong></td>
                                    <td>{{ $permission->updated_at->format('d F Y, H:i') }}</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h5>Statistik</h5>
                            <div class="row">
                                <div class="col-6">
                                    <div class="card bg-primary text-white">
                                        <div class="card-body text-center">
                                            <h3 class="mb-0">{{ $rolesWithPermission->count() }}</h3>
                                            <small>Role yang Memiliki</small>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-6">
                                    <div class="card bg-success text-white">
                                        <div class="card-body text-center">
                                            <h3 class="mb-0">{{ $rolesWithPermission->sum(function($role) { return $role->users->count(); }) }}</h3>
                                            <small>Total User</small>
                                        </div>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                    
                    @if($rolesWithPermission->count() > 0)
                        <hr>
                        <h5>Role yang Memiliki Akses Ini</h5>
                        <div class="row">
                            @foreach($rolesWithPermission as $role)
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div class="card-header bg-light d-flex justify-content-between align-items-center">
                                            <h6 class="mb-0">
                                                <i class="fas fa-user-tag mr-2"></i>
                                                {{ $role->display_name }}
                                                @if($role->is_system)
                                                    <span class="badge bg-warning ml-1">Sistem</span>
                                                @endif
                                            </h6>
                                            <span class="badge bg-primary">{{ $role->users->count() }} user</span>
                                        </div>
                                        <div class="card-body">
                                            <p class="text-muted mb-2">{{ $role->description ?? 'Tidak ada deskripsi' }}</p>
                                            
                                            @if($role->users->count() > 0)
                                                <h6 class="mb-2">Users:</h6>
                                                <div class="d-flex flex-wrap">
                                                    @foreach($role->users->take(5) as $user)
                                                        <span class="badge bg-secondary mr-1 mb-1">{{ $user->name }}</span>
                                                    @endforeach
                                                    @if($role->users->count() > 5)
                                                        <span class="badge bg-light mr-1 mb-1">+{{ $role->users->count() - 5 }} lainnya</span>
                                                    @endif
                                                </div>
                                            @else
                                                <small class="text-muted">Belum ada user yang memiliki role ini</small>
                                            @endif
                                            
                                            <div class="mt-2">
                                                <a href="{{ route('settings.roles.show', $role) }}" 
                                                   class="btn btn-sm btn-outline-primary">
                                                    <i class="fas fa-eye"></i> Lihat Detail
                                                </a>
                                            </div>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <hr>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Permission ini belum diberikan kepada role manapun.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection