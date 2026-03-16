<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class LoginController extends Controller
{
    public function authenticated(Request $request, $user)
    {
        return match ($user->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'gestionnaire' => redirect()->route('gestionnaire.dashboard'),
            'caissier' => redirect()->route('caissier.dashboard'),
            default => redirect('/'),
        };
    }
}
