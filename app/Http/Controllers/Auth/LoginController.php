<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Inertia\Inertia;
use Inertia\Response;

class LoginController extends Controller
{
    public function index(): Response
    {
        return Inertia::render('auth/login');
    }

    public function login(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'email' => 'required|email|max:244',
            'password' => 'required|string|max:244',
        ]);

        // ONLY ADMINS CAN LOGIN, SAME ERROR FOR ALL FAILURES TO NOT REVEAL ADMIN EMAILS
        if (! Auth::attempt([...$validated, 'is_admin' => true], true)) {
            return errorRedirectBackWithMessage('Entered credentials are incorrect.');
        }

        $request->session()->regenerate();

        return redirect()->intended(route('dashboard.index'));
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
