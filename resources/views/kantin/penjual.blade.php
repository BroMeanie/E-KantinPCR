@extends('layouts.kantin.app')

@section('title', 'Dashboard Penjual')

@section('content')
<div class="container-fluid kantin-dashboard">
    @include('kantin.shared.role-switcher', ['role' => 'Penjual', 'eyebrow' => 'Kantin PCR · Area penjual', 'title' => 'Halo, '.auth()->user()->nama_toko, 'subtitle' => 'Pantau pesanan masuk dan siapkan menu terbaik hari ini.'])

    <div class="kantin-welcome seller-welcome mb-4"><div><span class="kantin-eyebrow">RINGKASAN PESANAN</span><h2>Pesanan terus berdatangan.</h2><p>Kelola menu dan siapkan pesanan pelanggan.</p><a class="btn kantin-btn-white" href="{{ route('products.index') }}">Kelola produk <span aria-hidden="true">→</span></a></div><div class="seller-summary"><small>Total pesanan</small><strong>{{ $ringkasan['total'] }}</strong><span>{{ $ringkasan['menunggu'] }} menunggu konfirmasi</span></div></div>

    <div class="row kantin-stat-row mb-4">
        <div class="col-6 col-xl-3 mb-3"><div class="kantin-stat"><span class="stat-icon stat-amber">◷</span><div><small>Menunggu konfirmasi</small><strong>{{ $ringkasan['menunggu'] }}</strong></div></div></div>
        <div class="col-6 col-xl-3 mb-3"><div class="kantin-stat"><span class="stat-icon stat-blue">♨</span><div><small>Sedang disiapkan</small><strong>{{ $ringkasan['disiapkan'] }}</strong></div></div></div>
        <div class="col-6 col-xl-3 mb-3"><div class="kantin-stat"><span class="stat-icon stat-violet">➜</span><div><small>Dalam pengantaran</small><strong>{{ $ringkasan['diantar'] }}</strong></div></div></div>
        <div class="col-6 col-xl-3 mb-3"><div class="kantin-stat"><span class="stat-icon stat-green">✓</span><div><small>Pesanan selesai</small><strong>{{ $ringkasan['selesai'] }}</strong></div></div></div>
    </div>

    <section class="kantin-card mb-4" id="pesanan-masuk"><div class="kantin-card-heading"><div><span class="kantin-eyebrow">KEGIATAN TERBARU</span><h2>Pesanan masuk</h2></div></div><div class="table-responsive"><table class="table kantin-table mb-0"><thead><tr><th>Pesanan</th><th>Pembeli</th><th>Rincian</th><th>Total</th><th>Status</th><th>Waktu</th><th>Aksi</th></tr></thead><tbody>@forelse ($pesanan as $item)<tr><td><strong>{{ $item['nomor'] }}</strong><small class="d-block muted-cell">{{ $item['stan'] }}</small></td><td>{{ $item['pembeli'] }}</td><td>{{ $item['item'] }}</td><td><strong>{{ $item['total'] }}</strong></td><td><span class="kantin-pill pill-{{ $item['key'] }}">{{ $item['status'] }}</span></td><td class="muted-cell">{{ $item['waktu'] }}</td><td>@if ($item['key'] === 'menunggu')<form method="POST" action="{{ route('kantin.pesanan.confirm', $item['id']) }}">@csrf<button class="btn kantin-btn-primary btn-sm" type="submit">Terima</button></form>@else<span class="muted-cell">—</span>@endif</td></tr>@empty<tr><td colspan="7" class="text-center muted-cell py-4">Belum ada pesanan masuk.</td></tr>@endforelse</tbody></table></div></section>

    <section class="kantin-card mb-4" id="pengelolaan-produk"><div class="kantin-card-heading"><div><span class="kantin-eyebrow">MENU WARUNG</span><h2>Pengelolaan produk</h2></div><a href="{{ route('products.create') }}" class="btn kantin-btn-primary">＋ Tambah produk</a></div><div class="row">@forelse ($produk as $item)<div class="col-md-6 col-xl-4 mb-3"><div class="product-card">@if ($item['gambar'])<img class="product-thumb product-thumb-photo" src="{{ $item['gambar'] }}" alt="Foto {{ $item['nama'] }}">@else<span class="product-thumb" aria-hidden="true">{{ $loop->first ? '🍗' : ($loop->last ? '🍋' : '🍜') }}</span>@endif<div class="product-copy"><small>{{ $item['kategori'] }}</small><h3>{{ $item['nama'] }}</h3><span>{{ $item['harga'] }}</span></div><div class="text-end"><span class="product-stock d-block">{{ $item['stok'] }}</span><a class="product-edit-link" href="{{ route('products.edit', $item['id']) }}">Ubah</a></div></div></div>@empty<div class="col-12"><div class="kantin-empty compact"><span>🍽️</span><strong>Belum ada produk</strong><p>Tambahkan menu pertama untuk mulai menerima pesanan.</p></div></div>@endforelse</div><div class="text-end"><a href="{{ route('products.index') }}" class="kantin-text-link">Kelola semua produk →</a></div></section>
    <p class="kantin-demo-note">Pesanan dan menu tersimpan di database. Data awal tersedia sebagai contoh setelah menjalankan seeder.</p>
</div>
@endsection
