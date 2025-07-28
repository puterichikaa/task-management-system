@extends('layouts.app')

@section('title', 'Management Rapat')

@section('content')
<div class="container-fluid">
    <div class="row">
        <div class="col-12">
            <div class="card">
                <div class="card-header d-flex justify-content-end align-items-center">
                    {{-- <h3 class="card-title mb-0">Management Rapat</h3> --}}
                    @can('create', App\Models\Meeting::class)
                        <a href="{{ route('meetings.create') }}" class="btn btn-primary">
                            <i class="fas fa-plus"></i> Buat Rapat
                        </a>
                    @endcan
                </div>
                
                <!-- Filter Section -->
                <div class="card-body border-bottom">
                    <form method="GET" action="{{ route('meetings.index') }}" class="row g-3">
                        <div class="col-md-3">
                            <label for="project_id" class="form-label">Project</label>
                            <select name="project_id" id="project_id" class="form-select">
                                <option value="">Semua Project</option>
                                @foreach($projects as $project)
                                    <option value="{{ $project->id }}" 
                                            {{ request('project_id') == $project->id ? 'selected' : '' }}>
                                        {{ $project->name }}
                                    </option>
                                @endforeach
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="status" class="form-label">Status</label>
                            <select name="status" id="status" class="form-select">
                                <option value="">Semua Status</option>
                                <option value="scheduled" {{ request('status') == 'scheduled' ? 'selected' : '' }}>Terjadwal</option>
                                <option value="ongoing" {{ request('status') == 'ongoing' ? 'selected' : '' }}>Berlangsung</option>
                                <option value="completed" {{ request('status') == 'completed' ? 'selected' : '' }}>Selesai</option>
                                <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
                            </select>
                        </div>
                        
                        <div class="col-md-2">
                            <label for="start_date" class="form-label">Tanggal Mulai</label>
                            <input type="date" name="start_date" id="start_date" class="form-control" 
                                   value="{{ request('start_date') }}">
                        </div>
                        
                        <div class="col-md-2">
                            <label for="end_date" class="form-label">Tanggal Selesai</label>
                            <input type="date" name="end_date" id="end_date" class="form-control" 
                                   value="{{ request('end_date') }}">
                        </div>
                        
                        <div class="col-md-3 d-flex align-items-end gap-2">
                            <button type="submit" class="btn btn-outline-primary">
                                <i class="fas fa-search"></i> Filter
                            </button>
                            <a href="{{ route('meetings.index') }}" class="btn btn-outline-secondary">
                                <i class="fas fa-undo"></i> Reset
                            </a>
                        </div>
                    </form>
                </div>

                <div class="card-body">
                    @if($meetings->count() > 0)
                        <div class="table-responsive">
                            <table class="table table-striped">
                                <thead>
                                    <tr>
                                        <th>Judul Rapat</th>
                                        <th>Project</th>
                                        <th>Tanggal & Waktu</th>
                                        <th>Periode</th>
                                        <th>Status</th>
                                        <th>Tugas Dibahas</th>
                                        <th>Aksi</th>
                                    </tr>
                                </thead>
                                <tbody>
                                    @foreach($meetings as $meeting)
                                        <tr>
                                            <td>
                                                <strong>{{ $meeting->title }}</strong>
                                                @if($meeting->description)
                                                    <br><small class="text-muted">{{ Str::limit($meeting->description, 50) }}</small>
                                                @endif
                                            </td>
                                            <td>{{ $meeting->project->name }}</td>
                                            <td>
                                                {{ $meeting->meeting_date->format('d M Y') }}<br>
                                                <small class="text-muted">{{ $meeting->meeting_date->format('H:i') }} WIB</small>
                                            </td>
                                            <td>
                                                <span class="badge bg-info">Ke-{{ $meeting->meeting_period }}</span>
                                            </td>
                                            <td>
                                                @switch($meeting->status)
                                                    @case('scheduled')
                                                        <span class="badge bg-primary">Terjadwal</span>
                                                        @break
                                                    @case('ongoing')
                                                        <span class="badge bg-warning">Berlangsung</span>
                                                        @break
                                                    @case('completed')
                                                        <span class="badge bg-success">Selesai</span>
                                                        @break
                                                    @case('cancelled')
                                                        <span class="badge bg-danger">Dibatalkan</span>
                                                        @break
                                                @endswitch
                                            </td>
                                            <td>
                                                <span class="badge bg-secondary">{{ $meeting->tasks->count() }} tugas</span>
                                            </td>
                                            <td>
                                                <div class="btn-group" role="group">
                                                    @can('view', $meeting)
                                                        <a href="{{ route('meetings.show', $meeting) }}" 
                                                           class="btn btn-sm btn-outline-info" title="Lihat">
                                                            <i class="fas fa-eye"></i>
                                                        </a>
                                                    @endcan
                                                    
                                                    @can('update', $meeting)
                                                        <a href="{{ route('meetings.edit', $meeting) }}" 
                                                           class="btn btn-sm btn-outline-warning" title="Edit">
                                                            <i class="fas fa-edit"></i>
                                                        </a>
                                                    @endcan
                                                    
                                                    @can('delete', $meeting)
                                                        <form action="{{ route('meetings.destroy', $meeting) }}" 
                                                              method="POST" class="d-inline" 
                                                              onsubmit="return confirm('Yakin ingin menghapus rapat ini?')">
                                                            @csrf
                                                            @method('DELETE')
                                                            <button type="submit" class="btn btn-sm btn-outline-danger" title="Hapus">
                                                                <i class="fas fa-trash"></i>
                                                            </button>
                                                        </form>
                                                    @endcan
                                                </div>
                                            </td>
                                        </tr>
                                    @endforeach
                                </tbody>
                            </table>
                        </div>
                        
                        {{ $meetings->links() }}
                    @else
                        <div class="text-center py-4">
                            <i class="fas fa-calendar-times fa-3x text-muted mb-3"></i>
                            <h5 class="text-muted">Belum ada rapat</h5>
                            <p class="text-muted">Mulai dengan membuat rapat pertama untuk project Anda.</p>
                            @can('create', App\Models\Meeting::class)
                                <a href="{{ route('meetings.create') }}" class="btn btn-primary">
                                    <i class="fas fa-plus"></i> Buat Rapat
                                </a>
                            @endcan
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </div>
</div>
@endsection