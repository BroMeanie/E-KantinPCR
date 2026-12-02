@extends('layouts.kantin.app')

@section('title', 'Tambah Produk')

@section('content')
<div class="container-fluid kantin-dashboard"><div class="kantin-page-heading"><div><span class="kantin-eyebrow">MENU WARUNG</span><h1>Tambah produk</h1><p>Produk otomatis ditambahkan ke toko {{ auth()->user()->nama_toko }}.</p></div><a href="{{ route('products.index') }}" class="btn kantin-btn-outline">← Kembali ke produk</a></div><div class="row"><div class="col-xl-8"><section class="kantin-card"><form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">@csrf @include('products._form', ['submitLabel' => 'Simpan produk'])</form></section></div><div class="col-xl-4"><div class="kantin-tip-card"><span>💡</span><strong>Tips menu menarik</strong><p>Gunakan nama yang mudah dipahami dan tulis deskripsi singkat untuk membantu pembeli memilih.</p></div></div></div></div>
@endsection
