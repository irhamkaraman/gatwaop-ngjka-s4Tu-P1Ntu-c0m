@extends('layouts.appLayout')

@section('title', 'Dashboard')

@push('styles')
    <style>
        .text-red-600 {
            color: #DC2626;
        }

        .text-yellow-600 {
            color: #F59E0B;
        }

        .text-green-600 {
            color: #22C55E;
        }

        .extension-card {
            background: linear-gradient(135deg, #462c2c, #705656);
            color: white;
            border-radius: 1rem;
            padding: 1.5rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05);
            transition: all 0.3s ease;
            margin-bottom: 1.5rem;
            /* Tambahkan jarak bawah */
            border: 1px solid rgba(255, 255, 255, 0.2);
        }

        .extension-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 15px 20px -5px rgba(0, 0, 0, 0.2);
        }

        .extension-card h3 {
            font-size: 1.25rem;
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .extension-card p {
            font-size: 0.95rem;
            opacity: 0.9;
            margin-bottom: 1rem;
        }

        .download-btn {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            background-color: rgba(255, 255, 255, 0.2);
            color: white;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            font-weight: 600;
            text-decoration: none;
            transition: all 0.2s ease;
            border: 1px solid rgba(255, 255, 255, 0.3);
        }

        .download-btn:hover {
            background-color: rgba(255, 255, 255, 0.3);
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.15);
        }

        .download-btn:active {
            transform: translateY(0);
        }

        .extension-version {
            font-size: 0.8rem;
            opacity: 0.85;
            display: block;
            margin-top: 0.25rem;
        }

        .no-extension-message {
            font-style: italic;
            opacity: 0.7;
        }
    </style>
@endpush


@push('scripts')
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>
    <script>
        function openInfoModal(id, title, content, type) {
            // Map type to SweetAlert2 icon
            let swalIcon = 'info';
            switch (type) {
                case 'info':
                    swalIcon = 'info';
                    break;
                case 'warning':
                    swalIcon = 'warning';
                    break;
                case 'error':
                    swalIcon = 'error';
                    break;
                case 'success':
                    swalIcon = 'success';
                    break;
                default:
                    swalIcon = 'info';
            }

            // Format content to handle line breaks
            const formattedContent = content.replace(/\\n/g, '<br>');

            // Show SweetAlert2 modal
            Swal.fire({
                title: title,
                html: `<div class="text-gray-700 leading-relaxed text-left">${formattedContent}</div>`,
                icon: swalIcon,
                confirmButtonText: 'Tutup',
                confirmButtonColor: '#6B7280',
                width: '600px',
                padding: '2rem',
                showClass: {
                    popup: 'animate__animated animate__fadeInDown animate__faster'
                },
                hideClass: {
                    popup: 'animate__animated animate__fadeOutUp animate__faster'
                },
                customClass: {
                    popup: 'rounded-xl shadow-2xl',
                    title: 'text-xl font-bold text-gray-900 mb-4',
                    htmlContainer: 'text-base text-gray-700',
                    confirmButton: 'px-6 py-3 rounded-lg font-medium transition-all duration-200 hover:shadow-lg'
                },
                backdrop: `
                rgba(0,0,0,0.4)
                url("data:image/svg+xml,%3csvg width='60' height='60' viewBox='0 0 60 60' xmlns='http://www.w3.org/2000/svg'%3e%3cg fill='none' fill-rule='evenodd'%3e%3cg fill='%23ffffff' fill-opacity='0.05'%3e%3ccircle cx='30' cy='30' r='4'/%3e%3c/g%3e%3c/g%3e%3c/svg%3e")
                center/100px 100px
            `,
                buttonsStyling: false
            });
        }

        // === EXTENSION AUTHENTICATION BRIDGE ===
        // Simpan informasi user untuk akses ekstensi
        document.addEventListener('DOMContentLoaded', function() {
            try {
                // Data user dari server dengan struktur yang konsisten untuk ekstensi
                const userData = {
                    id: {{ $user->id }},
                    user_id: {{ $user->id }}, // Alias untuk konsistensi dengan backend
                    email: '{{ $user->email }}',
                    name: '{{ $user->name }}',
                    role: '{{ $user->role }}',
                    subscription_status: '{{ $user->subscription_status ?? 'inactive' }}',
                    subscription_active: {{ $user->isSubscriptionActive() ? 'true' : 'false' }},
                    subscription_plan: '{{ $user->subscription_plan ?? 'none' }}',
                    subscription_expires_at: '{{ $user->subscription_expires_at ?? null }}',
                    login_timestamp: new Date().getTime(),
                    session_key: '{{ session()->getId() }}',
                    session_token: '{{ csrf_token() }}',
                    timestamp: Date.now()
                };

                // Validasi data sebelum disimpan
                if (!userData.id || !userData.email) {
                    console.error('❌ Data user tidak lengkap');
                    return;
                }

                // Simpan ke localStorage untuk akses ekstensi
                localStorage.setItem('satu_pintu_user_auth', JSON.stringify(userData));

                // Simpan juga ke sessionStorage sebagai backup
                sessionStorage.setItem('satu_pintu_user_auth', JSON.stringify(userData));

                // Set flag bahwa user sudah login
                localStorage.setItem('satu_pintu_logged_in', 'true');
                sessionStorage.setItem('satu_pintu_logged_in', 'true');

                // Broadcast event untuk ekstensi yang mungkin sedang listening
                window.dispatchEvent(new CustomEvent('satuPintuUserLogin', {
                    detail: userData
                }));

                // Event tambahan untuk kompatibilitas dengan versi lama
                window.dispatchEvent(new CustomEvent('extensionUserLogin', {
                    detail: userData
                }));

                console.log('✅ Data autentikasi user berhasil disimpan untuk akses ekstensi');
                console.log('📋 Data yang disimpan:', userData);

            } catch (error) {
                console.error('❌ Gagal menyimpan data autentikasi:', error);
            }
        });

        // Cleanup saat logout (jika ada tombol logout di halaman ini)
        function handleLogout() {
            try {
                // Hapus data user dari storage
                localStorage.removeItem('satu_pintu_user_auth');
                localStorage.removeItem('satu_pintu_logged_in');
                localStorage.removeItem('extension_user_auth');
                localStorage.removeItem('extension_logged_in');
                sessionStorage.removeItem('satu_pintu_user_auth');
                sessionStorage.removeItem('satu_pintu_logged_in');
                sessionStorage.removeItem('extension_user_auth');
                sessionStorage.removeItem('extension_logged_in');

                // Broadcast logout event untuk ekstensi
                window.dispatchEvent(new CustomEvent('satuPintuUserLogout'));
                window.dispatchEvent(new CustomEvent('extensionUserLogout'));

                console.log('✅ Data autentikasi user berhasil dibersihkan');
            } catch (error) {
                console.error('❌ Gagal membersihkan data autentikasi:', error);
            }
        }

        // Attach logout handler ke tombol logout jika ada
        const logoutButton = document.querySelector('form[action*="logout"] button[type="submit"]');
        if (logoutButton) {
            logoutButton.addEventListener('click', handleLogout);
        }

        // Auto show warning if subscription is near expiry
        document.addEventListener('DOMContentLoaded', function() {
            @if ($showWarning)
                setTimeout(() => {
                    Swal.fire({
                        title: 'Peringatan Masa Aktif!',
                        html: `
                        <div class="text-center">
                            <p class="text-lg mb-4">Akun Anda akan berakhir dalam</p>
                            <div class="bg-red-100 text-red-800 text-2xl font-bold py-3 px-6 rounded-lg mb-4">
                                {{ $daysLeft }} hari
                            </div>
                            <p class="text-gray-600 mb-4">Segera lakukan pembayaran untuk perpanjangan akun Anda.</p>
                        </div>
                    `,
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Perpanjang Sekarang',
                        cancelButtonText: 'Nanti',
                        confirmButtonColor: '#EF4444'
                    }).then((result) => {
                        if (result.isConfirmed) {
                            window.location.href = '{{ route('payment.index') }}';
                        }
                    });
                }, 2000);
            @endif
        });

        // --- PERUBAHAN: Pemeriksaan Versi Ekstensi via localStorage ---
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsi untuk memeriksa versi ekstensi dan memicu notifikasi jika ada update
            function checkForExtensionUpdate() {
                // 1. Dapatkan versi terbaru dari server (dikirim dari Blade)
                const latestVersionFromServer = "{{ $latestExtension->version ?? '0.0.0' }}";

                // Pastikan versi dari server valid
                if (!latestVersionFromServer || latestVersionFromServer === '0.0.0') {
                    console.log('[DASHBOARD] Versi ekstensi terbaru tidak tersedia dari server.');
                    return;
                }

                console.log('[DASHBOARD] Versi terbaru dari server:', latestVersionFromServer);

                // 2. Dapatkan versi yang terakhir diketahui oleh website dari localStorage
                const LOCAL_STORAGE_KEY = 'satupintu_extension_known_version';
                let knownVersion = localStorage.getItem(LOCAL_STORAGE_KEY);

                console.log('[DASHBOARD] Versi ekstensi yang diketahui website (dari localStorage):', knownVersion);

                // 3. Bandingkan versi
                if (knownVersion !== latestVersionFromServer) {
                    // Versi berbeda -> Ada update atau pertama kali kunjung
                    console.log('[DASHBOARD] Versi ekstensi berubah atau pertama kali. Menampilkan notifikasi...');

                    // 4. Tampilkan SweetAlert2
                    Swal.fire({
                        title: 'Update Ekstensi Tersedia!',
                        html: `
                    <p>Versi terbaru ekstensi browser Satu Pintu adalah <strong>${latestVersionFromServer}</strong>.</p>
                    <p class="mt-3">Silakan unduh dan pasang versi terbaru untuk mendapatkan fitur dan perbaikan terkini.</p>
                    `,
                        icon: 'info',
                        confirmButtonText: 'Mengerti',
                        confirmButtonColor: '#DB2777', // Warna aksen pink
                        allowOutsideClick: false, // Pengguna harus mengklik tombol
                        allowEscapeKey: false, // Pengguna harus mengklik tombol
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // 5. Setelah pengguna mengklik "Mengerti", simpan versi terbaru ke localStorage
                            // Ini menandai bahwa pengguna sudah diberi tahu tentang versi ini.
                            try {
                                localStorage.setItem(LOCAL_STORAGE_KEY, latestVersionFromServer);
                                console.log('[DASHBOARD] Versi ekstensi terbaru disimpan ke localStorage:',
                                    latestVersionFromServer);
                            } catch (e) {
                                console.error('[DASHBOARD] Gagal menyimpan versi ke localStorage:', e);
                                // Jika gagal simpan, tidak apa-apa, notifikasi akan muncul lagi
                            }
                        }
                    });

                } else {
                    // Versi sama -> Tidak ada perubahan
                    console.log('[DASHBOARD] Versi ekstensi sudah yang terbaru (berdasarkan localStorage).');
                }
            }

            // Jalankan pengecekan setelah DOM siap
            // Kita bisa tambahkan sedikit jeda jika perlu
            setTimeout(checkForExtensionUpdate, 1000); // Tunggu 1 detik

        });
        // --- AKHIR PERUBAHAN ---
    </script>
@endpush

@section('content')
    <section class="bg-darkPink-900 relative py-28 md:py-28" style="min-height: 100vh;">
        <div class="absolute top-0 left-0 w-full h-full"><img class="w-full h-full object-cover"
                src="{{ asset('assets/img/lines-dashboard.svg') }}" alt="" /></div>
        <div class="container mx-auto px-4">
            <div class="mx-auto relative z-10">
                <div class="p-4 md:p-6 rounded-lg mb-8">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-4 md:gap-0">
                        <h2 class="text-white text-xl md:text-2xl lg:text-3xl font-bold text-center md:text-left">
                            Selamat Datang, {{ auth()->user()->name }}
                        </h2>
                        <form action="{{ route('logout') }}" method="GET" class="m-0">
                            <button type="submit"
                                class="bg-red-600 hover:bg-red-700 text-white px-4 py-2 md:px-6 md:py-3 rounded-lg font-semibold transition-all duration-300 flex items-center gap-2 shadow-md">
                                <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                    stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                    <path d="M9 21H5a2 2 0 0 1-2-2V5a2 2 0 0 1 2-2h4"></path>
                                    <polyline points="16 17 21 12 16 7"></polyline>
                                    <line x1="21" y1="12" x2="9" y2="12"></line>
                                </svg>
                                <span class="hidden md:inline">Logout</span>
                            </button>
                        </form>
                    </div>
                </div>

                @if ($latestExtension)
                    <div class="max-w-3xl mx-auto">
                        <div class="extension-card">
                            <h3>
                                Ekstensi Browser
                            </h3>
                            <p>Unduh dan pasang ekstensi browser kami untuk akses cepat ke aplikasi premium Anda.</p>
                            <div style="display: flex; flex-direction: row; gap: 1rem; align-items: center;">
                                <a href="{{ Storage::url($latestExtension->file_path) }}" target="_blank" download
                                    class="download-btn">
                                    Unduh Ekstensi (v{{ $latestExtension->version }})
                                </a>
                                <a href="{{ Storage::url($latestExtension->file_guide) }}" target="_blank"
                                    class="download-btn">
                                    Panduan Instalasi
                                </a>
                            </div>
                            <span class="extension-version">Versi terbaru: {{ $latestExtension->version }} -
                                {{ $latestExtension->description ?? 'Ekstensi resmi Satu Pintu' }}</span>
                        </div>
                    </div>
                @else
                    <div class="max-w-3xl mx-auto mb-6">
                        <div class="extension-card text-center">
                            <p class="no-extension-message">Ekstensi browser belum tersedia untuk diunduh saat ini. Silakan
                                pilih paket langganan Anda untuk mendapatkan akses ekstensi.</p>
                        </div>
                    </div>
                @endif

                @if ($showWarning)
                    <div style="max-width: 48rem; margin-left: auto; margin-right: auto; margin-bottom: 1.5rem;">
                        <div
                            style="background: linear-gradient(to right, #ff7e5f, #feb47b); color: white; border-radius: 0.75rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); padding: 1rem; display: flex; flex-direction: column; align-items: center; justify-content: space-between; gap: 1rem; border: 1px solid rgba(255, 255, 255, 0.2);">
                            <div style="display: flex; align-items: flex-start; gap: 0.75rem;">
                                <div>
                                    <h3 style="font-weight: 700; font-size: 1.125rem;">Pembayaran Hampir Kadaluarsa!</h3>
                                    <p style="font-size: 0.875rem; opacity: 0.9;">Segera selesaikan pembayaran Anda untuk
                                        memperpanjang akses.</p>
                                </div>
                            </div>
                            <div style="width: 100%;">
                                <a href="{{ route('payment.index') }}" target="_blank"
                                    style="width: 100%; display: inline-flex; justify-content: center; align-items: center; padding: 0.5rem 1rem; background-color: rgba(255, 255, 255, 0.1); color: white; font-weight: 600; border-radius: 0.5rem; box-shadow: 0 1px 3px 0 rgba(0, 0, 0, 0.1); transition: all 200ms; outline: none; border: 1px solid rgba(255, 255, 255, 0.2);">
                                    Bayar Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                @endif

                <div class="flex flex-col gap-4 max-w-3xl mx-auto" style="gap: 1.5rem;">

                    <!-- Status Akun -->
                    <div class="rounded-2xl shadow-lg border-0 p-8 card-hover relative overflow-hidden"
                        style="background-color: rgba(0, 0, 0, 0.3); border-radius: 1rem; padding: 2rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); transition: transform 0.3s ease; margin-bottom: 0.5rem;">
                        <div class="flex items-center relative z-10"
                            style="display: flex; align-items: center; position: relative; z-index: 10;">
                            <div class="ml-6" style="margin-left: 1.5rem;">
                                <p class="text-sm font-medium text-white uppercase tracking-wide"
                                    style="font-size: 0.875rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Status Langganan</p>
                                <p class="text-2xl font-bold {{ auth()->user()->is_active ? 'text-green-600' : 'text-red-600' }} mt-1"
                                    style="font-size: 1.5rem; font-weight: 700; margin-top: 0.25rem;">
                                    @if (auth()->user()->subscription_status == 'active')
                                        Aktif
                                    @else
                                        Non-Aktif
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Role/Plan -->
                    <div class="rounded-2xl shadow-lg border-0 p-8 card-hover relative overflow-hidden"
                        style="background-color: rgba(0, 0, 0, 0.3); border-radius: 1rem; padding: 2rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); transition: transform 0.3s ease; margin-bottom: 0.5rem;">
                        <div class="flex items-center relative z-10"
                            style="display: flex; align-items: center; position: relative; z-index: 10;">

                            <div class="ml-6" style="margin-left: 1.5rem;">
                                <p class="text-sm font-medium text-white uppercase tracking-wide"
                                    style="font-size: 0.875rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Plan</p>
                                <p class="text-2xl font-bold text-blue-600 mt-1"
                                    style="font-size: 1.5rem; font-weight: 700; color: #2563EB; margin-top: 0.25rem;">
                                    {{ auth()->user()->subscription_plan ?? 'Tidak Ada' }}
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Status Pembayaran -->
                    <div class="rounded-2xl shadow-lg border-0 p-8 card-hover relative overflow-hidden"
                        style="background-color: rgba(0, 0, 0, 0.3); border-radius: 1rem; padding: 2rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); transition: transform 0.3s ease; margin-bottom: 0.5rem;">

                        <div class="flex items-center"
                            style="display: flex; align-items: center; position: relative; z-index: 10;">
                            <div class="ml-4" style="margin-left: 1rem;">
                                <p class="text-sm font-medium text-white uppercase tracking-wide"
                                    style="font-size: 0.875rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Status Pembayaran</p>
                                <p class="text-lg font-semibold
                                @if (auth()->user()->payment_status === 'paid') text-green-600
                                @elseif(auth()->user()->payment_status === 'pending') text-yellow-600
                                @else text-red-600 @endif capitalize"
                                    style="font-size: 1.5rem; font-weight: 700; text-transform: capitalize;">
                                    @if (auth()->user()->payment_status === 'paid')
                                        Lunas
                                    @elseif(auth()->user()->payment_status === 'pending')
                                        Tidak Ada
                                    @else
                                        Belum Bayar
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>

                    <!-- Masa Berlaku -->
                    <div class="rounded-2xl shadow-lg border-0 p-8 card-hover relative overflow-hidden"
                        style="background-color: rgba(0, 0, 0, 0.3); border-radius: 1rem; padding: 2rem; box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.1), 0 4px 6px -2px rgba(0, 0, 0, 0.05); transition: transform 0.3s ease; margin-bottom: 0.5rem;">
                        <div class="flex items-center relative z-10"
                            style="display: flex; align-items: center; position: relative; z-index: 10;">

                            <div class="ml-6" style="margin-left: 1.5rem;">
                                <p class="text-sm font-medium text-white uppercase tracking-wide"
                                    style="font-size: 0.875rem; font-weight: 500; text-transform: uppercase; letter-spacing: 0.05em;">
                                    Masa Berlaku</p>
                                <p class="text-2xl font-bold text-purple-600 mt-1"
                                    style="font-size: 1.5rem; font-weight: 700; color: #7C3AED; margin-top: 0.25rem;">
                                    @if (auth()->user()->subscription_expires_at)
                                        @php
                                            $expiryDate = \Carbon\Carbon::parse(
                                                auth()->user()->subscription_expires_at,
                                            );
                                            $daysLeft = \Carbon\Carbon::now()
                                                ->startOfDay()
                                                ->diffInDays($expiryDate->startOfDay(), false);
                                        @endphp
                                        @if ($daysLeft < 7 && $daysLeft >= 0)
                                            {{ $daysLeft }} hari lagi
                                        @elseif($daysLeft < 0)
                                            Sudah Berakhir
                                        @else
                                            {{ $expiryDate->format('d/m/Y') }}
                                        @endif
                                    @else
                                        Tidak Ada
                                    @endif
                                </p>
                            </div>
                        </div>
                    </div>
                </div>

                {{-- Account Actions --}}
                <div class="flex flex-col gap-4 max-w-3xl mx-auto" style="gap: 1.5rem; margin-top: 2rem;">
                    <h2 class="text-2xl font-bold text-white mb-4"
                        style="font-size: 1.5rem; font-weight: 700; margin-bottom: 0.2rem;">
                        Aksi Akun</h2>
                    <div class="grid grid-cols-1 md:grid-cols-3 gap-4"
                        style="background: rgba(0, 0, 0, 0.5); padding: 1.5rem; border-radius: 1rem;">
                        <a href="{{ route('user.profile.edit') }}"
                            style="display: flex; align-items: center; justify-content: flex-start; gap: 0.5rem; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); backdrop-filter: blur(4px); border: 1px solid rgba(255, 255, 255, 0.1);"
                            onmouseover="this.style.background='rgba(0, 0, 0, 1)'; this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.background='rgba(0, 0, 0, 0.8)'; this.style.transform='translateY(0)'">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <path d="M20 21v-2a4 4 0 0 0-4-4H8a4 4 0 0 0-4 4v2"></path>
                                <circle cx="12" cy="7" r="4"></circle>
                            </svg>
                            <span style="font-size: 0.95rem;">Edit Profile</span>
                        </a>

                        <a href="{{ route('payment.index') }}"
                            style="display: flex; align-items: center; justify-content: flex-start; gap: 0.5rem; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); backdrop-filter: blur(4px); border: 1px solid rgba(255, 255, 255, 0.1);"
                            onmouseover="this.style.background='rgba(0, 0, 0, 1)'; this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.background='rgba(0, 0, 0, 0.8)'; this.style.transform='translateY(0)'">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <rect x="1" y="4" width="22" height="16" rx="2" ry="2"></rect>
                                <line x1="1" y1="10" x2="23" y2="10"></line>
                            </svg>
                            <span style="font-size: 0.95rem;">Pembelian</span>
                        </a>

                        <a href="{{ route('payment.history') }}"
                            style="display: flex; align-items: center; justify-content: flex-start; gap: 0.5rem; color: white; padding: 1rem 1.5rem; border-radius: 0.5rem; font-weight: 600; transition: all 0.3s ease; box-shadow: 0 4px 6px rgba(0, 0, 0, 0.1); backdrop-filter: blur(4px); border: 1px solid rgba(255, 255, 255, 0.1);"
                            onmouseover="this.style.background='rgba(0, 0, 0, 1)'; this.style.transform='translateY(-2px)'"
                            onmouseout="this.style.background='rgba(0, 0, 0, 0.8)'; this.style.transform='translateY(0)'">
                            <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" viewBox="0 0 24 24" fill="none"
                                stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round">
                                <circle cx="12" cy="12" r="10"></circle>
                                <polyline points="12 6 12 12 16 14"></polyline>
                            </svg>
                            <span style="font-size: 0.95rem;">Riwayat Pembelian</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>
@endsection
