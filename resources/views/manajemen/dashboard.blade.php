@extends('layouts.kantin.app')

@section('title', 'Dashboard Admin')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="k-eyebrow">Admin Kantin PCR</span>
            <h1 class="mt-1 text-3xl font-bold text-primary">Dashboard admin</h1>
            <p class="mt-1 text-gray-500">Kelola stan, akun penjual, persetujuan driver, dan pengaduan pengguna.</p>
        </div>
        <a href="{{ route('admin.stan.create') }}" class="k-btn k-btn-primary"><i class="fas fa-plus"></i> Tambah stan</a>
    </div>

    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-3 2xl:grid-cols-5">
        @include('kantin.shared.stat', ['icon' => 'fa-store', 'tone' => 'amber', 'label' => 'Stan', 'value' => $totalStan, 'note' => $stanAktif.' aktif'])
        @include('kantin.shared.stat', ['icon' => 'fa-user-tie', 'tone' => 'green', 'label' => 'Akun penjual', 'value' => $totalPenjual])
        @include('kantin.shared.stat', ['icon' => 'fa-motorcycle', 'tone' => 'blue', 'label' => 'Driver aktif', 'value' => $driverAktif])
        @include('kantin.shared.stat', ['icon' => 'fa-receipt', 'tone' => 'violet', 'label' => 'Total pesanan', 'value' => $totalPesanan])
        <a href="{{ route('admin.pengaduan.index', ['status' => 'baru']) }}">@include('kantin.shared.stat', ['icon' => 'fa-flag', 'tone' => 'amber', 'label' => 'Pengaduan baru', 'value' => $pengaduanBaru, 'note' => 'Perlu ditanggapi'])</a>
    </div>

    <section class="overflow-hidden rounded-2xl bg-white shadow">
        <div class="k-card-heading p-6 pb-0">
            <div><span class="k-eyebrow">Perlu tindakan</span><h2 class="text-xl font-bold text-primary">Pendaftaran driver menunggu persetujuan</h2></div>
            <span class="k-pill pill-amber">{{ $menunggu->count() }} menunggu</span>
        </div>
        @include('manajemen.driver._tabel', ['daftar' => $menunggu, 'aksi' => 'menunggu', 'kosong' => 'Tidak ada pendaftaran driver yang menunggu.'])
    </section>
@endsection
