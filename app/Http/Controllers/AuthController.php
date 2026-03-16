<?php

namespace App\Http\Controllers;

use App\Models\User;
use App\Models\ActivityLog;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request)
    {
        $credentials = $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required'],
        ]);

        if (!Auth::attempt($credentials, $request->boolean('remember'))) {
            ActivityLog::log(
                'login',
                'auth',
                'Tentative echouee pour : ' . $request->email
            );
            throw ValidationException::withMessages([
                'email' => ['Les identifiants fournis sont incorrects.'],
            ]);
        }

        $request->session()->regenerate();

        ActivityLog::log(
            'login',
            'auth',
            'Connexion de ' . Auth::user()->name . ' (' . Auth::user()->role . ')'
        );

        return $this->redirectByRole(Auth::user()->role);
    }

    public function showRegister()
    {
        return view('auth.register');
    }

    public function register(Request $request)
    {
        $validated = $request->validate([
            'name'     => ['required', 'string', 'max:100'],
            'email'    => ['required', 'string', 'email', 'max:150', 'unique:users'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'phone'    => ['nullable', 'string', 'max:20'],
        ]);

        $user = User::create([
            'name'     => $validated['name'],
            'email'    => $validated['email'],
            'password' => Hash::make($validated['password']),
            'phone'    => $validated['phone'] ?? null,
            'role'     => 'caissier',
        ]);

        Auth::login($user);

        ActivityLog::log(
            'create',
            'auth',
            'Inscription de ' . $user->name . ' (' . $user->email . ')',
            $user
        );

        return redirect()->route('home')->with('success', 'Compte cree avec succes !');
    }

    public function logout(Request $request)
    {
        if (auth()->check()) {
            ActivityLog::log(
                'logout',
                'auth',
                'Deconnexion de ' . auth()->user()->name . ' (' . auth()->user()->role . ')'
            );
        }

        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    protected function redirectByRole($role)
    {
        return match ($role) {
            'admin'        => redirect()->route('admin.dashboard'),
            'gestionnaire' => redirect()->route('gestionnaire.dashboard'),
            'caissier'     => redirect()->route('caissier.dashboard'),
            default        => redirect()->route('home'),
        };
    }
}
