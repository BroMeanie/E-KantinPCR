<div class="kantin-sidebar-inner">
    @php($role = auth()->user()->role)
    <a class="c-sidebar-brand kantin-brand" href="{{ route('dashboard') }}"><span class="kantin-brand-mark" aria-hidden="true">🍽</span><span>Kantin <b>PCR</b></span></a>
    <span class="kantin-nav-label">DASHBOARD</span>
    <nav class="c-sidebar-nav kantin-nav" aria-label="Navigasi kantin">
        @if ($role === 'pembeli')
            <a class="c-sidebar-nav-link {{ request()->routeIs('kantin.pembeli') ? 'active' : '' }}" href="{{ route('kantin.pembeli') }}"><span class="c-sidebar-nav-icon">⌂</span> Dashboard pembeli</a>
            <a class="c-sidebar-nav-link {{ request()->routeIs('kantin.menu') ? 'active' : '' }}" href="{{ route('kantin.menu') }}"><span class="c-sidebar-nav-icon">🍜</span> Pesan menu</a>
        @elseif ($role === 'penjual')
            <a class="c-sidebar-nav-link {{ request()->routeIs('kantin.penjual') ? 'active' : '' }}" href="{{ route('kantin.penjual') }}"><span class="c-sidebar-nav-icon">▤</span> Dashboard penjual</a>
        @else
            <a class="c-sidebar-nav-link {{ request()->routeIs('kantin.driver') ? 'active' : '' }}" href="{{ route('kantin.driver') }}"><span class="c-sidebar-nav-icon">➜</span> Dashboard driver</a>
        @endif
    </nav>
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
