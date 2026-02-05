<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}" class="h-full bg-white">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>@yield('title', 'Absensi QR') - SMAIT Al-Irsyad</title>
    @vite(['resources/css/app.css', 'resources/js/app.js'])
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Plus+Jakarta+Sans:wght@400;500;600;700;800&display=swap"
        rel="stylesheet">
    <script defer src="https://cdn.jsdelivr.net/npm/alpinejs@3.14.8/dist/cdn.min.js"></script>
    <style>
        [x-cloak] {
            display: none !important;
        }

        body {
            font-family: 'Plus Jakarta Sans', sans-serif;
        }

        /* Fallback Responsive Styles for missing Tailwind */
        .desktop-sidebar {
            display: none !important;
        }
        .mobile-only {
            display: block !important;
        }
        .main-content-area {
            padding-left: 0 !important;
        }

        @media (min-width: 1024px) {
            .desktop-sidebar {
                display: flex !important;
                position: fixed;
                top: 0;
                bottom: 0;
                z-index: 50;
                width: 18rem;
                flex-direction: column;
            }
            .mobile-only {
                display: none !important;
            }
            .main-content-area {
                padding-left: 18rem !important;
            }
        }
    </style>
</head>

<body class="h-full" x-data="{ sidebarOpen: false }" style="background-color: #ffffff; color: #0f172a; height: 100%; margin: 0; overflow-x: hidden; position: relative;">
    
    <!-- Mobile sidebar overlay -->
    <div x-show="sidebarOpen" class="relative z-50 lg:hidden" role="dialog" aria-modal="true" style="position: relative; z-index: 50; display: none;" :style="sidebarOpen ? 'display: block' : 'display: none'">
        <div x-show="sidebarOpen" x-transition:enter="transition-opacity ease-linear duration-300"
            x-transition:enter-start="opacity-0" x-transition:enter-end="opacity-100"
            x-transition:leave="transition-opacity ease-linear duration-300" x-transition:leave-start="opacity-100"
            x-transition:leave-end="opacity-0" class="fixed inset-0 bg-gray-900/80" aria-hidden="true"
            @click="sidebarOpen = false" style="position: fixed; top: 0; right: 0; bottom: 0; left: 0; background-color: rgba(17, 24, 39, 0.8);"></div>

        <div class="fixed inset-0 flex" style="position: fixed; top: 0; right: 0; bottom: 0; left: 0; display: flex;">
            <div x-show="sidebarOpen" x-transition:enter="transition ease-in-out duration-300 transform"
                x-transition:enter-start="-translate-x-full" x-transition:enter-end="translate-x-0"
                x-transition:leave="transition ease-in-out duration-300 transform"
                x-transition:leave-start="translate-x-0" x-transition:leave-end="-translate-x-full"
                class="relative mr-16 flex w-full max-w-xs flex-1" style="position: relative; margin-right: 4rem; display: flex; width: 100%; max-width: 20rem; flex: 1 1 0%;">
                <div class="absolute top-0 right-0 -mr-12 pt-2" style="position: absolute; top: 0; right: 0; margin-right: -3rem; padding-top: 0.5rem;">
                    <button type="button"
                        class="ml-1 flex h-10 w-10 items-center justify-center rounded-full focus:outline-none focus:ring-2 focus:ring-inset focus:ring-white"
                        @click="sidebarOpen = false" style="margin-left: 0.25rem; display: flex; height: 2.5rem; width: 2.5rem; align-items: center; justify-content: center; border-radius: 9999px; background-color: transparent;">
                        <span class="sr-only">Close sidebar</span>
                        <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                            stroke="currentColor" aria-hidden="true" style="height: 1.5rem; width: 1.5rem; color: white;">
                            <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                        </svg>
                    </button>
                </div>

                <!-- Mobile Sidebar Content -->
                <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-white/90 backdrop-blur-xl px-6 pb-4 ring-1 ring-emerald-500/10" style="display: flex; flex-grow: 1; flex-direction: column; row-gap: 1.25rem; overflow-y: auto; background-color: rgba(255, 255, 255, 0.9); backdrop-filter: blur(20px); padding-left: 1.5rem; padding-right: 1.5rem; padding-bottom: 1rem; border-right: 1px solid rgba(16, 185, 129, 0.1);">
                    <div class="flex h-16 shrink-0 items-center gap-3 border-b border-emerald-500/10" style="display: flex; height: 4rem; flex-shrink: 0; align-items: center; gap: 0.75rem; border-bottom: 1px solid rgba(16, 185, 129, 0.1);">
                        <div class="flex h-10 w-10 items-center justify-center rounded-lg bg-emerald-600" style="display: flex; height: 2.5rem; width: 2.5rem; align-items: center; justify-content: center; border-radius: 0.5rem; background-color: #059669;">
                            <svg class="h-6 w-6 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="height: 1.5rem; width: 1.5rem; color: white;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                            </svg>
                        </div>
                        <span class="font-bold text-slate-900 tracking-tight text-lg" style="font-weight: 700; color: #0f172a; letter-spacing: -0.025em; font-size: 1.125rem;">AbsenQR</span>
                    </div>
                    <nav class="flex flex-1 flex-col" style="display: flex; flex: 1 1 0%; flex-direction: column;">
                        <ul role="list" class="flex flex-1 flex-col gap-y-7" style="display: flex; flex: 1 1 0%; flex-direction: column; row-gap: 1.75rem; list-style: none; padding: 0;">
                            <li>
                                <ul role="list" class="-mx-2 space-y-1" style="margin-left: -0.5rem; margin-right: -0.5rem; list-style: none; padding: 0;">
                                    @include('layouts.navigation')
                                </ul>
                            </li>
                            <li class="mt-auto" style="margin-top: auto;">
                                <form action="{{ route('logout') }}" method="POST">
                                    @csrf
                                    <button type="submit"
                                        class="group -mx-2 flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-slate-500 hover:bg-emerald-50 hover:text-emerald-600 transition-all w-full text-left" style="margin-left: -0.5rem; margin-right: -0.5rem; display: flex; width: 100%; column-gap: 0.75rem; border-radius: 0.375rem; padding: 0.5rem; text-align: left; font-size: 0.875rem; font-weight: 600; line-height: 1.5rem; color: #64748b; background-color: transparent; border: none; cursor: pointer;">
                                        <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                            stroke="currentColor" style="height: 1.5rem; width: 1.5rem; flex-shrink: 0;">
                                            <path stroke-linecap="round" stroke-linejoin="round"
                                                d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                        </svg>
                                        Log out
                                    </button>
                                </form>
                            </li>
                        </ul>
                    </nav>
                </div>
            </div>
        </div>
    </div>

    <!-- Static sidebar for desktop -->
    <!-- Static sidebar for desktop -->
    <div class="hidden lg:fixed lg:inset-y-0 lg:z-50 lg:flex lg:w-72 lg:flex-col desktop-sidebar">
        <div class="flex grow flex-col gap-y-5 overflow-y-auto bg-white/70 backdrop-blur-xl px-6 pb-4 border-r border-emerald-500/10" style="display: flex; flex-grow: 1; flex-direction: column; row-gap: 1.25rem; overflow-y: auto; background-color: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); padding-left: 1.5rem; padding-right: 1.5rem; padding-bottom: 1rem; border-right: 1px solid rgba(16, 185, 129, 0.1);">
            <div class="flex h-16 shrink-0 items-center justify-between border-b border-emerald-500/10 mb-2" style="display: flex; height: 4rem; flex-shrink: 0; align-items: center; justify-content: space-between; border-bottom: 1px solid rgba(16, 185, 129, 0.1); margin-bottom: 0.5rem;">
                <div class="flex items-center gap-3" style="display: flex; align-items: center; gap: 0.75rem;">
                    <div
                        class="flex h-9 w-9 items-center justify-center rounded-lg bg-emerald-600 shadow-lg shadow-emerald-500/30" style="display: flex; height: 2.25rem; width: 2.25rem; align-items: center; justify-content: center; border-radius: 0.5rem; background-color: #059669; box-shadow: 0 10px 15px -3px rgba(16, 185, 129, 0.3);">
                        <svg class="h-5 w-5 text-white" fill="none" viewBox="0 0 24 24" stroke="currentColor" style="height: 1.25rem; width: 1.25rem; color: white;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z" />
                        </svg>
                    </div>
                    <div>
                        <h1 class="font-bold text-slate-900 text-lg tracking-tight leading-none" style="font-weight: 700; color: #0f172a; font-size: 1.125rem; letter-spacing: -0.025em; line-height: 1;">AbsenQR</h1>
                        <p class="text-[10px] text-emerald-600 font-bold uppercase tracking-wider" style="font-size: 10px; color: #059669; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em;">Admin Panel</p>
                    </div>
                </div>
            </div>
            <nav class="flex flex-1 flex-col" style="display: flex; flex: 1 1 0%; flex-direction: column;">
                <ul role="list" class="flex flex-1 flex-col gap-y-7" style="display: flex; flex: 1 1 0%; flex-direction: column; row-gap: 1.75rem; list-style: none; padding: 0;">
                    <li>
                        <ul role="list" class="-mx-2 space-y-2" style="margin-left: -0.5rem; margin-right: -0.5rem; list-style: none; padding: 0;">
                            @include('layouts.navigation')
                        </ul>
                    </li>
                    <li class="mt-auto pt-4 border-t border-emerald-500/10" style="margin-top: auto; padding-top: 1rem; border-top: 1px solid rgba(16, 185, 129, 0.1);">
                        <div class="flex items-center gap-x-4 px-2 py-3 mb-2 rounded-xl bg-emerald-50/50" style="display: flex; align-items: center; column-gap: 1rem; padding: 0.75rem 0.5rem; margin-bottom: 0.5rem; border-radius: 0.75rem; background-color: rgba(236, 253, 245, 0.5);">
                            <div
                                class="h-10 w-10 rounded-full bg-emerald-600 flex items-center justify-center text-white font-bold border-2 border-white" style="height: 2.5rem; width: 2.5rem; border-radius: 9999px; background-color: #059669; display: flex; align-items: center; justify-content: center; color: white; font-weight: 700; border: 2px solid white;">
                                {{ substr(Auth::user()->name, 0, 1) }}
                            </div>
                            <div class="flex flex-1 flex-col overflow-hidden" style="display: flex; flex: 1 1 0%; flex-direction: column; overflow: hidden;">
                                <span class="truncate text-sm font-semibold text-slate-900" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 0.875rem; font-weight: 600; color: #0f172a;">{{ Auth::user()->name }}</span>
                                <span
                                    class="truncate text-xs text-emerald-600 font-bold capitalize" style="white-space: nowrap; overflow: hidden; text-overflow: ellipsis; font-size: 0.75rem; color: #059669; text-transform: capitalize; font-weight: 700;">{{ Auth::user()->role }}</span>
                            </div>
                        </div>
                        <form action="{{ route('logout') }}" method="POST">
                            @csrf
                            <button type="submit"
                                class="group -mx-2 flex w-full gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 text-slate-500 hover:bg-emerald-50 hover:text-emerald-600 transition-colors" style="margin-left: -0.5rem; margin-right: -0.5rem; display: flex; width: 100%; column-gap: 0.75rem; border-radius: 0.375rem; padding: 0.5rem; font-size: 0.875rem; font-weight: 600; line-height: 1.5rem; color: #64748b; background-color: transparent; border: none; cursor: pointer;">
                                <svg class="h-6 w-6 shrink-0" fill="none" viewBox="0 0 24 24" stroke-width="1.5"
                                    stroke="currentColor" style="height: 1.5rem; width: 1.5rem; flex-shrink: 0;">
                                    <path stroke-linecap="round" stroke-linejoin="round"
                                        d="M15.75 9V5.25A2.25 2.25 0 0013.5 3h-6a2.25 2.25 0 00-2.25 2.25v13.5A2.25 2.25 0 007.5 21h6a2.25 2.25 0 002.25-2.25V15M12 9l-3 3m0 0 3 3m-3-3h12.75" />
                                </svg>
                                Sign out
                            </button>
                        </form>
                    </li>
                </ul>
            </nav>
        </div>
    </div>

    <!-- Main content -->
    <!-- Main content -->
    <div class="lg:pl-72 h-full flex flex-col main-content-area" style="height: 100%; display: flex; flex-direction: column; position: relative; z-index: 10;">
        <div
            class="sticky top-0 z-40 flex h-16 shrink-0 items-center justify-between gap-x-4 border-b border-gray-200 bg-white px-4 shadow-sm sm:gap-x-6 sm:px-6 lg:px-8" style="position: sticky; top: 0; z-index: 40; display: flex; height: 4rem; flex-shrink: 0; align-items: center; justify-content: space-between; column-gap: 1rem; border-bottom: 1px solid #e5e7eb; background-color: white; padding-left: 1rem; padding-right: 1rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05);">
            <button type="button" class="-m-2.5 p-2.5 text-gray-700 lg:hidden mobile-only" @click="sidebarOpen = true" style="margin: -0.625rem; padding: 0.625rem; color: #374151;">
                <span class="sr-only">Open sidebar</span>
                <svg class="h-6 w-6" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
                    aria-hidden="true" style="height: 1.5rem; width: 1.5rem;">
                    <path stroke-linecap="round" stroke-linejoin="round"
                        d="M3.75 6.75h16.5M3.75 12h16.5m-16.5 5.25h16.5" />
                </svg>
            </button>

            <!-- Separator -->
            <div class="h-6 w-px bg-gray-200 lg:hidden mobile-only" aria-hidden="true" style="height: 1.5rem; width: 1px; background-color: #e5e7eb;"></div>

            <div class="flex flex-1 gap-x-4 self-stretch lg:gap-x-6 items-center" style="display: flex; flex: 1 1 0%; column-gap: 1rem; align-items: center; height: 100%;">
                <div class="flex-1" style="flex: 1 1 0%;">
                    <h1 class="text-xl font-bold text-gray-900 tracking-tight" style="font-size: 1.25rem; font-weight: 700; color: #111827; letter-spacing: -0.025em;">@yield('title')</h1>
                </div>
            </div>
        </div>

        <main class="py-8 flex-1 overflow-y-auto bg-gray-50" style="padding-top: 2rem; padding-bottom: 2rem; flex: 1 1 0%; overflow-y: auto; background-color: #f9fafb;">
            <div class="px-4 sm:px-6 lg:px-8 max-w-7xl mx-auto w-full" style="padding-left: 1rem; padding-right: 1rem; margin-left: auto; margin-right: auto; width: 100%; max-width: 80rem;">
                @if(session('success'))
                    <div x-data="{ show: true }" x-show="show" x-init="setTimeout(() => show = false, 3000)"
                        class="mb-6 rounded-xl bg-emerald-50 p-4 border border-emerald-100 shadow-sm flex items-start gap-3" style="margin-bottom: 1.5rem; border-radius: 0.75rem; background-color: #ecfdf5; padding: 1rem; border: 1px solid #d1fae5; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); display: flex; align-items: flex-start; gap: 0.75rem;">
                        <svg class="h-5 w-5 text-emerald-500 mt-0.5" viewBox="0 0 20 20" fill="currentColor" style="height: 1.25rem; width: 1.25rem; color: #10b981; margin-top: 0.125rem;">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.857-9.809a.75.75 0 00-1.214-.882l-3.483 4.79-1.88-1.88a.75.75 0 10-1.06 1.061l2.5 2.5a.75.75 0 001.137-.089l4-5.5z"
                                clip-rule="evenodd" />
                        </svg>
                        <div>
                            <h3 class="text-sm font-semibold text-emerald-800" style="font-size: 0.875rem; font-weight: 600; color: #065f46;">Berhasil</h3>
                            <div class="mt-1 text-sm text-emerald-700" style="margin-top: 0.25rem; font-size: 0.875rem; color: #047857;">{{ session('success') }}</div>
                        </div>
                    </div>
                @endif

                @if($errors->any())
                    <div class="mb-6 rounded-xl bg-red-50 p-4 border border-red-100 shadow-sm flex items-start gap-3" style="margin-bottom: 1.5rem; border-radius: 0.75rem; background-color: #fef2f2; padding: 1rem; border: 1px solid #fee2e2; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); display: flex; align-items: flex-start; gap: 0.75rem;">
                        <svg class="h-5 w-5 text-red-500 mt-0.5" viewBox="0 0 20 20" fill="currentColor" style="height: 1.25rem; width: 1.25rem; color: #ef4444; margin-top: 0.125rem;">
                            <path fill-rule="evenodd"
                                d="M10 18a8 8 0 100-16 8 8 0 000 16zM8.28 7.22a.75.75 0 00-1.06 1.06L8.94 10l-1.72 1.72a.75.75 0 101.06 1.06L10 11.06l1.72 1.72a.75.75 0 101.06-1.06L11.06 10l1.72-1.72a.75.75 0 00-1.06-1.06L10 8.94 8.28 7.22z"
                                clip-rule="evenodd" />
                        </svg>
                        <div>
                            <h3 class="text-sm font-semibold text-red-800" style="font-size: 0.875rem; font-weight: 600; color: #991b1b;">Terdapat Kesalahan</h3>
                            <ul role="list" class="mt-1 list-disc list-inside text-sm text-red-700" style="margin-top: 0.25rem; list-style-type: disc; list-style-position: inside; font-size: 0.875rem; color: #b91c1c;">
                                @foreach($errors->all() as $error)
                                    <li>{{ $error }}</li>
                                @endforeach
                            </ul>
                        </div>
                    </div>
                @endif

                @yield('content')
            </div>
        </main>
    </div>
    @stack('scripts')
</body>

</html>