<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    
    <title>{{ config('app.name', 'Task Management System') }} - @yield('title', 'Dashboard')</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Custom CSS -->
    <style>
        .sidebar {
            min-height: 100vh;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
        }
        .sidebar .nav-link {
            color: rgba(255, 255, 255, 0.8);
            border-radius: 8px;
            margin: 2px 0;
            transition: all 0.3s ease;
            position: relative;
        }
        .sidebar .nav-link:hover,
        .sidebar .nav-link.active {
            background-color: rgba(255, 255, 255, 0.1);
            color: white;
            transform: translateX(5px);
        }
        .sidebar .nav .nav {
            padding-left: 1rem;
        }
        .sidebar .nav .nav .nav-link {
            font-size: 0.9em;
            padding: 0.5rem 0.75rem;
        }
        .sidebar .nav-link.has-children::after {
            content: '\f107';
            font-family: 'Font Awesome 6 Free';
            font-weight: 900;
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            transition: transform 0.3s ease;
        }
        .sidebar .nav-link.has-children.collapsed::after {
            transform: translateY(-50%) rotate(-90deg);
        }
        .sidebar .submenu {
            background-color: rgba(0, 0, 0, 0.1);
            border-radius: 8px;
            margin: 2px 0;
            padding: 0.5rem 0;
        }
        .sidebar .submenu .nav-link {
            padding: 0.4rem 1rem;
            margin: 1px 0.5rem;
            font-size: 0.85em;
        }
        .main-content {
            background-color: #f8f9fa;
            min-height: 100vh;
        }
        .card {
            border: none;
            border-radius: 12px;
            box-shadow: 0 2px 10px rgba(0, 0, 0, 0.1);
        }
        .btn-primary {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            border: none;
        }
        .btn-primary:hover {
            background: linear-gradient(135deg, #5a6fd8 0%, #6a4190 100%);
        }
    </style>
    
    @stack('styles')
</head>
<body>
    <div class="container-fluid">
        <div class="row">
            @auth
            <!-- Sidebar -->
            <nav class="col-md-3 col-lg-2 d-md-block sidebar collapse">
                <div class="position-sticky pt-3">
                    <div class="text-center mb-4">
                        <h5 class="text-white">Task Management</h5>
                        <small class="text-white-50">{{ Auth::user()->role->name ?? 'User' }}</small>
                    </div>
                    
                    <ul class="nav flex-column">
                        @if(Auth::user()->role)
                            @php
                                $accessibleMenus = Auth::user()->getAccessibleMenus();
                                // @dd($accessibleMenus);
                                $currentRoute = request()->route()->getName();
                            @endphp
                            
                            @foreach($accessibleMenus as $menu)
                                @if($menu->children && $menu->children->count() > 0)
                                    @php
                                        $hasActiveChild = false;
                                        $isProjectMenu = $menu->is_project_menu ?? false;
                                        $isTaskMenu = $menu->is_task_menu ?? false;
                                        
                                        // Check if any child is active
                                        foreach($menu->children as $child) {
                                            if (isset($child->route) && $currentRoute === $child->route) {
                                                $hasActiveChild = true;
                                                break;
                                            }
                                        }
                                    @endphp
                                    
                                    <li class="nav-item">
                                        <a class="nav-link d-flex align-items-center {{ $hasActiveChild ? 'active' : '' }}" 
                                           data-bs-toggle="collapse" 
                                           href="#collapse{{ $menu->name }}" 
                                           role="button" 
                                           aria-expanded="{{ $hasActiveChild ? 'true' : 'false' }}" 
                                           aria-controls="collapse{{ $menu->name }}">
                                            <i class="{{ $menu->icon ?? 'fas fa-circle' }} me-2"></i>
                                            <span>{{ $menu->display_name }}</span>
                                            <i class="fas fa-chevron-down ms-auto transition-transform {{ $hasActiveChild ? 'rotate-180' : '' }}"></i>
                                        </a>
                                        <div class="collapse {{ $hasActiveChild ? 'show' : '' }}" id="collapse{{ $menu->name }}">
                                            <ul class="nav flex-column ms-3">
                                                @foreach($menu->children as $child)
                                                    <li class="nav-item">
                                                        @if($isProjectMenu)
                                                            <a class="nav-link py-2 {{ (isset($child->route) && $currentRoute === $child->route) ? 'active' : '' }}" 
                                                               href="{{ $child->url }}">
                                                                <i class="{{ $child->icon ?? 'fas fa-folder' }} me-2"></i>
                                                                {{ $child->display_name }}
                                                                <span class="badge bg-primary ms-auto">Project</span>
                                                            </a>
                                                        @elseif($isTaskMenu)
                                                            <a class="nav-link py-2" href="{{ $child->url }}">
                                                                <i class="{{ $child->icon ?? 'fas fa-tasks' }} me-2"></i>
                                                                {{ $child->display_name }}
                                                                <span class="badge bg-success ms-auto">{{ $child->task_count ?? 0 }}</span>
                                                            </a>
                                                        @else
                                                            <a class="nav-link py-2 {{ (isset($child->route) && $currentRoute === $child->route) ? 'active' : '' }}" 
                                                               href="{{ $child->url ?? '#' }}">
                                                                <i class="{{ $child->icon ?? 'fas fa-circle' }} me-2"></i>
                                                                {{ $child->display_name }}
                                                            </a>
                                                        @endif
                                                    </li>
                                                @endforeach
                                            </ul>
                                        </div>
                                    </li>
                                @else
                                    <li class="nav-item">
                                        <a class="nav-link {{ (isset($menu->route) && $currentRoute === $menu->route) ? 'active' : '' }}" 
                                           href="{{ $menu->url ?? '#' }}">
                                            <i class="{{ $menu->icon ?? 'fas fa-circle' }} me-2"></i>
                                            {{ $menu->display_name }}
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        @endif
                    </ul>
                </div>
            </nav>
            @endauth
            
            <!-- Main content -->
            <main class="@auth col-md-9 ms-sm-auto col-lg-10 @else col-12 @endauth px-md-4 main-content">
                @auth
                <!-- Top Navigation -->
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">@yield('title', 'Dashboard')</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="dropdown">
                            <button class="btn btn-outline-secondary dropdown-toggle" type="button" data-bs-toggle="dropdown">
                                <i class="fas fa-user me-2"></i>{{ Auth::user()->name }}
                            </button>
                            <ul class="dropdown-menu">
                                <li><a class="dropdown-item" href="#"><i class="fas fa-user-cog me-2"></i>Profile</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li>
                                    <a class="dropdown-item" href="{{ route('logout') }}"
                                       onclick="event.preventDefault(); document.getElementById('logout-form').submit();">
                                        <i class="fas fa-sign-out-alt me-2"></i>Logout
                                    </a>
                                </li>
                            </ul>
                        </div>
                    </div>
                </div>
                @endauth
                
                <!-- Flash Messages -->
                @if(session('success'))
                    <div class="alert alert-success alert-dismissible fade show" role="alert">
                        <i class="fas fa-check-circle me-2"></i>{{ session('success') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if(session('error'))
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-circle me-2"></i>{{ session('error') }}
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                @if($errors->any())
                    <div class="alert alert-danger alert-dismissible fade show" role="alert">
                        <i class="fas fa-exclamation-triangle me-2"></i>
                        <ul class="mb-0">
                            @foreach($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                @endif
                
                <!-- Page Content -->
                @yield('content')
            </main>
        </div>
    </div>
    
    @auth
    <!-- Logout Form -->
    <form id="logout-form" action="{{ route('logout') }}" method="POST" class="d-none">
        @csrf
    </form>
    @endauth
    <script src="/js/jquery-3.7.1.min.js"></script>
    
    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Custom JavaScript for Menu -->
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Auto-expand submenu if current page is in submenu
            const activeSubmenuItem = document.querySelector('.submenu .nav-link.active');
            if (activeSubmenuItem) {
                const submenu = activeSubmenuItem.closest('.submenu');
                const parentToggle = document.querySelector(`[href="#${submenu.id}"]`);
                
                if (submenu && parentToggle) {
                    submenu.classList.add('show');
                    parentToggle.classList.remove('collapsed');
                    parentToggle.setAttribute('aria-expanded', 'true');
                }
            }
            
            // Handle submenu toggle animation
            const submenuToggles = document.querySelectorAll('.nav-link.has-children');
            submenuToggles.forEach(toggle => {
                toggle.addEventListener('click', function() {
                    // Toggle collapsed class for arrow animation
                    setTimeout(() => {
                        const isExpanded = this.getAttribute('aria-expanded') === 'true';
                        if (isExpanded) {
                            this.classList.remove('collapsed');
                        } else {
                            this.classList.add('collapsed');
                        }
                    }, 10);
                });
            });
        });
    </script>
    
    @stack('scripts')
</body>
</html>