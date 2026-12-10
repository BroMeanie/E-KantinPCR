{{-- Tema mengikuti template laravel-restaurant-system (navy + emas). Semua aset lokal; tidak butuh internet. --}}
<meta charset="UTF-8">
<meta name="viewport" content="width=device-width, initial-scale=1.0">
<meta name="theme-color" content="#0F172A">
<link rel="icon" href="{{ asset('favicon.ico') }}">

<link rel="stylesheet" href="{{ asset('assets/css/inter.css') }}">
<link rel="stylesheet" href="{{ asset('assets/css/fontawesome.min.css') }}">
{{-- CSS hasil kompilasi Tailwind. Jika mengubah kelas di view, jalankan: npm install && npm run build:css --}}
<link rel="stylesheet" href="{{ asset('assets/css/app.css') }}">
