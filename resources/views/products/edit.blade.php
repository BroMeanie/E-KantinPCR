@extends('layouts.kantin.app')

@section('title', 'Ubah Produk')

@section('content')
<div class="container-fluid kantin-dashboard"><div class="kantin-page-heading"><div><span class="kantin-eyebrow">MENU WARUNG</span><h1>Ubah produk</h1><p>Perbarui informasi {{ $product->nama_produk }}.</p></div><a href="{{ route('products.index') }}" class="btn kantin-btn-outline">← Kembali ke produk</a></div><div class="row"><div class="col-xl-8"><section class="kantin-card"><form method="POST" action="{{ route('products.update', $product) }}" enctype="multipart/form-data">@csrf @method('PUT') @include('products._form', ['submitLabel' => 'Simpan perubahan'])</form></section></div><div class="col-xl-4"><div class="kantin-tip-card"><span>📦</span><strong>Stok diperbarui langsung</strong><p>Menu nonaktif atau stok nol tidak akan ditampilkan di daftar menu pembeli.</p></div></div></div></div>
@endsection
