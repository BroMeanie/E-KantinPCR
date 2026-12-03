<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1769d2">
    <title>@yield('title', 'Dashboard') · E-Kantin PCR</title>
    <link rel="icon" href="{{ asset('favicon.ico') }}">
    <link href="{{ asset('assets-admin/css/coreui.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/css/volt.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/css/kantin.css') }}" rel="stylesheet">
    @yield('css')
</head>
<body class="kantin-body">
    <aside class="c-sidebar c-sidebar-dark c-sidebar-fixed c-sidebar-lg-show kantin-sidebar d-none d-lg-flex">
        @include('kantin.shared.sidebar-links')
    </aside>

    <div class="offcanvas offcanvas-start kantin-mobile-sidebar d-lg-none" tabindex="-1" id="kantinMenu" aria-labelledby="kantinMenuTitle">
        <div class="offcanvas-header"><h5 class="offcanvas-title" id="kantinMenuTitle">Menu kantin</h5><button type="button" class="btn-close btn-close-white" data-bs-dismiss="offcanvas" aria-label="Tutup"></button></div>
        <div class="offcanvas-body p-0">@include('kantin.shared.sidebar-links')</div>
    </div>

    <div class="kantin-main">
        <header class="kantin-topbar">
            <button class="btn kantin-menu-button d-lg-none" type="button" data-bs-toggle="offcanvas" data-bs-target="#kantinMenu" aria-controls="kantinMenu" aria-label="Buka menu">☰</button>
            <div><span class="kantin-topbar-kicker">POLITEKNIK CALTEX RIAU</span><strong>Sistem E-Kantin PCR</strong></div>
            <span class="kantin-campus-pill"><i></i> Akun {{ ucfirst(auth()->user()->role) }}</span>
        </header>
        <main class="kantin-content">
            @if (session('success'))
                <div class="alert alert-success alert-dismissible fade show" role="alert">{{ session('success') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
            @endif
            @if (session('error'))
                <div class="alert alert-danger alert-dismissible fade show" role="alert">{{ session('error') }}<button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
            @endif
            @if ($errors->any())
                <div class="alert alert-danger alert-dismissible fade show" role="alert"><strong>Periksa kembali data yang diisi.</strong><ul class="mb-0 mt-1">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul><button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Tutup"></button></div>
            @endif
            @yield('content')
        </main>
        <footer class="kantin-footer"><span>© {{ date('Y') }} E-Kantin PCR · Politeknik Caltex Riau</span><span>Dibangun dengan Laravel · CoreUI · Volt</span></footer>
    </div>
    <script src="{{ asset('assets-admin/vendor/@popperjs/core/dist/umd/popper.min.js') }}"></script>
    <script src="{{ asset('assets-admin/vendor/bootstrap/dist/js/bootstrap.min.js') }}"></script>
    @yield('javascript')
</body>
</html>
