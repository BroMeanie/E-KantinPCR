@extends('layouts.kantin.app')

@section('title', $stan->exists ? 'Ubah Stan' : 'Tambah Stan')

@section('content')
<div class="container-fluid kantin-dashboard">
    <div class="kantin-page-heading"><div><span class="kantin-eyebrow">ADMIN KANTIN PCR</span><h1>{{ $stan->exists ? 'Ubah stan' : 'Tambah stan' }}</h1></div><a href="{{ route('admin.stan.index') }}" class="btn kantin-btn-outline">← Kembali</a></div>
    <div class="row"><div class="col-xl-8"><section class="kantin-card">
        <form method="POST" action="{{ $stan->exists ? route('admin.stan.update', $stan) : route('admin.stan.store') }}" novalidate>
            @csrf
            @if ($stan->exists) @method('PUT') @endif
            <div class="kantin-form-grid">
                <div class="kantin-form-group full-width"><label class="kantin-form-label" for="nama_stan">Nama stan <span class="required-mark">*</span></label><input class="form-control kantin-input @error('nama_stan') is-invalid @enderror" id="nama_stan" name="nama_stan" maxlength="100" value="{{ old('nama_stan', $stan->nama_stan) }}" required>@error('nama_stan')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="kantin-form-group"><label class="kantin-form-label" for="jenis">Jenis <span class="required-mark">*</span></label><select class="form-select kantin-input @error('jenis') is-invalid @enderror" id="jenis" name="jenis" required>@foreach (\App\Models\Stan::JENIS as $j)<option value="{{ $j }}" @selected(old('jenis', $stan->jenis) === $j)>{{ $j }}</option>@endforeach</select>@error('jenis')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="kantin-form-group"><label class="kantin-form-label" for="nama_pemilik">Nama pemilik</label><input class="form-control kantin-input @error('nama_pemilik') is-invalid @enderror" id="nama_pemilik" name="nama_pemilik" maxlength="100" value="{{ old('nama_pemilik', $stan->nama_pemilik) }}">@error('nama_pemilik')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="kantin-form-group"><label class="kantin-form-label" for="lokasi">Lokasi</label><input class="form-control kantin-input @error('lokasi') is-invalid @enderror" id="lokasi" name="lokasi" maxlength="150" value="{{ old('lokasi', $stan->lokasi) }}">@error('lokasi')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="kantin-form-group"><label class="kantin-form-label" for="no_whatsapp">No. WhatsApp</label><input class="form-control kantin-input @error('no_whatsapp') is-invalid @enderror" id="no_whatsapp" name="no_whatsapp" inputmode="tel" value="{{ old('no_whatsapp', $stan->no_whatsapp) }}" placeholder="08123456789">@error('no_whatsapp')<div class="invalid-feedback">{{ $message }}</div>@enderror</div>
                <div class="full-width product-active-control"><div><strong>Stan aktif</strong><small>Stan nonaktif tidak tampil di menu pembeli.</small></div><input type="hidden" name="is_aktif" value="0"><div class="form-check form-switch"><input class="form-check-input" type="checkbox" role="switch" name="is_aktif" value="1" @checked(old('is_aktif', $stan->is_aktif))></div></div>
            </div>
            <div class="form-footer"><a class="btn kantin-btn-outline" href="{{ route('admin.stan.index') }}">Batal</a><button class="btn kantin-btn-primary" type="submit">{{ $stan->exists ? 'Simpan perubahan' : 'Simpan stan' }} <span aria-hidden="true">→</span></button></div>
        </form>
    </section></div></div>
</div>
@endsection
