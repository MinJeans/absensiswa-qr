@extends('layouts.app')

@section('title', 'Pindai Kode QR')

@section('content')
    <div class="max-w-5xl mx-auto flex flex-col lg:flex-row gap-8"
        style="max-width: 64rem; margin-left: auto; margin-right: auto; display: flex; flex-direction: column; gap: 2rem;">
        <!-- Scanner Section -->
        <div class="flex-1 order-2 lg:order-1" style="flex: 1 1 0%; order: 1;">
            <div class="bg-white rounded-3xl shadow-sm ring-1 ring-gray-900/5 overflow-hidden transition-all duration-300"
                style="background-color: white; border-radius: 1.5rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); border: 1px solid rgba(17, 24, 39, 0.05); overflow: hidden;">
                <div class="p-6 bg-slate-900 text-white flex items-center justify-between"
                    style="padding: 1.5rem; background-color: #0f172a; color: white; display: flex; align-items: center; justify-content: space-between;">
                    <div>
                        <h3 class="text-lg font-bold tracking-tight text-white"
                            style="font-size: 1.125rem; font-weight: 700; letter-spacing: -0.025em; color: white; margin: 0;">
                            Kamera Pemindai</h3>
                        <p class="text-sm text-slate-400"
                            style="font-size: 0.875rem; color: #94a3b8; margin: 0.25rem 0 0 0;">Arahkan kamera ke kode QR
                            siswa</p>
                    </div>
                    <div class="w-10 h-10 bg-indigo-500/20 rounded-xl flex items-center justify-center ring-1 ring-indigo-500/50 text-indigo-400"
                        style="width: 2.5rem; height: 2.5rem; background-color: rgba(99, 102, 241, 0.2); border-radius: 0.75rem; display: flex; align-items: center; justify-content: center; border: 1px solid rgba(99, 102, 241, 0.5); color: #818cf8;">
                        <svg class="w-5 h-5" width="20" height="20" fill="none" stroke="currentColor" viewBox="0 0 24 24"
                            style="width: 1.25rem; height: 1.25rem;">
                            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                d="M12 4v1m6 11h2m-6 0h-2v4m0-11v3m0 0h.01M12 12h4.01M16 20h4M4 12h4m12 0h.01M5 8h2a1 1 0 001-1V5a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1zm12 0h2a1 1 0 001-1V5a1 1 0 00-1-1h-2a1 1 0 00-1 1v2a1 1 0 001 1zM5 20h2a1 1 0 001-1v-2a1 1 0 00-1-1H5a1 1 0 00-1 1v2a1 1 0 001 1z">
                            </path>
                        </svg>
                    </div>
                </div>

                <div class="relative bg-black min-h-[400px] flex items-center justify-center overflow-hidden group"
                    style="position: relative; background-color: black; min-height: 400px; display: flex; align-items: center; justify-content: center; overflow: hidden;">
                    <div id="reader" class="w-full h-full absolute inset-0 object-cover"
                        style="width: 100%; height: 100%; position: absolute; top: 0; right: 0; bottom: 0; left: 0;"></div>

                    <!-- Viewfinder -->
                    <div class="absolute inset-0 z-10 pointer-events-none flex items-center justify-center"
                        style="position: absolute; top: 0; right: 0; bottom: 0; left: 0; z-index: 10; pointer-events: none; display: flex; align-items: center; justify-content: center;">
                        <div class="relative w-64 h-64 border-2 border-indigo-500/30 rounded-3xl backdrop-blur-[1px]"
                            style="position: relative; width: 16rem; height: 16rem; border: 2px solid rgba(99, 102, 241, 0.3); border-radius: 1.5rem;">
                            <!-- Corners -->
                            <div class="absolute -top-1 -left-1 w-8 h-8 border-t-4 border-l-4 border-indigo-500 rounded-tl-2xl"
                                style="position: absolute; top: -0.25rem; left: -0.25rem; width: 2rem; height: 2rem; border-top: 4px solid #6366f1; border-left: 4px solid #6366f1; border-radius: 1rem 0 0 0;">
                            </div>
                            <div class="absolute -top-1 -right-1 w-8 h-8 border-t-4 border-r-4 border-indigo-500 rounded-tr-2xl"
                                style="position: absolute; top: -0.25rem; right: -0.25rem; width: 2rem; height: 2rem; border-top: 4px solid #6366f1; border-right: 4px solid #6366f1; border-radius: 0 1rem 0 0;">
                            </div>
                            <div class="absolute -bottom-1 -left-1 w-8 h-8 border-b-4 border-l-4 border-indigo-500 rounded-bl-2xl"
                                style="position: absolute; bottom: -0.25rem; left: -0.25rem; width: 2rem; height: 2rem; border-bottom: 4px solid #6366f1; border-left: 4px solid #6366f1; border-radius: 0 0 0 1rem;">
                            </div>
                            <div class="absolute -bottom-1 -right-1 w-8 h-8 border-b-4 border-r-4 border-indigo-500 rounded-br-2xl"
                                style="position: absolute; bottom: -0.25rem; right: -0.25rem; width: 2rem; height: 2rem; border-bottom: 4px solid #6366f1; border-right: 4px solid #6366f1; border-radius: 0 0 1rem 0;">
                            </div>

                            <!-- Scanner Line -->
                            <div class="absolute top-0 left-0 w-full h-0.5 bg-indigo-400 shadow-[0_0_15px_rgba(99,102,241,0.8)] animate-scan opacity-80"
                                style="position: absolute; top: 0; left: 0; width: 100%; height: 2px; background-color: #818cf8; box-shadow: 0 0 15px rgba(99, 102, 241, 0.8); opacity: 0.8; animation: scan 2s linear infinite;">
                            </div>
                        </div>
                    </div>

                    <div id="loadingMessage"
                        class="absolute inset-0 flex items-center justify-center text-white z-20 bg-slate-900/90"
                        style="position: absolute; top: 0; right: 0; bottom: 0; left: 0; display: flex; align-items: center; justify-content: center; color: white; z-index: 20; background-color: rgba(15, 23, 42, 0.9);">
                        <div class="flex flex-col items-center"
                            style="display: flex; flex-direction: column; align-items: center;">
                            <div class="animate-spin rounded-full h-10 w-10 border-b-2 border-indigo-500 mb-4"
                                style="height: 2.5rem; width: 2.5rem; border-radius: 9999px; border-bottom: 2px solid #6366f1; margin-bottom: 1rem; animation: spin 1s linear infinite;">
                            </div>
                            <p class="font-medium text-slate-300" style="font-weight: 500; color: #cbd5e1; margin: 0;">
                                Mengaktifkan Kamera...</p>
                        </div>
                    </div>
                </div>

                <div class="p-8 text-center bg-white border-t border-gray-100"
                    style="padding: 2rem; text-align: center; background-color: white; border-top: 1px solid #f3f4f6;">
                    <div id="scanResult" class="hidden transform transition-all duration-300" style="display: none;">
                        <div class="inline-flex items-center p-4 mb-4 text-sm text-green-800 rounded-2xl bg-green-50 ring-1 ring-green-200"
                            role="alert"
                            style="display: inline-flex; align-items: center; padding: 1rem; margin-bottom: 1rem; font-size: 0.875rem; color: #166534; border-radius: 1rem; background-color: #f0fdf4; border: 1px solid #bbf7d0;">
                            <svg class="flex-shrink-0 inline w-5 h-5 mr-3" width="20" height="20" fill="currentColor"
                                viewBox="0 0 20 20"
                                style="flex-shrink: 0; display: inline; width: 1.25rem; height: 1.25rem; margin-right: 0.75rem;">
                                <path fill-rule="evenodd"
                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zm3.707-9.293a1 1 0 00-1.414-1.414L9 10.586 7.707 9.293a1 1 0 00-1.414 1.414l2 2a1 1 0 001.414 0l4-4z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="sr-only">Success</span>
                            <div style="text-align: left;">
                                <span class="font-bold block text-base" id="studentName"
                                    style="font-weight: 700; display: block; font-size: 1rem;">Siswa Terdeteksi</span>
                                <span id="scanMessage" class="font-medium" style="font-weight: 500;">Kehadiran berhasil
                                    dicatat.</span>
                            </div>
                        </div>
                    </div>

                    <div id="scanError" class="hidden transform transition-all duration-300" style="display: none;">
                        <div class="inline-flex items-center p-4 mb-4 text-sm text-red-800 rounded-2xl bg-red-50 ring-1 ring-red-200"
                            role="alert"
                            style="display: inline-flex; align-items: center; padding: 1rem; margin-bottom: 1rem; font-size: 0.875rem; color: #991b1b; border-radius: 1rem; background-color: #fef2f2; border: 1px solid #fecaca;">
                            <svg class="flex-shrink-0 inline w-5 h-5 mr-3" width="20" height="20" fill="currentColor"
                                viewBox="0 0 20 20"
                                style="flex-shrink: 0; display: inline; width: 1.25rem; height: 1.25rem; margin-right: 0.75rem;">
                                <path fill-rule="evenodd"
                                    d="M18 10a8 8 0 11-16 0 8 8 0 0116 0zm-7 4a1 1 0 11-2 0 1 1 0 012 0zm-1-9a1 1 0 00-1 1v4a1 1 0 102 0V6a1 1 0 00-1-1z"
                                    clip-rule="evenodd"></path>
                            </svg>
                            <span class="sr-only">Error</span>
                            <div style="text-align: left;">
                                <span class="font-bold block text-base"
                                    style="font-weight: 700; display: block; font-size: 1rem;">Gagal Memindai</span>
                                <span id="errorMessage" class="font-medium" style="font-weight: 500;">Kode QR tidak
                                    valid.</span>
                            </div>
                        </div>
                    </div>

                    <p id="idleText"
                        class="text-slate-400 font-semibold text-xs tracking-widest uppercase animate-pulse mt-2"
                        style="color: #94a3b8; font-weight: 600; font-size: 0.75rem; letter-spacing: 0.1em; text-transform: uppercase; margin-top: 0.5rem;">
                        Menunggu Kode QR...
                    </p>
                </div>
            </div>
        </div>

        <!-- Instructions Section -->
        <div class="w-full lg:w-80 order-1 lg:order-2" style="width: 20rem; order: 2;">
            <div class="bg-white rounded-3xl shadow-sm ring-1 ring-gray-900/5 p-6 space-y-6 sticky top-24"
                style="background-color: white; border-radius: 1.5rem; box-shadow: 0 1px 2px 0 rgba(0, 0, 0, 0.05); border: 1px solid rgba(17, 24, 39, 0.05); padding: 1.5rem; position: sticky; top: 6rem;">
                <div>
                    <h4 class="font-bold text-gray-900 text-lg mb-2"
                        style="font-weight: 700; color: #111827; font-size: 1.125rem; margin: 0 0 0.5rem 0;">Panduan</h4>
                    <div class="h-1 w-10 bg-indigo-500 rounded-full mb-6"
                        style="height: 0.25rem; width: 2.5rem; background-color: #6366f1; border-radius: 9999px; margin-bottom: 1.5rem;">
                    </div>
                    <ul class="space-y-5"
                        style="list-style: none; padding: 0; margin: 0; display: flex; flex-direction: column; gap: 1.25rem;">
                        <li class="flex items-start space-x-3 text-sm text-gray-600 leading-relaxed"
                            style="display: flex; align-items: flex-start; gap: 0.75rem; font-size: 0.875rem; color: #4b5563; line-height: 1.625;">
                            <span
                                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-indigo-200 bg-indigo-50 text-[10px] font-bold text-indigo-600"
                                style="display: flex; height: 1.5rem; width: 1.5rem; flex-shrink: 0; align-items: center; justify-content: center; border-radius: 0.5rem; border: 1px solid #c7d2fe; background-color: #eef2ff; font-size: 10px; font-weight: 700; color: #4f46e5;">1</span>
                            <span class="font-medium" style="font-weight: 500;">Izinkan akses kamera pada browser Anda saat
                                diminta.</span>
                        </li>
                        <li class="flex items-start space-x-3 text-sm text-gray-600 leading-relaxed"
                            style="display: flex; align-items: flex-start; gap: 0.75rem; font-size: 0.875rem; color: #4b5563; line-height: 1.625;">
                            <span
                                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-indigo-200 bg-indigo-50 text-[10px] font-bold text-indigo-600"
                                style="display: flex; height: 1.5rem; width: 1.5rem; flex-shrink: 0; align-items: center; justify-content: center; border-radius: 0.5rem; border: 1px solid #c7d2fe; background-color: #eef2ff; font-size: 10px; font-weight: 700; color: #4f46e5;">2</span>
                            <span class="font-medium" style="font-weight: 500;">Pastikan kode QR siswa terlihat jelas dan
                                cukup cahaya.</span>
                        </li>
                        <li class="flex items-start space-x-3 text-sm text-gray-600 leading-relaxed"
                            style="display: flex; align-items: flex-start; gap: 0.75rem; font-size: 0.875rem; color: #4b5563; line-height: 1.625;">
                            <span
                                class="flex h-6 w-6 shrink-0 items-center justify-center rounded-lg border border-indigo-200 bg-indigo-50 text-[10px] font-bold text-indigo-600"
                                style="display: flex; height: 1.5rem; width: 1.5rem; flex-shrink: 0; align-items: center; justify-content: center; border-radius: 0.5rem; border: 1px solid #c7d2fe; background-color: #eef2ff; font-size: 10px; font-weight: 700; color: #4f46e5;">3</span>
                            <span class="font-medium" style="font-weight: 500;">Arahkan kode QR ke dalam kotak area
                                pemindaian.</span>
                        </li>
                    </ul>
                </div>

                <div class="pt-6 border-t border-gray-100" style="padding-top: 1.5rem; border-top: 1px solid #f3f4f6;">
                    <div class="flex items-center justify-between text-xs"
                        style="display: flex; align-items: center; justify-content: space-between; font-size: 0.75rem;">
                        <span class="text-gray-400 font-medium" style="color: #9ca3af; font-weight: 500;">Status
                            Sistem</span>
                        <div class="flex items-center space-x-2 bg-emerald-50 px-2 py-1 rounded-md ring-1 ring-emerald-100"
                            style="display: flex; align-items: center; gap: 0.5rem; background-color: #ecfdf5; padding: 0.25rem 0.5rem; border-radius: 0.375rem; border: 1px solid #d1fae5;">
                            <span class="relative flex h-2 w-2"
                                style="position: relative; display: flex; height: 0.5rem; width: 0.5rem;">
                                <span
                                    class="animate-ping absolute inline-flex h-full w-full rounded-full bg-emerald-400 opacity-75"
                                    style="position: absolute; display: inline-flex; height: 100%; width: 100%; border-radius: 9999px; background-color: #34d399; opacity: 0.75; animation: ping 1s cubic-bezier(0, 0, 0.2, 1) infinite;"></span>
                                <span class="relative inline-flex rounded-full h-2 w-2 bg-emerald-500"
                                    style="position: relative; display: inline-flex; border-radius: 9999px; height: 0.5rem; width: 0.5rem; background-color: #10b981;"></span>
                            </span>
                            <span class="font-bold text-emerald-700" style="font-weight: 700; color: #047857;">Online</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    @push('scripts')
        <script src="https://unpkg.com/html5-qrcode" type="text/javascript"></script>
        <script>
            function onScanSuccess(decodedText, decodedResult) {
                if (window.isScanning) return;
                window.isScanning = true;

                document.getElementById('idleText').classList.add('hidden');

                // Play beep sound (optional, nice UX touch)
                // let audio = new Audio('beep.mp3'); audio.play();

                fetch("{{ route('attendance.store') }}", {
                    method: "POST",
                    headers: {
                        "Content-Type": "application/json",
                        "X-CSRF-TOKEN": "{{ csrf_token() }}"
                    },
                    body: JSON.stringify({
                        qr_token: decodedText
                    })
                })
                    .then(response => response.json())
                    .then(data => {
                        if (data.status === 'success') {
                            const resultEl = document.getElementById('scanResult');
                            resultEl.classList.remove('hidden');
                            document.getElementById('scanError').classList.add('hidden');

                            document.getElementById('studentName').innerText = data.student.name;
                            document.getElementById('scanMessage').innerText = data.message;

                            setTimeout(() => {
                                resultEl.classList.add('hidden');
                                document.getElementById('idleText').classList.remove('hidden');
                                window.isScanning = false;
                            }, 2500);
                        } else {
                            throw new Error(data.message);
                        }
                    })
                    .catch(error => {
                        console.error('Error:', error);
                        const errorEl = document.getElementById('scanError');
                        errorEl.classList.remove('hidden');
                        document.getElementById('scanResult').classList.add('hidden');
                        document.getElementById('errorMessage').innerText = error.message || "Gagal memproses data.";

                        setTimeout(() => {
                            errorEl.classList.add('hidden');
                            document.getElementById('idleText').classList.remove('hidden');
                            window.isScanning = false;
                        }, 2500);
                    });
            }

            function onScanFailure(error) {
                // Ignore scanning failures mostly to keep logs clean
            }

            // Initialize scanner with slightly better config
            let html5QrcodeScanner = new Html5QrcodeScanner(
                "reader",
                {
                    fps: 10,
                    qrbox: { width: 280, height: 280 },
                    aspectRatio: 1.0
                },
                                /* verbose= */ false
            );

            // Hide custom loader when camera starts (library usually clears container content)
            // But we can hook into render promise if needed.
            html5QrcodeScanner.render(onScanSuccess, onScanFailure);

            // Fallback to hide loader after a short delay if library doesn't wipe it immediately
            setTimeout(() => {
                document.getElementById('loadingMessage').style.display = 'none';
            }, 1000);

        </script>
        <style>
            /* Hide the library's built-in start/stop buttons if you want a cleaner UI, 
                               or style them to match. For now we keep them but style the container */
            #reader__dashboard_section_csr span {
                display: none !important;
            }

            #reader__dashboard_section_swaplink {
                display: none !important;
            }

            #reader__dashboard_section_csr button {
                background-color: #4f46e5;
                color: white;
                font-weight: 600;
                padding: 0.5rem 1rem;
                border-radius: 0.5rem;
                border: none;
                margin-top: 1rem;
                cursor: pointer;
            }

            #reader video {
                object-fit: cover;
                border-radius: 1.5rem;
            }

            /* Keyframe animations for fallback */
            @keyframes spin {
                from {
                    transform: rotate(0deg);
                }

                to {
                    transform: rotate(360deg);
                }
            }

            @keyframes scan {
                0% {
                    top: 0;
                }

                100% {
                    top: 100%;
                }
            }

            @keyframes ping {

                75%,
                100% {
                    transform: scale(2);
                    opacity: 0;
                }
            }

            @keyframes pulse {

                0%,
                100% {
                    opacity: 1;
                }

                50% {
                    opacity: 0.5;
                }
            }

            .animate-pulse {
                animation: pulse 2s cubic-bezier(0.4, 0, 0.6, 1) infinite;
            }
        </style>
    @endpush
@endsection