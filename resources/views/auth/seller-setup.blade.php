@extends('layouts.kantin.app')

@section('title', 'Akun Belum Terhubung ke Stan')

@section('content')
<div class="container-fluid kantin-dashboard seller-setup-page">
    <div class="seller-setup-card">
        <div class="seller-setup-icon" aria-hidden="true">🏪</div>
        <span class="kantin-eyebrow">AKUN PENJUAL</span>
        <h1>Akunmu belum terhubung ke stan</h1>
        <p>Akun penjual dikaitkan ke stan oleh admin kantin. Hubungi admin untuk menautkan akunmu, lalu masuk kembali.</p>
        <form method="POST" action="{{ route('logout') }}">@csrf<button class="btn kantin-btn-primary w-100" type="submit">Keluar dari akun <span aria-hidden="true">→</span></button></form>
    </div>
</div>
@endsection
