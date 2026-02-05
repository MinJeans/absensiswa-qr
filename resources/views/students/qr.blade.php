@extends('layouts.app')

@section('title', 'Kode QR Siswa')

@section('content')
    <style>
        .qr-card {
            background: #ffffff;
            border-radius: 2rem;
            box-shadow: 0 10px 30px rgba(0, 0, 0, 0.04);
            border: 1px solid rgba(0, 0, 0, 0.05);
            padding: 2.5rem;
            max-width: 400px;
            margin: 0 auto;
        }

        .status-alert {
            background: #ecfdf5;
            border: 1px solid #d1fae5;
            border-radius: 1.25rem;
            padding: 1.25rem;
            margin-bottom: 2rem;
            display: flex;
            gap: 1rem;
            text-align: left;
            position: relative;
            overflow: hidden;
        }

        .status-icon {
            width: 2.5rem;
            height: 2.5rem;
            background: #d1fae5;
            border-radius: 0.75rem;
            display: flex;
            align-items: center;
            justify-content: center;
            color: #059669;
            flex-shrink: 0;
        }

        .btn-group {
            display: grid;
            grid-template-cols: 1fr 1fr;
            gap: 1rem;
        }

        .btn-emerald {
            background: #059669;
            color: #ffffff;
            border: none;
            border-radius: 1.25rem;
            padding: 0.85rem 1.5rem;
            font-weight: 700;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            box-shadow: 0 4px 12px rgba(5, 150, 105, 0.2);
            text-decoration: none;
        }

        .btn-emerald:hover {
            background: #047857;
            transform: translateY(-2px);
            box-shadow: 0 6px 15px rgba(5, 150, 105, 0.3);
        }

        .btn-secondary {
            background: #ffffff;
            color: #475569;
            border: 1px solid #e2e8f0;
            border-radius: 1.25rem;
            padding: 0.85rem 1.5rem;
            font-weight: 700;
            font-size: 0.875rem;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
            cursor: pointer;
            transition: all 0.2s ease;
            text-decoration: none;
        }

        .btn-secondary:hover {
            background: #f8fafc;
            border-color: #cbd5e1;
            transform: translateY(-2px);
        }

        .qr-wrapper {
            background: #ffffff;
            border: 3px dashed #ecfdf5;
            border-radius: 2rem;
            padding: 1.5rem;
            display: inline-block;
            margin-bottom: 2rem;
            position: relative;
        }
    </style>

    <div class="max-w-md mx-auto text-center" style="margin-top: 2rem;">
        <div class="qr-card">
            <h3 class="text-2xl font-bold text-slate-900 mb-1 tracking-tight">{{ $student->name }}</h3>
            <p class="text-sm text-slate-500 mb-8 font-medium uppercase tracking-wider">{{ $student->nis }} — <span
                    class="text-emerald-600">{{ $student->class }}</span></p>

            <div class="qr-wrapper">
                <div
                    style="background-color: #f0fdf4; border-radius: 1.5rem; position: absolute; inset: 0; opacity: 0.5; z-index: 0;">
                </div>
                <div style="position: relative; z-index: 10;">
                    {!! QrCode::size(256)->generate($student->qr_token) !!}
                </div>
            </div>

            <div class="status-alert">
                <div class="status-icon">
                    <svg class="w-5 h-5" fill="none" stroke="currentColor" viewBox="0 0 24 24">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M9 12l2 2 4-4m5.618-4.016A3.333 3.333 0 0118 6.667v10.666a3.333 3.333 0 01-3.333 3.333H9.333a3.333 3.333 0 01-3.333-3.333V6.667a3.333 3.333 0 013.333-3.333h4.667c.83 0 1.63.33 2.22.92z" />
                    </svg>
                </div>
                <div>
                    <p
                        style="color: #065f46; font-weight: 800; font-size: 0.75rem; text-transform: uppercase; letter-spacing: 0.05em; margin: 0 0 0.25rem 0;">
                        Sekali Pakai</p>
                    <p style="color: #059669; font-size: 11px; font-weight: 500; line-height: 1.4; margin: 0;">Kode QR ini
                        bersifat unik dan hanya bisa dipindai satu kali saja.</p>
                </div>
            </div>

            <div class="btn-group">
                <button onclick="window.location.reload()" class="btn-emerald">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        style="width: 1rem; height: 1rem;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M4 4v5h.582m15.356 2A8.001 8.001 0 004.582 9m0 0H9m11 11v-5h-.581m0 0a8.003 8.003 0 01-15.357-2m15.357 2H15" />
                    </svg>
                    Segarkan
                </button>
                <a href="{{ route('students.index') }}" class="btn-secondary">
                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                        style="width: 1rem; height: 1rem;">
                        <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                            d="M10 19l-7-7m0 0l7-7m-7 7h18" />
                    </svg>
                    Kembali
                </a>
            </div>
        </div>
    </div>
    </div>
    </div>
@endsection