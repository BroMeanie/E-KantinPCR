@extends('layouts.auth')

@section('title', 'Masuk ke Toko')

@section('content')
<div class="w-full max-w-md rounded-2xl bg-white p-8 text-center shadow-2xl">
    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full border border-gold text-2xl text-gold">
        <i class="fas fa-store"></i>
    </div>
    <span class="k-eyebrow">Area penjual</span>
    <h1 class="mt-1 text-2xl font-semibold tracking-tight text-gray-900">Mau masuk ke toko ini lagi?</h1>
    <p class="mt-3 text-lg font-bold text-primary">{{ auth()->user()->nama_toko }}</p>
    <p class="mt-1 text-sm text-gray-500">Kamu akan masuk ke lobi untuk melihat pesanan dan mengelola menu toko.</p>

    <form method="POST" action="{{ route('seller.entry.enter') }}" class="mt-8">
        @csrf
        <button class="w-full rounded-xl bg-primary py-3 font-medium text-white transition duration-200 hover:bg-slate-900" type="submit">Ya, masuk ke lobi toko</button>
    </form>
    <form method="POST" action="{{ route('logout') }}" class="mt-3">
        @csrf
        <button type="submit" class="text-sm text-gray-500 transition hover:text-gray-800">Tidak, keluar dari akun</button>
    </form>
</div>
@endsection
