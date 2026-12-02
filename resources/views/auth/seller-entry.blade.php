<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1769d2">
    <title>Masuk ke Toko · E-Kantin PCR</title>
    <link href="{{ asset('assets-admin/css/coreui.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/css/volt.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/css/kantin.css') }}" rel="stylesheet">
</head>
<body class="kantin-login-page">
    <main class="seller-entry-shell">
        <a class="login-brand seller-entry-brand" href="{{ route('seller.entry') }}"><span>🍽</span> Kantin <b>PCR</b></a>
        <section class="seller-entry-card">
            <div class="seller-entry-icon" aria-hidden="true">🏪</div>
            <span class="kantin-eyebrow">AREA PENJUAL</span>
            <h1>Mau masuk ke toko ini lagi?</h1>
            <p class="seller-entry-store">{{ auth()->user()->nama_toko }}</p>
            <p class="seller-entry-description">Kamu akan masuk ke lobi untuk melihat pesanan dan mengelola menu toko.</p>
            <form method="POST" action="{{ route('seller.entry.enter') }}">
                @csrf
                <button class="btn kantin-btn-primary w-100" type="submit">Ya, masuk ke lobi toko <span aria-hidden="true">→</span></button>
            </form>
            <form method="POST" action="{{ route('logout') }}" class="seller-entry-logout">
                @csrf
                <button type="submit">Tidak, keluar dari akun</button>
            </form>
        </section>
        <footer class="seller-entry-footer">© {{ date('Y') }} E-Kantin PCR · Politeknik Caltex Riau</footer>
    </main>
</body>
</html>
