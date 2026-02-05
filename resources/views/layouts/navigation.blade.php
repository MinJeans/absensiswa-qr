@php
    $navLinks = [
        [
            'name' => 'Beranda',
            'route' => 'dashboard',
            'icon' => 'M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6',
            'active_check' => 'dashboard'
        ],
        [
            'name' => 'Riwayat Absensi',
            'route' => 'attendance.index',
            'icon' => 'M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01',
            'active_check' => 'attendance.index'
        ],
        [
            'name' => 'Pindai QR',
            'route' => 'attendance.scan',
            'icon' => 'M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z',
            'active_check' => 'attendance.scan'
        ],
    ];

    $adminLinks = [
        [
            'name' => 'Data Siswa',
            'route' => 'students.index',
            'icon' => 'M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z',
            'active_check' => 'students.*'
        ]
    ];

    $superAdminLinks = [
        [
            'name' => 'Pengaturan',
            'route' => 'settings.edit',
            'icon' => 'M10.325 4.317c.426-1.756 2.924-1.756 3.35 0a1.724 1.724 0 002.573 1.066c1.543-.94 3.31.826 2.37 2.37a1.724 1.724 0 001.065 2.572c1.756.426 1.756 2.924 0 3.35a1.724 1.724 0 00-1.066 2.573c.94 1.543-.826 3.31-2.37-2.37a1.724 1.724 0 00-2.572 1.065c-.426 1.756-2.924 1.756-3.35 0a1.724 1.724 0 00-2.573-1.066c-1.543.94-3.31-.826-2.37-2.37a1.724 1.724 0 00-1.065-2.572c-1.756-.426-1.756-2.924 0-3.35a1.724 1.724 0 001.066-2.573c-.94-1.543.826-3.31 2.37-2.37.996.608 2.296.07 2.572-1.065zM15 12a3 3 0 11-6 0 3 3 0 016 0z',
            'active_check' => 'settings.edit'
        ]
    ];
@endphp

@foreach($navLinks as $link)
    <li style="list-style: none;">
        <a href="{{ route($link['route']) }}"
            class="group flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 transition-all duration-200 {{ request()->routeIs($link['active_check']) ? 'bg-emerald-600 text-white shadow-md shadow-emerald-500/30' : 'text-slate-600 hover:text-emerald-600 hover:bg-emerald-50' }}"
            style="display: flex; column-gap: 0.75rem; border-radius: 0.375rem; padding: 0.5rem; font-size: 0.875rem; font-weight: 600; line-height: 1.5rem; transition: all 0.2s; text-decoration: none; {{ request()->routeIs($link['active_check']) ? 'background-color: #059669; color: white; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3);' : 'color: #475569; background-color: transparent;' }}">
            <svg class="h-6 w-6 shrink-0 {{ request()->routeIs($link['active_check']) ? 'text-white' : 'text-slate-400 group-hover:text-emerald-600' }}"
                fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                style="height: 1.5rem; width: 1.5rem; flex-shrink: 0; {{ request()->routeIs($link['active_check']) ? 'color: white;' : 'color: inherit;' }}">
                <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}" />
            </svg>
            {{ $link['name'] }}
        </a>
    </li>
@endforeach

@if(auth()->user()->isSuperAdmin() || auth()->user()->isAdmin())
    <li class="mt-2" style="margin-top: 0.5rem; list-style: none;">
        <div class="text-xs font-semibold leading-6 text-slate-400 uppercase tracking-wider mb-1 px-2 opacity-50"
            style="font-size: 0.75rem; font-weight: 600; line-height: 1.5rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem; padding-left: 0.5rem; padding-right: 0.5rem; opacity: 0.5;">
            Admin
        </div>
        <ul role="list" class="-mx-2 space-y-1"
            style="margin-left: -0.5rem; margin-right: -0.5rem; padding: 0; list-style: none;">
            @foreach($adminLinks as $link)
                <li style="list-style: none;">
                    <a href="{{ route($link['route']) }}"
                        class="group flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 transition-all duration-200 {{ request()->routeIs($link['active_check']) ? 'bg-emerald-600 text-white shadow-md shadow-emerald-500/30' : 'text-slate-600 hover:text-emerald-600 hover:bg-emerald-50' }}"
                        style="display: flex; column-gap: 0.75rem; border-radius: 0.375rem; padding: 0.5rem; font-size: 0.875rem; font-weight: 600; line-height: 1.5rem; transition: all 0.2s; text-decoration: none; {{ request()->routeIs($link['active_check']) ? 'background-color: #059669; color: white; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3);' : 'color: #475569; background-color: transparent;' }}">
                        <svg class="h-6 w-6 shrink-0 {{ request()->routeIs($link['active_check']) ? 'text-white' : 'text-slate-400 group-hover:text-emerald-600' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                            style="height: 1.5rem; width: 1.5rem; flex-shrink: 0; {{ request()->routeIs($link['active_check']) ? 'color: white;' : 'color: inherit;' }}">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}" />
                        </svg>
                        {{ $link['name'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </li>
@endif

@if(auth()->user()->isSuperAdmin())
    <li class="mt-2" style="margin-top: 0.5rem; list-style: none;">
        <div class="text-xs font-semibold leading-6 text-slate-400 uppercase tracking-wider mb-1 px-2 opacity-50"
            style="font-size: 0.75rem; font-weight: 600; line-height: 1.5rem; color: #94a3b8; text-transform: uppercase; letter-spacing: 0.05em; margin-bottom: 0.25rem; padding-left: 0.5rem; padding-right: 0.5rem; opacity: 0.5;">
            System
        </div>
        <ul role="list" class="-mx-2 space-y-1"
            style="margin-left: -0.5rem; margin-right: -0.5rem; padding: 0; list-style: none;">
            @foreach($superAdminLinks as $link)
                <li style="list-style: none;">
                    <a href="{{ route($link['route']) }}"
                        class="group flex gap-x-3 rounded-md p-2 text-sm font-semibold leading-6 transition-all duration-200 {{ request()->routeIs($link['active_check']) ? 'bg-emerald-600 text-white shadow-md shadow-emerald-500/30' : 'text-slate-600 hover:text-emerald-600 hover:bg-emerald-50' }}"
                        style="display: flex; column-gap: 0.75rem; border-radius: 0.375rem; padding: 0.5rem; font-size: 0.875rem; font-weight: 600; line-height: 1.5rem; transition: all 0.2s; text-decoration: none; {{ request()->routeIs($link['active_check']) ? 'background-color: #059669; color: white; box-shadow: 0 4px 6px -1px rgba(16, 185, 129, 0.3);' : 'color: #475569; background-color: transparent;' }}">
                        <svg class="h-6 w-6 shrink-0 {{ request()->routeIs($link['active_check']) ? 'text-white' : 'text-slate-400 group-hover:text-emerald-600' }}"
                            fill="none" viewBox="0 0 24 24" stroke="currentColor" stroke-width="1.5"
                            style="height: 1.5rem; width: 1.5rem; flex-shrink: 0; {{ request()->routeIs($link['active_check']) ? 'color: white;' : 'color: inherit;' }}">
                            <path stroke-linecap="round" stroke-linejoin="round" d="{{ $link['icon'] }}" />
                        </svg>
                        {{ $link['name'] }}
                    </a>
                </li>
            @endforeach
        </ul>
    </li>
@endif