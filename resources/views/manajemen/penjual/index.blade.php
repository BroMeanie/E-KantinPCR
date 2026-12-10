@extends('layouts.kantin.app')

@section('title', 'Akun Penjual')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="k-eyebrow">Admin Kantin PCR</span>
            <h1 class="mt-1 text-3xl font-bold text-primary">Akun penjual</h1>
            <p class="mt-1 text-gray-500">Setiap akun penjual terikat ke satu stan.</p>
        </div>
        <a href="{{ route('admin.penjual.create') }}" class="k-btn k-btn-primary"><i class="fas fa-plus"></i> Tambah akun penjual</a>
    </div>

    <section class="overflow-hidden rounded-2xl bg-white shadow">
        <div class="overflow-x-auto">
            <table class="k-table">
                <thead><tr><th>Nama</th><th>Email</th><th>Stan</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($penjual as $p)
                    <tr>
                        <td><strong class="text-gray-900">{{ $p->name }}</strong></td>
                        <td>{{ $p->email }}</td>
                        <td>{{ $p->stan?->nama_stan ?? $p->nama_toko ?? '-' }}</td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a class="k-btn k-btn-soft k-btn-sm" href="{{ route('admin.penjual.edit', $p) }}"><i class="fas fa-pen"></i> Ubah</a>
                                <form method="POST" action="{{ route('admin.penjual.destroy', $p) }}" onsubmit="return confirm('Hapus akun {{ addslashes($p->name) }}?')">@csrf @method('DELETE')<button class="k-btn k-btn-danger k-btn-sm" type="submit"><i class="fas fa-trash"></i> Hapus</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="py-8 text-center text-gray-500">Belum ada akun penjual.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
@endsection
