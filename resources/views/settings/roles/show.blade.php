@extends('layouts.app')

@section('title', 'Detail Role')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-end align-items-center">
                    <div>
                        @can('update', $role)
                            <a href="{{ route('settings.roles.edit', $role) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit mr-1"></i>
                                Edit
                            </a>
                            <a href="{{ route('settings.roles.permissions', $role) }}" class="btn btn-info btn-sm">
                                <i class="fas fa-key mr-1"></i>
                                Kelola Permissions
                            </a>
                        @endcan
                        <a href="{{ route('settings.roles.index') }}" class="btn btn-secondary btn-sm">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Kembali
                        </a>
                    </div>
                </div>
                
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Informasi Role</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>Nama:</strong></td>
                                    <td>{{ $role->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Nama Tampilan:</strong></td>
                                    <td>{{ $role->display_name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Deskripsi:</strong></td>
                                    <td>{{ $role->description ?? '-' }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah User:</strong></td>
                                    <td>
                                        <span class="badge badge-primary">{{ $role->users->count() }} user</span>
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Jumlah Permission:</strong></td>
                                    <td>
                                        <span class="badge badge-info">{{ $role->permissions->count() }} permission</span>
                                    </td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h5>Users dengan Role Ini</h5>
                            @if($role->users->count() > 0)
                                <div class="list-group">
                                    @foreach($role->users as $user)
                                        <div class="list-group-item d-flex justify-content-between align-items-center">
                                            <div>
                                                <strong>{{ $user->name }}</strong>
                                                <br>
                                                <small class="text-muted">{{ $user->email }}</small>
                                            </div>
                                            <span class="badge badge-{{ $user->is_active ? 'success' : 'secondary' }}">
                                                {{ $user->is_active ? 'Aktif' : 'Tidak Aktif' }}
                                            </span>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <div class="alert alert-info">
                                    <i class="fas fa-info-circle mr-2"></i>
                                    Belum ada user yang memiliki role ini.
                                </div>
                            @endif
                        </div>
                    </div>
                    
                    @if($permissionsByGroup->count() > 0)
                        <hr>
                        <h5>Permissions</h5>
                        <div class="row">
                            @foreach($permissionsByGroup as $group => $permissions)
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div class="card-header bg-light">
                                            <h6 class="mb-0">
                                                <i class="fas fa-folder mr-2"></i>
                                                {{ ucfirst($group) }}
                                            </h6>
                                        </div>
                                        <div class="card-body">
                                            @foreach($permissions as $permission)
                                                <span class="badge text-bg-success mr-1 mb-1">
                                                    {{ $permission->display_name }}
                                                </span>
                                            @endforeach
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    @else
                        <hr>
                        <div class="alert alert-warning">
                            <i class="fas fa-exclamation-triangle mr-2"></i>
                            Role ini belum memiliki permission apapun.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection