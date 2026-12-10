@extends('layouts.kantin.app')

@section('title', 'Tambah Produk')

@section('content')
    <div class="flex flex-wrap items-center justify-between gap-4">
        <div>
            <span class="k-eyebrow">Menu warung</span>
            <h1 class="mt-1 text-3xl font-bold text-primary">Tambah produk</h1>
            <p class="mt-1 text-gray-500">Produk otomatis ditambahkan ke toko {{ auth()->user()->nama_toko }}.</p>
        </div>
        <a href="{{ route('products.index') }}" class="k-btn k-btn-outline"><i class="fas fa-arrow-left"></i> Kembali ke produk</a>
    </div>
    <div class="grid grid-cols-1 gap-6 xl:grid-cols-3">
        <section class="k-card xl:col-span-2">
            <form method="POST" action="{{ route('products.store') }}" enctype="multipart/form-data">@csrf @include('products._form', ['submitLabel' => 'Simpan produk'])</form>
        </section>
        <aside class="h-fit rounded-2xl border border-gold/40 bg-gold/10 p-6">
            <i class="fas fa-lightbulb text-xl text-gold"></i>
            <strong class="mt-2 block text-primary">Tips menu menarik</strong>
            <p class="mt-1 text-sm text-gray-600">Gunakan nama yang mudah dipahami dan tulis deskripsi singkat untuk membantu pembeli memilih.</p>
        </aside>
    </div>
@endsection
