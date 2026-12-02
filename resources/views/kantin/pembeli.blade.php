@extends('layouts.kantin.app')

@section('title', 'Dashboard Pembeli')

@section('content')
<div class="container-fluid kantin-dashboard">
    @include('kantin.shared.role-switcher', ['role' => 'Pembeli', 'eyebrow' => 'Kantin PCR · Area pembeli', 'title' => 'Selamat datang di kantin PCR', 'subtitle' => 'Temukan menu favoritmu dan pantau pesanan dari satu tempat.'])

    <div class="kantin-welcome mb-4">
        <div><span class="kantin-eyebrow">Lapar? Kantin kampus siap melayani</span><h2>Makan enak, kuliah tetap lancar.</h2><p>Jelajahi stan pilihan dan pesan tanpa perlu antre.</p><a class="btn kantin-btn-white" href="{{ route('kantin.menu') }}">Pilih menu <span aria-hidden="true">→</span></a></div>
        <div class="kantin-welcome-art" aria-hidden="true"><span>🍜</span><i></i><b></b></div>
    </div>

    <section id="daftar-stan" class="mb-4">
        <div class="kantin-section-heading"><div><span class="kantin-eyebrow">PILIHAN HARI INI</span><h2>Stan favorit</h2></div><a href="{{ route('kantin.menu') }}">Lihat semua menu <span aria-hidden="true">→</span></a></div>
        <div class="row">
            @foreach ($stan as $item)
            <div class="col-md-6 col-xl-4 mb-3"><article class="kantin-card stan-card"><div class="stan-cover stan-cover-{{ $item['warna'] }}"><span aria-hidden="true">{{ $item['jenis'] === 'Koperasi' ? '🛍️' : '🍛' }}</span><small>{{ $item['jenis'] }}</small></div><div class="stan-info"><div><h3>{{ $item['nama'] }}</h3><p><span class="status-dot"></span>{{ $item['status'] }} <span class="muted-dot">·</span> {{ $item['lokasi'] }}</p></div><a class="kantin-icon-link" href="{{ route('kantin.menu', ['stan_id' => $item['id']]) }}" aria-label="Lihat menu {{ $item['nama'] }}">→</a></div></article></div>
            @endforeach
        </div>
    </section>

    <div class="row">
        <section class="col-xl-7 mb-4" id="pesanan-berjalan"><div class="kantin-card h-100"><div class="kantin-card-heading"><div><span class="kantin-eyebrow">PESANAN TERBARU</span><h2>Pesanan yang sedang berjalan</h2></div><span class="kantin-pill pill-blue">{{ $pesananAktif ? '1 aktif' : '0 aktif' }}</span></div>
            @if ($pesananAktif)
            <div class="active-order"><div class="order-icon">🍳</div><div class="order-main"><div class="order-meta"><strong>{{ $pesananAktif['nomor'] }}</strong><span class="kantin-pill pill-{{ $pesananAktif['key'] }}">{{ $pesananAktif['status'] }}</span></div><h3>{{ $pesananAktif['stan'] }}</h3><p>{{ $pesananAktif['item'] }}</p><div class="order-progress">@for ($step = 1; $step <= 4; $step++)<span class="{{ $step < $pesananAktif['progress'] ? 'done' : ($step === $pesananAktif['progress'] ? 'current' : '') }}"></span>@endfor</div><div class="progress-labels"><span>{{ $pesananAktif['pembeli'] }} · {{ $pesananAktif['tanggal'] }}</span><span>{{ $pesananAktif['tujuan'] }}</span></div></div><div class="order-total"><small>Total</small><strong>{{ $pesananAktif['total'] }}</strong></div></div><div class="order-note"><span aria-hidden="true">◷</span> Biaya antar <strong>{{ $pesananAktif['biaya_antar'] }}</strong><a href="{{ route('kantin.menu') }}">Pesan lagi <span aria-hidden="true">→</span></a></div>
            @else
            <div class="kantin-empty"><span>🛍️</span><strong>Belum ada pesanan aktif</strong><p>Pilih menu favoritmu, lalu pesan langsung dari dashboard.</p><a href="{{ route('kantin.menu') }}" class="btn kantin-btn-primary">Jelajahi menu</a></div>
            @endif
        </div></section>
            <section class="col-xl-5 mb-4" id="riwayat-pesanan"><div class="kantin-card h-100"><div class="kantin-card-heading"><div><span class="kantin-eyebrow">PESANAN SEBELUMNYA</span><h2>Riwayat pesanan</h2></div></div><div class="history-list">@forelse ($riwayat as $item)<div class="history-item"><span class="history-check">✓</span><div class="history-main"><div><strong>{{ $item['stan'] }}</strong><span class="kantin-pill pill-green">{{ $item['status'] }}</span></div><p>{{ $item['item'] }}</p><small>{{ $item['tanggal'] }} · {{ $item['nomor'] }}</small>@if ($item['has_bukti'])<a class="product-edit-link d-block" href="{{ route('kantin.pesanan.proof', $item['id']) }}" target="_blank" rel="noopener">Lihat bukti pengantaran ↗</a>@endif</div><strong class="history-price">{{ $item['total'] }}</strong></div>@empty<div class="kantin-empty compact"><span>📋</span><strong>Riwayat masih kosong</strong><p>Pesanan yang selesai akan muncul di sini.</p></div>@endforelse</div></div></section>
    </div>
    <p class="kantin-demo-note">Pesanan tersimpan di database. Pembayaran belum terhubung; pesanan dibuat sebagai bayar langsung di kantin.</p>
</div>
@endsection
