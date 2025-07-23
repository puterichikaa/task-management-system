<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Project</title>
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
        .status-planning { color: #6c757d; }
        .status-active { color: #007bff; }
        .status-on_hold { color: #ffc107; }
        .status-completed { color: #28a745; }
        .status-cancelled { color: #dc3545; }
        .priority-low { color: #28a745; }
        .priority-medium { color: #ffc107; }
        .priority-high { color: #dc3545; }
        .priority-urgent { color: #343a40; }
    </style>
</head>
<body>
    <div class="header">
        <h1>Laporan Project</h1>
        <p>Tanggal Cetak: {{ now()->format('d F Y H:i') }}</p>
        <p>Dicetak oleh: {{ $user->name }}</p>
    </div>
    
    <table>
        <thead>
            <tr>
                <th>Nama Project</th>
                <th>Project Manager</th>
                <th>Status</th>
                <th>Prioritas</th>
                <th>Tanggal Mulai</th>
                <th>Tanggal Selesai</th>
                <th>Progress</th>
                <th>Total Tugas</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($projects as $project)
            <tr>
                <td>{{ $project->name }}</td>
                <td>{{ $project->projectManager->name ?? 'Tidak ada' }}</td>
                <td class="status-{{ $project->status }}">
                    {{ ucfirst(str_replace('_', ' ', $project->status)) }}
                </td>
                <td class="priority-{{ $project->priority }}">
                    {{ ucfirst($project->priority) }}
                </td>
                <td>{{ $project->start_date->format('d M Y') }}</td>
                <td>{{ $project->end_date->format('d M Y') }}</td>
                <td>{{ $project->stats['completion_percentage'] }}%</td>
                <td>
                    Total: {{ $project->stats['total_tasks'] }}<br>
                    Selesai: {{ $project->stats['completed_tasks'] }}<br>
                    Pending: {{ $project->stats['pending_tasks'] }}<br>
                    Terlambat: {{ $project->stats['overdue_tasks'] }}
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-center">Tidak ada project yang ditemukan</td>
            </tr>
            @endforelse
        </tbody>
    </table>
    
    <div class="footer">
        <p>Task Management System &copy; {{ date('Y') }}</p>
    </div>
</body>
</html>