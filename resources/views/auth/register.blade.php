@php($driver = $tipe === 'driver')
<!doctype html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="theme-color" content="#1769d2">
    <title>{{ $driver ? 'Daftar Driver' : 'Daftar Pembeli' }} · E-Kantin PCR</title>
    <link href="{{ asset('assets-admin/css/coreui.min.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/css/volt.css') }}" rel="stylesheet">
    <link href="{{ asset('assets-admin/css/kantin.css') }}" rel="stylesheet">
</head>
<body class="kantin-login-page">
    <main class="login-shell">
        <section class="login-intro">
            <a class="login-brand" href="{{ route('login') }}"><span>🍽</span> Kantin <b>PCR</b></a>
            <div><span class="kantin-eyebrow">POLITEKNIK CALTEX RIAU</span><h1>{{ $driver ? 'Jadi driver kantin PCR.' : 'Pesan makanan kampus lebih mudah.' }}</h1><p>{{ $driver ? 'Isi data dirimu. Admin akan memeriksa pendaftaran, lalu akunmu aktif setelah disetujui.' : 'Buat akun pembeli, pilih menu dari berbagai stan, dan pesanan diantar ke gedungmu.' }}</p></div>
            <span class="login-intro-note">Pilihan enak, langkah jadi mudah.</span>
        </section>
        <section class="login-panel">
            <div class="login-card">
                <span class="kantin-eyebrow">{{ $driver ? 'PENDAFTARAN DRIVER' : 'PENDAFTARAN PEMBELI' }}</span>
                <h2>{{ $driver ? 'Daftar sebagai driver' : 'Buat akun pembeli' }}</h2>
                @if ($errors->any())<div class="alert alert-danger" role="alert">{{ $errors->first() }}</div>@endif
                <form method="POST" action="{{ $driver ? route('register.driver.store') : route('register.store') }}">
                    @csrf
                    <div class="kantin-form-group"><label class="kantin-form-label" for="name">Nama lengkap</label><input class="form-control kantin-input" id="name" name="name" value="{{ old('name') }}" maxlength="100" autocomplete="name" required autofocus></div>
                    @if ($driver)
                        <div class="kantin-form-group"><label class="kantin-form-label" for="nim">NIM</label><input class="form-control kantin-input" id="nim" name="nim" value="{{ old('nim') }}" inputmode="numeric" maxlength="15" required></div>
                    @endif
                    <div class="kantin-form-group"><label class="kantin-form-label" for="no_hp">Nomor HP @unless ($driver)<span>(opsional)</span>@endunless</label><input class="form-control kantin-input" id="no_hp" name="no_hp" value="{{ old('no_hp') }}" inputmode="tel" autocomplete="tel" placeholder="08123456789" @required($driver)></div>
                    <div class="kantin-form-group"><label class="kantin-form-label" for="email">Email</label><input class="form-control kantin-input" type="email" id="email" name="email" value="{{ old('email') }}" autocomplete="username" required></div>
                    <div class="kantin-form-group"><label class="kantin-form-label" for="password">Kata sandi <span>(minimal 8 karakter)</span></label><input class="form-control kantin-input" type="password" id="password" name="password" autocomplete="new-password" minlength="8" required></div>
                    <div class="kantin-form-group"><label class="kantin-form-label" for="password_confirmation">Ulangi kata sandi</label><input class="form-control kantin-input" type="password" id="password_confirmation" name="password_confirmation" autocomplete="new-password" required></div>
                    <button class="btn kantin-btn-primary w-100" type="submit">{{ $driver ? 'Kirim pendaftaran' : 'Buat akun' }} <span aria-hidden="true">→</span></button>
                </form>
                <p class="login-lead mt-3 mb-0">Sudah punya akun? <a href="{{ route('login') }}">Masuk</a>.@if ($driver) Mau memesan makanan? <a href="{{ route('register') }}">Daftar sebagai pembeli</a>.@else Ingin jadi driver? <a href="{{ route('register.driver') }}">Daftar sebagai driver</a>.@endif</p>
            </div>
            <footer>© {{ date('Y') }} E-Kantin PCR · Politeknik Caltex Riau</footer>
        </section>
    </main>
</body>
</html>
