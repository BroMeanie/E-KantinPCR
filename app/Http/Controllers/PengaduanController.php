<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Collection;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

/** Pengaduan dari pembeli, penjual, dan driver kepada admin. */
class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $pesananTerkait = $this->pesananTerkait();

        return view('kantin.pengaduan', [
            'pesananTerkait' => $pesananTerkait,
            'dipilih' => $pesananTerkait->contains('id', $request->integer('order')) ? $request->integer('order') : null,
            'riwayat' => Pengaduan::with('order')->where('user_id', auth()->id())->latest()->paginate(8),
        ]);
    }

    public function store(Request $request): RedirectResponse
    {
        $idTerkait = $this->pesananTerkait()->pluck('id');

        $data = $request->validate([
            'kategori' => ['required', Rule::in(array_keys(Pengaduan::KATEGORI))],
            'order_id' => ['nullable', 'integer', Rule::in($idTerkait->all())],
            'isi' => ['required', 'string', 'min:10', 'max:1000'],
        ]);

        Pengaduan::create([
            'user_id' => auth()->id(),
            'order_id' => $data['order_id'] ?? null,
            'kategori' => $data['kategori'],
            'isi' => $data['isi'],
            'status' => 'baru',
        ]);

        return redirect()->route('kantin.pengaduan.index')->with('success', 'Pengaduan terkirim. Admin akan menindaklanjutinya.');
    }

    /** Pesanan yang boleh dikaitkan dengan pengaduan oleh pengguna saat ini. */
    private function pesananTerkait(): Collection
    {
        $user = auth()->user();
        $query = Order::with('stan')->latest()->take(30);

        match ($user->role) {
            'pembeli' => $query->where('pembeli_id', $user->id),
            'penjual' => $query->where('stan_id', $user->stanToko()->id),
            default => $query->where('driver_id', $user->id),
        };

        return $query->get();
    }
}
