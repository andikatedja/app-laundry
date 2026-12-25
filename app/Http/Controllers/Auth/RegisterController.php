<?php

namespace App\Http\Controllers\Auth;

use App\Enums\Role;
use App\Http\Controllers\Controller;
use App\Http\Requests\Auth\RegisterAdminRequest;
use App\Http\Requests\Auth\RegisterMemberRequest;
use App\Models\User;
use Illuminate\Contracts\View\View;
use Illuminate\Http\RedirectResponse;
use Illuminate\Support\Facades\Lang;

class RegisterController extends Controller
{
    /**
     * Method to show register view
     */
    public function show(): View
    {
        return view('auth.register');
    }

    /**
     * Method to register a new user
     */
    public function register(RegisterMemberRequest $request): RedirectResponse
    {
        User::create($request->safe()->all());

        return redirect()->route('login.show')
            ->with('success', Lang::get('auth.register_success'));
    }

    /**
     * Method to show register admin view
     */
    public function registerAdminView(): View
    {
        return view('auth.registerAdmin');
    }

    /**
     * Method to add new admin-level user
     */
    public function registerAdmin(RegisterAdminRequest $request): RedirectResponse
    {
        // Check if secret key is the same
        $secret = (string) config('auth.register_admin_secret');

        if ($secret === '' || ! hash_equals($secret, (string) $request->input('secret'))) {
            return redirect()->route('register.admin')
                ->with('error', 'Secret key salah.');
        }

        $user = new User(
            $request->safe()->all()
        );
        $user->role = Role::Admin;
        $user->saveOrFail();

        return redirect()->route('login.show')
            ->with('success', Lang::get('auth.register_success'));
    }
}
