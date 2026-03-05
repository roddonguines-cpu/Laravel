<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use App\Models\User;
use App\Models\Role;
use App\Models\Employee;

class AuthController extends Controller
{
    /**
     * Show the login form.
     */
    public function showLoginForm()
    {
        // If already logged in, redirect to appropriate dashboard
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.login');
    }

    /**
     * Handle an authentication attempt.
     */
    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (Auth::attempt($credentials)) {
            $request->session()->regenerate();
            
            return $this->redirectBasedOnRole(Auth::user());
        }

        return back()->withErrors([
            'email' => 'The provided credentials do not match our records.',
        ])->onlyInput('email');
    }

    /**
     * Log the user out of the application.
     */
    public function logout(Request $request)
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect('/login');
    }

    /**
     * Redirect the user based on their role name.
     */
    protected function redirectBasedOnRole($user)
    {
        $roleName = optional($user->role)->name;

        switch ($roleName) {
            case 'Super Admin':
            case 'Admin':
                return redirect()->intended('/dashboard'); // Admins go to standard dashboard
            case 'Employee':
                return redirect()->intended('/employees'); // Employees go to their dedicated dashboard
            default:
                // Default fallback if a role doesn't match standard views
                return redirect()->intended('/dashboard');
        }
    }

    /**
     * Show the employee registration form.
     */
    public function showRegistrationForm()
    {
        // If already logged in, redirect to appropriate dashboard
        if (Auth::check()) {
            return $this->redirectBasedOnRole(Auth::user());
        }

        return view('auth.register');
    }

    /**
     * Handle an employee registration.
     */
    public function register(Request $request)
    {
        $validated = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:users', 'unique:employees'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ]);

        // Find Employee role
        $employeeRole = Role::where('name', 'Employee')->first();

        // Create User
        $user = User::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'password' => Hash::make($validated['password']),
            'role_id' => $employeeRole->id ?? null,
        ]);

        // Create Employee Profile
        Employee::create([
            'name' => $validated['name'],
            'email' => $validated['email'],
            'status' => 'active',
            // Department / Position can be left null for initial registration
        ]);

        // Log the user in
        Auth::login($user);

        \App\Models\ActivityLog::create([
            'user_id' => $user->id,
            'action' => 'User Registration',
            'description' => "New employee registered: {$user->name}."
        ]);

        return $this->redirectBasedOnRole($user);
    }
}
