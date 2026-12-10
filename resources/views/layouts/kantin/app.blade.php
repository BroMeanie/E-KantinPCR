<!DOCTYPE html>
<html lang="id">
<head>
    <title>@yield('title', 'Dashboard') · E-Kantin PCR</title>
    @include('layouts.partials.head')
    @yield('css')
</head>
<body class="flex h-screen bg-secondary font-sans text-gray-900">

    {{-- Sidebar (tetap di desktop, geser dari kiri di mobile) --}}
    <aside id="sidebar" class="fixed inset-y-0 left-0 z-40 flex w-72 -translate-x-full flex-col bg-white shadow-2xl transition-transform duration-200 lg:static lg:translate-x-0">
        @include('kantin.shared.sidebar-links')
    </aside>
    <div id="sidebar-backdrop" class="fixed inset-0 z-30 hidden bg-black/40 lg:hidden"></div>

    <div class="flex min-w-0 flex-1 flex-col overflow-hidden">
        {{-- Header --}}
        <header class="flex items-center justify-between gap-4 bg-white px-6 py-4 shadow">
            <div class="flex items-center gap-3">
                <button id="sidebar-toggle" type="button" class="rounded-lg p-2 text-primary hover:bg-gray-100 lg:hidden" aria-label="Buka menu">
                    <i class="fas fa-bars"></i>
                </button>
                <div>
                    <span class="block text-[10px] font-bold uppercase tracking-widest text-gold">Politeknik Caltex Riau</span>
                    <h1 class="text-lg font-bold text-primary sm:text-2xl">Sistem E-Kantin PCR</h1>
                </div>
            </div>
            <div class="flex items-center gap-3">
                <span class="k-pill pill-gold hidden sm:inline-flex">Akun {{ ucfirst(auth()->user()->role) }}</span>
                <span class="hidden font-medium text-gray-700 md:inline">{{ auth()->user()->name }}</span>
            </div>
        </header>

        {{-- Konten --}}
        <main class="flex-1 overflow-auto bg-secondary p-6">
            <div class="mx-auto max-w-7xl space-y-6">
                @if (session('success'))
                    <div class="k-alert k-alert-success">{{ session('success') }}</div>
                @endif
                @if (session('error'))
                    <div class="k-alert k-alert-danger">{{ session('error') }}</div>
                @endif
                @if ($errors->any())
                    <div class="k-alert k-alert-danger">
                        <strong>Periksa kembali data yang diisi.</strong>
                        <ul class="mt-1 list-disc space-y-1 pl-5">
                            @foreach ($errors->all() as $error)
                                <li>{{ $error }}</li>
                            @endforeach
                        </ul>
                    </div>
                @endif

                @yield('content')
            </div>

            <footer class="mx-auto mt-10 max-w-7xl border-t pt-4 text-center text-xs text-gray-400">
                &copy; {{ date('Y') }} E-Kantin PCR &middot; Politeknik Caltex Riau
            </footer>
        </main>
    </div>

    <script>
        (() => {
            const sidebar = document.getElementById('sidebar');
            const backdrop = document.getElementById('sidebar-backdrop');
            const toggle = () => {
                sidebar.classList.toggle('-translate-x-full');
                backdrop.classList.toggle('hidden');
            };
            document.getElementById('sidebar-toggle').addEventListener('click', toggle);
            backdrop.addEventListener('click', toggle);
        })();
    </script>
    @yield('javascript')
</body>
</html>
