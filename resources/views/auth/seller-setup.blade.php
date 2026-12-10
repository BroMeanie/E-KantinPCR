@extends('layouts.kantin.app')

@section('title', 'Akun Belum Terhubung ke Stan')

@section('content')
<div class="mx-auto mt-10 max-w-lg rounded-2xl bg-white p-8 text-center shadow-lg">
    <div class="mx-auto mb-4 flex h-14 w-14 items-center justify-center rounded-full border border-gold text-2xl text-gold">
        <i class="fas fa-store"></i>
    </div>
    <span class="k-eyebrow">Akun penjual</span>
    <h1 class="mt-1 text-2xl font-bold text-primary">Akunmu belum terhubung ke stan</h1>
    <p class="mt-2 text-gray-500">Akun penjual dikaitkan ke stan oleh admin kantin. Hubungi admin untuk menautkan akunmu, lalu masuk kembali.</p>
    <form method="POST" action="{{ route('logout') }}" class="mt-6">
        @csrf
        <button class="k-btn k-btn-primary w-full" type="submit">Keluar dari akun</button>
    </form>
</div>
@endsection
