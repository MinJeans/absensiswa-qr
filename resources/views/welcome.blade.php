<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>{{ config('app.name', 'Absen QR') }} - SMAIT Al-Irsyad</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }
    </style>
</head>

<body class="bg-white text-slate-900 min-h-screen flex flex-col relative overflow-hidden"
    style="background-color: #ffffff;">

    <!-- Navigation -->
    <nav class="relative z-10 container mx-auto px-6 py-8 flex justify-between items-center">
        <div class="flex items-center gap-3">
            <div
                class="w-10 h-10 bg-emerald-600 rounded-xl flex items-center justify-center shadow-lg shadow-emerald-500/30 transform rotate-3">
                <svg class="w-6 h-6 text-white" width="24" height="24" fill="none" stroke="currentColor"
                    viewBox="0 0 24 24">
                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                        d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                    </path>
                </svg>
            </div>
            <span class="text-xl font-bold tracking-tight text-slate-900">Absen<span
                    class="text-emerald-600">QR</span></span>
        </div>
        <div class="flex items-center gap-4">
            @if (Route::has('login'))
                @auth
                    <a href="{{ url('/dashboard') }}"
                        class="px-5 py-2 bg-emerald-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-emerald-500/20 hover:bg-emerald-700 transition-all">
                        Dasbor
                    </a>
                @else
                    <a href="{{ route('login') }}"
                        class="px-5 py-2 text-slate-600 hover:text-emerald-600 text-sm font-medium transition-colors">
                        Masuk
                    </a>
                    @if (Route::has('register'))
                        <a href="{{ route('register') }}"
                            class="px-5 py-2 bg-emerald-600 text-white rounded-xl text-sm font-semibold shadow-lg shadow-emerald-500/20 hover:bg-emerald-700 transition-all">
                            Daftar
                        </a>
                    @endif
                @endauth
            @endif
        </div>
    </nav>

    <!-- Hero Section -->
    <main class="relative z-10 flex-1 flex flex-col items-center justify-center p-6 text-center">
        <div class="max-w-3xl">
            <h1 class="text-5xl lg:text-6xl font-extrabold text-slate-900 tracking-tight mb-6">
                Sistem Absensi <span class="text-emerald-600">Digital</span> Masa Kini
            </h1>
            <p class="text-lg text-slate-600 mb-10 leading-relaxed max-w-2xl mx-auto">
                Kelola kehadiran siswa dengan mudah menggunakan sistem QR Code yang modern, cepat, dan akurat untuk
                SMAIT Al-Irsyad.
            </p>
            <div class="flex flex-wrap items-center justify-center gap-4">
                <a href="{{ route('login') }}"
                    class="px-8 py-4 bg-emerald-600 text-white rounded-2xl text-lg font-bold shadow-xl shadow-emerald-500/30 hover:bg-emerald-700 hover:scale-[1.02] transition-all">
                    Mulai Sekarang
                </a>
                <a href="https://laravel.com/docs" target="_blank"
                    class="px-8 py-4 bg-white text-slate-700 rounded-2xl text-lg font-bold border border-slate-200 hover:bg-slate-50 transition-all">
                    Pelajari Lanjut
                </a>
            </div>
        </div>

        <!-- Float Card Decoration -->
        <div class="mt-20 relative w-full max-w-4xl">
            <div
                class="bg-white/70 backdrop-blur-xl border border-white/40 rounded-[2.5rem] p-8 shadow-2xl flex flex-col md:flex-row items-center gap-10">
                <div class="flex-1 text-left">
                    <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-2">QR Scan Cepat</h3>
                    <p class="text-slate-600">Pemindaian QR code yang responsif memastikan absensi selesai hanya dalam
                        hitungan detik.</p>
                </div>
                <div class="w-px h-20 bg-slate-200 hidden md:block"></div>
                <div class="flex-1 text-left">
                    <div class="w-12 h-12 bg-emerald-100 rounded-2xl flex items-center justify-center mb-4">
                        <svg class="w-6 h-6 text-emerald-600" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M9 19v-6a2 2 0 00-2-2H5a2 2 0 00-2 2v6a2 2 0 002 2h2a2 2 0 002-2zm0 0V9a2 2 0 012-2h2a2 2 0 012 2v10m-6 0a2 2 0 002 2h2a2 2 0 002-2m0 0V5a2 2 0 012-2h2a2 2 0 012 2v14a2 2 0 01-2 2h-2a2 2 0 01-2-2z">
                            </path>
                        </svg>
                    </div>
                    <h3 class="text-2xl font-bold text-slate-900 mb-2">Statistik Realtime</h3>
                    <p class="text-slate-600">Dapatkan laporan kehadiran siswa secara otomatis dan realtime setiap
                        harinya.</p>
                </div>
            </div>
        </div>
    </main>

    <footer class="relative z-10 p-8 text-center text-slate-400 text-sm">
        &copy; {{ date('Y') }} SMAIT Al-Irsyad Al Islamiyyah Karawang. Build with <span class="text-emerald-600">Emerald
            Theme</span>.
    </footer>
</body>

</html>