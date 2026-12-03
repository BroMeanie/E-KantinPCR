@extends('layouts.kantin.app')

@section('title', 'Kelola Stan')

@section('content')
<div class="container-fluid kantin-dashboard">
    <div class="kantin-page-heading"><div><span class="kantin-eyebrow">ADMIN KANTIN PCR</span><h1>Kelola stan</h1><p>Daftarkan stan baru, ubah data, atau nonaktifkan stan.</p></div><a href="{{ route('admin.stan.create') }}" class="btn kantin-btn-primary">＋ Tambah stan</a></div>
    <section class="kantin-card">
        <div class="table-responsive">
            <table class="table kantin-table mb-0">
                <thead><tr><th>Stan</th><th>Jenis</th><th>Lokasi</th><th>WhatsApp</th><th>Penjual</th><th>Produk</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($dataStan as $s)
                    <tr>
                        <td><strong>{{ $s->nama_stan }}</strong>@if ($s->nama_pemilik)<br><small class="text-muted">{{ $s->nama_pemilik }}</small>@endif</td>
                        <td>{{ $s->jenis }}</td>
                        <td>{{ $s->lokasi ?? '-' }}</td>
                        <td>{{ $s->no_whatsapp ?? '-' }}</td>
                        <td>{{ $s->penjual_count }}</td>
                        <td>{{ $s->products_count }}</td>
                        <td><span class="kantin-pill {{ $s->is_aktif ? 'pill-green' : 'pill-amber' }}">{{ $s->is_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="product-actions">
                                <a class="btn kantin-btn-soft btn-sm" href="{{ route('admin.stan.edit', $s) }}">Ubah</a>
                                <form method="POST" action="{{ route('admin.stan.destroy', $s) }}" onsubmit="return confirm('Hapus stan {{ addslashes($s->nama_stan) }}? Produknya ikut terhapus.')">@csrf @method('DELETE')<button class="btn kantin-btn-soft btn-sm" type="submit">Hapus</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="8" class="text-center text-muted py-4">Belum ada stan.</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
    </section>
</div>
@endsection
