@extends('layouts.kantin.app')

@section('title', 'Dashboard Driver')

@section('content')
<div class="container-fluid kantin-dashboard">
    @include('kantin.shared.role-switcher', ['role' => 'Driver', 'eyebrow' => 'Kantin PCR · Area driver', 'title' => 'Siap melaju?', 'subtitle' => 'Ambil pesanan yang siap, lalu selesaikan pengantaran ke pembeli.'])

    <div class="kantin-welcome driver-welcome mb-4">
        <div><span class="kantin-eyebrow">STATUS AKTIVITAS</span><h2>{{ $tersedia ? 'Kamu siap menerima pesanan.' : 'Kamu sedang tidak bertugas.' }}</h2><p>{{ $tersedia ? 'Pesanan baru akan muncul saat pembeli membutuhkan pengantaran.' : 'Aktifkan status jika sudah siap menerima pesanan.' }}</p></div>
        <form method="POST" action="{{ route('kantin.driver.availability') }}">@csrf<button class="availability-toggle {{ $tersedia ? 'is-available' : '' }}" type="submit" aria-pressed="{{ $tersedia ? 'true' : 'false' }}"><span class="toggle-knob"></span><span>{{ $tersedia ? 'Tersedia' : 'Tidak tersedia' }}</span></button></form>
    </div>

    <div class="row kantin-stat-row mb-4">
        <div class="col-6 col-xl-3 mb-3"><div class="kantin-stat"><span class="stat-icon stat-blue">➜</span><div><small>Perlu diantar</small><strong>{{ count($pengantaran) }}</strong></div></div></div>
        <div class="col-6 col-xl-3 mb-3"><div class="kantin-stat"><span class="stat-icon stat-green">✓</span><div><small>Selesai hari ini</small><strong>{{ $selesaiHariIni }}</strong></div></div></div>
        <div class="col-6 col-xl-3 mb-3"><div class="kantin-stat"><span class="stat-icon stat-violet">◷</span><div><small>Rata-rata antar</small><strong>12 <small class="stat-unit">menit</small></strong></div></div></div>
        <div class="col-6 col-xl-3 mb-3"><div class="kantin-stat"><span class="stat-icon stat-amber">☆</span><div><small>Penilaian</small><strong>4,9 <small class="stat-unit">/ 5</small></strong></div></div></div>
    </div>

    <div class="row">
        <section class="col-xl-7 mb-4"><div class="kantin-card h-100">
            <div class="kantin-card-heading"><div><span class="kantin-eyebrow">TUGAS AKTIF</span><h2>Pesanan yang perlu diantar</h2></div><span class="kantin-pill pill-blue">{{ count($pengantaran) }} pesanan</span></div>
            <div class="delivery-list">
                @forelse ($pengantaran as $item)
                    <article class="delivery-item">
                        <div class="delivery-route"><span class="route-dot"></span><span class="route-line"></span><span class="route-pin">⌖</span></div>
                        <div class="delivery-content">
                            <div class="order-meta"><strong>{{ $item['nomor'] }}</strong><span class="kantin-pill pill-{{ $item['key'] }}">{{ $item['status'] }}</span></div>
                            <h3>{{ $item['stan'] }}</h3>
                            <p>{{ $item['tujuan'] }} <span class="muted-dot">·</span> {{ $item['pembeli'] }}</p>
                            <small>{{ $item['item'] }} · {{ $item['total'] }}</small>
                            <div class="delivery-actions">
                                @if ($item['telepon'])
                                    <a class="btn kantin-btn-soft" href="tel:{{ preg_replace('/[^0-9+]/', '', $item['telepon']) }}">☎ Telepon pembeli</a>
                                @else
                                    <span class="muted-cell">Nomor telepon belum tersedia</span>
                                @endif
                                @if ($item['key'] === 'disiapkan')
                                    <form method="POST" action="{{ route('kantin.pesanan.pickup', $item['id']) }}">@csrf<button type="submit" class="btn kantin-btn-primary" {{ $tersedia ? '' : 'disabled' }}>Ambil pesanan <span aria-hidden="true">→</span></button></form>
                                @elseif ($item['key'] === 'diantar')
                                    <form class="delivery-proof-form" method="POST" action="{{ route('kantin.pesanan.complete', $item['id']) }}" enctype="multipart/form-data">
                                        @csrf
                                        <label class="proof-file-label" for="proof-{{ $item['id'] }}">Foto bukti pesanan diterima (maks. 2 MB)</label>
                                        <input class="form-control form-control-sm proof-file-input" id="proof-{{ $item['id'] }}" type="file" name="bukti_pengantaran" accept="image/jpeg,image/png,image/webp" required>
                                        <button type="submit" class="btn kantin-btn-primary" {{ $tersedia ? '' : 'disabled' }}>Kirim bukti & selesai <span aria-hidden="true">✓</span></button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
                    <div class="kantin-empty compact"><span>🛵</span><strong>Belum ada tugas pengantaran</strong><p>Pesanan baru muncul setelah penjual mengonfirmasi pesanan.</p></div>
                @endforelse
            </div>
        </div></section>
        <section class="col-xl-5 mb-4" id="riwayat-pengantaran"><div class="kantin-card h-100">
            <div class="kantin-card-heading"><div><span class="kantin-eyebrow">AKTIVITASMU</span><h2>Riwayat pengantaran</h2></div></div>
            <div class="history-list">
                @forelse ($riwayat as $item)
                    <div class="history-item"><span class="history-check">✓</span><div class="history-main"><div><strong>{{ $item['nomor'] }}</strong><span class="kantin-pill pill-green">Selesai</span></div><p>{{ $item['stan'] }} → {{ $item['tujuan'] }}</p><small>{{ $item['waktu'] }} · Biaya antar {{ $item['biaya_antar'] }}</small>@if ($item['has_bukti'])<a class="product-edit-link d-block" href="{{ route('kantin.pesanan.proof', $item['id']) }}" target="_blank" rel="noopener">Lihat bukti pengantaran ↗</a>@endif</div></div>
                @empty
                    <div class="kantin-empty compact"><span>📦</span><strong>Belum ada pengantaran selesai</strong><p>Pesanan yang selesai akan tersimpan di sini.</p></div>
                @endforelse
            </div>
        </div></section>
    </div>
    <p class="kantin-demo-note">Unggah foto sebagai bukti sebelum menandai pengantaran selesai. Tautan nomor telepon membuka aplikasi panggilan perangkatmu.</p>
</div>
@endsection
