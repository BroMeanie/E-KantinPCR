@extends('layouts.kantin.app')

@section('title', $akun->exists ? 'Ubah Akun Penjual' : 'Tambah Akun Penjual')

@section('content')
<div class="container-fluid kantin-dashboard">
    <div class="kantin-page-heading"><div><span class="kantin-eyebrow">ADMIN KANTIN PCR</span><h1>{{ $akun->exists ? 'Ubah akun penjual' : 'Tambah akun penjual' }}</h1></div><a href="{{ route('admin.penjual.index') }}" class="btn kantin-btn-outline">← Kembali</a></div>
    <div class="row"><div class="col-xl-8"><section class="kantin-card">
        @if ($dataStan->isEmpty())
            <p class="mb-0">Belum ada stan. <a href="{{ route('admin.stan.create') }}">Tambah stan</a> dulu sebelum membuat akun penjual.</p>
        @else
        <form method="POST" action="{{ $akun->exists ? route('admin.penjual.update', $akun) : route('admin.penjual.store') }}" novalidate>
            @csrf
            @if ($akun->exists) @method('PUT') @endif
            <div class="kantin-form-grid">
                <div class="kantin-form-group"><label class="kantin-form-label" for="name">Nama <span class="required-mark">*</span></label><input class="form-control kantin-input @error('name') is-invalid @enderror" id="name" name="name" maxlength="100" value="{{ old('name', $akun->name) }}" required>@error('name')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="kantin-form-group"><label class="kantin-form-label" for="email">Email <span class="required-mark">*</span></label><input class="form-control kantin-input @error('email') is-invalid @enderror" type="email" id="email" name="email" value="{{ old('email', $akun->email) }}" required>@error('email')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="kantin-form-group"><label class="kantin-form-label" for="stan_id">Stan <span class="required-mark">*</span></label><select class="form-select kantin-input @error('stan_id') is-invalid @enderror" id="stan_id" name="stan_id" required><option value="">Pilih stan</option>@foreach ($dataStan as $s)<option value="{{ $s->id }}" @selected((int) old('stan_id', $akun->stan_id) === $s->id)>{{ $s->nama_stan }}</option>@endforeach</select>@error('stan_id')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="kantin-form-group"><label class="kantin-form-label" for="password">Kata sandi @unless ($akun->exists)<span class="required-mark">*</span>@else<span>(kosongkan jika tidak diganti)</span>@endunless</label><input class="form-control kantin-input @error('password') is-invalid @enderror" type="password" id="password" name="password" autocomplete="new-password" minlength="8" @required(! $akun->exists)>@error('password')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
            </div>
            <div class="form-footer"><a class="btn kantin-btn-outline" href="{{ route('admin.penjual.index') }}">Batal</a><button class="btn kantin-btn-primary" type="submit">{{ $akun->exists ? 'Simpan perubahan' : 'Buat akun' }} <span aria-hidden="true">→</span></button></div>
        </form>
        @endif
    </section></div></div>
</div>
@endsection
