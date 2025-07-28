@extends('layouts.app')

@section('title', 'Laporan Project')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <nav aria-label="breadcrumb">
                        <ol class="breadcrumb">
                            <li class="breadcrumb-item"><a href="{{ route('dashboard') }}">Dashboard</a></li>
                            <li class="breadcrumb-item active">Laporan Project</li>
                        </ol>
                    </nav>
                </div>
                <div>
                    <button type="button" id="exportSelected" class="btn btn-lg btn-success me-2" disabled>
                        <i class="fas fa-file-export"></i> Ekspor Terpilih
                    </button>
                    <a href="#" id="exportAll" class="btn btn-lg btn-primary">
                        <i class="fas fa-file-pdf"></i> Ekspor Semua
                    </a>
                </div>
            </div>

            <!-- Filter Section -->
            <div class="card mb-4">
                <div class="card-header">
                    <h5 class="mb-0"><i class="fas fa-filter me-2"></i>Filter Tenggat Waktu Project</h5>
                </div>
                <div class="card-body">
                    <form id="filterForm" action="{{ route('reports.projects') }}" method="GET" class="row g-3">
                        <div class="col-md-4 mt-3 me-5 row">
                            <label for="start_date" class="col-sm-4 col-form-label">Dari Tanggal</label>
                            <div class="col-sm-8">
                                <input type="date" name="start_date" id="start_date" class="form-control" value="{{ request('start_date') }}">
                            </div>
                        </div>
                        <div class="col-md-5 mt-3 row">
                            <label for="end_date" class="col-sm-4 col-form-label">Sampai Tanggal</label>
                            <div class="col-sm-8">
                                <input type="date" name="end_date" id="end_date" class="form-control" value="{{ request('end_date') }}">
                            </div>
                        </div>
                        <div class="col d-flex mt-3">
                            <button type="submit" class="btn btn-primary">Filter</button>
                            <a href="{{ route('reports.projects') }}" class="btn btn-secondary ms-2">Reset</a>
                            {{-- <a href="{{ route('projects.create') }}" class="btn btn-success ms-auto">Buat Project</a> --}}
                        </div>
                    </form>
                </div>
            </div>

            <!-- Projects Table -->
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h5 class="mb-0"><i class="fas fa-list me-2"></i>Daftar Project</h5>
                    <div>
                        <button type="button" id="selectAll" class="btn btn-sm btn-outline-primary">
                            <i class="fas fa-check-square"></i> Pilih Semua
                        </button>
                        <button type="button" id="deselectAll" class="btn btn-sm btn-outline-secondary ms-1">
                            <i class="fas fa-square"></i> Batal Semua
                        </button>
                    </div>
                </div>
                <div class="card-body">
                    <form id="exportForm" action="{{ route('reports.projects.export-selected') }}" method="POST">
                        @csrf
                        <!-- Hidden inputs untuk filter tanggal -->
                        <input type="hidden" name="start_date" id="hidden_start_date" value="{{ request('start_date') }}">
                        <input type="hidden" name="end_date" id="hidden_end_date" value="{{ request('end_date') }}">
                        
                        <div class="table-responsive">
                            <table class="table table-hover table-striped">
                                <thead>
                                    <tr>
                                        <th width="50">
                                            <input type="checkbox" id="masterCheckbox" class="form-check-input">
                                        </th>
                                        <th>Nama Project</th>
                                        <th>Project Manager</th>
                                        <th>Status</th>
                                        <th>Prioritas</th>
                                        <th>Tanggal Mulai</th>
                                        <th>Tanggal Selesai</th>
                                        <th>Progress</th>
                                        <th>Tugas</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @forelse ($projects as $project)
                                    <tr>
                                        <td>
                                            <div class="d-flex h-100">
                                                <input type="checkbox" name="project_ids[]" value="{{ $project->id }}" 
                                                       id="export-{{ $project->id }}" class="form-check-input m-auto project-checkbox">
                                            </div>
                                        </td>
                                        <td>
                                            <a href="{{ route('projects.show', $project) }}" class="fw-bold text-decoration-none">
                                                {{ $project->name }}
                                            </a>
                                        </td>
                                        <td>{{ $project->projectManager->name ?? 'Tidak ada' }}</td>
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
                                            <div class="progress" style="height: 20px;">
                                                <div class="progress-bar {{ $project->stats['completion_percentage'] == 100 ? 'bg-success' : 'bg-primary' }}" 
                                                    role="progressbar" 
                                                    style="width: {{ $project->stats['completion_percentage'] }}%" 
                                                    aria-valuenow="{{ $project->stats['completion_percentage'] }}" 
                                                    aria-valuemin="0" 
                                                    aria-valuemax="100">
                                                    {{ $project->stats['completion_percentage'] }}%
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <div class="d-flex flex-column">
                                                <small class="text-muted">Total: {{ $project->stats['total_tasks'] }}</small>
                                                <small class="text-success">Selesai: {{ $project->stats['completed_tasks'] }}</small>
                                                <small class="text-warning">Pending: {{ $project->stats['pending_tasks'] }}</small>
                                                <small class="text-danger">Terlambat: {{ $project->stats['overdue_tasks'] }}</small>
                                            </div>
                                        </td>
                                    </tr>
                                    @empty
                                    <tr>
                                        <td colspan="9" class="text-center">Tidak ada project yang ditemukan</td>
                                    </tr>
                                    @endforelse
                                </tbody>
                            </table>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

@push('scripts')
<script>
$(document).ready(function() {
    // Update export all URL with current filter parameters
    function updateExportAllUrl() {
        const startDate = $('#start_date').val();
        const endDate = $('#end_date').val();
        let url = '{{ route("reports.projects.export-with-tasks") }}';
        
        const params = new URLSearchParams();
        if (startDate) params.append('start_date', startDate);
        if (endDate) params.append('end_date', endDate);
        
        if (params.toString()) {
            url += '?' + params.toString();
        }
        
        $('#exportAll').attr('href', url);
    }

    // Update hidden inputs when filter changes
    function updateHiddenInputs() {
        $('#hidden_start_date').val($('#start_date').val());
        $('#hidden_end_date').val($('#end_date').val());
    }

    // Update URLs when date inputs change
    $('#start_date, #end_date').on('change', function() {
        updateExportAllUrl();
        updateHiddenInputs();
    });

    // Master checkbox functionality
    $('#masterCheckbox').on('change', function() {
        const isChecked = $(this).is(':checked');
        $('.project-checkbox').prop('checked', isChecked);
        updateExportButton();
    });

    // Individual checkbox functionality
    $('.project-checkbox').on('change', function() {
        const totalCheckboxes = $('.project-checkbox').length;
        const checkedCheckboxes = $('.project-checkbox:checked').length;
        
        $('#masterCheckbox').prop('checked', totalCheckboxes === checkedCheckboxes);
        updateExportButton();
    });

    // Select all button
    $('#selectAll').on('click', function() {
        $('.project-checkbox').prop('checked', true);
        $('#masterCheckbox').prop('checked', true);
        updateExportButton();
    });

    // Deselect all button
    $('#deselectAll').on('click', function() {
        $('.project-checkbox').prop('checked', false);
        $('#masterCheckbox').prop('checked', false);
        updateExportButton();
    });

    // Export selected button
    $('#exportSelected').on('click', function() {
        const selectedProjects = $('.project-checkbox:checked').length;
        
        if (selectedProjects === 0) {
            alert('Silakan pilih minimal satu project untuk diekspor.');
            return;
        }

        if (confirm(`Anda akan mengekspor ${selectedProjects} project. Lanjutkan?`)) {
            updateHiddenInputs();
            $('#exportForm').submit();
        }
    });

    // Update export button state
    function updateExportButton() {
        const checkedCount = $('.project-checkbox:checked').length;
        const exportBtn = $('#exportSelected');
        
        if (checkedCount > 0) {
            exportBtn.prop('disabled', false)
                    .removeClass('btn-secondary')
                    .addClass('btn-success')
                    .html(`<i class="fas fa-file-export"></i> Ekspor Terpilih (${checkedCount})`);
        } else {
            exportBtn.prop('disabled', true)
                    .removeClass('btn-success')
                    .addClass('btn-secondary')
                    .html('<i class="fas fa-file-export"></i> Ekspor Terpilih');
        }
    }

    // Initial state
    updateExportButton();
    updateExportAllUrl();
    updateHiddenInputs();
});
</script>
@endpush
@endsection