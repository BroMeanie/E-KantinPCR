@extends('layouts.kantin.app')

@section('title', 'Persetujuan Driver')

@section('content')
<div class="container-fluid kantin-dashboard">
    <div class="kantin-page-heading"><div><span class="kantin-eyebrow">ADMIN KANTIN PCR</span><h1>Persetujuan driver</h1><p>Driver baru baru bisa login setelah disetujui di sini.</p></div></div>
    <section class="kantin-card mb-4">
        <div class="kantin-card-heading"><div><span class="kantin-eyebrow">MENUNGGU</span><h2>Menunggu persetujuan</h2></div><span class="kantin-pill pill-amber">{{ $menunggu->count() }}</span></div>
        @include('manajemen.driver._tabel', ['daftar' => $menunggu, 'aksi' => 'menunggu', 'kosong' => 'Tidak ada pendaftaran yang menunggu.'])
    </section>
    <section class="kantin-card mb-4">
        <div class="kantin-card-heading"><div><span class="kantin-eyebrow">AKTIF</span><h2>Driver aktif</h2></div><span class="kantin-pill pill-green">{{ $aktif->count() }}</span></div>
        @include('manajemen.driver._tabel', ['daftar' => $aktif, 'aksi' => 'aktif', 'kosong' => 'Belum ada driver aktif.'])
    </section>
    <section class="kantin-card">
        <div class="kantin-card-heading"><div><span class="kantin-eyebrow">DITOLAK</span><h2>Ditolak atau dinonaktifkan</h2></div><span class="kantin-pill pill-violet">{{ $ditolak->count() }}</span></div>
        @include('manajemen.driver._tabel', ['daftar' => $ditolak, 'aksi' => 'ditolak', 'kosong' => 'Tidak ada.'])
    </section>
</div>
@endsection
