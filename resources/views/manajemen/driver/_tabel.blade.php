<div class="table-responsive">
    <table class="table kantin-table mb-0">
        <thead><tr><th>Nama</th><th>NIM</th><th>No. HP</th><th>Email</th><th>Daftar</th><th>Aksi</th></tr></thead>
        <tbody>
        @forelse ($daftar as $d)
            <tr>
                <td><strong>{{ $d->name }}</strong></td>
                <td>{{ $d->nim ?? '-' }}</td>
                <td>{{ $d->no_hp ?? '-' }}</td>
                <td>{{ $d->email }}</td>
                <td>{{ $d->created_at?->format('d M Y') }}</td>
                <td>
                    <div class="product-actions">
                        @if ($aksi !== 'aktif')
                            <form method="POST" action="{{ route('admin.driver.setujui', $d) }}">@csrf<button class="btn kantin-btn-primary btn-sm" type="submit">Setujui</button></form>
                        @endif
                        @if ($aksi !== 'ditolak')
                            <form method="POST" action="{{ route('admin.driver.tolak', $d) }}" onsubmit="return confirm('{{ $aksi === 'aktif' ? 'Nonaktifkan' : 'Tolak' }} driver {{ addslashes($d->name) }}?')">@csrf<button class="btn kantin-btn-soft btn-sm" type="submit">{{ $aksi === 'aktif' ? 'Nonaktifkan' : 'Tolak' }}</button></form>
                        @endif
                    </div>
                </td>
            </tr>
        @empty
            <tr><td colspan="6" class="text-center text-muted py-4">{{ $kosong }}</td></tr>
        @endforelse
        </tbody>
    </table>
</div>
