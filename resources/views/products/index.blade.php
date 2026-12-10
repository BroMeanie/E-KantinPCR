@extends('layouts.kantin.app')

@section('title', 'Pengelolaan Produk')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="k-eyebrow">Kantin PCR · Menu warung</span>
            <h1 class="mt-1 text-3xl font-bold text-primary">Pengelolaan produk</h1>
            <p class="mt-1 text-gray-500">Atur menu, harga, stok, dan ketersediaan produk.</p>
        </div>
        <a href="{{ route('products.create') }}" class="k-btn k-btn-primary"><i class="fas fa-plus"></i> Tambah produk</a>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-3">
        @include('kantin.shared.stat', ['icon' => 'fa-box', 'tone' => 'blue', 'label' => 'Total produk', 'value' => $totalProduk])
        @include('kantin.shared.stat', ['icon' => 'fa-check', 'tone' => 'green', 'label' => 'Produk aktif', 'value' => $produkAktif])
        @include('kantin.shared.stat', ['icon' => 'fa-triangle-exclamation', 'tone' => 'amber', 'label' => 'Stok menipis · 5 atau kurang', 'value' => $stokMenipis])
    </div>

    <section class="overflow-hidden rounded-2xl bg-white shadow">
        <div class="k-card-heading p-6 pb-0">
            <div><span class="k-eyebrow">Inventaris menu</span><h2 class="text-xl font-bold text-primary">Daftar produk</h2></div>
            <span class="k-pill pill-blue">{{ $products->total() }} produk</span>
        </div>
        <div class="overflow-x-auto">
            <table class="k-table">
                <thead><tr><th>Produk</th><th>Stan</th><th>Kategori</th><th>Harga</th><th>Stok</th><th>Status</th><th>Aksi</th></tr></thead>
                <tbody>
                @forelse ($products as $product)
                    <tr>
                        <td><strong class="text-gray-900">{{ $product->nama_produk }}</strong>@if ($product->deskripsi)<small class="block text-gray-400">{{ \Illuminate\Support\Str::limit($product->deskripsi, 64) }}</small>@endif</td>
                        <td>{{ $product->stan->nama_stan }}</td>
                        <td>{{ $product->kategori }}</td>
                        <td><strong>Rp {{ number_format((float) $product->harga, 0, ',', '.') }}</strong></td>
                        <td><span class="{{ $product->stok <= 5 ? 'font-semibold text-red-600' : 'text-gray-700' }}">{{ $product->stok }} tersedia</span></td>
                        <td><span class="k-pill {{ $product->is_aktif ? 'pill-green' : 'pill-gray' }}">{{ $product->is_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                        <td>
                            <div class="flex items-center gap-2">
                                <a class="k-btn k-btn-soft k-btn-sm" href="{{ route('products.edit', $product) }}"><i class="fas fa-pen"></i> Ubah</a>
                                <form method="POST" action="{{ route('products.destroy', $product) }}" onsubmit="return confirm('Hapus produk {{ addslashes($product->nama_produk) }}?')">@csrf @method('DELETE')<button class="k-btn k-btn-danger k-btn-sm" type="submit"><i class="fas fa-trash"></i> Hapus</button></form>
                            </div>
                        </td>
                    </tr>
                @empty
                    <tr><td colspan="7">@include('kantin.shared.empty', ['icon' => 'fa-utensils', 'title' => 'Belum ada produk', 'text' => 'Tambahkan produk pertamamu untuk mulai menerima pesanan.'])</td></tr>
                @endforelse
                </tbody>
            </table>
        </div>
        <div class="px-6 py-4">{{ $products->links() }}</div>
    </section>
@endsection
