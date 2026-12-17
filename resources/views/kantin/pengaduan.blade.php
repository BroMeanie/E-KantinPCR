@extends('layouts.kantin.app')

@section('title', 'Lapor Masalah')

@section('content')
    @include('kantin.shared.role-switcher', ['role' => ucfirst(auth()->user()->role), 'eyebrow' => 'Kantin PCR · Bantuan', 'title' => 'Lapor masalah ke admin', 'subtitle' => 'Ada pesanan, pembayaran, atau pengantaran yang bermasalah? Tulis di sini dan admin akan menindaklanjuti.'])

    <div class="grid grid-cols-1 gap-6 xl:grid-cols-5">
        <section class="k-card xl:col-span-2">
            <div class="k-card-heading"><div><span class="k-eyebrow">Pengaduan baru</span><h2>Ceritakan masalahnya</h2></div></div>
            <form method="POST" action="{{ route('kantin.pengaduan.store') }}" class="space-y-4">
                @csrf
                <div>
                    <label class="k-label" for="kategori">Jenis masalah</label>
                    <select class="k-input @error('kategori') is-invalid @enderror" id="kategori" name="kategori" required>
                        @foreach (\App\Models\Pengaduan::KATEGORI as $key => $label)
                            <option value="{{ $key }}" @selected(old('kategori') === $key)>{{ $label }}</option>
                        @endforeach
                    </select>
                    @error('kategori')<p class="k-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="k-label" for="order_id">Pesanan terkait <span>(opsional)</span></label>
                    <select class="k-input @error('order_id') is-invalid @enderror" id="order_id" name="order_id">
                        <option value="">Tidak terkait pesanan tertentu</option>
                        @foreach ($pesananTerkait as $p)
                            <option value="{{ $p->id }}" @selected((int) old('order_id', $dipilih) === $p->id)>{{ $p->nomor }} · {{ $p->stan?->nama_stan }} · {{ $p->status_label }}</option>
                        @endforeach
                    </select>
                    @error('order_id')<p class="k-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="k-label" for="isi">Isi pengaduan</label>
                    <textarea class="k-input @error('isi') is-invalid @enderror" id="isi" name="isi" rows="5" minlength="10" maxlength="1000" placeholder="Jelaskan apa yang terjadi, sejelas mungkin." required>{{ old('isi') }}</textarea>
                    @error('isi')<p class="k-error">{{ $message }}</p>@enderror
                    <p class="k-hint">Minimal 10 karakter, maksimal 1000.</p>
                </div>
                <button class="k-btn k-btn-primary w-full" type="submit"><i class="fas fa-paper-plane"></i> Kirim pengaduan</button>
            </form>
        </section>

        <section class="k-card xl:col-span-3">
            <div class="k-card-heading"><div><span class="k-eyebrow">Riwayat</span><h2>Pengaduan saya</h2></div></div>
            <div class="divide-y">
                @forelse ($riwayat as $item)
                    <article class="space-y-2 py-4">
                        <div class="flex flex-wrap items-center gap-2">
                            <span class="k-pill pill-gold">{{ $item->kategori_label }}</span>
                            <span class="k-pill {{ $item->status_pill }}">{{ $item->status_label }}</span>
                            @if ($item->order)<small class="text-gray-400">Pesanan {{ $item->order->nomor }}</small>@endif
                            <small class="ml-auto text-gray-400">{{ $item->created_at->format('d M Y, H.i') }}</small>
                        </div>
                        <p class="whitespace-pre-line text-sm text-gray-800">{{ $item->isi }}</p>
                        @if ($item->tanggapan)
                            <div class="rounded-xl bg-gray-50 p-3 text-sm">
                                <strong class="text-primary"><i class="fas fa-user-shield mr-1 text-gold"></i> Tanggapan admin</strong>
                                <p class="mt-1 whitespace-pre-line text-gray-700">{{ $item->tanggapan }}</p>
                            </div>
                        @endif
                    </article>
                @empty
                    @include('kantin.shared.empty', ['icon' => 'fa-flag', 'title' => 'Belum ada pengaduan', 'text' => 'Pengaduan yang kamu kirim akan muncul di sini beserta tanggapan admin.'])
                @endforelse
            </div>
            <div class="mt-4">{{ $riwayat->links() }}</div>
        </section>
    </div>
@endsection
