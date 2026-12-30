<?php

namespace App\Http\Controllers;

use App\Models\Log;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;

class AuthController extends Controller
{
    // Proses login pengguna
    public function login(Request $request): RedirectResponse
    {
        $credentials = $request->validate([
            'gmail' => ['required', 'email'],
            'password' => ['required', 'string'],
        ], [
            'gmail.required' => 'Email wajib diisi.',
            'gmail.email' => 'Format email tidak valid.',
            'password.required' => 'Kata sandi wajib diisi.',
        ]);

        if (! Auth::attempt($credentials, $request->boolean('remember'))) {
            return back()
                ->withErrors(['gmail' => 'Email atau kata sandi salah.'])
                ->onlyInput('gmail');
        }

        $request->session()->regenerate();
        Log::record($request->user()?->id, 'Login ke sistem');

        return redirect()->intended($this->redirectPath($request->user()));
    }

    // Proses pendaftaran akun
    public function register(Request $request): RedirectResponse
    {
        $validated = $request->validate([
            'nama' => ['required', 'string', 'max:255'],
            'username' => ['required', 'string', 'max:50', 'alpha_dash', 'unique:users,username'],
            'no_wa' => ['required', 'string', 'max:25'],
            'gmail' => ['required', 'email', 'max:255', 'unique:users,gmail'],
            'password' => ['required', 'string', 'min:6'],
        ], [
            'nama.required' => 'Nama lengkap wajib diisi.',
            'username.required' => 'Username wajib diisi.',
            'username.alpha_dash' => 'Username hanya huruf, angka, strip, dan garis bawah.',
            'username.unique' => 'Username sudah digunakan.',
            'no_wa.required' => 'Nomor WhatsApp wajib diisi.',
            'gmail.required' => 'Email wajib diisi.',
            'gmail.email' => 'Format email tidak valid.',
            'gmail.unique' => 'Email sudah terdaftar.',
            'password.required' => 'Kata sandi wajib diisi.',
            'password.min' => 'Kata sandi minimal 6 karakter.',
        ]);

        $user = User::create([
            'username' => $validated['username'],
            'nama' => $validated['nama'],
            'no_wa' => $validated['no_wa'],
            'gmail' => $validated['gmail'],
            'password' => $validated['password'],
            'role' => 'user',
        ]);

        Auth::login($user);
        $request->session()->regenerate();
        Log::record($user->id, "Registrasi akun baru: {$user->username}");

        return redirect()->intended($this->redirectPath($user));
    }

    // Proses logout pengguna
    public function logout(Request $request): RedirectResponse
    {
        Log::record($request->user()?->id, 'Logout dari sistem');
        Auth::logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        return redirect()->route('login');
    }

    // Tentukan tujuan redirect
    private function redirectPath(User $user): string
    {
        if (in_array($user->role, ['admin', 'owner'], true)) {
            return route('admin.dashboard');
        }

        if (in_array($user->role, ['user', 'peserta'], true)) {
            return route('dashboard');
        }

        return route('catalog');
    }
}
