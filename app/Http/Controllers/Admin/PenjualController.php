<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PenjualController extends Controller
{
    public function index(): View
    {
        return view('manajemen.penjual.index', [
            'penjual' => User::with('stan')->where('role', 'penjual')->orderBy('name')->get(),
        ]);
    }

    public function create(): View
    {
        return view('manajemen.penjual.form', ['akun' => new User(), 'dataStan' => Stan::orderBy('nama_stan')->get()]);
    }

    public function store(Request $request): RedirectResponse
    {
        $data = $this->validated($request);
        $stan = Stan::findOrFail($data['stan_id']);

        User::create([
            'name' => $data['name'],
            'email' => $data['email'],
            'password' => $data['password'],
            'role' => 'penjual',
            'status' => User::STATUS_AKTIF,
            'stan_id' => $stan->id,
            'nama_toko' => $stan->nama_stan,
        ]);

        return redirect()->route('admin.penjual.index')->with('success', "Akun penjual {$data['name']} untuk {$stan->nama_stan} berhasil dibuat.");
    }

    public function edit(User $penjual): View
    {
        abort_unless($penjual->role === 'penjual', 404);

        return view('manajemen.penjual.form', ['akun' => $penjual, 'dataStan' => Stan::orderBy('nama_stan')->get()]);
    }

    public function update(Request $request, User $penjual): RedirectResponse
    {
        abort_unless($penjual->role === 'penjual', 404);

        $data = $this->validated($request, $penjual);
        $stan = Stan::findOrFail($data['stan_id']);

        $penjual->fill([
            'name' => $data['name'],
            'email' => $data['email'],
            'stan_id' => $stan->id,
            'nama_toko' => $stan->nama_stan,
        ]);

        if (filled($data['password'] ?? null)) {
            $penjual->password = $data['password'];
        }

        $penjual->save();

        return redirect()->route('admin.penjual.index')->with('success', 'Akun penjual berhasil diperbarui.');
    }

    public function destroy(User $penjual): RedirectResponse
    {
        abort_unless($penjual->role === 'penjual', 404);

        $nama = $penjual->name;
        $penjual->delete();

        return redirect()->route('admin.penjual.index')->with('success', "Akun penjual {$nama} dihapus.");
    }

    private function validated(Request $request, ?User $akun = null): array
    {
        return $request->validate([
            'name' => ['required', 'string', 'max:100'],
            'email' => ['required', 'email', 'max:255', Rule::unique('users', 'email')->ignore($akun)],
            'stan_id' => ['required', 'exists:stan,id'],
            'password' => [$akun ? 'nullable' : 'required', 'string', 'min:8'],
        ], [
            'stan_id.required' => 'Pilih stan untuk penjual ini.',
            'email.unique' => 'Email sudah dipakai akun lain.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
        ]);
    }
}
