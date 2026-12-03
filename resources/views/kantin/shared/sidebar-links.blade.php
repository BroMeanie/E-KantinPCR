<div class="kantin-sidebar-inner">
    @php($role = auth()->user()->role)
    <a class="c-sidebar-brand kantin-brand" href="{{ route('dashboard') }}"><span class="kantin-brand-mark" aria-hidden="true">🍽</span><span>Kantin <b>PCR</b></span></a>
    <span class="kantin-nav-label">DASHBOARD</span>
    <nav class="c-sidebar-nav kantin-nav" aria-label="Navigasi kantin">
        @if ($role === 'admin')
            <a class="c-sidebar-nav-link {{ request()->routeIs('admin.dashboard') ? 'active' : '' }}" href="{{ route('admin.dashboard') }}"><span class="c-sidebar-nav-icon">⌂</span> Dashboard admin</a>
        @elseif ($role === 'pembeli')
            <a class="c-sidebar-nav-link {{ request()->routeIs('kantin.pembeli') ? 'active' : '' }}" href="{{ route('kantin.pembeli') }}"><span class="c-sidebar-nav-icon">⌂</span> Dashboard pembeli</a>
            <a class="c-sidebar-nav-link {{ request()->routeIs('kantin.menu') ? 'active' : '' }}" href="{{ route('kantin.menu') }}"><span class="c-sidebar-nav-icon">🍜</span> Pesan menu</a>
        @elseif ($role === 'penjual')
            <a class="c-sidebar-nav-link {{ request()->routeIs('kantin.penjual') ? 'active' : '' }}" href="{{ route('kantin.penjual') }}"><span class="c-sidebar-nav-icon">▤</span> Dashboard penjual</a>
        @else
            <a class="c-sidebar-nav-link {{ request()->routeIs('kantin.driver') ? 'active' : '' }}" href="{{ route('kantin.driver') }}"><span class="c-sidebar-nav-icon">➜</span> Dashboard driver</a>
        @endif
    </nav>
    @if ($role === 'admin')
        @php($menunggu = \App\Models\User::where('role', 'driver')->where('status', 'menunggu')->count())
        <span class="kantin-nav-label">PENGELOLAAN</span>
        <nav class="c-sidebar-nav kantin-nav" aria-label="Pengelolaan admin">
            <a class="c-sidebar-nav-link {{ request()->routeIs('admin.stan.*') ? 'active' : '' }}" href="{{ route('admin.stan.index') }}"><span class="c-sidebar-nav-icon">▦</span> Kelola stan</a>
            <a class="c-sidebar-nav-link {{ request()->routeIs('admin.penjual.*') ? 'active' : '' }}" href="{{ route('admin.penjual.index') }}"><span class="c-sidebar-nav-icon">▣</span> Akun penjual</a>
            <a class="c-sidebar-nav-link {{ request()->routeIs('admin.driver.*') ? 'active' : '' }}" href="{{ route('admin.driver.index') }}"><span class="c-sidebar-nav-icon">➜</span> Persetujuan driver @if ($menunggu > 0)<span class="badge bg-warning text-dark ms-1">{{ $menunggu }}</span>@endif</a>
        </nav>
    @endif
    @if ($role === 'penjual')
        <span class="kantin-nav-label">MENU TOKO</span>
        <nav class="c-sidebar-nav kantin-nav" aria-label="Pengelolaan data">
            <a class="c-sidebar-nav-link {{ request()->routeIs('products.*') ? 'active' : '' }}" href="{{ route('products.index') }}"><span class="c-sidebar-nav-icon">▣</span> Pengelolaan produk</a>
            <a class="c-sidebar-nav-link {{ request()->routeIs('stan.*') ? 'active' : '' }}" href="{{ route('stan.index') }}"><span class="c-sidebar-nav-icon">▦</span> Pengelolaan stan</a>
        </nav>
    @endif
    <div class="kantin-sidebar-note"><span>🍜</span><strong>Jajan jadi mudah</strong><small>Temukan pilihan kantin PCR hari ini.</small></div>
    <div class="kantin-account"><strong>Akun {{ ucfirst($role) }}</strong><small>Akses sesuai peran</small><form method="POST" action="{{ route('logout') }}">@csrf<button type="submit">Keluar dari akun ↗</button></form></div>
</div>
