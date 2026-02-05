@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8"
        style="display: grid; grid-template-columns: repeat(auto-fit, minmax(300px, 1fr)); gap: 1.5rem; margin-bottom: 2rem; position: relative; z-index: 20;">
        <!-- Stat Card 1 -->
        <div class="relative overflow-hidden bg-white/50 backdrop-blur-xl rounded-2xl p-6 shadow-sm ring-1 ring-slate-200 group hover:shadow-lg transition-all duration-300"
            style="position: relative; overflow: hidden; background-color: rgba(255, 255, 255, 0.5); backdrop-filter: blur(20px); border-radius: 1rem; padding: 1.5rem; padding-bottom: 4rem; min-height: 140px; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 1);">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-colors"
                style="position: absolute; top: 0; right: 0; margin-top: -1rem; margin-right: -1rem; width: 6rem; height: 6rem; background-color: rgba(16, 185, 129, 0.1); border-radius: 9999px; filter: blur(40px);">
            </div>
            <dt>
                <div class="absolute rounded-xl bg-emerald-50 p-3"
                    style="position: absolute; border-radius: 0.75rem; background-color: #ecfdf5; padding: 0.75rem;">
                    <svg class="h-6 w-6 text-emerald-600" width="24" height="24" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" style="color: #059669;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                        </path>
                    </svg>
                </div>
                <p class="ml-16 text-sm font-medium text-slate-500 truncate"
                    style="margin-left: 4rem; font-size: 0.875rem; font-weight: 500; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    Total Siswa</p>
            </dt>
            <dd class="ml-16 flex items-baseline pb-1 sm:pb-2"
                style="margin-left: 4rem; display: flex; align-items: baseline; padding-bottom: 0.5rem;">
                <p class="text-2xl font-bold text-slate-900"
                    style="font-size: 1.5rem; line-height: 2rem; font-weight: 700; color: #0f172a; margin: 0;">
                    {{ $totalStudents }}</p>
                <div class="absolute bottom-0 inset-x-0 bg-slate-50/50 px-4 py-4 sm:px-6 border-t border-slate-100"
                    style="position: absolute; bottom: 0; left: 0; right: 0; background-color: rgba(248, 250, 252, 0.5); border-top: 1px solid #f1f5f9; padding: 1rem 1.5rem;">
                    <div class="text-sm" style="font-size: 0.875rem;">
                        <a href="{{ route('students.index') }}" class="font-medium text-emerald-600 hover:text-emerald-500"
                            style="font-weight: 500; color: #059669; text-decoration: none;">Lihat semua siswa <span
                                aria-hidden="true"> &rarr;</span></a>
                    </div>
                </div>
            </dd>
        </div>

        <!-- Stat Card 2 -->
        <div class="relative overflow-hidden bg-white/50 backdrop-blur-xl rounded-2xl p-6 shadow-sm ring-1 ring-slate-200 group hover:shadow-lg transition-all duration-300"
            style="position: relative; overflow: hidden; background-color: rgba(255, 255, 255, 0.5); backdrop-filter: blur(20px); border-radius: 1rem; padding: 1.5rem; padding-bottom: 4rem; min-height: 140px; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 1);">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-emerald-500/10 rounded-full blur-2xl group-hover:bg-emerald-500/20 transition-colors"
                style="position: absolute; top: 0; right: 0; margin-top: -1rem; margin-right: -1rem; width: 6rem; height: 6rem; background-color: rgba(16, 185, 129, 0.1); border-radius: 9999px; filter: blur(40px);">
            </div>
            <dt>
                <div class="absolute rounded-xl bg-emerald-50 p-3"
                    style="position: absolute; border-radius: 0.75rem; background-color: #ecfdf5; padding: 0.75rem;">
                    <svg class="h-6 w-6 text-emerald-600" width="24" height="24" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" style="color: #059669;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="ml-16 text-sm font-medium text-slate-500 truncate"
                    style="margin-left: 4rem; font-size: 0.875rem; font-weight: 500; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    Hadir Hari Ini</p>
            </dt>
            <dd class="ml-16 flex items-baseline pb-1 sm:pb-2"
                style="margin-left: 4rem; display: flex; align-items: baseline; padding-bottom: 0.5rem;">
                <p class="text-2xl font-bold text-slate-900"
                    style="font-size: 1.5rem; line-height: 2rem; font-weight: 700; color: #0f172a; margin: 0;">
                    {{ $presentToday }}</p>
                <span class="ml-2 text-sm font-bold text-emerald-700 bg-emerald-100/50 rounded-full px-2.5 py-0.5"
                    style="margin-left: 0.5rem; font-size: 0.875rem; font-weight: 700; color: #047857; background-color: rgba(209, 250, 229, 0.5); border-radius: 9999px; padding: 0.125rem 0.625rem;">
                    {{ $totalStudents > 0 ? round(($presentToday / $totalStudents) * 100) : 0 }}%
                </span>
                <div class="absolute bottom-0 inset-x-0 bg-slate-50/50 px-4 py-4 sm:px-6 border-t border-slate-100"
                    style="position: absolute; bottom: 0; left: 0; right: 0; background-color: rgba(248, 250, 252, 0.5); border-top: 1px solid #f1f5f9; padding: 1rem 1.5rem;">
                    <div class="text-sm" style="font-size: 0.875rem;">
                        <a href="{{ route('attendance.index') }}"
                            class="font-medium text-emerald-600 hover:text-emerald-500"
                            style="font-weight: 500; color: #059669; text-decoration: none;">Lihat absensi <span
                                aria-hidden="true"> &rarr;</span></a>
                    </div>
                </div>
            </dd>
        </div>

        <!-- Stat Card 3 -->
        <div class="relative overflow-hidden bg-white/50 backdrop-blur-xl rounded-2xl p-6 shadow-sm ring-1 ring-slate-200 group hover:shadow-lg transition-all duration-300"
            style="position: relative; overflow: hidden; background-color: rgba(255, 255, 255, 0.5); backdrop-filter: blur(20px); border-radius: 1rem; padding: 1.5rem; padding-bottom: 4rem; min-height: 140px; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 1);">
            <div class="absolute top-0 right-0 -mt-4 -mr-4 w-24 h-24 bg-rose-500/10 rounded-full blur-2xl group-hover:bg-rose-500/20 transition-colors"
                style="position: absolute; top: 0; right: 0; margin-top: -1rem; margin-right: -1rem; width: 6rem; height: 6rem; background-color: rgba(244, 63, 94, 0.1); border-radius: 9999px; filter: blur(40px);">
            </div>
            <dt>
                <div class="absolute rounded-xl bg-rose-50 p-3"
                    style="position: absolute; border-radius: 0.75rem; background-color: #fff1f2; padding: 0.75rem;">
                    <svg class="h-6 w-6 text-rose-600" width="24" height="24" fill="none" stroke="currentColor"
                        viewBox="0 0 24 24" style="color: #e11d48;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                    </svg>
                </div>
                <p class="ml-16 text-sm font-medium text-slate-500 truncate"
                    style="margin-left: 4rem; font-size: 0.875rem; font-weight: 500; color: #64748b; white-space: nowrap; overflow: hidden; text-overflow: ellipsis;">
                    Terlambat Hari Ini</p>
            </dt>
            <dd class="ml-16 flex items-baseline pb-1 sm:pb-2"
                style="margin-left: 4rem; display: flex; align-items: baseline; padding-bottom: 0.5rem;">
                <p class="text-2xl font-bold text-slate-900"
                    style="font-size: 1.5rem; line-height: 2rem; font-weight: 700; color: #0f172a; margin: 0;">
                    {{ $lateToday }}</p>
                <div class="absolute bottom-0 inset-x-0 bg-slate-50/50 px-4 py-4 sm:px-6 border-t border-slate-100"
                    style="position: absolute; bottom: 0; left: 0; right: 0; background-color: rgba(248, 250, 252, 0.5); border-top: 1px solid #f1f5f9; padding: 1rem 1.5rem;">
                    <div class="text-sm" style="font-size: 0.875rem;">
                        <span class="text-slate-500" style="color: #64748b;">Perhatikan siswa terlambat</span>
                    </div>
                </div>
            </dd>
        </div>
    </div>

    <div class="bg-white/70 backdrop-blur-xl rounded-3xl shadow-sm ring-1 ring-slate-200 overflow-hidden"
        style="background-color: rgba(255, 255, 255, 0.7); backdrop-filter: blur(20px); border-radius: 1.5rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); border: 1px solid rgba(226, 232, 240, 1); overflow: hidden;">
        <div class="border-b border-slate-100 px-6 py-5 flex items-center justify-between"
            style="border-bottom: 1px solid #f1f5f9; padding: 1.25rem 1.5rem; display: flex; align-items: center; justify-content: space-between;">
            <h3 class="text-base font-bold leading-6 text-slate-900"
                style="font-size: 1rem; font-weight: 700; line-height: 1.5rem; color: #0f172a; margin: 0;">Aktivitas Absensi
                Terbaru</h3>
            <a href="{{ route('attendance.index') }}" class="text-sm font-bold text-emerald-600 hover:text-emerald-500 transition-colors"
                style="font-size: 0.875rem; font-weight: 700; color: #059669; text-decoration: none;">Lihat Semua</a>
        </div>
        <div class="overflow-x-auto" style="overflow-x: auto;">
            <table class="min-w-full divide-y divide-gray-100" style="min-width: 100%; border-collapse: collapse;">
                <thead class="bg-gray-50/50" style="background-color: #f9fafb;">
                    <tr>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">
                            Waktu
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">
                            Siswa
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">
                            Kelas
                        </th>
                        <th scope="col"
                            class="px-6 py-3 text-left text-xs font-medium text-gray-500 uppercase tracking-wider"
                            style="padding: 0.75rem 1.5rem; text-align: left; font-size: 0.75rem; font-weight: 500; color: #6b7280; text-transform: uppercase; letter-spacing: 0.05em;">
                            Status
                        </th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-100 bg-white" style="background-color: white;">
                    @forelse($recentActivity as $activity)
                        <tr class="hover:bg-gray-50/50 transition-colors" style="border-top: 1px solid #f3f4f6;">
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500"
                                style="padding: 1rem 1.5rem; white-space: nowrap; font-size: 0.875rem; color: #6b7280;">
                                <span class="font-mono text-xs bg-gray-100 px-2 py-1 rounded text-gray-600"
                                    style="font-family: monospace; font-size: 0.75rem; background-color: #f3f4f6; padding: 0.25rem 0.5rem; border-radius: 0.25rem; color: #4b5563;">{{ $activity->scanned_at->format('H:i') }}</span>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4" style="padding: 1rem 1.5rem; white-space: nowrap;">
                                <div class="flex items-center" style="display: flex; align-items: center;">
                                    <div class="h-8 w-8 rounded-full bg-indigo-100 flex items-center justify-center text-indigo-600 font-bold text-xs mr-3"
                                        style="width: 2rem; height: 2rem; border-radius: 9999px; background-color: #e0e7ff; display: flex; align-items: center; justify-content: center; color: #4f46e5; font-weight: 700; font-size: 0.75rem; margin-right: 0.75rem;">
                                        {{ substr($activity->student->name, 0, 1) }}
                                    </div>
                                    <div class="font-medium text-gray-900" style="font-weight: 500; color: #111827;">
                                        {{ $activity->student->name }}</div>
                                </div>
                            </td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm text-gray-500"
                                style="padding: 1rem 1.5rem; white-space: nowrap; font-size: 0.875rem; color: #6b7280;">
                                {{ $activity->student->class }}</td>
                            <td class="whitespace-nowrap px-6 py-4 text-sm"
                                style="padding: 1rem 1.5rem; white-space: nowrap; font-size: 0.875rem;">
                                <span
                                    class="inline-flex items-center gap-x-1.5 rounded-full px-2 py-1 text-xs font-medium {{ $activity->status === 'late' ? 'bg-orange-100 text-orange-700 ring-1 ring-inset ring-orange-600/20' : 'bg-green-100 text-green-700 ring-1 ring-inset ring-green-600/20' }}"
                                    style="display: inline-flex; align-items: center; gap: 0.375rem; border-radius: 9999px; padding: 0.25rem 0.5rem; font-size: 0.75rem; font-weight: 500; {{ $activity->status === 'late' ? 'background-color: #ffedd5; color: #c2410c;' : 'background-color: #dcfce7; color: #15803d;' }}">
                                    <svg class="h-1.5 w-1.5 {{ $activity->status === 'late' ? 'fill-orange-500' : 'fill-green-500' }}"
                                        width="6" height="6" viewBox="0 0 6 6" aria-hidden="true"
                                        style="{{ $activity->status === 'late' ? 'fill: #f97316;' : 'fill: #22c55e;' }}">
                                        <circle cx="3" cy="3" r="3" />
                                    </svg>
                                    {{ $activity->status === 'late' ? 'Terlambat' : 'Hadir' }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-6 py-12 text-center text-gray-500"
                                style="padding: 3rem 1.5rem; text-align: center; color: #6b7280;">
                                <svg class="mx-auto h-12 w-12 text-gray-400" width="48" height="48" fill="none"
                                    viewBox="0 0 24 24" stroke="currentColor" aria-hidden="true"
                                    style="margin: 0 auto; color: #9ca3af;">
                                    <path vector-effect="non-scaling-stroke" stroke-linecap="round" stroke-linejoin="round"
                                        stroke-width="2"
                                        d="M9 5H7a2 2 0 00-2 2v12a2 2 0 002 2h10a2 2 0 002-2V7a2 2 0 00-2-2h-2M9 5a2 2 0 002 2h2a2 2 0 002-2M9 5a2 2 0 012-2h2a2 2 0 012 2m-3 7h3m-3 4h3m-6-4h.01M9 16h.01" />
                                </svg>
                                <h3 class="mt-2 text-sm font-semibold text-gray-900"
                                    style="margin-top: 0.5rem; font-size: 0.875rem; font-weight: 600; color: #111827;">Tidak ada
                                    aktivitas</h3>
                                <p class="mt-1 text-sm text-gray-500"
                                    style="margin-top: 0.25rem; font-size: 0.875rem; color: #6b7280;">Belum ada absensi yang
                                    tercatat hari ini.</p>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection