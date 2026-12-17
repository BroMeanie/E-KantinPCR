@extends('layouts.kantin.app')

@section('title', 'Pesanan Saya')

@section('content')
    @include('kantin.shared.role-switcher', ['role' => 'Pembeli', 'eyebrow' => 'Kantin PCR · Area pembeli', 'title' => 'Pesanan saya', 'subtitle' => 'Pantau status dan lihat riwayat semua pesananmu.'])

    @php
        $tab = ['semua' => 'Semua', 'aktif' => 'Sedang berjalan', 'selesai' => 'Selesai', 'dibatalkan' => 'Dibatalkan'];
    @endphp

    <div class="flex flex-wrap gap-2">
        @foreach ($tab as $key => $label)
            <a href="{{ route('kantin.pesanan.index', $key === 'semua' ? [] : ['status' => $key]) }}"
               class="rounded-full px-4 py-2 text-sm font-medium transition {{ $filter === $key ? 'bg-primary text-white' : 'bg-white text-gray-600 shadow hover:text-gold' }}">{{ $label }}</a>
        @endforeach
    </div>

    <section class="k-card">
        <div class="divide-y">
            @forelse ($pesanan as $item)
                <a href="{{ route('kantin.pesanan.show', $item['id']) }}" class="flex flex-wrap items-start justify-between gap-3 py-4 transition hover:bg-gray-50">
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2"><strong class="text-gray-900">{{ $item['nomor'] }}</strong><span class="k-pill pill-{{ $item['key'] }}">{{ $item['status'] }}</span>@unless ($item['dibatalkan'])<span class="k-pill {{ $item['bayar_pill'] }}">{{ $item['bayar'] }}</span>@endunless</div>
                        <p class="mt-1 font-medium text-gray-800">{{ $item['stan'] }}</p>
                        <p class="text-sm text-gray-500">{{ $item['item'] }}</p>
                        <small class="text-gray-400">{{ $item['tanggal'] }} · {{ $item['tujuan'] }}</small>
                    </div>
                    <div class="text-right"><strong class="text-primary">{{ $item['total'] }}</strong><small class="block text-gold">Lihat detail <i class="fas fa-arrow-right text-xs"></i></small></div>
                </a>
            @empty
                @include('kantin.shared.empty', ['icon' => 'fa-clipboard-list', 'title' => 'Belum ada pesanan', 'text' => 'Pesanan yang kamu buat akan muncul di sini.'])
            @endforelse
        </div>
        <div class="mt-4">{{ $pesanan->links() }}</div>
    </section>
@endsection
