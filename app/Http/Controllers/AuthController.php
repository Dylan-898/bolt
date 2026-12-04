<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        $datos = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $valido = Auth::attempt([
            'correo' => $datos['email'],
            'password' => $datos['password'],
            'estado' => 'activo',
        ]);

        if (! $valido) {
            throw ValidationException::withMessages(['email' => 'Credenciales incorrectas o usuario inactivo.']);
        }

        $request->session()->regenerate();

        return redirect()->intended(route('solicitudes.index'));
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
