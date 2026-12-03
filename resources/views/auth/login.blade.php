@extends('layouts.auth')

@section('title', 'Masuk')

@section('content')
<div class="w-full max-w-md rounded-2xl bg-white p-8 shadow-2xl">
    <div class="mb-8 text-center">
        <div class="mx-auto mb-4 flex h-12 w-12 items-center justify-center rounded-full border border-gold text-xl text-gold">
            <i class="fas fa-utensils"></i>
        </div>
        <span class="k-eyebrow">Politeknik Caltex Riau</span>
        <h1 class="mt-1 text-3xl font-semibold tracking-tight text-gray-900">Masuk ke E-Kantin</h1>
        <p class="mt-1 text-sm text-gray-500">Gunakan akun yang sesuai dengan peranmu.</p>
    </div>

    @if (session('success'))<div class="k-alert k-alert-success mb-6">{{ session('success') }}</div>@endif
    @if ($errors->any())<div class="k-alert k-alert-danger mb-6" role="alert">{{ $errors->first() }}</div>@endif

    <form method="POST" action="{{ route('login.store') }}" class="space-y-6">
        @csrf
        <div>
            <label class="k-label" for="email">Email</label>
            <input class="k-input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus placeholder="nama@kantin.test">
        </div>
        <div>
            <label class="k-label" for="password">Kata sandi</label>
            <div class="relative">
                <input class="k-input pr-12" type="password" id="password" name="password" autocomplete="current-password" required placeholder="Masukkan kata sandi">
                <button type="button" onclick="togglePassword()" class="absolute inset-y-0 right-3 flex items-center text-gray-400 transition hover:text-gray-600" aria-label="Tampilkan atau sembunyikan kata sandi">
                    <i id="eye-icon" class="fas fa-eye"></i>
                </button>
            </div>
        </div>
        <label class="flex items-center gap-2 text-sm text-gray-600">
            <input type="checkbox" name="remember" value="1" class="rounded border-gray-300 text-primary focus:ring-gold"> Tetap masuk di perangkat ini
        </label>
        <button class="w-full rounded-xl bg-primary py-3 font-medium text-white transition duration-200 hover:bg-slate-900" type="submit">Masuk dengan aman</button>
    </form>

    <p class="mt-6 text-center text-sm text-gray-500">
        Belum punya akun? <a class="font-medium text-gold hover:underline" href="{{ route('register') }}">Daftar sebagai pembeli</a>
        atau <a class="font-medium text-gold hover:underline" href="{{ route('register.driver') }}">daftar sebagai driver</a>.
    </p>
    <div class="mt-6 rounded-xl border bg-gray-50 px-4 py-3 text-center text-xs text-gray-500">
        <strong class="block text-gray-700">Dashboard aman sesuai peran</strong>
        Menu dan data mengikuti akses akunmu. Akun demo lokal tersedia di README proyek.
    </div>
</div>
@endsection

@section('javascript')
<script>
    function togglePassword() {
        const input = document.getElementById('password');
        const icon = document.getElementById('eye-icon');
        const show = input.type === 'password';
        input.type = show ? 'text' : 'password';
        icon.classList.toggle('fa-eye', !show);
        icon.classList.toggle('fa-eye-slash', show);
    }
</script>
@endsection
