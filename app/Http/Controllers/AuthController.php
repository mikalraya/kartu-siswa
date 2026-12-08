<?php

namespace App\Http\Controllers;

use App\Models\Student;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class AuthController extends Controller
{
    public function showLogin(): View
    {
        return view('auth.login');
    }

    /** Guru & admin masuk dengan email, siswa masuk dengan NIS. */
    public function login(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'login' => ['required', 'string', 'max:255'],
            'password' => ['required', 'string'],
        ]);

        $login = trim($data['login']);
        $akun = str_contains($login, '@')
            ? ['email' => $login]
            : ['id' => Student::where('nis', $login)->value('user_id') ?? 0];

        if (! Auth::attempt([...$akun, 'password' => $data['password']], $request->boolean('ingat'))) {
            return back()
                ->withErrors(['login' => 'Email/NIS atau password salah.'])
                ->onlyInput('login');
        }

        $request->session()->regenerate();

        return redirect()->intended($request->user()->homeUrl());
    }

    public function logout(Request $request): RedirectResponse
    {
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }
}
