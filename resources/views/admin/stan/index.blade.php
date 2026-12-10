@extends('layouts.kantin.app')
@section('title', 'Data Stan')
@section('content')
    @include('kantin.shared.role-switcher', ['role' => 'Penjual', 'eyebrow' => 'Kantin PCR · Pengelolaan stan', 'title' => 'Data stan', 'subtitle' => 'Data stan milikmu di kantin PCR.'])
    <div class="overflow-hidden rounded-2xl bg-white shadow">
        <div class="overflow-x-auto">
            <table id="table-stan" class="k-table">
                <thead>
                    <tr><th>Nama stan</th><th>Jenis</th><th>Pemilik</th><th>Lokasi</th><th>WhatsApp</th><th>Status</th><th>Aksi</th></tr>
                </thead>
                <tbody>
                    @forelse ($dataStan as $item)
                        <tr>
                            <td class="font-semibold text-gray-900">{{ $item->nama_stan }}</td>
                            <td>{{ $item->jenis }}</td>
                            <td>{{ $item->nama_pemilik ?? '-' }}</td>
                            <td>{{ $item->lokasi ?? '-' }}</td>
                            <td>{{ $item->no_whatsapp ?? '-' }}</td>
                            <td><span class="k-pill {{ $item->is_aktif ? 'pill-green' : 'pill-gray' }}">{{ $item->is_aktif ? 'Aktif' : 'Nonaktif' }}</span></td>
                            <td><a href="{{ route('stan.edit', $item) }}" class="k-btn k-btn-soft k-btn-sm"><i class="fas fa-pen"></i> Ubah</a></td>
                        </tr>
                    @empty
                        <tr><td colspan="7" class="py-8 text-center text-gray-500">Belum ada data stan.</td></tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
