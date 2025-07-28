@extends('layouts.app')

@section('title', 'Buat Rapat')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                {{-- <div class="card-header">
                    <h3 class="card-title mb-0">Buat Rapat Baru</h3>
                </div> --}}
                <div class="card-body">
                    <form action="{{ route('meetings.store') }}" method="POST">
                        @csrf
                        
                        <div class="row">
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="project_id" class="form-label">Project <span class="text-danger">*</span></label>
                                    <select name="project_id" id="project_id" class="form-select @error('project_id') is-invalid @enderror" required>
                                        <option value="">Pilih Project</option>
                                        @foreach($projects as $project)
                                            <option value="{{ $project->id }}" 
                                                    {{ old('project_id', request('project_id')) == $project->id ? 'selected' : '' }}>
                                                {{ $project->name }}
                                            </option>
                                        @endforeach
                                    </select>
                                    @error('project_id')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                            
                            <div class="col-md-6">
                                <div class="mb-3">
                                    <label for="meeting_period" class="form-label">Periode Rapat <span class="text-danger">*</span></label>
                                    <input type="number" name="meeting_period" id="meeting_period" 
                                           class="form-control @error('meeting_period') is-invalid @enderror" 
                                           value="{{ old('meeting_period', 1) }}" min="1" required>
                                    <div class="form-text">Rapat ke berapa untuk project ini</div>
                                    @error('meeting_period')
                                        <div class="invalid-feedback">{{ $message }}</div>
                                    @enderror
                                </div>
                            </div>
                        </div>
                        
                        <div class="mb-3">
                            <label for="title" class="form-label">Judul Rapat <span class="text-danger">*</span></label>
                            <input type="text" name="title" id="title" 
                                   class="form-control @error('title') is-invalid @enderror" 
                                   value="{{ old('title') }}" required>
                            @error('title')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="description" class="form-label">Deskripsi</label>
                            <textarea name="description" id="description" rows="3" 
                                      class="form-control @error('description') is-invalid @enderror">{{ old('description') }}</textarea>
                            @error('description')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="meeting_date" class="form-label">Tanggal & Waktu Rapat <span class="text-danger">*</span></label>
                            <input type="datetime-local" name="meeting_date" id="meeting_date" 
                                   class="form-control @error('meeting_date') is-invalid @enderror" 
                                   value="{{ old('meeting_date') }}" required>
                            @error('meeting_date')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label for="agenda" class="form-label">Agenda Rapat</label>
                            <textarea name="agenda" id="agenda" rows="4" 
                                      class="form-control @error('agenda') is-invalid @enderror" 
                                      placeholder="Tuliskan agenda yang akan dibahas dalam rapat...">{{ old('agenda') }}</textarea>
                            @error('agenda')
                                <div class="invalid-feedback">{{ $message }}</div>
                            @enderror
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Tugas yang Akan Dibahas</label>
                            <div id="tasks-container">
                                @if($selectedProject && $tasks->count() > 0)
                                    @foreach($tasks as $task)
                                        <div class="form-check">
                                            <input class="form-check-input" type="checkbox" 
                                                   name="task_ids[]" value="{{ $task->id }}" 
                                                   id="task_{{ $task->id }}">
                                            <label class="form-check-label" for="task_{{ $task->id }}">
                                                {{ $task->title }}
                                                <span class="badge bg-{{ $task->status === 'done' ? 'success' : ($task->status === 'todo' ? 'warning' : 'secondary') }}">
                                                    {{ ucfirst($task->status) }}
                                                </span>
                                            </label>
                                        </div>
                                    @endforeach
                                @else
                                    <p class="text-muted">Pilih project terlebih dahulu untuk melihat tugas yang tersedia.</p>
                                @endif
                            </div>
                        </div>
                        
                        <div class="d-flex justify-content-between">
                            <a href="{{ route('meetings.index') }}" class="btn btn-secondary">
                                <i class="fas fa-arrow-left"></i> Kembali
                            </a>
                            <button type="submit" class="btn btn-primary">
                                <i class="fas fa-save"></i> Simpan Rapat
                            </button>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
document.getElementById('project_id').addEventListener('change', function() {
    const projectId = this.value;
    const tasksContainer = document.getElementById('tasks-container');
    
    if (projectId) {
        fetch(`/projects/${projectId}/tasks-for-meeting`)
            .then(response => response.json())
            .then(tasks => {
                let html = '';
                if (tasks.length > 0) {
                    tasks.forEach(task => {
                        const statusClass = task.status === 'done' ? 'success' : 
                                          (task.status === 'todo' ? 'warning' : 'secondary');
                        html += `
                            <div class="form-check">
                                <input class="form-check-input" type="checkbox" 
                                       name="task_ids[]" value="${task.id}" 
                                       id="task_${task.id}">
                                <label class="form-check-label" for="task_${task.id}">
                                    ${task.title}
                                    <span class="badge bg-${statusClass}">
                                        ${task.status.charAt(0).toUpperCase() + task.status.slice(1)}
                                    </span>
                                </label>
                            </div>
                        `;
                    });
                } else {
                    html = '<p class="text-muted">Tidak ada tugas untuk project ini.</p>';
                }
                tasksContainer.innerHTML = html;
            })
            .catch(error => {
                console.error('Error:', error);
                tasksContainer.innerHTML = '<p class="text-danger">Error loading tasks.</p>';
            });
    } else {
        tasksContainer.innerHTML = '<p class="text-muted">Pilih project terlebih dahulu untuk melihat tugas yang tersedia.</p>';
    }
});
</script>
@endsection