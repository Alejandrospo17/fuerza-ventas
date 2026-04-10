<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class LoginController extends Controller
{
    public function show()
    {
        return view('auth.index', [
            'mode' => 'login',
        ]);
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validateWithBag('login', [
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        // intentar iniciar sesión
        if (! Auth::attempt([
            'email' => $validated['email'],
            'password' => $validated['password'],
        ], $request->boolean('remember'))) {
            return back()
                ->withErrors([
                    'email' => 'Las credenciales no son correctas.',
                ], 'login')
                ->withInput([
                    'auth_mode' => 'login',
                    'email' => $validated['email'],
                ]);
        }

        $request->session()->regenerate();

        return redirect()->route('dashboard')
            ->with('success', 'Bienvenido al sistema.');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        // cerrar la sesión
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login')
            ->with('success', 'Sesión cerrada correctamente.');
    }
}
