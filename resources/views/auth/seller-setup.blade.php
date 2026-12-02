@extends('layouts.kantin.app')

@section('title', 'Kenali Toko')

@section('content')
<div class="container-fluid kantin-dashboard seller-setup-page">
    <div class="seller-setup-card">
        <div class="seller-setup-icon" aria-hidden="true">🏪</div>
        <span class="kantin-eyebrow">PENGATURAN AWAL PENJUAL</span>
        <h1>Toko ini milik siapa?</h1>
        <p>Isi nama toko atau nama penjual yang ingin ditampilkan di lobi penjual.</p>
        <form method="POST" action="{{ route('seller.setup.store') }}">
            @csrf
            <div class="kantin-form-group text-start">
                <label class="kantin-form-label" for="nama_toko">Nama toko / penjual</label>
                <input class="form-control kantin-input" id="nama_toko" name="nama_toko" value="{{ old('nama_toko') }}" maxlength="100" placeholder="Contoh: Warung Bu Rina" autocomplete="organization" required autofocus>
                @error('nama_toko')<small class="text-danger d-block mt-2">{{ $message }}</small>@enderror
            </div>
            <button class="btn kantin-btn-primary w-100" type="submit">Simpan dan masuk ke lobi <span aria-hidden="true">→</span></button>
        </form>
    </div>
</div>
@endsection
