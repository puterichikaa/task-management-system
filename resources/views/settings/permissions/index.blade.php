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
                        <div class="d-flex flex-column flex-md-row justify-content-between align-items-center mt-4">
                            <div class="mb-3 mb-md-0">
                                <p class="text-muted mb-0">
                                    Menampilkan {{ $permissions->firstItem() }} sampai {{ $permissions->lastItem() }} 
                                    dari {{ $permissions->total() }} hasil
                                </p>
                            </div>
                            <div class="pagination-wrapper">
                                <nav aria-label="Pagination Navigation">
                                    <ul class="pagination pagination-sm mb-0">
                                        {{-- Previous Page Link --}}
                                        @if ($permissions->onFirstPage())
                                            <li class="page-item disabled">
                                                <span class="page-link">
                                                    <i class="fas fa-chevron-left"></i>
                                                    <span class="d-none d-sm-inline ms-1">Previous</span>
                                                </span>
                                            </li>
                                        @else
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $permissions->previousPageUrl() }}" rel="prev">
                                                    <i class="fas fa-chevron-left"></i>
                                                    <span class="d-none d-sm-inline ms-1">Previous</span>
                                                </a>
                                            </li>
                                        @endif

                                        {{-- Pagination Elements --}}
                                        @foreach ($permissions->getUrlRange(1, $permissions->lastPage()) as $page => $url)
                                            @if ($page == $permissions->currentPage())
                                                <li class="page-item active">
                                                    <span class="page-link">{{ $page }}</span>
                                                </li>
                                            @else
                                                <li class="page-item">
                                                    <a class="page-link" href="{{ $url }}">{{ $page }}</a>
                                                </li>
                                            @endif
                                        @endforeach

                                        {{-- Next Page Link --}}
                                        @if ($permissions->hasMorePages())
                                            <li class="page-item">
                                                <a class="page-link" href="{{ $permissions->nextPageUrl() }}" rel="next">
                                                    <span class="d-none d-sm-inline me-1">Next</span>
                                                    <i class="fas fa-chevron-right"></i>
                                                </a>
                                            </li>
                                        @else
                                            <li class="page-item disabled">
                                                <span class="page-link">
                                                    <span class="d-none d-sm-inline me-1">Next</span>
                                                    <i class="fas fa-chevron-right"></i>
                                                </span>
                                            </li>
                                        @endif
                                    </ul>
                                </nav>
                            </div>
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>

<style>
.pagination-wrapper .pagination {
    --bs-pagination-padding-x: 0.75rem;
    --bs-pagination-padding-y: 0.375rem;
    --bs-pagination-font-size: 0.875rem;
    --bs-pagination-color: #6c757d;
    --bs-pagination-bg: #fff;
    --bs-pagination-border-width: 1px;
    --bs-pagination-border-color: #dee2e6;
    --bs-pagination-border-radius: 0.375rem;
    --bs-pagination-hover-color: #495057;
    --bs-pagination-hover-bg: #e9ecef;
    --bs-pagination-hover-border-color: #dee2e6;
    --bs-pagination-focus-color: #495057;
    --bs-pagination-focus-bg: #e9ecef;
    --bs-pagination-focus-box-shadow: 0 0 0 0.25rem rgba(13, 110, 253, 0.25);
    --bs-pagination-active-color: #fff;
    --bs-pagination-active-bg: #0d6efd;
    --bs-pagination-active-border-color: #0d6efd;
    --bs-pagination-disabled-color: #6c757d;
    --bs-pagination-disabled-bg: #fff;
    --bs-pagination-disabled-border-color: #dee2e6;
}

.pagination-wrapper .page-link {
    position: relative;
    display: block;
    padding: var(--bs-pagination-padding-y) var(--bs-pagination-padding-x);
    font-size: var(--bs-pagination-font-size);
    color: var(--bs-pagination-color);
    text-decoration: none;
    background-color: var(--bs-pagination-bg);
    border: var(--bs-pagination-border-width) solid var(--bs-pagination-border-color);
    transition: color 0.15s ease-in-out, background-color 0.15s ease-in-out, border-color 0.15s ease-in-out, box-shadow 0.15s ease-in-out;
}

.pagination-wrapper .page-link:hover {
    z-index: 2;
    color: var(--bs-pagination-hover-color);
    background-color: var(--bs-pagination-hover-bg);
    border-color: var(--bs-pagination-hover-border-color);
}

.pagination-wrapper .page-link:focus {
    z-index: 3;
    color: var(--bs-pagination-focus-color);
    background-color: var(--bs-pagination-focus-bg);
    outline: 0;
    box-shadow: var(--bs-pagination-focus-box-shadow);
}

.pagination-wrapper .page-item:not(:first-child) .page-link {
    margin-left: -1px;
}

.pagination-wrapper .page-item:first-child .page-link {
    border-top-left-radius: var(--bs-pagination-border-radius);
    border-bottom-left-radius: var(--bs-pagination-border-radius);
}

.pagination-wrapper .page-item:last-child .page-link {
    border-top-right-radius: var(--bs-pagination-border-radius);
    border-bottom-right-radius: var(--bs-pagination-border-radius);
}

.pagination-wrapper .page-item.active .page-link {
    z-index: 3;
    color: var(--bs-pagination-active-color);
    background-color: var(--bs-pagination-active-bg);
    border-color: var(--bs-pagination-active-border-color);
}

.pagination-wrapper .page-item.disabled .page-link {
    color: var(--bs-pagination-disabled-color);
    pointer-events: none;
    background-color: var(--bs-pagination-disabled-bg);
    border-color: var(--bs-pagination-disabled-border-color);
}

@media (max-width: 576px) {
    .pagination-wrapper .pagination {
        justify-content: center;
    }
    
    .pagination-wrapper .page-item:not(.active):not(:first-child):not(:last-child) {
        display: none;
    }
}
</style>
@endsection