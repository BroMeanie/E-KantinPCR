<!DOCTYPE html>
<html lang="id">
<head>
    <title>@yield('title') · E-Kantin PCR</title>
    @include('layouts.partials.head')
</head>
<body class="min-h-screen bg-primary font-sans flex flex-col items-center justify-center px-4 py-10">
    @yield('content')

    <p class="mt-8 text-center text-xs text-gray-400">&copy; {{ date('Y') }} E-Kantin PCR &middot; Politeknik Caltex Riau</p>
    @yield('javascript')
</body>
</html>
