<?php

namespace App\Http\Controllers\Siswa;

use App\Http\Controllers\Controller;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rules\Password;
use Illuminate\View\View;

/** Siswa mengganti password awal yang diberikan admin. */
class PasswordController extends Controller
{
    public function edit(): View
    {
        return view('saya.password');
    }

    public function update(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'current_password' => ['required', 'current_password'],
            'password' => ['required', 'confirmed', Password::min(8)],
        ], [
            'current_password.current_password' => 'Password lama salah.',
        ]);

        $request->user()->update(['password' => $data['password']]);

        return redirect()->route('saya.password.edit')->with('status', 'Password diganti.');
    }
}
