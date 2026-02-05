@extends('layouts.app')

@section('title', 'Data Siswa')

@section('content')
    <div class="mb-8 flex flex-col sm:flex-row justify-between items-start sm:items-center gap-4"
        style="margin-bottom: 2rem; display: flex; flex-wrap: wrap; justify-content: space-between; align-items: flex-start; gap: 1rem;">
        <div>
            <h3 class="text-2xl font-bold text-gray-900 tracking-tight"
                style="font-size: 1.5rem; font-weight: 700; color: #111827; letter-spacing: -0.025em; margin: 0;">Kelola
                Siswa</h3>
            <p class="text-sm text-gray-500 font-medium"
                style="font-size: 0.875rem; color: #6b7280; font-weight: 500; margin: 0.25rem 0 0 0;">Tambah, lihat, dan
                kelola data siswa serta identitas QR</p>
        </div>
        <a href="{{ route('students.create') }}"
            class="inline-flex items-center px-6 py-3 bg-emerald-600 hover:bg-emerald-700 text-white font-bold rounded-xl shadow-lg shadow-emerald-200 transition-all duration-200 transform hover:-translate-y-0.5 text-sm"
            style="display: inline-flex; align-items: center; padding: 0.75rem 1.5rem; background-color: #059669; color: white; font-weight: 700; border-radius: 0.75rem; box-shadow: 0 10px 15px -3px rgba(5, 150, 105, 0.2); font-size: 0.875rem; text-decoration: none;">
            <svg class="w-5 h-5 mr-2" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                style="width: 1.25rem; height: 1.25rem; margin-right: 0.5rem;">
                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M12 6v6m0 0v6m0-6h6m-6 0H6"></path>
            </svg>
            Tambah Siswa
        </a>
    </div>

    <div class="bg-white rounded-3xl shadow-sm ring-1 ring-gray-900/5 overflow-hidden"
        style="background-color: white; border-radius: 1.5rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); border: 1px solid rgba(17, 24, 39, 0.05); overflow: hidden;">
        <div class="overflow-x-auto" style="overflow-x: auto;">
            <table class="w-full text-left border-collapse"
                style="width: 100%; text-align: left; border-collapse: collapse;">
                <thead>
                    <tr class="bg-gray-50/50 text-gray-400 text-[11px] uppercase tracking-[0.2em] font-bold border-b border-gray-100"
                        style="background-color: #f9fafb; color: #9ca3af; font-size: 11px; text-transform: uppercase; letter-spacing: 0.2em; font-weight: 700; border-bottom: 1px solid #f3f4f6;">
                        <th class="px-8 py-5" style="padding: 1.25rem 2rem;">NIS</th>
                        <th class="px-8 py-5" style="padding: 1.25rem 2rem;">Nama Siswa</th>
                        <th class="px-8 py-5" style="padding: 1.25rem 2rem;">Kelas</th>
                        <th class="px-8 py-5 text-right" style="padding: 1.25rem 2rem; text-align: right;">Aksi</th>
                    </tr>
                </thead>
                <tbody class="divide-y divide-gray-50" style="background-color: white;">
                    @forelse($students as $student)
                        <tr class="group hover:bg-indigo-50/30 transition-colors" style="border-top: 1px solid #f9fafb;">
                            <td class="px-8 py-5 text-sm text-gray-500 font-mono tracking-wider"
                                style="padding: 1.25rem 2rem; font-size: 0.875rem; color: #6b7280; font-family: monospace; letter-spacing: 0.05em;">
                                {{ $student->nis }}</td>
                            <td class="px-8 py-5" style="padding: 1.25rem 2rem;">
                                <div class="flex items-center" style="display: flex; align-items: center;">
                                    <div class="h-9 w-9 rounded-full bg-gradient-to-br from-indigo-100 to-indigo-50 flex items-center justify-center text-indigo-600 font-bold text-sm mr-3 border border-indigo-200 shadow-sm"
                                        style="height: 2.25rem; width: 2.25rem; border-radius: 9999px; background-color: #e0e7ff; display: flex; align-items: center; justify-content: center; color: #4f46e5; font-weight: 700; font-size: 0.875rem; margin-right: 0.75rem; border: 1px solid #c7d2fe;">
                                        {{ substr($student->name, 0, 1) }}
                                    </div>
                                    <span class="font-semibold text-gray-900"
                                        style="font-weight: 600; color: #111827;">{{ $student->name }}</span>
                                </div>
                            </td>
                            <td class="px-8 py-5" style="padding: 1.25rem 2rem;">
                                <span
                                    class="inline-flex items-center px-2.5 py-1 bg-gray-50 text-gray-600 rounded-lg text-[11px] font-bold uppercase tracking-wide border border-gray-200 shadow-sm"
                                    style="display: inline-flex; align-items: center; padding: 0.25rem 0.625rem; background-color: #f9fafb; color: #4b5563; border-radius: 0.5rem; font-size: 11px; font-weight: 700; text-transform: uppercase; letter-spacing: 0.025em; border: 1px solid #e5e7eb;">
                                    {{ $student->class }}
                                </span>
                            </td>
                            <td class="px-8 py-5" style="padding: 1.25rem 2rem;">
                                <div class="flex items-center justify-end space-x-2"
                                    style="display: flex; align-items: center; justify-content: flex-end; gap: 0.5rem;">
                                    <a href="{{ route('students.qr', $student) }}"
                                        class="inline-flex items-center px-3 py-2 bg-emerald-50 text-emerald-700 rounded-lg hover:bg-emerald-100 transition-all duration-200 text-xs font-bold border border-emerald-100"
                                        style="display: inline-flex; align-items: center; padding: 0.5rem 0.75rem; background-color: #ecfdf5; color: #047857; border-radius: 0.5rem; font-size: 0.75rem; font-weight: 700; border: 1px solid #d1fae5; text-decoration: none;">
                                        <svg class="w-4 h-4 mr-1.5" width="16" height="16" fill="none" stroke="currentColor"
                                            viewBox="0 0 24 24" style="width: 1rem; height: 1rem; margin-right: 0.375rem;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                                            </path>
                                        </svg>
                                        QR
                                    </a>
                                    <form action="{{ route('students.destroy', $student) }}" method="POST" class="inline-block"
                                        onsubmit="return confirm('Silahkan konfirmasi untuk menghapus data siswa ini.')"
                                        style="display: inline-block;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit"
                                            class="inline-flex items-center px-3 py-2 bg-rose-50 text-rose-700 rounded-lg hover:bg-rose-100 transition-all duration-200 text-xs font-bold border border-rose-100"
                                            style="display: inline-flex; align-items: center; padding: 0.5rem 0.75rem; background-color: #fff1f2; color: #be123c; border-radius: 0.5rem; font-size: 0.75rem; font-weight: 700; border: 1px solid #ffe4e6; cursor: pointer;">
                                            <svg class="w-4 h-4 mr-1.5" width="16" height="16" fill="none" stroke="currentColor"
                                                viewBox="0 0 24 24" style="width: 1rem; height: 1rem; margin-right: 0.375rem;">
                                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16">
                                                </path>
                                            </svg>
                                            Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="4" class="px-8 py-16 text-center text-gray-500"
                                style="padding: 4rem 2rem; text-align: center; color: #6b7280;">
                                <div class="flex flex-col items-center justify-center"
                                    style="display: flex; flex-direction: column; align-items: center; justify-content: center;">
                                    <div class="w-12 h-12 bg-gray-100 rounded-full flex items-center justify-center mb-3"
                                        style="width: 3rem; height: 3rem; background-color: #f3f4f6; border-radius: 9999px; display: flex; align-items: center; justify-content: center; margin-bottom: 0.75rem;">
                                        <svg class="w-6 h-6 text-gray-400" width="24" height="24" fill="none"
                                            stroke="currentColor" viewBox="0 0 24 24"
                                            style="width: 1.5rem; height: 1.5rem; color: #9ca3af;">
                                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                                d="M12 4.354a4 4 0 110 5.292M15 21H3v-1a6 6 0 0112 0v1zm0 0h6v-1a6 6 0 00-9-5.197M13 7a4 4 0 11-8 0 4 4 0 018 0z">
                                            </path>
                                        </svg>
                                    </div>
                                    <p class="font-medium" style="font-weight: 500; margin: 0;">Belum ada data siswa.</p>
                                    <p class="text-xs text-gray-400 mt-1"
                                        style="font-size: 0.75rem; color: #9ca3af; margin-top: 0.25rem;">Tambahkan siswa baru
                                        untuk memulai.</p>
                                </div>
                            </td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
        @if($students->hasPages())
            <div class="px-8 py-5 border-t border-gray-100 bg-gray-50/50"
                style="padding: 1.25rem 2rem; border-top: 1px solid #f3f4f6; background-color: #f9fafb;">
                {{ $students->links() }}
            </div>
        @endif
    </div>
@endsection