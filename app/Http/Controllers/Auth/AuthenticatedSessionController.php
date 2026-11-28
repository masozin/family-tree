<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthenticatedSessionController extends Controller
{
    /**
     * Display the login view.
     */
    public function create(): View
    {
        return view('auth.login');
    }

    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        $user = auth()->user();

        if ($user->hasRole('super_admin')) {
            return redirect()->route('super-admin.dashboard');
        } elseif ($user->hasRole('family_admin')) {

            // Pastikan user benar-benar punya relasi family agar tidak error "Attempt to read property on null"
            if ($user->family) {
                return redirect()->route('family-admin.families.show', ['slug' => $user->family->slug]);
            }

            // Antitesis/Fallback jika ternyata family_admin belum punya/terikat ke keluarga mana pun
            return redirect()->route('dashboard')->with('error', 'Anda belum terdaftar di keluarga mana pun.');
        }
        return redirect('/');
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        $user = auth()->user();
        $slug = $user->family->slug ?? '';

        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        if ($user->hasRole('family_admin')) {
            return redirect()->route('families.show', ['slug' => $slug]);
        }

        return redirect('/');
    }
}
