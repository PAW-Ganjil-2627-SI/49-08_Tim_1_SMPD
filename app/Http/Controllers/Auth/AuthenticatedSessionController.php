<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\LoginRequest;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\URL;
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

        $role = $request->user()->role;
        URL::defaults(['role' => $role]);

        $intended = $request->session()->get('url.intended');
        if (is_string($intended)) {
            $path = parse_url($intended, PHP_URL_PATH) ?? '';
            $otherRole = $role === 'admin' ? 'petugas' : 'admin';
            if ($path === '/'.$otherRole || str_starts_with($path, '/'.$otherRole.'/')) {
                $request->session()->forget('url.intended');
            }
        }

        return redirect()->intended(route('dashboard', ['role' => $role], absolute: false));
    }

    /**
     * Destroy an authenticated session.
     */
    public function destroy(Request $request): RedirectResponse
    {
        Auth::guard('web')->logout();

        $request->session()->invalidate();

        $request->session()->regenerateToken();

        return redirect('/');
    }
}
