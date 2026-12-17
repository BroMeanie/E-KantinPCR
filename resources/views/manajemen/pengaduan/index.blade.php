@extends('layouts.kantin.app')

@section('title', 'Pengaduan')

@section('content')
    <div>
        <span class="k-eyebrow">Admin Kantin PCR</span>
        <h1 class="mt-1 text-3xl font-bold text-primary">Pengaduan pengguna</h1>
        <p class="mt-1 text-gray-500">Baca laporan dari pembeli, penjual, dan driver, lalu beri tanggapan.</p>
    </div>

    @php
        $tab = ['semua' => 'Semua'] + \App\Models\Pengaduan::STATUS;
    @endphp
    <div class="flex flex-wrap gap-2">
        @foreach ($tab as $key => $label)
            <a href="{{ route('admin.pengaduan.index', $key === 'semua' ? [] : ['status' => $key]) }}"
               class="rounded-full px-4 py-2 text-sm font-medium transition {{ $filter === $key ? 'bg-primary text-white' : 'bg-white text-gray-600 shadow hover:text-gold' }}">
                {{ $label }}@if ($key !== 'semua') <span class="ml-1 opacity-70">{{ $jumlah[$key] ?? 0 }}</span>@endif
            </a>
        @endforeach
    </div>

    <div class="space-y-4">
        @forelse ($pengaduan as $item)
            <section class="k-card space-y-3">
                <div class="flex flex-wrap items-center gap-2">
                    <span class="k-pill pill-gold">{{ $item->kategori_label }}</span>
                    <span class="k-pill {{ $item->status_pill }}">{{ $item->status_label }}</span>
                    <strong class="text-gray-900">{{ $item->user?->name ?? 'Akun dihapus' }}</strong>
                    <small class="text-gray-400">{{ $item->user ? ucfirst($item->user->role) : '' }}</small>
                    @if ($item->order)<small class="text-gray-500">· Pesanan {{ $item->order->nomor }}</small>@endif
                    <small class="ml-auto text-gray-400">{{ $item->created_at->format('d M Y, H.i') }}</small>
                </div>
                <p class="whitespace-pre-line text-sm text-gray-800">{{ $item->isi }}</p>

                <form method="POST" action="{{ route('admin.pengaduan.update', $item) }}" class="grid grid-cols-1 gap-3 border-t pt-3 md:grid-cols-6">
                    @csrf
                    <div class="md:col-span-4">
                        <label class="k-label" for="tanggapan-{{ $item->id }}">Tanggapan <span>(terlihat oleh pengirim)</span></label>
                        <textarea class="k-input" id="tanggapan-{{ $item->id }}" name="tanggapan" rows="2" maxlength="1000">{{ $item->tanggapan }}</textarea>
                    </div>
                    <div class="md:col-span-1">
                        <label class="k-label" for="status-{{ $item->id }}">Status</label>
                        <select class="k-input" id="status-{{ $item->id }}" name="status">
                            @foreach (\App\Models\Pengaduan::STATUS as $key => $label)
                                <option value="{{ $key }}" @selected($item->status === $key)>{{ $label }}</option>
                            @endforeach
                        </select>
                    </div>
                    <div class="flex items-end md:col-span-1">
                        <button class="k-btn k-btn-primary w-full" type="submit">Simpan</button>
                    </div>
                </form>
            </section>
        @empty
            <div class="k-card">@include('kantin.shared.empty', ['icon' => 'fa-flag', 'title' => 'Tidak ada pengaduan', 'text' => 'Belum ada pengaduan pada kategori ini.'])</div>
        @endforelse
    </div>
    <div>{{ $pengaduan->links() }}</div>
@endsection
