<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Http\Controllers\UserDashboardController;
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
     * The user has been authenticated.
     */
    /**
     * Handle an incoming authentication request.
     */
    public function store(LoginRequest $request): RedirectResponse
    {
        $request->authenticate();

        $request->session()->regenerate();

        // ইউজার অবজেক্টটি নিন
        $user = auth()->user();

        // রোল চেক করে রিডাইরেক্ট করুন
        if ($user->hasRole('admin')) {
            return redirect()->intended(route('dashboardChart', absolute: false));
        }else if ($user->hasRole('employee')) {
            return redirect()->intended(route('dashboardChart', absolute: false));
        }else if ($user->hasRole('Ictadmin')) {
            return redirect()->intended(route('dashboardChart', absolute: false));
        }

        // ডিফল্ট রিডাইরেক্ট (যদি কোনো রোল না মিলে)
        return redirect()->intended(route('dashboardView', absolute: false));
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
