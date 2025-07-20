<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\Role;
use App\Models\Team;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Validator;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLoginForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'email' => 'required|email',
            'password' => 'required|min:6',
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $credentials = $request->only('email', 'password');
        $remember = $request->boolean('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();
            
            // Log aktivitas login
            $user = Auth::user();
            \Log::info('User logged in', [
                'user_id' => $user->id,
                'email' => $user->email,
                'role' => $user->role->name ?? 'No Role',
                'team' => $user->team->name ?? 'No Team'
            ]);

            return redirect()->intended(route('dashboard'))
                ->with('success', 'Selamat datang, ' . $user->name . '!');
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau password tidak valid.',
        ]);
    }

    public function showRegisterForm()
    {
        if (Auth::check()) {
            return redirect()->route('dashboard');
        }
        
        $roles = Role::roleOnly()->active()->get();
        $teams = Role::teamOnly()->active()->get();
        
        return view('auth.register', compact('roles', 'teams'));
    }

    public function register(Request $request)
    {
        $validator = Validator::make($request->all(), [
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:users',
            'password' => 'required|string|min:6|confirmed',
            'role_id' => 'required|exists:roles,id',
            'team_id' => 'nullable|exists:roles,id', // Sekarang merujuk ke roles table
        ]);

        if ($validator->fails()) {
            return back()->withErrors($validator)->withInput();
        }

        $userData = [
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
        ];

        // Jika user memilih team, set team sebagai role utama dan role sebagai primary_role
        if ($request->team_id) {
            $userData['role_id'] = $request->team_id;
            $userData['primary_role_id'] = $request->role_id;
        } else {
            $userData['role_id'] = $request->role_id;
        }

        $user = User::create($userData);
        Auth::login($user);
        
        // Log aktivitas registrasi
        \Log::info('New user registered', [
            'user_id' => $user->id,
            'email' => $user->email,
            'role' => $user->role->name,
            'permission_role' => $user->getPermissionRole()->name ?? 'No Role'
        ]);

        return redirect()->route('dashboard')
            ->with('success', 'Akun berhasil dibuat! Selamat datang, ' . $user->name . '!');
    }

    public function dashboard()
    {
        $user = Auth::user();
        
        // Data untuk dashboard berdasarkan role
        $data = [
            'user' => $user,
            'role' => $user->getPermissionRole(),
            'team' => $user->isInTeam() ? $user->role : null,
            'accessible_menus' => $user->getAccessibleMenus(),
        ];

        // Data spesifik berdasarkan role
        if ($user->canManageProjects()) {
            $data['total_projects'] = $user->createdProjects()->count();
            $data['managed_projects'] = $user->managedProjects()->count();
            $data['recent_projects'] = $user->createdProjects()->latest()->take(5)->get();
        }

        if ($user->isInTeam()) {
            $data['assigned_projects'] = $user->assignedProjects()->count();
            $data['pending_tasks'] = $user->getPendingTasks()->count();
            $data['overdue_tasks'] = $user->getOverdueTasks()->count();
            $data['recent_tasks'] = $user->assignedTasks()->latest()->take(5)->get();
        }

        return view('dashboard', $data);
    }

    public function logout(Request $request)
    {
        $user = Auth::user();
        
        // Log aktivitas logout
        \Log::info('User logged out', [
            'user_id' => $user->id,
            'email' => $user->email
        ]);

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Anda telah berhasil logout.');
    }
}