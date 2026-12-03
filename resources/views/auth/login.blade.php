<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1769d2">
    <title>Masuk · E-Kantin PCR</title>
    <link href="{{ asset('assets-admin/css/coreui.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/css/volt.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/css/kantin.css') }}" rel="stylesheet">
</head>
<body class="kantin-login-page">
    <main class="login-shell">
        <section class="login-intro">
            <a class="login-brand" href="{{ route('login') }}"><span>🍽</span> Kantin <b>PCR</b></a>
            <div><span class="kantin-eyebrow">POLITEKNIK CALTEX RIAU</span><h1>Semua kebutuhan kantin, dalam satu tempat.</h1><p>Masuk untuk memesan menu, mengelola pesanan, atau mengatur pengantaran sesuai peran akunmu.</p></div>
            <span class="login-intro-note">Pilihan enak, langkah jadi mudah.</span>
        </section>
        <section class="login-panel">
            <div class="login-card">
                <span class="kantin-eyebrow">SELAMAT DATANG</span>
                <h2>Masuk ke E-Kantin</h2>
                <p class="login-lead">Gunakan akun yang sesuai dengan peranmu.</p>
                @if (session('success'))<div class="alert alert-success">{{ session('success') }}</div>@endif
                @if ($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
                <form method="POST" action="{{ route('login.store') }}">
                    @csrf
                    <div class="kantin-form-group"><label class="kantin-form-label" for="email">Email</label><input class="form-control kantin-input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required autofocus placeholder="nama@kantin.test"></div>
                    <div class="kantin-form-group"><label class="kantin-form-label" for="password">Kata sandi</label><input class="form-control kantin-input" type="password" id="password" name="password" autocomplete="current-password" required placeholder="Masukkan kata sandi"></div>
                    <label class="login-remember"><input type="checkbox" name="remember" value="1"> Tetap masuk di perangkat ini</label>
                    <button class="btn kantin-btn-primary w-100" type="submit">Masuk dengan aman <span aria-hidden="true">→</span></button>
                </form>
                <p class="login-lead mt-3 mb-0">Belum punya akun? <a href="{{ route('register') }}">Daftar sebagai pembeli</a> atau <a href="{{ route('register.driver') }}">daftar sebagai driver</a>.</p>
                <div class="login-demo"><strong>Dashboard aman sesuai peran</strong><span>Menu dan data akan mengikuti akses akunmu.</span><small>Akun demo lokal tersedia di README proyek.</small></div>
            </div>
            <footer>© {{ date('Y') }} E-Kantin PCR · Politeknik Caltex Riau</footer>
        </section>
    </main>
</body>
</html>
