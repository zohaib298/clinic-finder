<?php

namespace App\Http\Controllers;

use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function create(): View
    {
        return view('auth.login');
    }

    public function store(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        if (! Auth::attempt($credentials)) {
            return back()->withErrors(['email' => 'These details do not match an account.'])->onlyInput('email');
        }
        $request->session()->regenerate();

        return redirect()->intended(route('admin.facilities.index'));
    }

    /** Public demo: one click signs in as the demo admin. Data resets on its own. */
    public function demo(Request $request): RedirectResponse
    {
        $user = User::where('email', 'demo@clinicfinder.test')->firstOrFail();
        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('admin.facilities.index');
    }

    public function destroy(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('home');
    }
}
