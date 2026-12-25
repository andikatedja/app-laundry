<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Lang;

class LoginController extends Controller
{
    /**
     * Method to show login view
     */
    public function show(): View
    {
        return view('auth.login');
    }

    /**
     * Method to authenticate login
     */
    public function authenticate(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->has('remember');

        if (Auth::attempt($credentials, $remember)) {
            $request->session()->regenerate();

            $user = Auth::user();

            if (! $user) {
                return redirect()->route('login.show')
                    ->with('error', Lang::get('auth.error_email_password'))
                    ->withInput();
            }

            return redirect()->route($user->role->homeRoute());
        }

        return redirect()->route('login.show')
            ->with('error', Lang::get('auth.error_email_password'))
            ->withInput();
    }

    /**
     * Method to logout user from session
     */
    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();

        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login.show')
            ->with('success', Lang::get('auth.logout_success'));
    }
}
