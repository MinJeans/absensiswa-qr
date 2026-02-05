@extends('layouts.app')

@section('title', 'Pengaturan Sistem')

@section('content')
    <div class="max-w-2xl mx-auto" style="max-width: 42rem; margin-left: auto; margin-right: auto;">
        <div class="bg-white rounded-3xl shadow-sm ring-1 ring-gray-900/5 p-10"
            style="background-color: white; border-radius: 1.5rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); border: 1px solid rgba(17, 24, 39, 0.05); padding: 2.5rem;">
            <div class="mb-8 border-b border-gray-100 pb-6"
                style="margin-bottom: 2rem; border-bottom: 1px solid #f3f4f6; padding-bottom: 1.5rem;">
                <h3 class="text-xl font-bold text-gray-900 tracking-tight"
                    style="font-size: 1.25rem; font-weight: 700; color: #111827; letter-spacing: -0.025em; margin: 0;">
                    Pengaturan Absensi</h3>
                <p class="text-sm text-gray-500 font-medium"
                    style="font-size: 0.875rem; color: #6b7280; font-weight: 500; margin: 0.5rem 0 0 0;">Konfigurasi
                    parameter waktu dan aturan sistem.</p>
            </div>

            <form action="{{ route('settings.update') }}" method="POST">
                @csrf
                @method('PUT')

                <div class="space-y-8" style="display: flex; flex-direction: column; row-gap: 2rem;">
                    <div>
                        <label for="late_threshold" class="block text-sm font-bold text-gray-700 mb-2"
                            style="display: block; font-size: 0.875rem; font-weight: 700; color: #374151; margin-bottom: 0.5rem;">Batas
                            Waktu
                            Terlambat</label>
                        <div class="relative" style="position: relative;">
                            <div class="absolute inset-y-0 left-0 pl-4 flex items-center pointer-events-none"
                                style="position: absolute; top: 0; bottom: 0; left: 0; padding-left: 1rem; display: flex; align-items: center; pointer-events: none;">
                                <svg class="h-5 w-5 text-gray-400" width="20" height="20" fill="none" stroke="currentColor"
                                    viewBox="0 0 24 24" style="height: 1.25rem; width: 1.25rem; color: #9ca3af;">
                                    <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                        d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                                </svg>
                            </div>
                            <input type="time" name="late_threshold" id="late_threshold"
                                class="w-full pl-12 rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm p-4 transition-all duration-200 bg-gray-50 focus:bg-white font-medium"
                                style="width: 100%; padding: 1rem; padding-left: 3rem; border-radius: 0.75rem; border: 1px solid #e5e7eb; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); background-color: #f9fafb; font-weight: 500; font-size: 1rem;"
                                value="{{ $lateThresholdValue }}" required>
                        </div>
                        <p class="mt-3 text-xs text-gray-500 font-medium flex items-start gap-1"
                            style="margin-top: 0.75rem; font-size: 0.75rem; color: #6b7280; font-weight: 500; display: flex; align-items: flex-start; gap: 0.25rem;">
                            <svg class="w-4 h-4 text-emerald-500 shrink-0 mt-0.5" width="16" height="16" fill="none"
                                stroke="currentColor" viewBox="0 0 24 24"
                                style="width: 1rem; height: 1rem; color: #10b981; flex-shrink: 0; margin-top: 0.125rem;">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            <span>Siswa yang melakukan pemindaian setelah waktu ini akan dicacat sebagai <span
                                    class="text-rose-600 font-bold"
                                    style="color: #e11d48; font-weight: 700;">"Terlambat"</span>.</span>
                        </p>
                    </div>
                </div>

                <div class="mt-10 flex justify-end pt-6 border-t border-gray-100"
                    style="margin-top: 2.5rem; display: flex; justify-content: flex-end; padding-top: 1.5rem; border-top: 1px solid #f3f4f6;">
                    <button type="submit"
                        class="px-8 py-3 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 shadow-lg shadow-emerald-500/20 transition-all duration-200 font-bold text-sm transform hover:-translate-y-0.5"
                        style="padding: 0.75rem 2rem; background-color: #059669; color: white; border-radius: 0.75rem; box-shadow: 0 10px 15px -3px rgba(5, 150, 105, 0.2); font-weight: 700; font-size: 0.875rem; border: none; cursor: pointer;">
                        Simpan Perubahan
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection