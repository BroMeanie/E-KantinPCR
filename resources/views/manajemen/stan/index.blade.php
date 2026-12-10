@extends('layouts.kantin.app')

@section('title', 'Kelola Stan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="k-eyebrow">Admin Kantin PCR</span>
            <h1 class="mt-1 text-3xl font-bold text-primary">Kelola stan</h1>
            <p class="mt-1 text-gray-500">Daftarkan stan baru, ubah data, atau nonaktifkan stan.</p>
        </div>
        <a href="{{ route('admin.stan.create') }}" class="k-btn k-btn-primary"><i class="fas fa-plus"></i> Tambah stan</a>
    </div>

    <section class="overflow-hidden rounded-2xl bg-white shadow">
        <div class="overflow-x-auto">
            <table class="k-table">
                <thead><tr><th>Stan</th><th>Jenis</th><th>Lokasi</th><th>WhatsApp</th><th>Penjual</th><th>Produk</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($dataStan as $s)
                    <tr>
                        <td><strong class="text-gray-900">{{ $s->nama_stan }}</strong>@if ($s->nama_pemilik)<small class="block text-gray-400">{{ $s->nama_pemilik }}</small>@endif</td>
                        <td>{{ $s->jenis }}</td>
                        <td>{{ $s->lokasi ?? '-' }}</td>
                        <td>{{ $s->no_whatsapp ?? '-' }}</td>
                        <td>{{ $s->penjual_count }}</td>
                        <td>{{ $s->products_count }}</td>
                        <td><span class="k-pill {{ $s->is_aktif ? 'pill-green' : 'pill-gray' }}">{{ $s->is_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a class="k-btn k-btn-soft k-btn-sm" href="{{ route('admin.stan.edit', $s) }}"><i class="fas fa-pen"></i> Ubah</a>
                                <form method="POST" action="{{ route('admin.stan.destroy', $s) }}" onsubmit="return confirm('Hapus stan {{ addslashes($s->nama_stan) }}? Produknya ikut terhapus.')">@csrf @method('DELETE')<button class="k-btn k-btn-danger k-btn-sm" type="submit"><i class="fas fa-trash"></i> Hapus</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="py-8 text-center text-gray-500">Belum ada stan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
