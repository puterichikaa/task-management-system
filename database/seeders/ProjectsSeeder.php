<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\User;
use App\Models\Role;
use Illuminate\Support\Facades\Hash;

class ProjectsSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil roles
        $projectManagerRole = Role::where('name', 'Project Manager')->first();
        $operationalManagerRole = Role::where('name', 'Manager Operasional')->first();
        $backendRole = Role::where('name', 'Backend')->first();
        $frontendRole = Role::where('name', 'Frontend')->first();
        $uiuxRole = Role::where('name', 'UI/UX')->first();

        if (!$projectManagerRole || !$operationalManagerRole) {
            $this->command->warn('Required roles not found. Please run RolesSeeder first.');
            return;
        }

        // Buat Project Manager
        $projectManager = User::firstOrCreate(
            ['email' => 'pm@example.com'],
            [
                'name' => 'John Project Manager',
                'password' => Hash::make('password'),
                'role_id' => $projectManagerRole->id,
                'address' => 'Jl. Sudirman No. 123, Jakarta Pusat, DKI Jakarta 10220',
                'phone_number' => '+62812-3456-7890',
            ]
        );

        // Buat Operational Manager
        $operationalManager = User::firstOrCreate(
            ['email' => 'om@example.com'],
            [
                'name' => 'Sarah Operational Manager',
                'password' => Hash::make('password'),
                'role_id' => $operationalManagerRole->id,
                'address' => 'Jl. Gatot Subroto No. 456, Jakarta Selatan, DKI Jakarta 12930',
                'phone_number' => '+62813-4567-8901',
            ]
        );

        // Buat Tim Backend
        $backendUsers = [];
        if ($backendRole) {
            $backendUsers[] = User::firstOrCreate(
                ['email' => 'backend1@example.com'],
                [
                    'name' => 'Ahmad Backend Developer',
                    'password' => Hash::make('password'),
                    'role_id' => $backendRole->id,
                    'address' => 'Jl. Kebon Jeruk No. 789, Jakarta Barat, DKI Jakarta 11530',
                    'phone_number' => '+62814-5678-9012',
                ]
            );

            $backendUsers[] = User::firstOrCreate(
                ['email' => 'backend2@example.com'],
                [
                    'name' => 'Budi Senior Backend',
                    'password' => Hash::make('password'),
                    'role_id' => $backendRole->id,
                    'address' => 'Jl. Cempaka Putih No. 321, Jakarta Pusat, DKI Jakarta 10510',
                    'phone_number' => '+62815-6789-0123',
                ]
            );
        }

        // Buat Tim Frontend
        $frontendUsers = [];
        if ($frontendRole) {
            $frontendUsers[] = User::firstOrCreate(
                ['email' => 'frontend1@example.com'],
                [
                    'name' => 'Citra Frontend Developer',
                    'password' => Hash::make('password'),
                    'role_id' => $frontendRole->id,
                    'address' => 'Jl. Kelapa Gading No. 654, Jakarta Utara, DKI Jakarta 14240',
                    'phone_number' => '+62816-7890-1234',
                ]
            );

            $frontendUsers[] = User::firstOrCreate(
                ['email' => 'frontend2@example.com'],
                [
                    'name' => 'Dani React Developer',
                    'password' => Hash::make('password'),
                    'role_id' => $frontendRole->id,
                    'address' => 'Jl. Pondok Indah No. 987, Jakarta Selatan, DKI Jakarta 12310',
                    'phone_number' => '+62817-8901-2345',
                ]
            );
        }

        // Buat Tim UI/UX
        $uiuxUsers = [];
        if ($uiuxRole) {
            $uiuxUsers[] = User::firstOrCreate(
                ['email' => 'uiux1@example.com'],
                [
                    'name' => 'Eka UI Designer',
                    'password' => Hash::make('password'),
                    'role_id' => $uiuxRole->id,
                    'address' => 'Jl. Menteng No. 147, Jakarta Pusat, DKI Jakarta 10310',
                    'phone_number' => '+62818-9012-3456',
                ]
            );

            $uiuxUsers[] = User::firstOrCreate(
                ['email' => 'uiux2@example.com'],
                [
                    'name' => 'Fani UX Researcher',
                    'password' => Hash::make('password'),
                    'role_id' => $uiuxRole->id,
                    'address' => 'Jl. Kemang No. 258, Jakarta Selatan, DKI Jakarta 12560',
                    'phone_number' => '+62819-0123-4567',
                ]
            );
        }

        // Buat sample projects
        $projects = [
            [
                'name' => 'Sistem Manajemen Tugas',
                'description' => 'Pengembangan aplikasi manajemen tugas untuk tim dengan fitur lengkap termasuk dashboard, project management, dan task tracking.',
                'start_date' => '2024-01-01',
                'end_date' => '2024-06-30',
                'status' => 'in_progress',
                'priority' => 'high',
                'budget' => 50000000,
                'created_by' => $projectManager->id,
                'project_manager_id' => $projectManager->id,
            ],
            [
                'name' => 'Website Company Profile',
                'description' => 'Pembuatan website company profile baru dengan desain modern dan responsive untuk meningkatkan brand awareness.',
                'start_date' => '2024-02-01',
                'end_date' => '2024-04-30',
                'status' => 'planning',
                'priority' => 'medium',
                'budget' => 25000000,
                'created_by' => $projectManager->id,
                'project_manager_id' => $projectManager->id,
            ],
            [
                'name' => 'Mobile App E-Commerce',
                'description' => 'Pengembangan aplikasi mobile e-commerce dengan fitur pembayaran digital dan tracking pengiriman.',
                'start_date' => '2024-03-01',
                'end_date' => '2024-08-31',
                'status' => 'planning',
                'priority' => 'high',
                'budget' => 75000000,
                'created_by' => $operationalManager->id,
                'project_manager_id' => $projectManager->id,
            ],
            [
                'name' => 'Sistem Inventory Management',
                'description' => 'Implementasi sistem manajemen inventory untuk optimalisasi stok dan supply chain management.',
                'start_date' => '2024-01-15',
                'end_date' => '2024-05-15',
                'status' => 'in_progress',
                'priority' => 'medium',
                'budget' => 40000000,
                'created_by' => $operationalManager->id,
                'project_manager_id' => $operationalManager->id,
            ],
            [
                'name' => 'Dashboard Analytics',
                'description' => 'Pembuatan dashboard analytics untuk monitoring performa bisnis dengan visualisasi data real-time.',
                'start_date' => '2024-02-15',
                'end_date' => '2024-06-15',
                'status' => 'in_progress',
                'priority' => 'medium',
                'budget' => 35000000,
                'created_by' => $projectManager->id,
                'project_manager_id' => $projectManager->id,
            ]
        ];

        $createdProjects = [];
        foreach ($projects as $projectData) {
            $project = Project::create($projectData);
            $createdProjects[] = $project;

            // Assign users ke project berdasarkan jenis project
            $allTeamUsers = array_merge($backendUsers, $frontendUsers, $uiuxUsers);

            // Untuk setiap project, assign 2-4 users secara random
            $assignedUsers = collect($allTeamUsers)->random(rand(2, min(4, count($allTeamUsers))));

            foreach ($assignedUsers as $user) {
                $project->assignedUsers()->attach($user->id, [
                    'assigned_at' => now(),
                    'assigned_by' => $project->project_manager_id,
                ]);
            }
        }

        $this->command->info('Projects and users seeded successfully!');
        $this->command->info('Created ' . count($createdProjects) . ' projects with assigned team members.');

        // Simpan data untuk TasksSeeder
        cache()->put('seeded_projects', $createdProjects, now()->addHours(1));
        cache()->put('seeded_users', [
            'project_manager' => $projectManager,
            'operational_manager' => $operationalManager,
            'backend_users' => $backendUsers,
            'frontend_users' => $frontendUsers,
            'uiux_users' => $uiuxUsers,
        ], now()->addHours(1));
    }
}
