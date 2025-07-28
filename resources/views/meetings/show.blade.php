@extends('layouts.app')

@section('title', 'Detail Rapat')

@section('content')
<div class="container-fluid">
    <div class="row justify-content-center">
        <div class="col-md-10">
            <div class="card">
                <div class="card-header d-flex justify-content-between align-items-center">
                    <h3 class="card-title mb-0">{{ $meeting->title }}</h3>
                    <div>
                        @can('update', $meeting)
                            <a href="{{ route('meetings.edit', $meeting) }}" class="btn btn-warning btn-sm">
                                <i class="fas fa-edit"></i> Edit
                            </a>
                        @endcan
                        @can('delete', $meeting)
                            <form action="{{ route('meetings.destroy', $meeting) }}" method="POST" class="d-inline" 
                                  onsubmit="return confirm('Yakin ingin menghapus rapat ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="fas fa-trash"></i> Hapus
                                </button>
                            </form>
                        @endcan
                    </div>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6">
                            <h5>Informasi Rapat</h5>
                            <table class="table table-borderless">
                                <tr>
                                    <td width="30%"><strong>Project:</strong></td>
                                    <td>{{ $meeting->project->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Periode:</strong></td>
                                    <td>Rapat ke-{{ $meeting->meeting_period }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Tanggal & Waktu:</strong></td>
                                    <td>
                                        {{ $meeting->meeting_date->format('d M Y, H:i') }} WIB
                                    </td>
                                </tr>
                                <tr>
                                    <td><strong>Status:</strong></td>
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
                                </tr>
                                <tr>
                                    <td><strong>Dibuat oleh:</strong></td>
                                    <td>{{ $meeting->creator->name }}</td>
                                </tr>
                                <tr>
                                    <td><strong>Dibuat pada:</strong></td>
                                    <td>{{ $meeting->created_at->format('d M Y, H:i') }} WIB</td>
                                </tr>
                            </table>
                        </div>
                        
                        <div class="col-md-6">
                            <h5>Tugas yang Dibahas</h5>
                            @if($meeting->tasks->count() > 0)
                                <div class="list-group">
                                    @foreach($meeting->tasks as $task)
                                        <div class="list-group-item">
                                            <div class="d-flex justify-content-between align-items-start">
                                                <div>
                                                    <h6 class="mb-1">{{ $task->title }}</h6>
                                                    <small class="text-muted">{{ $task->description }}</small>
                                                </div>
                                                <span class="badge bg-{{ $task->status === 'done' ? 'success' : ($task->status === 'todo' ? 'warning' : 'secondary') }}">
                                                    {{ ucfirst($task->status) }}
                                                </span>
                                            </div>
                                        </div>
                                    @endforeach
                                </div>
                            @else
                                <p class="text-muted">Tidak ada tugas yang dibahas dalam rapat ini.</p>
                            @endif
                        </div>
                    </div>
                    
                    @if($meeting->description)
                        <hr>
                        <h5>Deskripsi</h5>
                        <p>{{ $meeting->description }}</p>
                    @endif
                    
                    @if($meeting->agenda)
                        <hr>
                        <h5>Agenda Rapat</h5>
                        <div class="bg-light p-3 rounded">
                            {!! nl2br(e($meeting->agenda)) !!}
                        </div>
                    @endif
                    
                    @if($meeting->minutes)
                        <hr>
                        <h5>Notulensi Rapat</h5>
                        <div class="bg-light p-3 rounded">
                            {!! nl2br(e($meeting->minutes)) !!}
                        </div>
                    @endif
                </div>
                <div class="card-footer">
                    <a href="{{ route('meetings.index') }}" class="btn btn-secondary">
                        <i class="fas fa-arrow-left"></i> Kembali ke Daftar Rapat
                    </a>
                </div>
            </div>
        </div>
    </div>
</div>
@endsection