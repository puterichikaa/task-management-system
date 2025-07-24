@extends('layouts.app')

@section('title', 'Kelola Permissions Role')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                
                <form method="POST" action="{{ route('settings.roles.permissions.update', $role) }}">
                    @csrf
                    @method('PUT')
                    <div class="card-body">
                        <div class="alert alert-info">
                            <i class="fas fa-info-circle mr-2"></i>
                            <strong>Role:</strong> {{ $role->name }}<br>
                            <strong>Deskripsi:</strong> {{ $role->description ?? 'Tidak ada deskripsi' }}<br>
                            <strong>Jumlah User:</strong> {{ $role->users->count() }} user
                        </div>
                        
                        @if($permissions->count() > 0)
                            <div class="mb-3">
                                <button type="button" class="btn btn-sm btn-outline-primary" id="select-all">
                                    <i class="fas fa-check-square mr-1"></i>
                                    Pilih Semua
                                </button>
                                <button type="button" class="btn btn-sm btn-outline-secondary" id="deselect-all">
                                    <i class="fas fa-square mr-1"></i>
                                    Batal Semua
                                </button>
                            </div>
                            
                            <div class="row">
                                @foreach($permissions as $group => $groupPermissions)
                                    <div class="col-md-6 mb-3">
                                        <div class="card">
                                            <div class="card-header bg-light">
                                                <div class="d-flex justify-content-between align-items-center">
                                                    <h6 class="mb-0">
                                                        <i class="fas fa-folder mr-2"></i>
                                                        {{ ucfirst($group) }}
                                                        <span class="badge badge-secondary ml-2">{{ $groupPermissions->count() }}</span>
                                                    </h6>
                                                    <div>
                                                        <button type="button" class="btn btn-sm btn-outline-primary select-group" 
                                                                data-group="{{ $group }}">
                                                            Pilih Semua
                                                        </button>
                                                        <button type="button" class="btn btn-sm btn-outline-secondary deselect-group" 
                                                                data-group="{{ $group }}">
                                                            Batal
                                                        </button>
                                                    </div>
                                                </div>
                                            </div>
                                            <div class="card-body">
                                                @foreach($groupPermissions as $permission)
                                                    <div class="form-check mb-2">
                                                        <input class="form-check-input permission-checkbox group-{{ $group }}" 
                                                               type="checkbox" name="permissions[]" 
                                                               value="{{ $permission->id }}" 
                                                               id="perm_{{ $permission->id }}"
                                                               {{ in_array($permission->id, $rolePermissions) ? 'checked' : '' }}
                                                               {{ $permission->is_system ? 'data-system=true' : '' }}>
                                                        <label class="form-check-label" for="perm_{{ $permission->id }}">
                                                            <strong>{{ $permission->display_name }}</strong>
                                                            @if($permission->is_system)
                                                                <span class="badge badge-warning ml-1">System</span>
                                                            @endif
                                                            @if($permission->description)
                                                                <br>
                                                                <small class="text-muted">{{ $permission->description }}</small>
                                                            @endif
                                                        </label>
                                                    </div>
                                                @endforeach
                                            </div>
                                        </div>
                                    </div>
                                @endforeach
                            </div>
                        @else
                            <div class="alert alert-warning">
                                <i class="fas fa-exclamation-triangle mr-2"></i>
                                Belum ada permission yang tersedia.
                            </div>
                        @endif
                    </div>
                    
                    <div class="card-footer">
                        <button type="submit" class="btn btn-primary">
                            <i class="fas fa-save mr-1"></i>
                            Simpan Permissions
                        </button>
                        <a href="{{ route('settings.roles.show', $role) }}" class="btn btn-secondary">
                            <i class="fas fa-arrow-left mr-1"></i>
                            Kembali ke Detail
                        </a>
                        <a href="{{ route('settings.roles.index') }}" class="btn btn-outline-secondary">
                            <i class="fas fa-list mr-1"></i>
                            Daftar Role
                        </a>
                    </div>
                </form>
            </div>
        </div>
    </div>
</div>

<script src="{{ asset('js/jquery-3.7.1.min.js') }}"></script>
<script>
$(document).ready(function() {
    // Select all permissions
    $(document).on('click', '#select-all', function(e) {
        e.preventDefault();
        $('.permission-checkbox').prop('checked', true);
        console.log('Pilih semua diklik');
    });
    
    // Deselect all permissions
    $(document).on('click', '#deselect-all', function(e) {
        e.preventDefault();
        $('.permission-checkbox').prop('checked', false);
        console.log('Batal semua diklik');
    });
    
    // Select all permissions in a group
    $(document).on('click', '.select-group', function(e) {
        e.preventDefault();
        var group = $(this).data('group');
        $('.group-' + group).prop('checked', true);
        console.log('Pilih semua grup ' + group + ' diklik');
    });
    
    // Deselect all permissions in a group
    $(document).on('click', '.deselect-group', function(e) {
        e.preventDefault();
        var group = $(this).data('group');
        $('.group-' + group).prop('checked', false);
        console.log('Batal grup ' + group + ' diklik');
    });
    
    // Show confirmation for system permissions
    $(document).on('change', '.permission-checkbox[data-system="true"]', function() {
        if ($(this).is(':checked')) {
            if (!confirm('Anda akan memberikan permission sistem. Apakah Anda yakin?')) {
                $(this).prop('checked', false);
            }
        }
    });
    
    // Debug: Log when page is ready
    console.log('jQuery ready, tombol tersedia:', {
        'select-all': $('#select-all').length,
        'deselect-all': $('#deselect-all').length,
        'select-group': $('.select-group').length,
        'deselect-group': $('.deselect-group').length,
        'permission-checkbox': $('.permission-checkbox').length
    });
});
</script>
@endsection