@extends('layouts.kantin.app')

@section('title', 'Detail Pesanan '.$pesanan['nomor'])

@section('content')
    @include('kantin.shared.role-switcher', ['role' => 'Pembeli', 'eyebrow' => 'Kantin PCR · Detail pesanan', 'title' => $pesanan['nomor'], 'subtitle' => $pesanan['stan'].' · '.$pesanan['tanggal']])

    <a href="{{ route('kantin.pesanan.index') }}" class="text-sm font-medium text-gold hover:underline"><i class="fas fa-arrow-left text-xs"></i> Semua pesanan</a>

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">
        <section class="k-card xl:col-span-3">
            <div class="k-card-heading"><div><span class="k-eyebrow">Status</span><h2>Perjalanan pesanan</h2></div><span class="k-pill pill-{{ $pesanan['key'] }}">{{ $pesanan['status'] }}</span></div>

            @if ($pesanan['dibatalkan'])
                <div class="rounded-xl border border-red-200 bg-red-50 p-4 text-sm text-red-700">
                    <strong>{{ $pesanan['dibatalkan_oleh'] === 'penjual' ? 'Ditolak oleh penjual' : 'Dibatalkan olehmu' }}.</strong>
                    @if ($pesanan['alasan_batal'])<p class="mt-1">Alasan: {{ $pesanan['alasan_batal'] }}</p>@endif
                    <p class="mt-1 text-red-600">Stok menu sudah dikembalikan.</p>
                </div>
            @else
                <ol class="space-y-4">
                    @foreach ($langkah as $i => $label)
                        @php($no = $i + 1)
                        <li class="flex items-center gap-3">
                            <span class="flex h-8 w-8 shrink-0 items-center justify-center rounded-full text-sm {{ $no < $pesanan['progress'] ? 'bg-gold text-white' : ($no === $pesanan['progress'] ? 'bg-primary text-white' : 'bg-gray-200 text-gray-500') }}">
                                @if ($no < $pesanan['progress'] || ($no === $pesanan['progress'] && $no === 5))<i class="fas fa-check"></i>@else{{ $no }}@endif
                            </span>
                            <span class="{{ $no <= $pesanan['progress'] ? 'font-semibold text-gray-900' : 'text-gray-400' }}">{{ $label }}</span>
                        </li>
                    @endforeach
                </ol>
            @endif

            @if ($order->driver && in_array($order->status, ['diantar', 'selesai'], true))
                <div class="mt-5 border-t pt-4 text-sm text-gray-600">
                    <i class="fas fa-motorcycle mr-1 text-gold"></i> Driver: <strong class="text-gray-900">{{ $order->driver->name }}</strong>
                    @if ($order->driver->no_hp)<a class="ml-2 text-gold hover:underline" href="tel:{{ preg_replace('/[^0-9+]/', '', $order->driver->no_hp) }}">{{ $order->driver->no_hp }}</a>@endif
                </div>
            @endif

            @if ($pesanan['has_bukti'])
                <a class="mt-4 block text-sm font-medium text-gold hover:underline" href="{{ route('kantin.pesanan.proof', $pesanan['id']) }}" target="_blank" rel="noopener">Lihat bukti pengantaran <i class="fas fa-up-right-from-square text-xs"></i></a>
            @endif
        </section>

        <section class="k-card xl:col-span-2">
            <div class="k-card-heading"><div><span class="k-eyebrow">Rincian</span><h2>Isi pesanan</h2></div></div>
            <ul class="divide-y text-sm">
                @foreach ($order->items as $item)
                    <li class="flex justify-between py-2"><span>{{ $item->nama_produk }} × {{ $item->jumlah }}</span><span class="text-gray-600">Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span></li>
                @endforeach
                <li class="flex justify-between py-2 text-gray-500"><span>Biaya antar</span><span>{{ $pesanan['biaya_antar'] }}</span></li>
                <li class="flex justify-between py-2 font-bold text-primary"><span>Total</span><span>{{ $pesanan['total'] }}</span></li>
            </ul>
            <p class="mt-3 text-sm text-gray-500"><i class="fas fa-location-dot mr-1 text-gold"></i> {{ $pesanan['tujuan'] }}</p>
            @if ($order->catatan)<p class="mt-1 text-sm text-gray-500"><i class="far fa-note-sticky mr-1 text-gold"></i> {{ $order->catatan }}</p>@endif

            @if ($bisaBatal)
                <form class="mt-5 space-y-2 border-t pt-4" method="POST" action="{{ route('kantin.pesanan.cancel', $order) }}" onsubmit="return confirm('Batalkan pesanan ini?')">
                    @csrf
                    <label class="k-label" for="alasan">Alasan pembatalan <span>(opsional)</span></label>
                    <input class="k-input" id="alasan" type="text" name="alasan" maxlength="200">
                    @error('alasan')<p class="text-sm text-red-600">{{ $message }}</p>@enderror
                    <button class="k-btn k-btn-sm border border-red-300 text-red-600" type="submit"><i class="fas fa-xmark"></i> Batalkan pesanan</button>
                </form>
            @elseif (! $pesanan['dibatalkan'] && $pesanan['progress'] < 5)
                <p class="mt-4 border-t pt-3 text-xs text-gray-400">Pesanan sudah diproses penjual, jadi tidak bisa dibatalkan lagi.</p>
            @endif
        </section>
    </div>
@endsection
