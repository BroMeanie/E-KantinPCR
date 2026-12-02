@extends('layouts.kantin.app')

@section('title', 'Pilih Menu')

@section('content')
<div class="container-fluid kantin-dashboard">
    <div class="kantin-page-heading">
        <div><span class="kantin-eyebrow">KANTIN PCR · MENU</span><h1>Pilih menu favoritmu</h1><p>Pesanan dari stan yang berbeda akan diproses secara terpisah.</p></div>
        <a class="btn kantin-btn-outline" href="{{ route('kantin.pembeli') }}">← Kembali ke dashboard</a>
    </div>

    <form method="POST" action="{{ route('kantin.pesanan.store') }}" id="order-form">
        @csrf
        <div class="row">
            <div class="col-xl-8">
                @forelse ($produk->groupBy('stan_id') as $produkStan)
                    <section class="kantin-card mb-4">
                        <div class="kantin-card-heading"><div><span class="kantin-eyebrow">{{ $produkStan->first()->stan->jenis }}</span><h2>{{ $produkStan->first()->stan->nama_stan }}</h2></div><span class="stan-location-chip">⌖ {{ $produkStan->first()->stan->lokasi ?: 'Kantin PCR' }}</span></div>
                        <div class="menu-product-list">
                            @foreach ($produkStan as $item)
                                <article class="menu-product">
                                    @if ($item->gambar)<img class="menu-product-art menu-product-photo" src="{{ asset($item->gambar) }}" alt="Foto {{ $item->nama_produk }}">@else<div class="menu-product-art art-{{ $loop->iteration % 3 }}" aria-hidden="true">{{ $item->kategori === 'Minuman' ? '🥤' : ($item->kategori === 'Camilan' ? '🥟' : '🍛') }}</div>@endif
                                    <div class="menu-product-copy"><span>{{ $item->kategori }}</span><h3>{{ $item->nama_produk }}</h3><p>{{ $item->deskripsi ?: 'Menu pilihan dari '.$item->stan->nama_stan.'.' }}</p><strong>Rp {{ number_format((float) $item->harga, 0, ',', '.') }}</strong></div>
                                    <label class="quantity-control"><span>Jumlah</span><input class="menu-quantity" type="number" min="0" max="{{ $item->stok }}" name="items[{{ $item->id }}]" value="{{ old('items.'.$item->id, 0) }}" data-price="{{ $item->harga }}" data-stan="{{ $item->stan_id }}" aria-label="Jumlah {{ $item->nama_produk }}"></label>
                                </article>
                            @endforeach
                        </div>
                    </section>
                @empty
                    <div class="kantin-card"><div class="kantin-empty"><span>🍽️</span><strong>Menu belum tersedia</strong><p>Stan belum memiliki produk aktif dengan stok.</p><a href="{{ route('kantin.pembeli') }}" class="btn kantin-btn-primary">Kembali</a></div></div>
                @endforelse
            </div>
            <aside class="col-xl-4">
                <div class="kantin-card checkout-card"><span class="kantin-eyebrow">DETAIL PENGANTARAN</span><h2>Ke mana pesananmu?</h2>
                    <div class="kantin-form-group"><label class="kantin-form-label" for="pembeli">Nama pembeli / penerima</label><input class="form-control kantin-input" id="pembeli" name="pembeli" value="{{ old('pembeli') }}" maxlength="100" placeholder="Masukkan nama penerima" autocomplete="name" required></div>
                    <div class="kantin-form-group"><label class="kantin-form-label" for="pembeli_no_hp">Nomor HP pembeli</label><input class="form-control kantin-input" id="pembeli_no_hp" name="pembeli_no_hp" type="tel" value="{{ old('pembeli_no_hp') }}" maxlength="20" placeholder="Contoh: 081234567890" autocomplete="tel" required><small class="form-text text-muted">Nomor ini dipakai driver untuk menghubungimu.</small></div>
                    <div class="kantin-form-group"><label class="kantin-form-label" for="tujuan">Lokasi pengantaran</label><input class="form-control kantin-input" id="tujuan" name="tujuan" value="{{ old('tujuan') }}" maxlength="180" placeholder="Contoh: Gedung Teknik, lantai 2" required></div>
                    <div class="kantin-form-group"><label class="kantin-form-label" for="catatan">Catatan untuk penjual <span>(opsional)</span></label><textarea class="form-control kantin-input" id="catatan" name="catatan" rows="2" maxlength="500" placeholder="Contoh: sambal dipisah">{{ old('catatan') }}</textarea></div>
                    <div class="checkout-summary"><div><span>Subtotal menu</span><strong id="menu-subtotal">Rp 0</strong></div><div><span>Biaya antar</span><strong id="delivery-total">Rp 0</strong></div><hr><div class="checkout-grand-total"><span>Estimasi total</span><strong id="order-total">Rp 0</strong></div></div>
                    <p class="checkout-note">Pembayaran dilakukan langsung di kantin. Biaya antar Rp 4.000 untuk setiap stan yang dipesan.</p>
                    <button type="submit" class="btn kantin-btn-primary w-100">Buat pesanan <span aria-hidden="true">→</span></button>
                </div>
            </aside>
        </div>
    </form>
</div>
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
