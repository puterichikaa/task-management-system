@extends('layouts.app')

@section('title', 'Manajemen Akses')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                {{-- <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">Manajemen Akses</h3>
                    @can('create', App\Models\Permission::class)
                        <a href="{{ route('settings.permissions.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Tambah Akses
                        </a>
                    @endcan
                </div> --}}
                <div class="card-body">
                    <!-- Search and Filter Form -->
                    <form method="GET" action="{{ route('settings.permissions.index') }}" class="mb-4">
                        <div class="row">
                            <div class="col-md-6">
                                <div class="input-group">
                                    <input type="text" name="search" class="form-control" 
                                           placeholder="Cari akses..." value="{{ request('search') }}">
                                    <button class="btn btn-outline-secondary" type="submit">
                                        <i class="fas fa-search"></i>
                                    </button>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <select name="group" class="form-select">
                                    <option value="">Semua Grup</option>
                                    @foreach($groups as $group)
                                        <option value="{{ $group }}" 
                                                {{ request('group') == $group ? 'selected' : '' }}>
                                            {{ ucfirst(str_replace('_', ' ', $group)) }}
                                        </option>
                                    @endforeach
                                </select>
                            </div>
                            <div class="col-md-2">
                                <button type="submit" class="btn btn-secondary w-100">
                                    <i class="fas fa-filter"></i> Filter
                                </button>
                            </div>
                        </div>
                    </form>

                    <!-- Permissions Table -->
                    <div class="table-responsive">
                        <table class="table table-striped table-hover">
                            <thead class="table-dark">
                                <tr>
                                    <th>Grup</th>
                                    <th>Nama</th>
                                    <th>Nama Tampilan</th>
                                    <th>Deskripsi</th>
                                    <th>Sistem</th>
                                    <th>Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                @forelse($permissions as $permission)
                                    <tr>
                                        <td>
                                            <span class="badge bg-secondary">
                                                {{ ucfirst(str_replace('_', ' ', $permission->group)) }}
                                            </span>
                                        </td>
                                        <td><code>{{ $permission->name }}</code></td>
                                        <td>{{ $permission->display_name }}</td>
                                        <td>{{ Str::limit($permission->description, 50) }}</td>
                                        <td>
                                            @if($permission->is_system)
                                                <span class="badge bg-warning">Sistem</span>
                                            @else
                                                <span class="badge bg-success">Custom</span>
                                            @endif
                                        </td>
                                        <td>
                                            <div class="btn-group" role="group">
                                                @can('view', $permission)
                                                    <a href="{{ route('settings.permissions.show', $permission) }}" 
                                                       class="btn btn-sm btn-outline-info" title="Lihat">
                                                        <i class="fas fa-eye"></i>
                                                    </a>
                                                @endcan
                                                
                                                {{-- @can('update', $permission)
                                                    @if(!$permission->is_system)
                                                        <a href="{{ route('settings.permissions.edit', $permission) }}" 
                                                           class="btn btn-sm btn-outline-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endif
                                                @endcan --}}
                                                
                                                {{-- @can('delete', $permission)
                                                    @if(!$permission->is_system)
                                                        <form action="{{ route('settings.permissions.destroy', $permission) }}" 
                                                              method="POST" class="d-inline" 
                                                              onsubmit="return confirm('Apakah Anda yakin ingin menghapus akses ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endif
                                                @endcan --}}
                                            </div>
                                        </td>
                                    </tr>
                                @empty
                                    <tr>
                                        <td colspan="6" class="text-center text-muted py-4">
                                            <i class="fas fa-inbox fa-3x mb-3"></i>
                                            <p>Tidak ada akses yang ditemukan.</p>
                                        </td>
                                    </tr>
                                @endforelse
                            </tbody>
                        </table>
                    </div>

                    <!-- Pagination -->
                    @if($permissions->hasPages())
                        <div class="d-flex justify-content-center">
                            {{ $permissions->links() }}
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection