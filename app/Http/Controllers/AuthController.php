<?php

namespace App\Http\Controllers;

use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    /** "/" sends each user to the first page their role can open. */
    public function home(): RedirectResponse
    {
        if (! Auth::check()) {
            return redirect()->route('login');
        }

        return redirect()->route(Auth::user()->isAdmin() ? 'month-salary.index' : 'salary-editor.index');
    }

    public function showLogin(): View|RedirectResponse
    {
        if (Auth::check()) {
            return redirect()->route('home');
        }

        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'username' => ['required', 'string'],
            'password' => ['required', 'string'],
        ]);

        if (Auth::attempt(['username' => $data['username'], 'password' => $data['password']])) {
            $request->session()->regenerate();

            return redirect()->route('home');
        }

        return back()->withErrors(['username' => 'Wrong username or password.'])->onlyInput('username');
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
