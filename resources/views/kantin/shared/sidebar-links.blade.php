@php
    $role = auth()->user()->role;
    $link = fn (bool $on) => 'flex items-center px-4 py-3 rounded-xl transition hover:bg-gold hover:text-white '
        . ($on ? 'bg-primary text-white font-semibold' : 'text-gray-700');
@endphp

<div class="border-b p-6 text-center">
    <a href="{{ route('dashboard') }}" class="text-2xl font-bold text-primary">
        <i class="fas fa-utensils mr-1 text-gold"></i> Kantin <span class="text-gold">PCR</span>
    </a>
</div>

<nav class="flex-1 space-y-2 overflow-y-auto p-4" aria-label="Navigasi kantin">
    <span class="block px-4 py-2 text-xs uppercase text-gray-500">Dashboard</span>

    @if ($role === 'admin')
        <a class="{{ $link(request()->routeIs('admin.dashboard')) }}" href="{{ route('admin.dashboard') }}">
            <i class="fas fa-home mr-3 w-5 text-center"></i> Dashboard admin
        </a>
    @elseif ($role === 'pembeli')
        <a class="{{ $link(request()->routeIs('kantin.pembeli')) }}" href="{{ route('kantin.pembeli') }}">
            <i class="fas fa-home mr-3 w-5 text-center"></i> Dashboard pembeli
        </a>
        <a class="{{ $link(request()->routeIs('kantin.menu')) }}" href="{{ route('kantin.menu') }}">
            <i class="fas fa-utensils mr-3 w-5 text-center"></i> Pesan menu
        </a>
        <a class="{{ $link(request()->routeIs('kantin.pesanan.index', 'kantin.pesanan.show')) }}" href="{{ route('kantin.pesanan.index') }}">
            <i class="fas fa-clipboard-list mr-3 w-5 text-center"></i> Pesanan saya
        </a>
    @elseif ($role === 'penjual')
        <a class="{{ $link(request()->routeIs('kantin.penjual')) }}" href="{{ route('kantin.penjual') }}">
            <i class="fas fa-home mr-3 w-5 text-center"></i> Dashboard penjual
        </a>
    @else
        <a class="{{ $link(request()->routeIs('kantin.driver')) }}" href="{{ route('kantin.driver') }}">
            <i class="fas fa-motorcycle mr-3 w-5 text-center"></i> Dashboard driver
        </a>
    @endif

    @if ($role === 'admin')
        @php($menunggu = \App\Models\User::where('role', 'driver')->where('status', 'menunggu')->count())
        <span class="mt-4 block px-4 py-2 text-xs uppercase text-gray-500">Pengelolaan</span>
        <a class="{{ $link(request()->routeIs('admin.stan.*')) }}" href="{{ route('admin.stan.index') }}">
            <i class="fas fa-store mr-3 w-5 text-center"></i> Kelola stan
        </a>
        <a class="{{ $link(request()->routeIs('admin.penjual.*')) }}" href="{{ route('admin.penjual.index') }}">
            <i class="fas fa-user-tie mr-3 w-5 text-center"></i> Akun penjual
        </a>
        <a class="{{ $link(request()->routeIs('admin.driver.*')) }}" href="{{ route('admin.driver.index') }}">
            <i class="fas fa-motorcycle mr-3 w-5 text-center"></i> Persetujuan driver
            @if ($menunggu > 0)
                <span class="ml-auto rounded-full bg-gold px-2 py-0.5 text-xs font-semibold text-primary">{{ $menunggu }}</span>
            @endif
        </a>
        @php($baru = \App\Models\Pengaduan::where('status', 'baru')->count())
        <a class="{{ $link(request()->routeIs('admin.pengaduan.*')) }}" href="{{ route('admin.pengaduan.index') }}">
            <i class="fas fa-flag mr-3 w-5 text-center"></i> Pengaduan
            @if ($baru > 0)
                <span class="ml-auto rounded-full bg-gold px-2 py-0.5 text-xs font-semibold text-primary">{{ $baru }}</span>
            @endif
        </a>
    @endif

    @if ($role === 'penjual')
        <span class="mt-4 block px-4 py-2 text-xs uppercase text-gray-500">Menu toko</span>
        <a class="{{ $link(request()->routeIs('products.*')) }}" href="{{ route('products.index') }}">
            <i class="fas fa-box mr-3 w-5 text-center"></i> Pengelolaan produk
        </a>
        <a class="{{ $link(request()->routeIs('stan.*')) }}" href="{{ route('stan.index') }}">
            <i class="fas fa-store mr-3 w-5 text-center"></i> Pengelolaan stan
        </a>
    @endif

    @if ($role !== 'admin')
        <span class="mt-4 block px-4 py-2 text-xs uppercase text-gray-500">Bantuan</span>
        <a class="{{ $link(request()->routeIs('kantin.pengaduan.*')) }}" href="{{ route('kantin.pengaduan.index') }}">
            <i class="far fa-flag mr-3 w-5 text-center"></i> Lapor masalah
        </a>
    @endif
</nav>

<div class="flex items-center justify-between border-t p-4">
    <div class="min-w-0">
        <span class="block truncate font-medium text-gray-700">{{ auth()->user()->name }}</span>
        <small class="text-gray-400">Akun {{ ucfirst($role) }}</small>
    </div>
    <form action="{{ route('logout') }}" method="POST">
        @csrf
        <button type="submit" class="text-sm font-medium text-red-600 hover:text-red-800">Logout</button>
    </form>
</div>
