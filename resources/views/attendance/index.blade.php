@extends('layouts.app')

@section('title', 'Riwayat Absensi')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4"
        style="margin-bottom: 2rem; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 1rem;">
        <div>
            <h3 class="text-2xl font-bold text-slate-900 tracking-tight"
                style="font-size: 1.5rem; font-weight: 800; color: #0f172a; letter-spacing: -0.025em; margin: 0;">Catatan
                Kehadiran</h3>
            <p class="text-sm text-slate-500 font-medium"
                style="font-size: 0.875rem; color: #64748b; font-weight: 500; margin: 0.25rem 0 0 0;">Pantau semua riwayat
                scan QR siswa secara realtime</p>
        </div>
        <button type="button"
            class="inline-flex items-center px-5 py-2.5 bg-white border border-gray-200 text-gray-700 font-bold rounded-xl shadow-sm hover:bg-gray-50 hover:border-gray-300 transition-all duration-200 text-sm"
            style="display: inline-flex; align-items: center; padding: 0.625rem 1.25rem; background-color: white; border: 1px solid #e5e7eb; color: #374151; font-weight: 700; border-radius: 0.75rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); font-size: 0.875rem; cursor: pointer;">
            <svg class="w-4 h-4 mr-2" width="16" height="16" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                style="width: 1rem; height: 1rem; margin-right: 0.5rem;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                    d="M12 10v6m0 0l-3-3m3 3l3-3m2 8H7a2 2 0 01-2-2V5a2 2 0 012-2h5.586a1 1 0 01.707.293l5.414 5.414a1 1 0 01.293.707V19a2 2 0 01-2 2z">
                </path>
            </svg>
            Ekspor Data
        </button>
    </div>

    <div class="bg-white rounded-3xl shadow-sm ring-1 ring-gray-900/5 overflow-hidden"
        style="background-color: white; border-radius: 1.5rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); border: 1px solid rgba(17, 24, 39, 0.05); overflow: hidden;">
        <div class="overflow-x-auto" style="overflow-x: auto;">
            <table class="w-full text-left border-collapse"
                style="width: 100%; text-align: left; border-collapse: collapse;">
                <thead>
                    <tr class="bg-emerald-50/50 text-emerald-800 text-[11px] uppercase tracking-[0.2em] font-bold border-b border-emerald-100"
                        style="background-color: rgba(236, 253, 245, 0.5); color: #065f46; font-size: 11px; text-transform: uppercase; letter-spacing: 0.2em; font-weight: 700; border-bottom: 1px solid #d1fae5;">
                        <th class="px-8 py-5" style="padding: 1.25rem 2rem;">Tanggal & Waktu</th>
                        <th class="px-8 py-5" style="padding: 1.25rem 2rem;">NIS</th>
                        <th class="px-8 py-5" style="padding: 1.25rem 2rem;">Nama Siswa</th>
                        <th class="px-8 py-5" style="padding: 1.25rem 2rem;">Kelas</th>
                        <th class="px-8 py-5" style="padding: 1.25rem 2rem;">Status</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50" style="background-color: white;">
                    @forelse($attendances as $attendance)
                        <tr class="group hover:bg-indigo-50/30 transition-colors" style="border-top: 1px solid #f9fafb;">
                            <td class="px-8 py-5" style="padding: 1.25rem 2rem;">
                                <div class="flex flex-col" style="display: flex; flex-direction: column;">
                                    <span class="text-sm font-bold text-gray-900"
                                        style="font-size: 0.875rem; font-weight: 700; color: #111827;">{{ $attendance->scanned_at->format('H:i:s') }}</span>
                                    <span class="text-xs text-gray-400 font-medium"
                                        style="font-size: 0.75rem; color: #9ca3af; font-weight: 500;">{{ $attendance->scanned_at->format('d M Y') }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5 text-sm text-gray-500 font-mono tracking-wider"
                                style="padding: 1.25rem 2rem; font-size: 0.875rem; color: #6b7280; font-family: monospace; letter-spacing: 0.05em;">
                                {{ $attendance->student->nis }}
                            </td>
                            <td class="px-8 py-5" style="padding: 1.25rem 2rem;">
                                <div class="flex items-center" style="display: flex; align-items: center;">
                                    <div class="h-8 w-8 rounded-full bg-emerald-100 flex items-center justify-center text-emerald-600 font-bold text-xs mr-3 border border-emerald-200 shadow-sm"
                                        style="height: 2rem; width: 2rem; border-radius: 9999px; background-color: #ecfdf5; display: flex; align-items: center; justify-content: center; color: #059669; font-weight: 700; font-size: 0.75rem; margin-right: 0.75rem; border: 1px solid #d1fae5; box-shadow: 0 1px 2px 0 rgba(16, 185, 129, 0.1);">
                                        {{ substr($attendance->student->name, 0, 1) }}
                                    </div>
                                    <span class="font-semibold text-slate-900"
                                        style="font-weight: 600; color: #0f172a;">{{ $attendance->student->name }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5" style="padding: 1.25rem 2rem;">
                                <span
                                    class="px-2.5 py-0.5 rounded-lg bg-gray-100 text-gray-600 border border-gray-200 text-[11px] font-bold uppercase tracking-wide"
                                    style="padding: 0.125rem 0.625rem; border-radius: 0.5rem; background-color: #f3f4f6; color: #4b5563; border: 1px solid #e5e7eb; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.025em;">
                                    {{ $attendance->student->class }}
                                </span>
                            </td>
                            <td class="px-8 py-5" style="padding: 1.25rem 2rem;">
                                <span
                                    class="inline-flex items-center gap-1.5 px-3 py-1 rounded-full text-[10px] font-bold uppercase tracking-wider {{ $attendance->status === 'late' ? 'bg-rose-50 text-rose-600 ring-1 ring-rose-200' : ($attendance->status === 'absent' ? 'bg-gray-50 text-gray-500 ring-1 ring-gray-200' : 'bg-emerald-50 text-emerald-600 ring-1 ring-emerald-200') }}"
                                    style="display: inline-flex; align-items: center; gap: 0.375rem; padding: 0.25rem 0.75rem; border-radius: 9999px; font-size: 10px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.05em; {{ $attendance->status === 'late' ? 'background-color: #fff1f2; color: #e11d48; border: 1px solid #fecdd3;' : ($attendance->status === 'absent' ? 'background-color: #f9fafb; color: #6b7280; border: 1px solid #e5e7eb;' : 'background-color: #ecfdf5; color: #059669; border: 1px solid #a7f3d0;') }}">
                                    <span
                                        class="w-1.5 h-1.5 rounded-full {{ $attendance->status === 'late' ? 'bg-rose-500' : ($attendance->status === 'absent' ? 'bg-gray-400' : 'bg-emerald-500') }}"
                                        style="width: 0.375rem; height: 0.375rem; border-radius: 9999px; {{ $attendance->status === 'late' ? 'background-color: #f43f5e;' : ($attendance->status === 'absent' ? 'background-color: #9ca3af;' : 'background-color: #10b981;') }}"></span>
                                    {{ $attendance->status === 'late' ? 'Terlambat' : ($attendance->status === 'absent' ? 'Alpa' : 'Hadir') }}
                                </span>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="5" class="px-8 py-16 text-center text-gray-500"
                                style="padding: 4rem 2rem; text-align: center; color: #6b7280;">
                                <div class="flex flex-col items-center justify-center"
                                    style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-3"
                                        style="width: 3rem; height: 3rem; background-color: #f3f4f6; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin-bottom: 0.75rem;">
                                        <svg class="w-6 h-6 text-gray-400" width="24" height="24" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24"
                                            style="width: 1.5rem; height: 1.5rem; color: #9ca3af;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 8v4m0 4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                        </svg>
                                    </div>
                                    <p class="font-medium" style="font-weight: 500; margin: 0;">Belum ada catatan absensi.</p>
                                    <p class="text-xs text-gray-400 mt-1"
                                        style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.25rem;">Data scan akan muncul
                                        di sini.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($attendances->hasPages())
            <div class="px-8 py-5 border-t border-gray-100 bg-gray-50/50"
                style="padding: 1.25rem 2rem; border-top: 1px solid #f3f4f6; background-color: #f9fafb;">
                {{ $attendances->links() }}
            </div>
        @endif
    </div>
@endsection