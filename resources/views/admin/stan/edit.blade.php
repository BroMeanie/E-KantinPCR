@extends('layouts.kantin.app')
@section('title', 'Ubah Stan')
@section('content')
    @include('kantin.shared.role-switcher', ['role' => 'Penjual', 'eyebrow' => 'Kantin PCR · Pengelolaan stan', 'title' => 'Ubah stan', 'subtitle' => 'Perbarui data '.$stan->nama_stan.'.'])
    <div class="k-card max-w-4xl">
        <form action="{{ route('stan.update', $stan) }}" method="POST" novalidate>
            @csrf
            @method('PUT')
            @include('admin.stan._form')
        </form>
    </div>
@endsection
