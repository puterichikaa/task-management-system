@extends('layouts.app')

@section('content')
<div class="container">
    <h1>Edit Tugas: {{ $task->title }}</h1>

    <form action="{{ route('projects.tasks.update', [$project, $task]) }}" method="POST">
        @csrf
        @method('PUT')

        <div class="form-group">
            <label for="title">Judul</label>
            <input type="text" name="title" id="title" class="form-control" value="{{ $task->title }}" required>
        </div>

        <div class="form-group">
            <label for="description">Deskripsi</label>
            <textarea name="description" id="description" class="form-control">{{ $task->description }}</textarea>
        </div>

        <div class="form-group">
            <label for="assigned_to">Ditugaskan kepada</label>
            <select name="assigned_to" id="assigned_to" class="form-control" required>
                @foreach($users as $user)
                    <option value="{{ $user->id }}" {{ $task->assigned_to == $user->id ? 'selected' : '' }}>{{ $user->name }}</option>
                @endforeach
            </select>
        </div>

        <div class="form-group">
            <label for="due_date">Tanggal Jatuh Tempo</label>
            <input type="date" name="due_date" id="due_date" class="form-control" value="{{ $task->due_date ? $task->due_date->format('Y-m-d') : '' }}">
        </div>

        <div class="form-group">
            <label for="priority">Prioritas</label>
            <select name="priority" id="priority" class="form-control" required>
                <option value="low" {{ $task->priority == 'low' ? 'selected' : '' }}>Low</option>
                <option value="medium" {{ $task->priority == 'medium' ? 'selected' : '' }}>Medium</option>
                <option value="high" {{ $task->priority == 'high' ? 'selected' : '' }}>High</option>
                <option value="urgent" {{ $task->priority == 'urgent' ? 'selected' : '' }}>Urgent</option>
            </select>
        </div>

        <div class="form-group">
            <label for="status">Prioritas</label>
            <select name="status" id="status" class="form-control" required>
                <option value="todo" {{ $task->status == 'todo' ? 'selected' : '' }}>Todo</option>
                <option value="done" {{ $task->status == 'done' ? 'selected' : '' }}>Done</option>
                <option value="cancelled" {{ $task->status == 'cancelled' ? 'selected' : '' }}>Cancelled</option>
            </select>
        </div>

        <button type="submit" class="btn btn-primary">Perbarui Tugas</button>
        <a href="{{ route('projects.show', $project) }}" class="btn btn-secondary">Batal</a>
    </form>
</div>
@endsection