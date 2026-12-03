@extends('layouts.kantin.app')

@section('title', 'Persetujuan Driver')

@section('content')
    <div>
        <span class="k-eyebrow">Admin Kantin PCR</span>
        <h1 class="mt-1 text-3xl font-bold text-primary">Persetujuan driver</h1>
        <p class="mt-1 text-gray-500">Driver baru baru bisa login setelah disetujui di sini.</p>
    </div>

    @foreach ([
        ['eyebrow' => 'Menunggu', 'title' => 'Menunggu persetujuan', 'pill' => 'pill-amber', 'data' => $menunggu, 'aksi' => 'menunggu', 'kosong' => 'Tidak ada pendaftaran yang menunggu.'],
        ['eyebrow' => 'Aktif', 'title' => 'Driver aktif', 'pill' => 'pill-green', 'data' => $aktif, 'aksi' => 'aktif', 'kosong' => 'Belum ada driver aktif.'],
        ['eyebrow' => 'Ditolak', 'title' => 'Ditolak atau dinonaktifkan', 'pill' => 'pill-gray', 'data' => $ditolak, 'aksi' => 'ditolak', 'kosong' => 'Tidak ada.'],
    ] as $bagian)
        <section class="overflow-hidden rounded-2xl bg-white shadow">
            <div class="k-card-heading p-6 pb-0">
                <div><span class="k-eyebrow">{{ $bagian['eyebrow'] }}</span><h2 class="text-xl font-bold text-primary">{{ $bagian['title'] }}</h2></div>
                <span class="k-pill {{ $bagian['pill'] }}">{{ $bagian['data']->count() }}</span>
            </div>
            @include('manajemen.driver._tabel', ['daftar' => $bagian['data'], 'aksi' => $bagian['aksi'], 'kosong' => $bagian['kosong']])
        </section>
    @endforeach
@endsection
