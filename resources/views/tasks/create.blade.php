@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Tambah Tugas Baru untuk Project: {{ $project->name }}</h1>

    <form action="{{ route('projects.tasks.store', $project) }}" method="POST">
        @csrf
        <div class="form-group">
            <label for="title">Judul</label>
            <input type="text" name="title" id="title" class="form-control" required>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea name="description" id="description" class="form-control"></textarea>
        </div>

        <div class="form-group">
            <label for="assigned_to">Ditugaskan kepada</label>
            <select name="assigned_to" id="assigned_to" class="form-control" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}">{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="due_date">Tanggal Jatuh Tempo</label>
            <input type="date" name="due_date" id="due_date" class="form-control">
        </div>

        <div class="form-group">
            <label for="priority">Prioritas</label>
            <select name="priority" id="priority" class="form-control" required>
                <option value="low">Rendah</option>
                <option value="medium">Sedang</option>
                <option value="high">Tinggi</option>
                <option value="urgent">Mendesak</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Simpan Tugas</button>
        <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection