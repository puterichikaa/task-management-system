<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Tugas</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { text-align: center; font-size: 18px; margin-bottom: 20px; }
        table { width: 100%; border-collapse: collapse; margin-bottom: 20px; }
        th, td { border: 1px solid #ddd; padding: 8px; text-align: left; }
        th { background-color: #f2f2f2; }
        .header { margin-bottom: 30px; }
        .footer { margin-top: 30px; font-size: 10px; text-align: center; }
        .text-center { text-align: center; }
        .text-right { text-align: right; }
        .status-todo { color: #ffc107; }
        .status-done { color: #28a745; }
        .priority-low { color: #28a745; }
        .priority-medium { color: #ffc107; }
        .priority-high { color: #dc3545; }
        .priority-urgent { color: #343a40; }
        .overdue { color: #dc3545; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Tugas</h1>
        <p>Tanggal Cetak: {{ now()->format('d F Y H:i') }}</p>
        <p>Dicetak oleh: {{ $user->name }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Judul Tugas</th>
                <th>Project</th>
                <th>Ditugaskan Kepada</th>
                <th>Status</th>
                <th>Prioritas</th>
                <th>Tenggat Waktu</th>
                <th>Tanggal Selesai</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($tasks as $task)
            <tr>
                <td>{{ $task->title }}</td>
                <td>{{ $task->project->name }}</td>
                <td>{{ $task->assignedUser->name ?? 'Tidak ada' }}</td>
                <td class="status-{{ $task->status }}">
                    {{ ucfirst($task->status) }}
                </td>
                <td class="priority-{{ $task->priority }}">
                    {{ ucfirst($task->priority) }}
                </td>
                <td class="{{ $task->due_date && $task->due_date->isPast() && $task->status !== 'done' ? 'overdue' : '' }}">
                    {{ $task->due_date ? $task->due_date->format('d M Y') : '-' }}
                </td>
                <td>
                    {{ $task->completed_at ? $task->completed_at->format('d M Y H:i') : '-' }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-center">Tidak ada tugas yang ditemukan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Task Management System &copy; {{ date('Y') }}</p>
    </div>
</body>
</html>