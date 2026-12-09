<?php

namespace App\Http\Controllers;

use App\Models\Tenant;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    public function showLogin()
    {
        return view('auth.login');
    }

    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $tenant = Tenant::query()->where('email', $credentials['email'])->first();

        if ($tenant !== null) {
            $tenant->useConnection();

            if (Auth::attempt($credentials + ['status' => 'aktif'])) {
                $request->session()->regenerate();
                $request->session()->put('tenant_id', $tenant->id);

                return redirect()->intended(route('dashboard'));
            }
        }

        return back()->withErrors(['email' => 'Email atau password salah, atau akun sudah resign.'])->onlyInput('email');
    }

    public function logout(Request $request)
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
