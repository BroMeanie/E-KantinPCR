@extends('layouts.kantin.app')

@section('title', 'Dashboard Pembeli')

@section('content')
    @include('kantin.shared.role-switcher', ['role' => 'Pembeli', 'eyebrow' => 'Kantin PCR · Area pembeli', 'title' => 'Selamat datang di kantin PCR', 'subtitle' => 'Temukan menu favoritmu dan pantau pesanan dari satu tempat.'])

    {{-- Banner --}}
    <div class="relative overflow-hidden rounded-2xl bg-gradient-to-r from-primary to-accent p-8 text-white shadow-lg">
        <div class="relative z-10 max-w-xl">
            <span class="k-eyebrow">Lapar? Kantin kampus siap melayani</span>
            <h2 class="mt-2 text-2xl font-bold">Makan enak, kuliah tetap lancar.</h2>
            <p class="mb-5 mt-1 text-sm text-slate-300">Jelajahi stan pilihan dan pesan tanpa perlu antre.</p>
            <a class="k-btn k-btn-gold" href="{{ route('kantin.menu') }}">Pilih menu <i class="fas fa-arrow-right"></i></a>
        </div>
        <i class="fas fa-bowl-food absolute -bottom-6 right-8 text-[9rem] text-gold/20" aria-hidden="true"></i>
    </div>

    {{-- Stan --}}
    <section id="daftar-stan">
        <div class="mb-4 flex items-end justify-between">
            <div><span class="k-eyebrow">Pilihan hari ini</span><h2 class="text-xl font-bold text-primary">Stan favorit</h2></div>
            <a href="{{ route('kantin.menu') }}" class="text-sm font-medium text-gold hover:underline">Lihat semua menu <i class="fas fa-arrow-right text-xs"></i></a>
        </div>
        @php
            $cover = [
                'blue'   => 'from-primary to-accent',
                'cyan'   => 'from-accent to-slate-600',
                'indigo' => 'from-yellow-700 to-gold',
            ];
        @endphp
        <div class="grid grid-cols-1 gap-6 md:grid-cols-2 xl:grid-cols-3">
            @foreach ($stan as $item)
                <article class="overflow-hidden rounded-2xl bg-white shadow transition hover:shadow-xl">
                    <div class="relative flex h-28 items-center justify-center bg-gradient-to-tr {{ $cover[$item['warna']] ?? $cover['blue'] }} text-4xl text-white/90">
                        <i class="fas {{ $item['jenis'] === 'Koperasi' ? 'fa-bag-shopping' : 'fa-bowl-rice' }}" aria-hidden="true"></i>
                        <span class="k-pill pill-gold absolute left-3 top-3">{{ $item['jenis'] }}</span>
                    </div>
                    <div class="flex items-center justify-between gap-3 p-5">
                        <div class="min-w-0">
                            <h3 class="truncate font-semibold text-gray-900">{{ $item['nama'] }}</h3>
                            <p class="mt-1 text-sm text-gray-500"><span class="mr-1 inline-block h-2 w-2 rounded-full bg-green-500"></span>{{ $item['status'] }} <span class="text-gray-300">·</span> {{ $item['lokasi'] }}</p>
                        </div>
                        <a class="flex h-10 w-10 shrink-0 items-center justify-center rounded-full border border-gray-300 text-gray-700 transition hover:border-gold hover:text-gold" href="{{ route('kantin.menu', ['stan_id' => $item['id']]) }}" aria-label="Lihat menu {{ $item['nama'] }}"><i class="fas fa-arrow-right"></i></a>
                    </div>
                </article>
            @endforeach
        </div>
    </section>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">
        {{-- Pesanan berjalan --}}
        <section class="k-card xl:col-span-3" id="pesanan-berjalan">
            <div class="k-card-heading">
                <div><span class="k-eyebrow">Pesanan terbaru</span><h2>Pesanan yang sedang berjalan</h2></div>
                <span class="k-pill pill-blue">{{ $pesananAktif ? '1 aktif' : '0 aktif' }}</span>
            </div>
            @if ($pesananAktif)
                <div class="flex items-start gap-4">
                    <div class="flex h-12 w-12 shrink-0 items-center justify-center rounded-xl bg-primary text-gold"><i class="fas fa-fire-burner"></i></div>
                    <div class="min-w-0 flex-1">
                        <div class="flex flex-wrap items-center gap-2"><strong>{{ $pesananAktif['nomor'] }}</strong><span class="k-pill pill-{{ $pesananAktif['key'] }}">{{ $pesananAktif['status'] }}</span></div>
                        <h3 class="mt-1 font-semibold text-gray-900">{{ $pesananAktif['stan'] }}</h3>
                        <p class="text-sm text-gray-500">{{ $pesananAktif['item'] }}</p>
<<<<<<< HEAD
                        <div class="mt-3 grid grid-cols-5 gap-1.5">
                            @for ($step = 1; $step <= 5; $step++)
=======
                        <div class="mt-3 grid grid-cols-4 gap-1.5">
                            @for ($step = 1; $step <= 4; $step++)
>>>>>>> 50169de424fa1335ad6ca099a710c4330fde2f15
                                <span class="h-1.5 rounded-full {{ $step < $pesananAktif['progress'] ? 'bg-gold' : ($step === $pesananAktif['progress'] ? 'bg-primary' : 'bg-gray-200') }}"></span>
                            @endfor
                        </div>
                        <div class="mt-2 flex flex-wrap justify-between gap-2 text-xs text-gray-500"><span>{{ $pesananAktif['pembeli'] }} · {{ $pesananAktif['tanggal'] }}</span><span>{{ $pesananAktif['tujuan'] }}</span></div>
                    </div>
                    <div class="text-right"><small class="text-gray-400">Total</small><strong class="block text-lg text-primary">{{ $pesananAktif['total'] }}</strong></div>
                </div>
                <div class="mt-5 flex items-center justify-between border-t pt-4 text-sm text-gray-500">
                    <span><i class="far fa-clock mr-1"></i> Biaya antar <strong class="text-gray-800">{{ $pesananAktif['biaya_antar'] }}</strong></span>
<<<<<<< HEAD
                    <a class="font-medium text-gold hover:underline" href="{{ route('kantin.pesanan.show', $pesananAktif['id']) }}">Lihat detail &amp; status <i class="fas fa-arrow-right text-xs"></i></a>
=======
                    <a class="font-medium text-gold hover:underline" href="{{ route('kantin.menu') }}">Pesan lagi <i class="fas fa-arrow-right text-xs"></i></a>
>>>>>>> 50169de424fa1335ad6ca099a710c4330fde2f15
                </div>
            @else
                @include('kantin.shared.empty', ['icon' => 'fa-bag-shopping', 'title' => 'Belum ada pesanan aktif', 'text' => 'Pilih menu favoritmu, lalu pesan langsung dari dashboard.'])
                <div class="text-center"><a href="{{ route('kantin.menu') }}" class="k-btn k-btn-primary">Jelajahi menu</a></div>
            @endif
        </section>

        {{-- Riwayat --}}
        <section class="k-card xl:col-span-2" id="riwayat-pesanan">
<<<<<<< HEAD
            <div class="k-card-heading"><div><span class="k-eyebrow">Pesanan sebelumnya</span><h2>Riwayat pesanan</h2></div><a href="{{ route('kantin.pesanan.index') }}" class="text-sm font-medium text-gold hover:underline">Semua pesanan</a></div>
=======
            <div class="k-card-heading"><div><span class="k-eyebrow">Pesanan sebelumnya</span><h2>Riwayat pesanan</h2></div></div>
>>>>>>> 50169de424fa1335ad6ca099a710c4330fde2f15
            <div class="divide-y">
                @forelse ($riwayat as $item)
                    <div class="flex items-start gap-3 py-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-green-100 text-xs text-green-700"><i class="fas fa-check"></i></span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2"><strong class="text-gray-900">{{ $item['stan'] }}</strong><span class="k-pill pill-green">{{ $item['status'] }}</span></div>
                            <p class="text-sm text-gray-600">{{ $item['item'] }}</p>
                            <small class="text-gray-400">{{ $item['tanggal'] }} · {{ $item['nomor'] }}</small>
                            @if ($item['has_bukti'])<a class="mt-1 block text-sm font-medium text-gold hover:underline" href="{{ route('kantin.pesanan.proof', $item['id']) }}" target="_blank" rel="noopener">Lihat bukti pengantaran <i class="fas fa-up-right-from-square text-xs"></i></a>@endif
                        </div>
                        <strong class="text-sm text-primary">{{ $item['total'] }}</strong>
                    </div>
                @empty
                    @include('kantin.shared.empty', ['icon' => 'fa-clipboard-list', 'title' => 'Riwayat masih kosong', 'text' => 'Pesanan yang selesai akan muncul di sini.'])
                @endforelse
            </div>
        </section>
    </div>

<<<<<<< HEAD
    <p class="text-center text-xs text-gray-400">Pesanan bisa dibatalkan selama penjual belum mengonfirmasi. Pembayaran dilakukan langsung di kantin.</p>
=======
    <p class="text-center text-xs text-gray-400">Pesanan tersimpan di database. Pembayaran belum terhubung; pesanan dibuat sebagai bayar langsung di kantin.</p>
>>>>>>> 50169de424fa1335ad6ca099a710c4330fde2f15
@endsection
