<!DOCTYPE html>
<html>
<head>
    <meta charset="utf-8">
    <title>Laporan Project dengan Tugas Per User</title>
    <style>
        body { font-family: Arial, sans-serif; font-size: 12px; }
        h1 { text-align: center; font-size: 18px; margin-bottom: 20px; }
        h2 { font-size: 16px; margin-top: 30px; margin-bottom: 10px; }
        h3 { font-size: 14px; margin-top: 20px; margin-bottom: 10px; }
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
        .project-info { margin-bottom: 15px; padding: 10px; background-color: #f9f9f9; border: 1px solid #ddd; }
        .user-section { margin-bottom: 20px; padding-left: 15px; }
        .logo { text-align: left; margin: 20px 0; }
        .logo img { max-width: 120px; height: auto; }
    </style>
</head>
<body>
    <table width="100%" style="border-bottom: 2px solid #00bcd4; padding-bottom: 10px; margin-bottom: 20px;">
    <tr>
        <!-- Logo Perusahaan -->
        <td style="width: 20%; vertical-align: top;">
            <img src="{{ public_path('img/tmb_logo.png') }}" alt="TMB Logo" style="width: 100px;">
        </td>

         <!-- Nama dan Alamat Perusahaan (Tengah) -->
        <td style="width: 110%; text-align: center;">
            <div style="font-size: 20px; font-weight: bold;">PT. Tekno Maju Bermartabat</div>
            <div style="font-size: 14px;">
                Jl. Magna Terrace Block mc / 107. Summarecon, Rancabolang, Gedebage, <br>
                Kota. Bandung, Jawa Barat, 40295
            </div>
        </td>
        <!-- Kontak Perusahaan -->
        <td style="width: 40%; text-align: right; vertical-align: top;">
            <div style="font-size: 18px; font-weight: bold; color: #00bcd4;">Contact Us</div>
            <div style="font-size: 14px; color: #00bcd4;">+6285220893943</div>
        </td>
    </tr>
</table>

</table>

    <div class="header" style="display: flex; justify-content: space-between; align-items: center;">
    <div>
        <h1 style="margin: 0;">Laporan Project dengan Tugas Per User</h1>
    </div>
    </div>

    
    @forelse ($projects as $project)
    <div class="project-info">
        <h2>{{ $project->name }}</h2>
        <p>
            <strong>Project Manager:</strong> {{ $project->projectManager->name ?? 'Tidak ada' }} | 
            <strong>Status:</strong> <span class="status-{{ $project->status }}">{{ ucfirst(str_replace('_', ' ', $project->status)) }}</span> | 
            <strong>Prioritas:</strong> <span class="priority-{{ $project->priority }}">{{ ucfirst($project->priority) }}</span>
        </p>
        <p>
            <strong>Budget:</strong> Rp {{ number_format($project->budget, 0, ',', '.') }}
        </p>
        <p>
            <strong>Deskripsi Project:</strong> {{ $project->description ?? 'Tidak ada' }}
        </p>
       <p>
            <strong>Tanggal Mulai:</strong> {{ $project->start_date->format('d M Y') }} | 
            <strong>Tanggal Selesai:</strong> {{ $project->end_date->format('d M Y') }} | 
            <strong>Progress:</strong> {{ $project->stats['completion_percentage'] }}% |
            <strong>Periode:</strong>
             @if(!empty($filter_period['start']) && !empty($filter_period['end']))
                 {{ $filter_period['start'] }} - {{ $filter_period['end'] }}
             @elseif(!empty($project->earliestTaskDate) && !empty($project->latestTaskDate))
                 {{ \Carbon\Carbon::parse($project->earliestTaskDate)->format('d M Y') }} -
                 {{ \Carbon\Carbon::parse($project->latestTaskDate)->format('d M Y') }}
             @else
                Selama Project Dimulai sampai Saat ini 
            @endif
        </p>

        <p>
            <strong>Total Tugas:</strong> {{ $project->stats['total_tasks'] }} | 
            <strong>Selesai:</strong> {{ $project->stats['completed_tasks'] }} | 
            <strong>Pending:</strong> {{ $project->stats['pending_tasks'] }} | 
            <strong>Terlambat:</strong> {{ $project->stats['overdue_tasks'] }}
        </p>
    </div>
    
    @if(count($project->tasksByUser) > 0)
        <!-- Logo TMB -->
        
        
        @foreach($project->tasksByUser as $userId => $userTasks)
            @php $userTeam = $userTasks->first()->assignedUser; @endphp
            <div class="user-section">
                <h3>{{ $userTeam->name ?? 'User ID: '.$userId }}</h3>
                
                <table>
                    <thead>
                        <tr>
                            <th>Judul Tugas</th>
                            <th>Status</th>
                            <th>Prioritas</th>
                            <th>Tenggat Waktu</th>
                            <th>Tanggal Selesai</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($userTasks as $task)
                        <tr>
                            <td>{{ $task->title }}</td>
                            <td class="status-{{ $task->status }}">
                                {{ ucfirst($task->status) }}
                            </td>
                            <td class="priority-{{ $task->priority }}">
                                {{ ucfirst($task->priority) }}
                            </td>
                            <td class="{{ $task->due_date && $task->due_date->isPast() && $task->status !== 'done' ? 'overdue' : '' }}">
                                {{ $task->due_date ? $task->due_date->setTimezone('Asia/Jakarta')->format('d M Y') : '-' }}
                            </td>
                            <td>
                                {{ $task->completed_at ? $task->completed_at->setTimezone('Asia/Jakarta')->format('d M Y H:i') : '-' }}
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    @else
        <p class="text-center">Tidak ada tugas yang ditemukan untuk project ini</p>
    @endif
    
    <div style="page-break-after: always;"></div>
    @empty
    <p class="text-center">Tidak ada project yang ditemukan</p>
    @endforelse

    <div class="header">
        <p>Tanggal Cetak: {{ now()->setTimezone('Asia/Jakarta')->format('d F Y H:i') }} WIB</p>
        <p>Dicetak oleh: {{ $user->name }}</p>
    </div>
    
    <div class="footer">
        <p>Task Management System-PT.Tekno Maju Bermartabat &copy; {{ date('Y') }}</p>
    </div>
</body>
</html>