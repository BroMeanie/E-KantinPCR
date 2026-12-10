<div class="overflow-x-auto">
    <table class="k-table">
        <thead><tr><th>Nama</th><th>NIM</th><th>No. HP</th><th>Email</th><th>Daftar</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($daftar as $d)
            <tr>
                <td><strong class="text-gray-900">{{ $d->name }}</strong></td>
                <td>{{ $d->nim ?? '-' }}</td>
                <td>{{ $d->no_hp ?? '-' }}</td>
                <td>{{ $d->email }}</td>
                <td>{{ $d->created_at?->format('d M Y') }}</td>
                <td>
                    <div class="flex items-center gap-2">
                        @if ($aksi !== 'aktif')
                            <form method="POST" action="{{ route('admin.driver.setujui', $d) }}">@csrf<button class="k-btn k-btn-primary k-btn-sm" type="submit">Setujui</button></form>
                        @endif
                        @if ($aksi !== 'ditolak')
                            <form method="POST" action="{{ route('admin.driver.tolak', $d) }}" onsubmit="return confirm('{{ $aksi === 'aktif' ? 'Nonaktifkan' : 'Tolak' }} driver {{ addslashes($d->name) }}?')">@csrf<button class="k-btn k-btn-soft k-btn-sm" type="submit">{{ $aksi === 'aktif' ? 'Nonaktifkan' : 'Tolak' }}</button></form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="py-8 text-center text-gray-500">{{ $kosong }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
