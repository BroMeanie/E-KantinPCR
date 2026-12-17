<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pengaduan;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;
use Illuminate\View\View;

class PengaduanController extends Controller
{
    public function index(Request $request): View
    {
        $filter = array_key_exists($request->query('status'), Pengaduan::STATUS) ? $request->query('status') : 'semua';
        $query = Pengaduan::with(['user', 'order'])->latest();

        if ($filter !== 'semua') {
            $query->where('status', $filter);
        }

        return view('manajemen.pengaduan.index', [
            'pengaduan' => $query->paginate(10)->withQueryString(),
            'filter' => $filter,
            'jumlah' => Pengaduan::selectRaw('status, count(*) as total')->groupBy('status')->pluck('total', 'status'),
        ]);
    }

    public function update(Request $request, Pengaduan $pengaduan): RedirectResponse
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Pengaduan::STATUS))],
            'tanggapan' => ['nullable', 'string', 'max:1000'],
        ]);

        $pengaduan->update([
            'status' => $data['status'],
            'tanggapan' => $data['tanggapan'] ?? null,
            'ditanggapi_at' => filled($data['tanggapan'] ?? null) ? now() : $pengaduan->ditanggapi_at,
        ]);

        return back()->with('success', 'Pengaduan diperbarui.');
    }
}
