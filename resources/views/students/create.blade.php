@extends('layouts.app')

@section('title', 'Tambah Siswa Baru')

@section('content')
    <div class="max-w-2xl mx-auto">
        <div class="bg-white rounded-3xl shadow-sm ring-1 ring-gray-900/5 p-10">
            <h3 class="text-xl font-bold text-gray-900 mb-8 border-b border-gray-100 pb-4">Formulir Pendaftaran Siswa</h3>

            <form action="{{ route('students.store') }}" method="POST">
                @csrf

                <div class="grid grid-cols-1 gap-8">
                    <div>
                        <label for="name" class="block text-sm font-bold text-gray-700 mb-2">Nama Lengkap</label>
                        <input type="text" name="name" id="name"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm p-4 transition-all duration-200 bg-gray-50 focus:bg-white placeholder-gray-400 font-medium"
                            placeholder="Contoh: Ahmad Dahlan" required>
                    </div>

                    <div>
                        <label for="nis" class="block text-sm font-bold text-gray-700 mb-2">NIS (Nomor Induk
                            Siswa)</label>
                        <input type="text" name="nis" id="nis"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm p-4 transition-all duration-200 bg-gray-50 focus:bg-white placeholder-gray-400 font-medium"
                            placeholder="Contoh: 20241001" required>
                        <p class="mt-2 text-xs text-gray-500 flex items-center gap-1">
                            <svg class="w-4 h-4 text-emerald-500" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M13 16h-1v-4h-1m1-4h.01M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path>
                            </svg>
                            NIS akan digunakan untuk membuat QRCode otomatis.
                        </p>
                    </div>

                    <div>
                        <label for="class" class="block text-sm font-bold text-gray-700 mb-2">Kelas</label>
                        <select name="class" id="class"
                            class="w-full rounded-xl border-gray-200 focus:border-emerald-500 focus:ring-emerald-500 shadow-sm p-4 transition-all duration-200 bg-gray-50 focus:bg-white font-medium cursor-pointer">
                            <option value="">Pilih Kelas Siswa</option>
                            <option value="X Ikhwan">X Ikhwan</option>
                            <option value="X Akhwat">X Akhwat</option>
                            <option value="XI Ikhwan">XI Ikhwan</option>
                            <option value="XI Akhwat">XI Akhwat</option>
                            <option value="XII Ikhwan">XII Ikhwan</option>
                            <option value="XII Akhwat">XII Akhwat</option>
                        </select>
                    </div>
                </div>

                <div class="mt-10 flex justify-end space-x-4 pt-6 border-t border-gray-100">
                    <a href="{{ route('students.index') }}"
                        class="px-6 py-3 bg-white text-gray-600 rounded-xl hover:bg-gray-50 transition-all duration-200 font-bold text-sm border border-gray-200">Batal</a>
                    <button type="submit"
                        class="px-8 py-3 bg-emerald-600 text-white rounded-xl hover:bg-emerald-700 shadow-lg shadow-emerald-500/20 transition-all duration-200 font-bold text-sm transform hover:-translate-y-0.5">
                        Simpan Data
                    </button>
                </div>
            </form>
        </div>
    </div>
@endsection