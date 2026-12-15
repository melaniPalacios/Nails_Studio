<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\RateLimiter;
use Illuminate\Support\Str;
use Illuminate\View\View;

class AuthController extends Controller
{
    /**
     * Muestra el formulario de acceso al panel privado de administración.
     */
    public function showLogin(Request $request): View|RedirectResponse
    {
        if ($request->user()?->esAdministrador()) {
            return redirect()->route('agenda.index');
        }

        return view('auth.login');
    }

    /**
     * Autentica al usuario del panel privado con protección contra fuerza bruta.
     */
    public function login(Request $request): RedirectResponse
    {
        if ($request->user()?->esAdministrador()) {
            return redirect()->route('agenda.index');
        }

        $request->merge([
            'email' => Str::lower(trim((string) $request->input('email'))),
        ]);

        $credenciales = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'email.required' => 'Ingresa tu correo electrónico.',
            'email.email' => 'Ingresa un correo electrónico válido.',
            'password.required' => 'Ingresa tu contraseña.',
        ]);

        $throttleKey = Str::transliterate($credenciales['email'].'|'.$request->ip());

        if (RateLimiter::tooManyAttempts($throttleKey, 5)) {
            $segundos = RateLimiter::availableIn($throttleKey);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => "Demasiados intentos fallidos. Intenta de nuevo en {$segundos} segundos.",
                ]);
        }

        if (! Auth::attemptWhen($credenciales, fn (User $user): bool => $user->esAdministrador(), $request->boolean('remember'))) {
            RateLimiter::hit($throttleKey, 60);

            return back()
                ->withInput($request->only('email', 'remember'))
                ->withErrors([
                    'email' => 'Las credenciales ingresadas no son válidas.',
                ]);
        }

        RateLimiter::clear($throttleKey);
        $request->session()->regenerate();

        return redirect()->intended(route('agenda.index'));
    }

    /**
     * Cierra la sesión administrativa e invalida el token de sesión actual.
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()
            ->route('login')
            ->with('status', 'Sesión cerrada correctamente.');
    }
}
