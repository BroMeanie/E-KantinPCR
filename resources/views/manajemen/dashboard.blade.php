@extends('layouts.kantin.app')

@section('title', 'Dashboard Admin')

@section('content')
<div class="container-fluid kantin-dashboard">
    <div class="kantin-page-heading">
        <div><span class="kantin-eyebrow">ADMIN KANTIN PCR</span><h1>Dashboard admin</h1><p>Kelola stan, akun penjual, dan persetujuan driver.</p></div>
        <a href="{{ route('admin.stan.create') }}" class="btn kantin-btn-primary">＋ Tambah stan</a>
    </div>
    <div class="row kantin-stat-row mb-3">
        <div class="col-6 col-xl-3 mb-3"><div class="kantin-stat"><span class="stat-icon stat-blue">▦</span><div><small>Stan</small><strong>{{ $totalStan }}</strong><small>{{ $stanAktif }} aktif</small></div></div></div>
        <div class="col-6 col-xl-3 mb-3"><div class="kantin-stat"><span class="stat-icon stat-green">▣</span><div><small>Akun penjual</small><strong>{{ $totalPenjual }}</strong></div></div></div>
        <div class="col-6 col-xl-3 mb-3"><div class="kantin-stat"><span class="stat-icon stat-blue">➜</span><div><small>Driver aktif</small><strong>{{ $driverAktif }}</strong></div></div></div>
        <div class="col-6 col-xl-3 mb-3"><div class="kantin-stat"><span class="stat-icon stat-green">✓</span><div><small>Total pesanan</small><strong>{{ $totalPesanan }}</strong></div></div></div>
    </div>
    <section class="kantin-card">
        <div class="kantin-card-heading"><div><span class="kantin-eyebrow">PERLU TINDAKAN</span><h2>Pendaftaran driver menunggu persetujuan</h2></div><span class="kantin-pill pill-amber">{{ $menunggu->count() }} menunggu</span></div>
        @include('manajemen.driver._tabel', ['daftar' => $menunggu, 'aksi' => 'menunggu', 'kosong' => 'Tidak ada pendaftaran driver yang menunggu.'])
    </section>
</div>
@endsection
