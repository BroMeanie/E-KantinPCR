<?php

namespace App\Http\Controllers\Auth;

use App\Http\Controllers\Controller;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\View\View;

class RegisterController extends Controller
{
    public function createPembeli(): View
    {
        return view('auth.register', ['tipe' => 'pembeli']);
    }

    public function storePembeli(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'no_hp' => ['nullable', 'regex:/^\+?[0-9]{8,15}$/'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], $this->pesan());

        $user = User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'no_hp' => $data['no_hp'] ?? null,
            'password' => $data['password'],
            'role' => 'pembeli',
            'status' => User::STATUS_AKTIF,
        ]);

        Auth::login($user);
        $request->session()->regenerate();

        return redirect()->route('dashboard')->with('success', 'Akunmu sudah dibuat. Selamat berbelanja!');
    }

    public function createDriver(): View
    {
        return view('auth.register', ['tipe' => 'driver']);
    }

    public function storeDriver(Request $request): RedirectResponse
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'nim' => ['required', 'regex:/^[0-9]{5,15}$/', 'unique:users,nim'],
            'no_hp' => ['required', 'regex:/^\+?[0-9]{8,15}$/'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
        ], $this->pesan());

        User::create([
            'name' => $data['name'],
            'nim' => $data['nim'],
            'no_hp' => $data['no_hp'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'driver',
            'status' => User::STATUS_MENUNGGU,
        ]);

        return redirect()->route('login')->with('success', 'Pendaftaran driver terkirim. Akunmu aktif setelah disetujui admin.');
    }

    private function pesan(): array
    {
        return [
            'email.unique' => 'Email sudah terdaftar.',
            'nim.unique' => 'NIM sudah terdaftar.',
            'nim.regex' => 'NIM hanya berisi angka (5-15 digit).',
            'no_hp.regex' => 'Nomor HP hanya berisi angka (8-15 digit), boleh diawali +.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
        ];
    }
}
