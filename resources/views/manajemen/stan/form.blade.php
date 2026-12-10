@extends('layouts.kantin.app')

@section('title', $stan->exists ? 'Ubah Stan' : 'Tambah Stan')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="k-eyebrow">Admin Kantin PCR</span>
            <h1 class="mt-1 text-3xl font-bold text-primary">{{ $stan->exists ? 'Ubah stan' : 'Tambah stan' }}</h1>
        </div>
        <a href="{{ route('admin.stan.index') }}" class="k-btn k-btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <section class="k-card max-w-3xl">
        <form method="POST" action="{{ $stan->exists ? route('admin.stan.update', $stan) : route('admin.stan.store') }}" novalidate>
            @csrf
            @if ($stan->exists) @method('PUT') @endif
            <div class="k-form-grid">
                <div class="full">
                    <label class="k-label" for="nama_stan">Nama stan <span class="k-req">*</span></label>
                    <input class="k-input @error('nama_stan') is-invalid @enderror" id="nama_stan" name="nama_stan" maxlength="100" value="{{ old('nama_stan', $stan->nama_stan) }}" required>
                    @error('nama_stan')<p class="k-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="k-label" for="jenis">Jenis <span class="k-req">*</span></label>
                    <select class="k-input @error('jenis') is-invalid @enderror" id="jenis" name="jenis" required>
                        @foreach (\App\Models\Stan::JENIS as $j)
                            <option value="{{ $j }}" @selected(old('jenis', $stan->jenis) === $j)>{{ $j }}</option>
                        @endforeach
                    </select>
                    @error('jenis')<p class="k-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="k-label" for="nama_pemilik">Nama pemilik</label>
                    <input class="k-input @error('nama_pemilik') is-invalid @enderror" id="nama_pemilik" name="nama_pemilik" maxlength="100" value="{{ old('nama_pemilik', $stan->nama_pemilik) }}">
                    @error('nama_pemilik')<p class="k-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="k-label" for="lokasi">Lokasi</label>
                    <input class="k-input @error('lokasi') is-invalid @enderror" id="lokasi" name="lokasi" maxlength="150" value="{{ old('lokasi', $stan->lokasi) }}">
                    @error('lokasi')<p class="k-error">{{ $message }}</p>@enderror
                </div>
                <div>
                    <label class="k-label" for="no_whatsapp">No. WhatsApp</label>
                    <input class="k-input @error('no_whatsapp') is-invalid @enderror" id="no_whatsapp" name="no_whatsapp" inputmode="tel" value="{{ old('no_whatsapp', $stan->no_whatsapp) }}" placeholder="08123456789">
                    @error('no_whatsapp')<p class="k-error">{{ $message }}</p>@enderror
                </div>
                <div class="full k-toggle-row">
                    <div>
                        <p class="font-semibold text-gray-800">Stan aktif</p>
                        <p class="text-sm text-gray-500">Stan nonaktif tidak tampil di menu pembeli.</p>
                    </div>
                    <label class="relative inline-flex cursor-pointer items-center">
                        <input type="hidden" name="is_aktif" value="0">
                        <input type="checkbox" role="switch" name="is_aktif" value="1" class="peer sr-only" @checked(old('is_aktif', $stan->is_aktif))>
                        <div class="h-6 w-11 rounded-full bg-gray-300 transition peer-checked:bg-primary after:absolute after:left-0.5 after:top-0.5 after:h-5 after:w-5 after:rounded-full after:bg-white after:transition after:content-[''] peer-checked:after:translate-x-5"></div>
                    </label>
                </div>
            </div>
            <div class="k-form-footer">
                <a class="k-btn k-btn-outline" href="{{ route('admin.stan.index') }}">Batal</a>
                <button class="k-btn k-btn-primary" type="submit">{{ $stan->exists ? 'Simpan perubahan' : 'Simpan stan' }}</button>
            </div>
        </form>
    </section>
@endsection
