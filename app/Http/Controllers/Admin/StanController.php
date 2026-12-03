<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Stan;
use App\Models\User;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class StanController extends Controller
{
    public function index(): View
    {
        return view('manajemen.stan.index', [
            'dataStan' => Stan::withCount(['penjual', 'products', 'orders'])->orderBy('nama_stan')->get(),
        ]);
    }

    public function create(): View
    {
        return view('manajemen.stan.form', ['stan' => new Stan(['is_aktif' => true, 'jenis' => 'Makanan', 'lokasi' => 'Kantin PCR'])]);
    }

    public function store(Request $request): RedirectResponse
    {
        $stan = Stan::create($this->validated($request));

        return redirect()->route('admin.stan.index')->with('success', "Stan {$stan->nama_stan} berhasil ditambahkan. Sekarang buat akun penjualnya.");
    }

    public function edit(Stan $stan): View
    {
        return view('manajemen.stan.form', ['stan' => $stan]);
    }

    public function update(Request $request, Stan $stan): RedirectResponse
    {
        $stan->update($this->validated($request, $stan));

        // Nama toko penjual mengikuti nama stan.
        User::where('stan_id', $stan->id)->update(['nama_toko' => $stan->nama_stan]);

        return redirect()->route('admin.stan.index')->with('success', 'Data stan berhasil diubah.');
    }

    public function destroy(Stan $stan): RedirectResponse
    {
        if ($stan->orders()->exists()) {
            return back()->with('error', 'Stan yang sudah punya pesanan tidak bisa dihapus. Nonaktifkan saja lewat menu Ubah.');
        }

        if ($stan->penjual()->exists()) {
            return back()->with('error', 'Masih ada akun penjual di stan ini. Hapus atau pindahkan akun penjualnya dulu.');
        }

        $stan->delete();

        return redirect()->route('admin.stan.index')->with('success', 'Stan berhasil dihapus.');
    }

    private function validated(Request $request, ?Stan $stan = null): array
    {
        $data = $request->validate([
            'nama_stan' => ['required', 'string', 'max:100', Rule::unique('stan', 'nama_stan')->ignore($stan)],
            'jenis' => ['required', Rule::in(Stan::JENIS)],
            'nama_pemilik' => ['nullable', 'string', 'max:100'],
            'lokasi' => ['nullable', 'string', 'max:150'],
            'no_whatsapp' => ['nullable', 'regex:/^\+?[0-9]{8,15}$/'],
        ], [
            'nama_stan.required' => 'Nama stan wajib diisi.',
            'nama_stan.unique' => 'Nama stan sudah dipakai.',
            'jenis.required' => 'Jenis stan wajib dipilih.',
            'no_whatsapp.regex' => 'Nomor WhatsApp hanya berisi angka (8-15 digit), boleh diawali +.',
        ]);
        $data['is_aktif'] = $request->boolean('is_aktif');

        return $data;
    }
}
