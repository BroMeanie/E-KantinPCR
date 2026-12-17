@extends('layouts.kantin.app')

@section('title', 'Pilih Menu')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="k-eyebrow">Kantin PCR · Menu</span>
            <h1 class="mt-1 text-3xl font-bold text-primary">Pilih menu favoritmu</h1>
            <p class="mt-1 text-gray-500">Pesanan dari stan yang berbeda akan diproses secara terpisah.</p>
        </div>
        <a class="k-btn k-btn-outline" href="{{ route('kantin.pembeli') }}"><i class="fas fa-arrow-left"></i> Kembali ke dashboard</a>
    </div>

    {{-- Pencarian dan filter (form terpisah dari form pesanan) --}}
    <form method="GET" action="{{ route('kantin.menu') }}" class="k-card grid grid-cols-1 gap-3 sm:grid-cols-2 lg:grid-cols-12" role="search" aria-label="Cari menu">
        <div class="lg:col-span-5">
            <label class="k-label" for="q">Cari menu</label>
            <input class="k-input" id="q" type="search" name="q" value="{{ $cari }}" maxlength="60" placeholder="Contoh: nasi, es teh">
        </div>
        <div class="lg:col-span-3">
            <label class="k-label" for="stan_id">Stan</label>
            <select class="k-input" id="stan_id" name="stan_id">
                <option value="">Semua stan</option>
                @foreach ($stan as $s)
                    <option value="{{ $s->id }}" @selected($stanFilter === $s->id)>{{ $s->nama_stan }}</option>
                @endforeach
            </select>
        </div>
        <div class="lg:col-span-2">
            <label class="k-label" for="kategori">Kategori</label>
            <select class="k-input" id="kategori" name="kategori">
                <option value="">Semua</option>
                @foreach ($kategoriList as $k)
                    <option value="{{ $k }}" @selected($kategori === $k)>{{ $k }}</option>
                @endforeach
            </select>
        </div>
        <div class="flex items-end gap-2 sm:col-span-2 lg:col-span-2">
            <button class="k-btn k-btn-primary flex-1" type="submit"><i class="fas fa-magnifying-glass"></i> Cari</button>
            @if ($cari !== '' || $stanFilter || $kategori !== '')
                <a class="k-btn k-btn-outline" href="{{ route('kantin.menu') }}">Reset</a>
            @endif
        </div>
        <p class="k-hint sm:col-span-2 lg:col-span-12">Jumlah yang sudah kamu isi di bawah akan terhapus saat mencari, jadi cari dulu lalu isi jumlahnya.</p>
    </form>

    <form method="POST" action="{{ route('kantin.pesanan.store') }}" id="order-form">
        @csrf
        <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
            <div class="space-y-6 xl:col-span-2">
                @forelse ($produk->groupBy('stan_id') as $produkStan)
                    <section class="k-card">
                        <div class="k-card-heading">
                            <div><span class="k-eyebrow">{{ $produkStan->first()->stan->jenis }}</span><h2>{{ $produkStan->first()->stan->nama_stan }}</h2></div>
                            <span class="k-pill pill-gray"><i class="fas fa-location-dot mr-1"></i> {{ $produkStan->first()->stan->lokasi ?: 'Kantin PCR' }}</span>
                        </div>
                        <div class="divide-y">
                            @foreach ($produkStan as $item)
                                <article class="flex items-center gap-4 py-4">
                                    @if ($item->gambar)
                                        <img class="h-20 w-20 shrink-0 rounded-xl object-cover" src="{{ asset($item->gambar) }}" alt="Foto {{ $item->nama_produk }}" loading="lazy">
                                    @else
                                        <div class="flex h-20 w-20 shrink-0 items-center justify-center rounded-xl bg-gray-100 text-2xl text-gold" aria-hidden="true">
                                            <i class="fas {{ $item->kategori === 'Minuman' ? 'fa-mug-hot' : ($item->kategori === 'Camilan' ? 'fa-cookie-bite' : 'fa-bowl-rice') }}"></i>
                                        </div>
                                    @endif
                                    <div class="min-w-0 flex-1">
                                        <span class="text-xs font-medium uppercase tracking-wide text-gray-400">{{ $item->kategori }}</span>
                                        <h3 class="font-semibold text-gray-900">{{ $item->nama_produk }}</h3>
                                        <p class="line-clamp-2 text-sm text-gray-500">{{ $item->deskripsi ?: 'Menu pilihan dari '.$item->stan->nama_stan.'.' }}</p>
                                        <strong class="mt-1 block text-primary">Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</strong>
                                    </div>
                                    <label class="flex shrink-0 flex-col items-center text-xs text-gray-500">
                                        <span class="mb-1">Jumlah</span>
                                        <input class="menu-quantity k-input w-20 px-2 py-2 text-center" type="number" min="0" max="{{ $item->stok }}" name="items[{{ $item->id }}]" value="{{ old('items.'.$item->id, 0) }}" data-price="{{ $item->harga }}" data-stan="{{ $item->stan_id }}" aria-label="Jumlah {{ $item->nama_produk }}">
                                    </label>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @empty
                    <div class="k-card">
                        @if ($cari !== '' || $stanFilter || $kategori !== '')
                            @include('kantin.shared.empty', ['icon' => 'fa-magnifying-glass', 'title' => 'Tidak ada menu yang cocok', 'text' => 'Coba kata kunci lain atau hapus filter.'])
                            <div class="text-center"><a href="{{ route('kantin.menu') }}" class="k-btn k-btn-primary">Reset pencarian</a></div>
                        @else
                            @include('kantin.shared.empty', ['icon' => 'fa-utensils', 'title' => 'Menu belum tersedia', 'text' => 'Stan belum memiliki produk aktif dengan stok.'])
                            <div class="text-center"><a href="{{ route('kantin.pembeli') }}" class="k-btn k-btn-primary">Kembali</a></div>
                        @endif
                    </div>
                @endforelse
            </div>

            <aside>
                <div class="k-card space-y-5 xl:sticky xl:top-0">
                    <div><span class="k-eyebrow">Detail pengantaran</span><h2 class="text-xl font-bold text-primary">Ke mana pesananmu?</h2></div>
                    <div>
                        <label class="k-label" for="pembeli">Nama pembeli / penerima</label>
                        <input class="k-input" id="pembeli" name="pembeli" value="{{ old('pembeli') }}" maxlength="100" placeholder="Masukkan nama penerima" autocomplete="name" required>
                    </div>
                    <div>
                        <label class="k-label" for="pembeli_no_hp">Nomor HP pembeli</label>
                        <input class="k-input" id="pembeli_no_hp" name="pembeli_no_hp" type="tel" value="{{ old('pembeli_no_hp') }}" maxlength="20" placeholder="Contoh: 081234567890" autocomplete="tel" required>
                        <p class="k-hint">Nomor ini dipakai driver untuk menghubungimu.</p>
                    </div>
                    <div>
                        <label class="k-label" for="tujuan">Lokasi pengantaran</label>
                        <input class="k-input" id="tujuan" name="tujuan" value="{{ old('tujuan') }}" maxlength="180" placeholder="Contoh: Gedung Teknik, lantai 2" required>
                    </div>
                    <div>
                        <label class="k-label" for="catatan">Catatan untuk penjual <span>(opsional)</span></label>
                        <textarea class="k-input" id="catatan" name="catatan" rows="2" maxlength="500" placeholder="Contoh: sambal dipisah">{{ old('catatan') }}</textarea>
                    </div>
                    <div class="space-y-2 rounded-xl bg-gray-50 p-4 text-sm">
                        <div class="flex justify-between text-gray-600"><span>Subtotal menu</span><strong id="menu-subtotal" class="text-gray-900">Rp 0</strong></div>
                        <div class="flex justify-between text-gray-600"><span>Biaya antar</span><strong id="delivery-total" class="text-gray-900">Rp 0</strong></div>
                        <hr>
                        <div class="flex justify-between text-base"><span class="font-semibold text-gray-700">Estimasi total</span><strong id="order-total" class="text-primary">Rp 0</strong></div>
                    </div>
                    <p class="text-xs text-gray-500">Bayar tunai atau QRIS. Bukti pembayaran bisa diunggah dari halaman detail pesanan. Biaya antar Rp 4.000 untuk setiap stan yang dipesan.</p>
                    <button type="submit" class="k-btn k-btn-primary w-full">Buat pesanan <i class="fas fa-arrow-right"></i></button>
                </div>
            </aside>
        </div>
    </form>
@endsection

@section('javascript')
<script>
    (() => {
        const inputs = Array.from(document.querySelectorAll('.menu-quantity'));
        const format = value => 'Rp ' + new Intl.NumberFormat('id-ID').format(value);
        const updateTotals = () => {
            let subtotal = 0;
            const selectedStans = new Set();
            inputs.forEach(input => {
                const quantity = Math.max(0, Number(input.value || 0));
                if (quantity > 0) {
                    subtotal += quantity * Number(input.dataset.price || 0);
                    selectedStans.add(input.dataset.stan);
                }
            });
            const delivery = selectedStans.size * 4000;
            document.getElementById('menu-subtotal').textContent = format(subtotal);
            document.getElementById('delivery-total').textContent = format(delivery);
            document.getElementById('order-total').textContent = format(subtotal + delivery);
        };
        inputs.forEach(input => input.addEventListener('input', updateTotals));
        updateTotals();
    })();
</script>
@endsection
