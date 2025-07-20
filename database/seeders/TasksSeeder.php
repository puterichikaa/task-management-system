<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use App\Models\Project;
use App\Models\User;
use App\Models\Task;
use App\Models\TaskComment;
use Carbon\Carbon;

class TasksSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Ambil data dari cache yang dibuat oleh ProjectsSeeder
        $seededProjects = cache()->get('seeded_projects');
        $seededUsers = cache()->get('seeded_users');

        // Fallback jika cache tidak ada
        if (!$seededProjects || !$seededUsers) {
            $this->command->warn('No cached data from ProjectsSeeder. Using database query.');
            $seededProjects = Project::all();
            $seededUsers = [
                'project_manager' => User::whereHas('role', function ($query) {
                    $query->where('name', 'Project Manager');
                })->first(),
                'operational_manager' => User::whereHas('role', function ($query) {
                    $query->where('name', 'Manager Operasional');
                })->first(),
                'backend_users' => User::whereHas('role', function ($query) {
                    $query->where('name', 'Backend');
                })->get()->toArray(),
                'frontend_users' => User::whereHas('role', function ($query) {
                    $query->where('name', 'Frontend');
                })->get()->toArray(),
                'uiux_users' => User::whereHas('role', function ($query) {
                    $query->where('name', 'UI/UX');
                })->get()->toArray(),
            ];
        }

        // Convert to collection if it's an array (from cache)
        if (is_array($seededProjects)) {
            $seededProjects = collect($seededProjects);
        }

        if (!$seededUsers['project_manager']) {
            $this->command->error('Project Manager not found. Please run ProjectsSeeder first.');
            return;
        }

        if ($seededProjects->isEmpty()) {
            $this->command->error('No projects found. Please run ProjectsSeeder first.');
            return;
        }

        // Gabungkan semua users untuk assignment
        $allUsers = collect([
            $seededUsers['project_manager'],
            $seededUsers['operational_manager']
        ])->filter();

        foreach (['backend_users', 'frontend_users', 'uiux_users'] as $userType) {
            if (isset($seededUsers[$userType]) && is_array($seededUsers[$userType])) {
                $allUsers = $allUsers->merge($seededUsers[$userType]);
            }
        }

        // Template tasks berdasarkan jenis dan tim
        $taskTemplates = [
            'backend' => [
                [
                    'title' => 'Setup Database Schema',
                    'description' => 'Create and configure database tables, relationships, and indexes for optimal performance',
                    'priority' => 'high',
                    'estimated_hours' => 8,
                    'status' => 'done'
                ],
                [
                    'title' => 'API Development',
                    'description' => 'Develop RESTful API endpoints with proper authentication and validation',
                    'priority' => 'high',
                    'estimated_hours' => 20,
                    'status' => 'todo'
                ],
                [
                    'title' => 'Database Optimization',
                    'description' => 'Optimize database queries and implement caching strategies',
                    'priority' => 'medium',
                    'estimated_hours' => 12,
                    'status' => 'todo'
                ],
                [
                    'title' => 'Security Implementation',
                    'description' => 'Implement security measures including input validation and SQL injection prevention',
                    'priority' => 'urgent',
                    'estimated_hours' => 16,
                    'status' => 'done'
                ]
            ],
            'frontend' => [
                [
                    'title' => 'UI Component Development',
                    'description' => 'Create reusable UI components using modern frontend framework',
                    'priority' => 'high',
                    'estimated_hours' => 16,
                    'status' => 'todo'
                ],
                [
                    'title' => 'Responsive Design Implementation',
                    'description' => 'Ensure application works seamlessly across all device sizes',
                    'priority' => 'medium',
                    'estimated_hours' => 12,
                    'status' => 'todo'
                ],
                [
                    'title' => 'Frontend Testing',
                    'description' => 'Write unit tests and integration tests for frontend components',
                    'priority' => 'medium',
                    'estimated_hours' => 10,
                    'status' => 'todo'
                ],
                [
                    'title' => 'Performance Optimization',
                    'description' => 'Optimize frontend performance including lazy loading and code splitting',
                    'priority' => 'medium',
                    'estimated_hours' => 8,
                    'status' => 'todo'
                ]
            ],
            'uiux' => [
                [
                    'title' => 'User Research & Analysis',
                    'description' => 'Conduct user research and analyze user behavior patterns',
                    'priority' => 'high',
                    'estimated_hours' => 12,
                    'status' => 'done'
                ],
                [
                    'title' => 'Wireframe & Mockup Design',
                    'description' => 'Create detailed wireframes and high-fidelity mockups',
                    'priority' => 'high',
                    'estimated_hours' => 16,
                    'status' => 'done'
                ],
                [
                    'title' => 'Design System Creation',
                    'description' => 'Develop comprehensive design system with style guide',
                    'priority' => 'medium',
                    'estimated_hours' => 14,
                    'status' => 'todo'
                ],
                [
                    'title' => 'Usability Testing',
                    'description' => 'Conduct usability testing and gather user feedback',
                    'priority' => 'medium',
                    'estimated_hours' => 8,
                    'status' => 'todo'
                ]
            ],
            'general' => [
                [
                    'title' => 'Project Documentation',
                    'description' => 'Create comprehensive project documentation and user manual',
                    'priority' => 'low',
                    'estimated_hours' => 6,
                    'status' => 'todo'
                ],
                [
                    'title' => 'Code Review & Quality Assurance',
                    'description' => 'Conduct thorough code review and ensure code quality standards',
                    'priority' => 'medium',
                    'estimated_hours' => 8,
                    'status' => 'todo'
                ],
                [
                    'title' => 'Deployment & DevOps',
                    'description' => 'Setup deployment pipeline and configure production environment',
                    'priority' => 'high',
                    'estimated_hours' => 10,
                    'status' => 'todo'
                ]
            ]
        ];

        foreach ($seededProjects as $project) {
            $projectTasks = [];

            // Pilih tasks berdasarkan users yang assigned ke project
            $assignedUsers = $project->assignedUsers;

            foreach ($assignedUsers as $user) {
                $userRole = $user->role->name ?? 'general';
                $roleKey = strtolower($userRole);

                // Ambil tasks sesuai role user
                if (isset($taskTemplates[$roleKey])) {
                    $roleTasks = collect($taskTemplates[$roleKey])->shuffle()->take(rand(2, 3));
                    foreach ($roleTasks as $taskData) {
                        $projectTasks[] = array_merge($taskData, ['assigned_user' => $user]);
                    }
                }
            }

            // Tambahkan beberapa general tasks
            $generalTasks = collect($taskTemplates['general'])->shuffle()->take(rand(1, 2));
            foreach ($generalTasks as $taskData) {
                $projectTasks[] = array_merge($taskData, ['assigned_user' => $assignedUsers->random()]);
            }

            // Create tasks untuk project ini
            foreach ($projectTasks as $taskData) {
                $assignedUser = $taskData['assigned_user'];
                $assignedBy = $project->projectManager ?? $seededUsers['project_manager'];

                // Set due date berdasarkan status
                $dueDate = Carbon::now()->addDays(rand(5, 30));
                if ($taskData['status'] === 'done') {
                    $dueDate = Carbon::now()->subDays(rand(1, 10));
                }

                $task = Task::create([
                    'title' => $taskData['title'],
                    'description' => $taskData['description'],
                    'project_id' => $project->id,
                    'assigned_to' => $assignedUser->id,
                    'assigned_by' => $assignedBy->id,
                    'status' => $taskData['status'],
                    'priority' => $taskData['priority'],
                    'due_date' => $dueDate,
                    'started_at' => in_array($taskData['status'], ['done']) ? Carbon::now()->subDays(rand(1, 7)) : null,
                    'completed_at' => $taskData['status'] === 'done' ? Carbon::now()->subDays(rand(0, 3)) : null,
                ]);

                // Tambahkan comment untuk assignment
                TaskComment::create([
                    'task_id' => $task->id,
                    'user_id' => $assignedBy->id,
                    'comment' => "Task assigned to {$assignedUser->name} from {$assignedUser->role->name} team",
                    'type' => 'assignment',
                ]);

                // Tambahkan comments berdasarkan status
                if (in_array($taskData['status'], ['done'])) {
                    TaskComment::create([
                        'task_id' => $task->id,
                        'user_id' => $assignedUser->id,
                        'comment' => 'Started working on this task. Initial analysis completed.',
                        'type' => 'status_change',
                    ]);
                }

                if ($taskData['status'] === 'done') {
                    TaskComment::create([
                        'task_id' => $task->id,
                        'user_id' => $assignedUser->id,
                        'comment' => 'Task completed successfully. All acceptance criteria met.',
                        'type' => 'status_change',
                    ]);
                }

                // Tambahkan random comments untuk simulasi aktivitas
                if (rand(1, 3) === 1) {
                    $randomComments = [
                        'Making good progress on this task.',
                        'Need some clarification on the requirements.',
                        'Encountered a technical challenge, working on solution.',
                        'Updated implementation based on feedback.',
                        'Coordinating with team members for dependencies.',
                        'Testing completed, everything looks good.',
                        'Documentation updated with latest changes.'
                    ];

                    TaskComment::create([
                        'task_id' => $task->id,
                        'user_id' => $allUsers->random()->id,
                        'comment' => $randomComments[array_rand($randomComments)],
                        'type' => 'comment',
                    ]);
                }
            }
        }

        // Clear cache setelah selesai
        cache()->forget('seeded_projects');
        cache()->forget('seeded_users');

        $this->command->info('Tasks seeded successfully!');
        $this->command->info('Created tasks for ' . $seededProjects->count() . ' projects with team-specific assignments.');
    }
}
