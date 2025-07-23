@extends('layouts.app')

@section('title', 'My Tasks')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <!-- Header Section -->
            <div class="d-flex justify-content-between align-items-center mb-4">
                <div>
                    <p class="text-muted">Kelola tugas-tugas yang ditugaskan kepada Anda</p>
                </div>
                <div class="d-flex align-items-center">
                    <div class="me-3">
                        <small class="text-muted">Total Projects: </small>
                        <span class="badge bg-primary">{{ $projects->count() }}</span>
                    </div>
                    <div>
                        <small class="text-muted">Total Tasks: </small>
                        <span class="badge bg-info">{{ $projects->sum(function($p) { return $p->tasks->count(); }) }}</span>
                    </div>
                </div>
            </div>

            @if($projects->count() > 0)
                @foreach($projects as $project)
                    <div class="card mb-4">
                        <div class="card-header">
                            <div class="row align-items-center">
                                <div class="col-md-6">
                                    <h5 class="mb-0">
                                        <i class="fas fa-project-diagram me-2 text-primary"></i>
                                        {{ $project->name }}
                                    </h5>
                                    <small class="text-muted">Project Manager: {{ $project->projectManager->name ?? 'N/A' }}</small>
                                </div>
                                <div class="col-md-6">
                                    <div class="row text-center">
                                        <div class="col-3">
                                            <div class="text-primary">
                                                <strong>{{ $projectStats[$project->id]['total_tasks'] }}</strong>
                                                <br><small>Total</small>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="text-success">
                                                <strong>{{ $projectStats[$project->id]['completed_tasks'] }}</strong>
                                                <br><small>Selesai</small>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="text-warning">
                                                <strong>{{ $projectStats[$project->id]['pending_tasks'] }}</strong>
                                                <br><small>Pending</small>
                                            </div>
                                        </div>
                                        <div class="col-3">
                                            <div class="text-danger">
                                                <strong>{{ $projectStats[$project->id]['overdue_tasks'] }}</strong>
                                                <br><small>Terlambat</small>
                                            </div>
                                        </div>
                                    </div>
                                    <div class="progress mt-2" style="height: 8px;">
                                        <div class="progress-bar bg-success" 
                                             role="progressbar" 
                                             style="width: {{ $projectStats[$project->id]['completion_percentage'] }}%"
                                             aria-valuenow="{{ $projectStats[$project->id]['completion_percentage'] }}" 
                                             aria-valuemin="0" 
                                             aria-valuemax="100">
                                        </div>
                                    </div>
                                    <div class="text-center mt-1">
                                        <small class="text-muted">{{ $projectStats[$project->id]['completion_percentage'] }}% Complete</small>
                                    </div>
                                </div>
                            </div>
                        </div>
                        <div class="card-body">
                            @if($project->tasks->count() > 0)
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th width="50">Status</th>
                                                <th>Task</th>
                                                <th width="100">Priority</th>
                                                <th width="120">Due Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            @foreach($project->tasks as $task)
                                                <tr class="task-row {{ $task->is_overdue ? 'table-danger' : '' }}">
                                                    <td>
                                                        <div class="form-check">
                                                            <input class="form-check-input task-checkbox" 
                                                                   type="checkbox" 
                                                                   data-task-id="{{ $task->id }}"
                                                                   {{ $task->status === 'done' ? 'checked' : '' }}>
                                                        </div>
                                                    </td>
                                                    <td>
                                                        <div>
                                                            <strong class="task-title {{ $task->status === 'done' ? 'text-decoration-line-through text-muted' : '' }}">
                                                                {{ $task->title }}
                                                            </strong>
                                                            @if($task->description)
                                                                <br><small class="text-muted">{{ Str::limit($task->description, 80) }}</small>
                                                            @endif
                                                            @if($task->is_overdue)
                                                                <br><small class="text-danger"><i class="fas fa-exclamation-triangle"></i> Overdue</small>
                                                            @endif
                                                        </div>
                                                    </td>
                                                    <td>
                                                        @php
                                                            $priorityColors = [
                                                                'low' => 'success',
                                                                'medium' => 'warning',
                                                                'high' => 'danger',
                                                                'urgent' => 'dark'
                                                            ];
                                                            $priorityLabels = [
                                                                'low' => 'Rendah',
                                                                'medium' => 'Sedang',
                                                                'high' => 'Tinggi',
                                                                'urgent' => 'Urgent'
                                                            ];
                                                        @endphp
                                                        <span class="badge bg-{{ $priorityColors[$task->priority] ?? 'secondary' }}">
                                                            {{ $priorityLabels[$task->priority] ?? $task->priority }}
                                                        </span>
                                                    </td>
                                                    <td>
                                                        @if($task->due_date)
                                                            <small class="{{ $task->is_overdue ? 'text-danger fw-bold' : 'text-muted' }}">
                                                                {{ $task->due_date->format('d M Y') }}
                                                            </small>
                                                        @else
                                                            <small class="text-muted">-</small>
                                                        @endif
                                                    </td>
                                                </tr>
                                            @endforeach
                                        </tbody>
                                    </table>
                                </div>
                            @else
                                <div class="text-center py-4">
                                    <i class="fas fa-tasks fa-3x text-muted mb-3"></i>
                                    <h6 class="text-muted">Tidak ada tugas di project ini</h6>
                                </div>
                            @endif
                        </div>
                    </div>
                @endforeach
            @else
                <div class="card">
                    <div class="card-body text-center py-5">
                        <i class="fas fa-tasks fa-4x text-muted mb-4"></i>
                        <h4 class="text-muted">Belum Ada Tugas</h4>
                        <p class="text-muted">Anda belum memiliki tugas yang ditugaskan. Hubungi project manager untuk mendapatkan tugas.</p>
                    </div>
                </div>
            @endif
        </div>
    </div>
</div>
@endsection

@push('styles')
<style>
.task-row {
    transition: all 0.3s ease;
}

.task-row:hover {
    background-color: #f8f9fa;
}

.task-checkbox {
    transform: scale(1.2);
}

.progress {
    background-color: #e9ecef;
}

.card {
    transition: all 0.3s ease;
    border: none;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.card:hover {
    transform: translateY(-2px);
    box-shadow: 0 4px 15px rgba(0,0,0,0.15);
}

.badge {
    font-size: 0.75em;
}
</style>
@endpush

@push('scripts')
<script>
$(document).ready(function() {
    // Handle checkbox change for task completion
    $('.task-checkbox').change(function() {
        const taskId = $(this).data('task-id');
        const isChecked = $(this).is(':checked');
        const newStatus = isChecked ? 'done' : 'todo';
        const row = $(this).closest('.task-row');
        const title = row.find('.task-title');
        // Disable checkbox while processing
        $(this).prop('disabled', true);
        $.ajax({
            url: `/tasks/${taskId}/status`,
            method: 'PATCH',
            data: {
                status: newStatus,
                _token: '{{ csrf_token() }}'
            },
            success: function(response) {
                if (response.success) {
                    // Update UI based on status
                    if (newStatus === 'done') {
                        title.addClass('text-decoration-line-through text-muted');
                        row.removeClass('table-danger');
                    } else {
                        title.removeClass('text-decoration-line-through text-muted');
                    }
                    showAlert('success', response.message);
                    setTimeout(function() {
                        location.reload();
                    }, 1000);
                } else {
                    showAlert('error', 'Gagal memperbarui status task');
                }
            },
            error: function(xhr) {
                showAlert('error', 'Terjadi kesalahan saat memperbarui status');
                $(this).prop('checked', !isChecked);
            },
            complete: function() {
                $('.task-checkbox[data-task-id="' + taskId + '"]').prop('disabled', false);
            }
        });
    });
    
    function showAlert(type, message) {
        const alertClass = type === 'success' ? 'alert-success' : 'alert-danger';
        const alertHtml = `
            <div class="alert ${alertClass} alert-dismissible fade show" role="alert">
                ${message}
                <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
            </div>
        `;
        
        // Remove existing alerts
        $('.alert').remove();
        
        // Add new alert at the top
        $('.container-fluid').prepend(alertHtml);
        
        // Auto dismiss after 3 seconds
        setTimeout(function() {
            $('.alert').fadeOut();
        }, 3000);
    }
});
</script>
@endpush