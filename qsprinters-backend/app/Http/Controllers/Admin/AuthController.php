<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class AuthController extends Controller
{
    public function showLogin(Request $request)
    {
        if ($request->session()->get('is_admin')) {
            return redirect()->route('admin.orders.index');
        }

        return view('admin.login');
    }

    public function login(Request $request)
    {
        $request->validate([
            'email'    => ['required', 'email'],
            'password' => ['required', 'string'],
        ]);

        $adminEmail    = (string) config('qsprinters.admin_email');
        $adminPassword = (string) config('qsprinters.admin_password');

        $ok = $adminPassword !== ''
            && hash_equals(strtolower($adminEmail), strtolower($request->email))
            && hash_equals($adminPassword, $request->password);

        if (! $ok) {
            return back()->withInput($request->only('email'))
                ->withErrors(['email' => 'Wrong email or password (or ADMIN_PASSWORD is not set in .env).']);
        }

        $request->session()->regenerate();
        $request->session()->put('is_admin', true);

        return redirect()->route('admin.orders.index');
    }

    public function logout(Request $request)
    {
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('admin.login');
    }
}
