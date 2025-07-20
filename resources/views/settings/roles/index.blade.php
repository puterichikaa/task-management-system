@extends('layouts.app')

@section('title', 'Manajemen Role')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">
                        <i class="fas fa-user-tag mr-2"></i>
                        Manajemen Role
                    </h3>
                    @can('create', App\Models\Role::class)
                        <a href="{{ route('settings.roles.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus mr-1"></i>
                            Tambah Role
                        </a>
                    @endcan
                </div>
                
                <div class="card-body">
                    <!-- Filter Form -->
                    <form method="GET" class="mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <input type="text" name="search" class="form-control" placeholder="Cari nama role..." value="{{ request('search') }}">
                            </div>
                            <div class="col-md-3">
                                <button type="submit" class="btn btn-secondary">
                                    <i class="fas fa-search mr-1"></i>
                                    Cari
                                </button>
                            </div>
                            <div class="col-md-3">
                                <a href="{{ route('settings.roles.index') }}" class="btn btn-outline-secondary">
                                    <i class="fas fa-times mr-1"></i>
                                    Reset
                                </a>
                            </div>
                        </div>
                    </form>

                    <!-- Roles Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="thead-dark">
                                <tr>
                                    <th>Nama Role</th>
                                    <th>Deskripsi</th>
                                    <th>Jumlah User</th>
                                    <th>Jumlah Permission</th>
                                    <th>Dibuat</th>
                                    <th width="200">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($roles as $role)
                                    <tr>
                                        <td>
                                            <div>
                                                <strong>{{ $role->display_name }}</strong>
                                                <br><small class="text-muted">{{ $role->name }}</small>
                                            </div>
                                        </td>
                                        <td>{{ $role->description ?? '-' }}</td>
                                        <td>
                                            <span class="badge badge-info">{{ $role->users_count }} user</span>
                                        </td>
                                        <td>
                                            <span class="badge badge-success">{{ $role->permissions_count }} permission</span>
                                        </td>
                                        <td>{{ $role->created_at->format('d M Y') }}</td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @can('view', $role)
                                                    <a href="{{ route('settings.roles.show', $role) }}" class="btn btn-sm btn-info" title="Lihat">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                @endcan
                                                
                                                @can('update', $role)
                                                    <a href="{{ route('settings.roles.edit', $role) }}" class="btn btn-sm btn-warning" title="Edit">
                                                        <i class="fas fa-edit"></i>
                                                    </a>
                                                    
                                                    <a href="{{ route('settings.roles.permissions', $role) }}" class="btn btn-sm btn-secondary" title="Kelola Permission">
                                                        <i class="fas fa-key"></i>
                                                    </a>
                                                @endcan
                                                
                                                @can('delete', $role)
                                                    <form method="POST" action="{{ route('settings.roles.destroy', $role) }}" class="d-inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus role ini?')">
                                                        @csrf
                                                        @method('DELETE')
                                                        <button type="submit" class="btn btn-sm btn-danger" title="Hapus">
                                                            <i class="fas fa-trash"></i>
                                                        </button>
                                                    </form>
                                                @endcan
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center py-4">
                                            <i class="fas fa-user-tag fa-3x text-muted mb-3"></i>
                                            <p class="text-muted">Belum ada role yang dibuat.</p>
                                            @can('create', App\Models\Role::class)
                                                <a href="{{ route('settings.roles.create') }}" class="btn btn-primary">
                                                    <i class="fas fa-plus mr-1"></i>
                                                    Tambah Role Pertama
                                                </a>
                                            @endcan
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($roles->hasPages())
                        <div class="d-flex justify-content-center mt-4">
                            {{ $roles->appends(request()->query())->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection