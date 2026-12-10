@extends('layouts.kantin.app')

@section('title', 'Dashboard Driver')

@section('content')
    @include('kantin.shared.role-switcher', ['role' => 'Driver', 'eyebrow' => 'Kantin PCR · Area driver', 'title' => 'Siap melaju?', 'subtitle' => 'Ambil pesanan yang siap, lalu selesaikan pengantaran ke pembeli.'])

    {{-- Status --}}
    <div class="flex flex-wrap items-center justify-between gap-6 rounded-2xl bg-gradient-to-r from-primary to-accent p-8 text-white shadow-lg">
        <div class="max-w-xl">
            <span class="k-eyebrow">Status aktivitas</span>
            <h2 class="mt-2 text-2xl font-bold">{{ $tersedia ? 'Kamu siap menerima pesanan.' : 'Kamu sedang tidak bertugas.' }}</h2>
            <p class="mt-1 text-sm text-slate-300">{{ $tersedia ? 'Pesanan baru akan muncul saat pembeli membutuhkan pengantaran.' : 'Aktifkan status jika sudah siap menerima pesanan.' }}</p>
        </div>
        <form method="POST" action="{{ route('kantin.driver.availability') }}">
            @csrf
            <button type="submit" aria-pressed="{{ $tersedia ? 'true' : 'false' }}" class="flex items-center gap-3 rounded-full border px-2 py-2 pr-5 text-sm font-semibold transition {{ $tersedia ? 'border-gold bg-gold text-primary' : 'border-white/30 bg-white/10 text-white' }}">
                <span class="flex h-8 w-8 items-center justify-center rounded-full bg-white shadow {{ $tersedia ? 'text-green-600' : 'text-gray-400' }}"><i class="fas fa-power-off"></i></span>
                <span>{{ $tersedia ? 'Tersedia' : 'Tidak tersedia' }}</span>
            </button>
        </form>
    </div>

    {{-- Statistik --}}
    <div class="grid grid-cols-1 gap-6 sm:grid-cols-2 xl:grid-cols-4">
        @include('kantin.shared.stat', ['icon' => 'fa-motorcycle', 'tone' => 'blue', 'label' => 'Perlu diantar', 'value' => count($pengantaran)])
        @include('kantin.shared.stat', ['icon' => 'fa-check', 'tone' => 'green', 'label' => 'Selesai hari ini', 'value' => $selesaiHariIni])
        @include('kantin.shared.stat', ['icon' => 'fa-stopwatch', 'tone' => 'violet', 'label' => 'Rata-rata antar', 'value' => 12, 'unit' => 'menit'])
        @include('kantin.shared.stat', ['icon' => 'fa-star', 'tone' => 'amber', 'label' => 'Penilaian', 'value' => '4,9', 'unit' => '/ 5'])
    </div>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-12">
        {{-- Tugas aktif --}}
        <section class="k-card xl:col-span-7">
            <div class="k-card-heading">
                <div><span class="k-eyebrow">Tugas aktif</span><h2>Pesanan yang perlu diantar</h2></div>
                <span class="k-pill pill-blue">{{ count($pengantaran) }} pesanan</span>
            </div>
            <div class="space-y-4">
                @forelse ($pengantaran as $item)
                    <article class="flex gap-4 rounded-xl border p-4">
                        <div class="flex flex-col items-center pt-1 text-gold" aria-hidden="true">
                            <i class="fas fa-circle text-[8px]"></i>
                            <span class="my-1 w-px flex-1 bg-gold/40"></span>
                            <i class="fas fa-location-dot"></i>
                        </div>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2"><strong>{{ $item['nomor'] }}</strong><span class="k-pill pill-{{ $item['key'] }}">{{ $item['status'] }}</span></div>
                            <h3 class="mt-1 font-semibold text-gray-900">{{ $item['stan'] }}</h3>
                            <p class="text-sm text-gray-600">{{ $item['tujuan'] }} <span class="text-gray-300">·</span> {{ $item['pembeli'] }}</p>
                            <small class="text-gray-400">{{ $item['item'] }} · {{ $item['total'] }}</small>
                            <div class="mt-3 flex flex-wrap items-center gap-3">
                                @if ($item['telepon'])
                                    <a class="k-btn k-btn-soft k-btn-sm" href="tel:{{ preg_replace('/[^0-9+]/', '', $item['telepon']) }}"><i class="fas fa-phone"></i> Telepon pembeli</a>
                                @else
                                    <span class="text-sm text-gray-400">Nomor telepon belum tersedia</span>
                                @endif
<<<<<<< HEAD
                                @if ($item['key'] === 'siap')
=======
                                @if ($item['key'] === 'disiapkan')
>>>>>>> 50169de424fa1335ad6ca099a710c4330fde2f15
                                    <form method="POST" action="{{ route('kantin.pesanan.pickup', $item['id']) }}">@csrf<button type="submit" class="k-btn k-btn-primary k-btn-sm" {{ $tersedia ? '' : 'disabled' }}>Ambil pesanan <i class="fas fa-arrow-right"></i></button></form>
                                @elseif ($item['key'] === 'diantar')
                                    <form class="w-full space-y-2" method="POST" action="{{ route('kantin.pesanan.complete', $item['id']) }}" enctype="multipart/form-data">
                                        @csrf
                                        <label class="k-label" for="proof-{{ $item['id'] }}">Foto bukti pesanan diterima <span>(maks. 2 MB)</span></label>
                                        <input class="k-input" id="proof-{{ $item['id'] }}" type="file" name="bukti_pengantaran" accept="image/jpeg,image/png,image/webp" required>
                                        <button type="submit" class="k-btn k-btn-primary k-btn-sm" {{ $tersedia ? '' : 'disabled' }}>Kirim bukti &amp; selesai <i class="fas fa-check"></i></button>
                                    </form>
                                @endif
                            </div>
                        </div>
                    </article>
                @empty
<<<<<<< HEAD
                    @include('kantin.shared.empty', ['icon' => 'fa-motorcycle', 'title' => 'Belum ada tugas pengantaran', 'text' => 'Pesanan muncul di sini setelah penjual menandainya siap diambil.'])
=======
                    @include('kantin.shared.empty', ['icon' => 'fa-motorcycle', 'title' => 'Belum ada tugas pengantaran', 'text' => 'Pesanan baru muncul setelah penjual mengonfirmasi pesanan.'])
>>>>>>> 50169de424fa1335ad6ca099a710c4330fde2f15
                @endforelse
            </div>
        </section>

        {{-- Riwayat --}}
        <section class="k-card xl:col-span-5" id="riwayat-pengantaran">
            <div class="k-card-heading"><div><span class="k-eyebrow">Aktivitasmu</span><h2>Riwayat pengantaran</h2></div></div>
            <div class="divide-y">
                @forelse ($riwayat as $item)
                    <div class="flex items-start gap-3 py-3">
                        <span class="mt-0.5 flex h-7 w-7 shrink-0 items-center justify-center rounded-full bg-green-100 text-xs text-green-700"><i class="fas fa-check"></i></span>
                        <div class="min-w-0 flex-1">
                            <div class="flex flex-wrap items-center gap-2"><strong class="text-gray-900">{{ $item['nomor'] }}</strong><span class="k-pill pill-green">Selesai</span></div>
                            <p class="text-sm text-gray-600">{{ $item['stan'] }} → {{ $item['tujuan'] }}</p>
                            <small class="text-gray-400">{{ $item['waktu'] }} · Biaya antar {{ $item['biaya_antar'] }}</small>
                            @if ($item['has_bukti'])<a class="mt-1 block text-sm font-medium text-gold hover:underline" href="{{ route('kantin.pesanan.proof', $item['id']) }}" target="_blank" rel="noopener">Lihat bukti pengantaran <i class="fas fa-up-right-from-square text-xs"></i></a>@endif
                        </div>
                    </div>
                @empty
                    @include('kantin.shared.empty', ['icon' => 'fa-box-open', 'title' => 'Belum ada pengantaran selesai', 'text' => 'Pesanan yang selesai akan tersimpan di sini.'])
                @endforelse
            </div>
        </section>
    </div>

    <p class="text-center text-xs text-gray-400">Unggah foto sebagai bukti sebelum menandai pengantaran selesai. Tautan nomor telepon membuka aplikasi panggilan perangkatmu.</p>
@endsection
