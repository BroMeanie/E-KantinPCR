@extends('layouts.kantin.app')

@section('title', 'Akun Penjual')

@section('content')
<div class="container-fluid kantin-dashboard">
    <div class="kantin-page-heading"><div><span class="kantin-eyebrow">ADMIN KANTIN PCR</span><h1>Akun penjual</h1><p>Setiap akun penjual terikat ke satu stan.</p></div><a href="{{ route('admin.penjual.create') }}" class="btn kantin-btn-primary">＋ Tambah akun penjual</a></div>
    <section class="kantin-card">
        <div class="table-responsive">
            <table class="table kantin-table mb-0">
                <thead><tr><th>Nama</th><th>Email</th><th>Stan</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($penjual as $p)
                    <tr>
                        <td><strong>{{ $p->name }}</strong></td>
                        <td>{{ $p->email }}</td>
                        <td>{{ $p->stan?->nama_stan ?? $p->nama_toko ?? '-' }}</td>
                        <td>
                            <div class="product-actions">
                                <a class="btn kantin-btn-soft btn-sm" href="{{ route('admin.penjual.edit', $p) }}">Ubah</a>
                                <form method="POST" action="{{ route('admin.penjual.destroy', $p) }}" onsubmit="return confirm('Hapus akun {{ addslashes($p->name) }}?')">@csrf @method('DELETE')<button class="btn kantin-btn-soft btn-sm" type="submit">Hapus</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="4" class="text-center text-muted py-4">Belum ada akun penjual.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
