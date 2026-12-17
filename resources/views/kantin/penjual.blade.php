@extends('layouts.kantin.app')

@section('title', 'Dashboard Penjual')

@section('content')
    @include('kantin.shared.role-switcher', ['role' => 'Penjual', 'eyebrow' => 'Kantin PCR · Area penjual', 'title' => 'Halo, '.auth()->user()->nama_toko, 'subtitle' => 'Pantau pesanan masuk dan siapkan menu terbaik hari ini.'])

    {{-- Banner --}}
    <div class="flex flex-wrap items-center justify-between gap-6 rounded-2xl bg-gradient-to-r from-primary to-accent p-8 text-white shadow-lg">
        <div class="max-w-xl">
            <span class="k-eyebrow">Ringkasan pesanan</span>
            <h2 class="mt-2 text-2xl font-bold">Pesanan terus berdatangan.</h2>
            <p class="mb-5 mt-1 text-sm text-slate-300">Kelola menu dan siapkan pesanan pelanggan.</p>
            <a class="k-btn k-btn-gold" href="{{ route('products.index') }}">Kelola produk <i class="fas fa-arrow-right"></i></a>
        </div>
        <div class="rounded-2xl border border-gold/40 bg-white/5 px-8 py-5 text-center">
            <small class="text-slate-300">Total pesanan</small>
            <strong class="block text-4xl text-gold">{{ $ringkasan['total'] }}</strong>
            <span class="text-xs text-slate-300">{{ $ringkasan['menunggu'] }} menunggu konfirmasi</span>
        </div>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 lg:grid-cols-3 2xl:grid-cols-5">
        @include('kantin.shared.stat', ['icon' => 'fa-clock', 'tone' => 'amber', 'label' => 'Menunggu konfirmasi', 'value' => $ringkasan['menunggu']])
        @include('kantin.shared.stat', ['icon' => 'fa-fire-burner', 'tone' => 'blue', 'label' => 'Sedang disiapkan', 'value' => $ringkasan['disiapkan']])
        @include('kantin.shared.stat', ['icon' => 'fa-bag-shopping', 'tone' => 'blue', 'label' => 'Siap diambil', 'value' => $ringkasan['siap']])
        @include('kantin.shared.stat', ['icon' => 'fa-motorcycle', 'tone' => 'violet', 'label' => 'Dalam pengantaran', 'value' => $ringkasan['diantar']])
        @include('kantin.shared.stat', ['icon' => 'fa-check', 'tone' => 'green', 'label' => 'Pesanan selesai', 'value' => $ringkasan['selesai']])
    </div>

    {{-- Pesanan masuk --}}
    <section class="overflow-hidden rounded-2xl bg-white shadow" id="pesanan-masuk">
        <div class="k-card-heading p-6 pb-0"><div><span class="k-eyebrow">Kegiatan terbaru</span><h2 class="text-xl font-bold text-primary">Pesanan masuk</h2></div></div>
        <div class="overflow-x-auto">
            <table class="k-table">
                <thead><tr><th>Pesanan</th><th>Pembeli</th><th>Rincian</th><th>Total</th><th>Status</th><th>Pembayaran</th><th>Waktu</th><th>Aksi</th></tr></thead>
                <tbody>
                    @forelse ($pesanan as $item)
                        <tr>
                            <td><strong class="text-gray-900">{{ $item['nomor'] }}</strong><small class="block text-gray-400">{{ $item['stan'] }}</small></td>
                            <td>{{ $item['pembeli'] }}</td>
                            <td>{{ $item['item'] }}</td>
                            <td><strong>{{ $item['total'] }}</strong></td>
                            <td><span class="k-pill pill-{{ $item['key'] }}">{{ $item['status'] }}</span></td>
                            <td><span class="k-pill {{ $item['bayar_pill'] }}">{{ $item['bayar'] }}</span>@if ($item['bayar_key'] === 'bukti_ditolak' && $item['catatan_bayar'])<small class="mt-1 block max-w-[10rem] text-gray-400">{{ $item['catatan_bayar'] }}</small>@endif</td>
                            <td class="text-gray-400">{{ $item['waktu'] }}</td>
                            <td>
                                <div class="flex flex-col items-start gap-2">
                                    @if ($item['key'] === 'menunggu' || $item['key'] === 'disiapkan')
                                        @if ($item['key'] === 'menunggu')
                                            <form method="POST" action="{{ route('kantin.pesanan.confirm', $item['id']) }}">@csrf<button class="k-btn k-btn-primary k-btn-sm" type="submit">Terima</button></form>
                                        @else
                                            <form method="POST" action="{{ route('kantin.pesanan.ready', $item['id']) }}">@csrf<button class="k-btn k-btn-primary k-btn-sm" type="submit">Tandai siap</button></form>
                                        @endif
                                        <details>
                                            <summary class="cursor-pointer text-sm text-red-600 hover:underline">Tolak pesanan</summary>
                                            <form class="mt-2 space-y-2" method="POST" action="{{ route('kantin.pesanan.reject', $item['id']) }}">
                                                @csrf
                                                <input class="k-input" type="text" name="alasan" maxlength="200" placeholder="Alasan (mis. stok habis)" required>
                                                <button class="k-btn k-btn-sm border border-red-300 text-red-600" type="submit">Kirim penolakan</button>
                                            </form>
                                        </details>
                                    @elseif ($item['dibatalkan'])
                                        <small class="text-gray-500">{{ $item['dibatalkan_oleh'] === 'pembeli' ? 'Dibatalkan pembeli' : 'Kamu tolak' }}</small>
                                    @endif

                                    @if (! $item['dibatalkan'] && in_array($item['bayar_key'], ['belum_bayar', 'menunggu_verifikasi'], true))
                                        <div class="w-full space-y-2 {{ ($item['key'] === 'menunggu' || $item['key'] === 'disiapkan') ? 'border-t pt-2' : '' }}">
                                            @if ($item['has_bukti_bayar'])
                                                <a class="block text-sm font-medium text-gold hover:underline" href="{{ route('kantin.pesanan.payproof', $item['id']) }}" target="_blank" rel="noopener">Lihat bukti bayar <i class="fas fa-up-right-from-square text-xs"></i></a>
                                            @endif
                                            <form method="POST" action="{{ route('kantin.pesanan.verifypay', $item['id']) }}">
                                                @csrf
                                                <input type="hidden" name="aksi" value="lunas">
                                                <button class="k-btn k-btn-soft k-btn-sm" type="submit"><i class="fas fa-check"></i> {{ $item['has_bukti_bayar'] ? 'Terima pembayaran' : 'Tandai lunas (tunai)' }}</button>
                                            </form>
                                            @if ($item['bayar_key'] === 'menunggu_verifikasi')
                                                <details>
                                                    <summary class="cursor-pointer text-sm text-red-600 hover:underline">Tolak bukti</summary>
                                                    <form class="mt-2 space-y-2" method="POST" action="{{ route('kantin.pesanan.verifypay', $item['id']) }}">
                                                        @csrf
                                                        <input type="hidden" name="aksi" value="tolak">
                                                        <input class="k-input" type="text" name="alasan" maxlength="200" placeholder="Alasan (mis. nominal tidak sesuai)" required>
                                                        <button class="k-btn k-btn-sm border border-red-300 text-red-600" type="submit">Kirim penolakan</button>
                                                    </form>
                                                </details>
                                            @endif
                                        </div>
                                    @elseif (! $item['dibatalkan'] && $item['key'] !== 'menunggu' && $item['key'] !== 'disiapkan')
                                        <span class="text-gray-400">—</span>
                                    @endif
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr><td colspan="8" class="py-8 text-center text-gray-500">Belum ada pesanan masuk.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </section>

    {{-- Produk --}}
    <section class="k-card" id="pengelolaan-produk">
        <div class="k-card-heading">
            <div><span class="k-eyebrow">Menu warung</span><h2>Pengelolaan produk</h2></div>
            <a href="{{ route('products.create') }}" class="k-btn k-btn-primary"><i class="fas fa-plus"></i> Tambah produk</a>
        </div>
        <div class="grid grid-cols-1 gap-4 md:grid-cols-2 xl:grid-cols-3">
            @forelse ($produk as $item)
                <div class="flex items-center gap-4 rounded-xl border p-4 transition hover:border-gold">
                    @if ($item['gambar'])
                        <img class="h-14 w-14 shrink-0 rounded-lg object-cover" src="{{ $item['gambar'] }}" alt="Foto {{ $item['nama'] }}" loading="lazy">
                    @else
                        <span class="flex h-14 w-14 shrink-0 items-center justify-center rounded-lg bg-gray-100 text-xl text-gold" aria-hidden="true"><i class="fas fa-utensils"></i></span>
                    @endif
                    <div class="min-w-0 flex-1">
                        <small class="text-xs uppercase text-gray-400">{{ $item['kategori'] }}</small>
                        <h3 class="truncate font-semibold text-gray-900">{{ $item['nama'] }}</h3>
                        <span class="text-sm text-primary">{{ $item['harga'] }}</span>
                    </div>
                    <div class="text-right">
                        <span class="block text-xs text-gray-500">{{ $item['stok'] }}</span>
                        <a class="text-sm font-medium text-gold hover:underline" href="{{ route('products.edit', $item['id']) }}">Ubah</a>
                    </div>
                </div>
            @empty
                <div class="col-span-full">@include('kantin.shared.empty', ['icon' => 'fa-utensils', 'title' => 'Belum ada produk', 'text' => 'Tambahkan menu pertama untuk mulai menerima pesanan.'])</div>
            @endforelse
        </div>
        <div class="mt-4 text-right"><a href="{{ route('products.index') }}" class="text-sm font-medium text-gold hover:underline">Kelola semua produk <i class="fas fa-arrow-right text-xs"></i></a></div>
    </section>
@endsection
