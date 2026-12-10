@extends('layouts.kantin.app')

@section('title', $akun->exists ? 'Ubah Akun Penjual' : 'Tambah Akun Penjual')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="k-eyebrow">Admin Kantin PCR</span>
            <h1 class="mt-1 text-3xl font-bold text-primary">{{ $akun->exists ? 'Ubah akun penjual' : 'Tambah akun penjual' }}</h1>
        </div>
        <a href="{{ route('admin.penjual.index') }}" class="k-btn k-btn-outline"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <section class="k-card max-w-3xl">
        @if ($dataStan->isEmpty())
            <p>Belum ada stan. <a class="font-medium text-gold hover:underline" href="{{ route('admin.stan.create') }}">Tambah stan</a> dulu sebelum membuat akun penjual.</p>
        @else
            <form method="POST" action="{{ $akun->exists ? route('admin.penjual.update', $akun) : route('admin.penjual.store') }}" novalidate>
                @csrf
                @if ($akun->exists) @method('PUT') @endif
                <div class="k-form-grid">
                    <div>
                        <label class="k-label" for="name">Nama <span class="k-req">*</span></label>
                        <input class="k-input @error('name') is-invalid @enderror" id="name" name="name" maxlength="100" value="{{ old('name', $akun->name) }}" required>
                        @error('name')<p class="k-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="k-label" for="email">Email <span class="k-req">*</span></label>
                        <input class="k-input @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email', $akun->email) }}" required>
                        @error('email')<p class="k-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="k-label" for="stan_id">Stan <span class="k-req">*</span></label>
                        <select class="k-input @error('stan_id') is-invalid @enderror" id="stan_id" name="stan_id" required>
                            <option value="">Pilih stan</option>
                            @foreach ($dataStan as $s)
                                <option value="{{ $s->id }}" @selected((int) old('stan_id', $akun->stan_id) === $s->id)>{{ $s->nama_stan }}</option>
                            @endforeach
                        </select>
                        @error('stan_id')<p class="k-error">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="k-label" for="password">Kata sandi @unless ($akun->exists)<span class="k-req">*</span>@else<span>(kosongkan jika tidak diganti)</span>@endunless</label>
                        <input class="k-input @error('password') is-invalid @enderror" type="password" id="password" name="password" autocomplete="new-password" minlength="8" @required(! $akun->exists)>
                        @error('password')<p class="k-error">{{ $message }}</p>@enderror
                    </div>
                </div>
                <div class="k-form-footer">
                    <a class="k-btn k-btn-outline" href="{{ route('admin.penjual.index') }}">Batal</a>
                    <button class="k-btn k-btn-primary" type="submit">{{ $akun->exists ? 'Simpan perubahan' : 'Buat akun' }}</button>
                </div>
            </form>
        @endif
    </section>
@endsection
