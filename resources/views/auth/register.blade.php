@php($driver = $tipe === 'driver')
@extends('layouts.auth')

@section('title', $driver ? 'Daftar Driver' : 'Daftar Pembeli')

@section('content')
<div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-2xl">
    <div class="mb-8 text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full border border-gold text-xl text-gold">
            <i class="fas {{ $driver ? 'fa-motorcycle' : 'fa-utensils' }}"></i>
        </div>
        <span class="k-eyebrow">{{ $driver ? 'Pendaftaran driver' : 'Pendaftaran pembeli' }}</span>
        <h1 class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">{{ $driver ? 'Daftar sebagai driver' : 'Buat akun pembeli' }}</h1>
        <p class="mt-1 text-sm text-gray-500">{{ $driver ? 'Admin akan memeriksa pendaftaran, lalu akunmu aktif setelah disetujui.' : 'Pilih menu dari berbagai stan, pesanan diantar ke gedungmu.' }}</p>
    </div>

    @if ($errors->any())<div class="k-alert k-alert-danger mb-6" role="alert">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ $driver ? route('register.driver.store') : route('register.store') }}" class="space-y-5">
        @csrf
        <div>
            <label class="k-label" for="name">Nama lengkap</label>
            <input class="k-input" id="name" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" required autofocus>
        </div>
        @if ($driver)
            <div>
                <label class="k-label" for="nim">NIM</label>
                <input class="k-input" id="nim" name="nim" value="{{ old('nim') }}" inputmode="numeric" maxlength="15" required>
            </div>
        @endif
        <div>
            <label class="k-label" for="no_hp">Nomor HP @unless ($driver)<span>(opsional)</span>@endunless</label>
            <input class="k-input" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" inputmode="tel" autocomplete="tel" placeholder="08123456789" @required($driver)>
        </div>
        <div>
            <label class="k-label" for="email">Email</label>
            <input class="k-input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required>
        </div>
        <div>
            <label class="k-label" for="password">Kata sandi <span>(minimal 8 karakter)</span></label>
            <input class="k-input" type="password" id="password" name="password" autocomplete="new-password" minlength="8" required>
        </div>
        <div>
            <label class="k-label" for="password_confirmation">Ulangi kata sandi</label>
            <input class="k-input" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required>
        </div>
        <button class="w-full rounded-xl bg-primary py-3 font-medium text-white transition duration-200 hover:bg-slate-900" type="submit">{{ $driver ? 'Kirim pendaftaran' : 'Buat akun' }}</button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        Sudah punya akun? <a class="font-medium text-gold hover:underline" href="{{ route('login') }}">Masuk</a>.
        @if ($driver) Mau memesan makanan? <a class="font-medium text-gold hover:underline" href="{{ route('register') }}">Daftar sebagai pembeli</a>.
        @else Ingin jadi driver? <a class="font-medium text-gold hover:underline" href="{{ route('register.driver') }}">Daftar sebagai driver</a>.
        @endif
    </p>
</div>
@endsection
