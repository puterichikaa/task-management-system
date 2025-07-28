<?php

namespace Database\Seeders;

use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\DB;
use App\Models\Role;
use App\Models\Permission;
use App\Models\Menu;

class PermissionsAndMenusSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        // Insert permissions
        $permissions = [
            // User Management
            ['name' => 'view_users', 'display_name' => 'Lihat User', 'group' => 'users'],
            ['name' => 'create_users', 'display_name' => 'Buat User', 'group' => 'users'],
            ['name' => 'edit_users', 'display_name' => 'Edit User', 'group' => 'users'],
            ['name' => 'delete_users', 'display_name' => 'Hapus User', 'group' => 'users'],

            // Task Management
            ['name' => 'view_tasks', 'display_name' => 'Lihat Tugas', 'group' => 'tasks'],
            ['name' => 'create_tasks', 'display_name' => 'Buat Tugas', 'group' => 'tasks'],
            ['name' => 'edit_tasks', 'display_name' => 'Edit Tugas', 'group' => 'tasks'],
            ['name' => 'delete_tasks', 'display_name' => 'Hapus Tugas', 'group' => 'tasks'],
            ['name' => 'assign_tasks', 'display_name' => 'Assign Tugas', 'group' => 'tasks'],

            // Project Management
            ['name' => 'view_projects', 'display_name' => 'Lihat Project', 'group' => 'projects'],
            ['name' => 'create_projects', 'display_name' => 'Buat Project', 'group' => 'projects'],
            ['name' => 'edit_projects', 'display_name' => 'Edit Project', 'group' => 'projects'],
            ['name' => 'delete_projects', 'display_name' => 'Hapus Project', 'group' => 'projects'],
            ['name' => 'assign_project_users', 'display_name' => 'Assign User ke Project', 'group' => 'projects'],

            // Reports
            ['name' => 'view_reports', 'display_name' => 'Lihat Laporan', 'group' => 'reports'],
            ['name' => 'export_reports', 'display_name' => 'Export Laporan', 'group' => 'reports'],

            // Settings
            ['name' => 'manage_settings', 'display_name' => 'Kelola Pengaturan', 'group' => 'settings'],
        ];

        // Tambahkan permissions untuk meetings di array $permissions
        $permissions = [
            // Meeting Management
            ['name' => 'view_meetings', 'display_name' => 'Lihat Rapat', 'group' => 'meetings'],
            ['name' => 'create_meetings', 'display_name' => 'Buat Rapat', 'group' => 'meetings'],
            ['name' => 'edit_meetings', 'display_name' => 'Edit Rapat', 'group' => 'meetings'],
            ['name' => 'delete_meetings', 'display_name' => 'Hapus Rapat', 'group' => 'meetings'],
        ];

        foreach ($permissions as $permission) {
            Permission::create($permission);
        }

        $projectMenu = Menu::create([
            'name' => 'projects',
            'display_name' => 'Project',
            'icon' => 'fas fa-project-diagram',
            'sort_order' => 2,
        ]);

        Menu::create([
            'name' => 'projects.index',
            'display_name' => 'Daftar Project',
            'route' => 'projects.index',
            'url' => '/projects',
            'parent_id' => $projectMenu->id,
            'sort_order' => 1,
        ]);

        Menu::create([
            'name' => 'projects.create',
            'display_name' => 'Buat Project',
            'route' => 'projects.create',
            'url' => '/projects/create',
            'parent_id' => $projectMenu->id,
            'sort_order' => 2,
        ]);

        $reportsMenu = Menu::create([
            'name' => 'reports',
            'display_name' => 'Laporan',
            'icon' => 'fas fa-chart-bar',
            'route' => 'reports.projects',
            'url' => '/reports/projects',
            'parent_id' => null,
            'sort_order' => 5,
            'is_active' => true,
        ]);

        // Menu::create([
        //     'name' => 'reports.projects',
        //     'display_name' => 'Laporan Project',
        //     'icon' => 'fas fa-project-diagram',
        //     'route' => 'reports.projects',
        //     'url' => '/reports/projects',
        //     'parent_id' => $reportsMenu->id,
        //     'sort_order' => 1,
        //     'is_active' => true,
        // ]);

        // Menu::create([
        //     'name' => 'reports.tasks',
        //     'display_name' => 'Laporan Tugas',
        //     'icon' => 'fas fa-tasks',
        //     'route' => 'reports.tasks',
        //     'url' => '/reports/tasks',
        //     'parent_id' => $reportsMenu->id,
        //     'sort_order' => 2,
        //     'is_active' => false,
        // ]);

        // Assign permissions and menus to roles
        $projectManager = Role::where('name', 'Project Manager')->first();
        $operationalManager = Role::where('name', 'Manager Operasional')->first();
        $teamMembers = Role::where('role_type', 'team')->get();

        if ($projectManager) {
            // Project Manager gets all project and task permissions
            $pmPermissions = Permission::whereIn('name', [
                'view_projects',
                'create_projects',
                'edit_projects',
                'delete_projects',
                'assign_project_users',
                'view_tasks',
                'create_tasks',
                'edit_tasks',
                'delete_tasks',
                'assign_tasks',
                'view_reports',
                'view_meetings',
                'create_meetings',
                'edit_meetings',
                'delete_meetings',
            ])->get();

            $projectManager->permissions()->attach($pmPermissions);

            // Project Manager gets project and task menus
            $pmMenus = Menu::whereIn('name', [
                'dashboard',
                'projects',
                'projects.index',
                'projects.create',
                'reports',
                'reports.projects',
                'reports.tasks',
                'meetings',
                'meetings.index',
                'meetings.create',
                'meetings.edit',
                'meetings.delete',
            ])->get();

            $projectManager->menus()->attach($pmMenus);
        }

        if ($operationalManager) {
            // Operational Manager gets all permissions except assign_project_users
            $omPermissions = Permission::whereIn('name', [
                'view_users',
                'create_users',
                'edit_users',
                'delete_users',
                'view_tasks',
                'create_tasks',
                'edit_tasks',
                'delete_tasks',
                'assign_tasks',
                'view_projects',
                'create_projects',
                'edit_projects',
                'delete_projects',
                'view_reports',
                'export_reports',
                'manage_settings',
            ])->get();

            $operationalManager->permissions()->attach($omPermissions);

            // Operational Manager gets all menus including settings
            $omMenus = Menu::whereIn('name', [
                'dashboard',
                'projects',
                'projects.index',
                'projects.create',
                'settings',
                'users',
                'roles',
                'permissions',
                'reports',
                'reports.projects',
                'reports.tasks',
            ])->get();

            $operationalManager->menus()->attach($omMenus);
        }

        if (count($teamMembers) > 0) {
            foreach ($teamMembers as $teamMember) {
                $tmPermissions = Permission::whereIn('name', [
                    'view_projects',
                    'view_tasks',
                    'edit_tasks'
                ])->get();

                $teamMember->permissions()->attach($tmPermissions);

                $tmMenus = Menu::whereIn('name', [
                    'dashboard',
                    'projects',
                    'projects.index',
                    'tasks',
                ])->get();

                $teamMember->menus()->attach($tmMenus);
            }
        }
    }
}

// Create menus
$menus = [
    [
        'name' => 'dashboard',
        'display_name' => 'Dashboard',
        'icon' => 'fas fa-tachometer-alt',
        'route' => 'dashboard',
        'url' => '/dashboard',
        'sort_order' => 1,
    ],
    [
        'name' => 'tasks',
        'display_name' => 'Tugas',
        'route' => 'tasks.index',
        'url' => '/tasks',
        'parent_id' => null,
        'icon' => 'fas fa-tasks',
        'sort_order' => 3,
    ],
    [
        'name' => 'settings',
        'display_name' => 'Pengaturan',
        'icon' => 'fas fa-cogs',
        'url' => '#',
        'parent_id' => null,
        'sort_order' => 90,
        'is_active' => true,
    ],
    [
        'name' => 'users',
        'display_name' => 'Manajemen User',
        'icon' => 'fas fa-users',
        'url' => '/settings/users',
        'parent_id' => null,
        'sort_order' => 1,
        'is_active' => true,
    ],
    [
        'name' => 'roles',
        'display_name' => 'Manajemen Role',
        'icon' => 'fas fa-user-tag',
        'url' => '/settings/roles',
        'parent_id' => null,
        'sort_order' => 2,
        'is_active' => true,
    ],
    [
        'name' => 'permissions',
        'display_name' => 'Manajemen Akses',
        'icon' => 'fas fa-key',
        'url' => '/settings/permissions',
        'parent_id' => null,
        'sort_order' => 3,
        'is_active' => true,
    ]
];

foreach ($menus as $menuData) {
    Menu::create($menuData);
}

// Set parent relationships
$settingsMenu = Menu::where('name', 'settings')->first();
$usersMenu = Menu::where('name', 'users')->first();
$rolesMenu = Menu::where('name', 'roles')->first();
$permissionsMenu = Menu::where('name', 'permissions')->first();

$usersMenu->update(['parent_id' => $settingsMenu->id]);
$rolesMenu->update(['parent_id' => $settingsMenu->id]);
$permissionsMenu->update(['parent_id' => $settingsMenu->id]);

// Tambahkan menu meetings setelah project menu
$meetingsMenu = Menu::create([
    'name' => 'meetings',
    'display_name' => 'Management Rapat',
    'icon' => 'fas fa-calendar-alt',
    'sort_order' => 3,
]);

Menu::create([
    'name' => 'meetings.index',
    'display_name' => 'Daftar Rapat',
    'route' => 'meetings.index',
    'url' => '/meetings',
    'parent_id' => $meetingsMenu->id,
    'sort_order' => 1,
]);

Menu::create([
    'name' => 'meetings.create',
    'display_name' => 'Buat Rapat',
    'route' => 'meetings.create',
    'url' => '/meetings/create',
    'parent_id' => $meetingsMenu->id,
    'sort_order' => 2,
]);

// Update permissions untuk Project Manager
// if ($projectManager) {
//     $pmPermissions = Permission::whereIn('name', [])->get();

//     $projectManager->permissions()->attach($pmPermissions);

//     // Update menus untuk Project Manager
//     $pmMenus = Menu::whereIn('name', [
//         'dashboard',
//         'projects',
//         'projects.index',
//         'projects.create',
//         'reports',
//         'reports.projects',
//         'reports.tasks',
//         'meetings',
//         'meetings.index',
//         'meetings.create',
//     ])->get();

//     $projectManager->menus()->attach($pmMenus);
// }
