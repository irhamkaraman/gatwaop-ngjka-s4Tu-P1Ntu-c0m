@php
    $communitySetting = \App\Models\CommunitySetting::first();
    // Memeriksa pembaruan banner navbar
    $bannerHash =
        $communitySetting && $communitySetting->navbar_banner_enabled ? md5($communitySetting->navbar_banner_text) : '';
@endphp

<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">

<head>
    <title>@yield('title') - {{ config('app.name') }}</title>

    <meta charset="utf-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1, shrink-to-fit=no" />
    <link rel="preconnect" href="https://fonts.gstatic.com" />
    <link href="template-assets/fonts/fonts.css" rel="stylesheet" />
    <link rel="stylesheet" href="{{ asset('assets/css/tailwind/tailwind.min.css') }}" />
    <link rel="icon" type="image/png" sizes="32x32" href="{{ asset('assets/img/logo_satu_pintu.png') }}" />
    
    <script src="https://cdn.jsdelivr.net/npm/alpinejs@3.13.3/dist/cdn.min.js" defer="defer"></script>
    <script src="https://cdn.jsdelivr.net/npm/sweetalert2@11"></script>

    <!-- Custom CSS Styles -->
    @stack('styles')

    <!-- SEO Meta Tags -->
    <meta name="description" content="@yield('description')">
    <meta name="keywords" content="@yield('keywords')">
    @stack('seo')
</head>

<body class="antialiased bg-body text-body font-body">
    <div>
        <!-- Navbar Banner dengan Tombol Tutup -->
        <div id="navbarBannerContainer" style="display: none;"> {{-- Awalnya disembunyikan, ditampilkan via JS --}}
            @if ($communitySetting && $communitySetting->navbar_banner_enabled)
                <div id="navbarBanner" style="position: relative;" data-banner-hash="{{ $bannerHash }}">
                    <div
                        style="margin-bottom: 0; padding: 0.75rem 0.5rem; background-color: #FCE7F3; color: #9D174D; text-align: center;">
                        {!! $communitySetting->navbar_banner_text !!}
                    </div>
                    <button id="closeNavbarBanner"
                        style="position: absolute; right: 0.5rem; top: 50%; transform: translateY(-50%); color: #9D174D; cursor: pointer;"
                        aria-label="Tutup banner">
                        <svg xmlns="http://www.w3.org/2000/svg" style="height: 1.25rem; width: 1.25rem;"
                            viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd"
                                d="M4.293 4.293a1 1 0 011.414 0L10 8.586l4.293-4.293a1 1 0 111.414 1.414L11.414 10l4.293 4.293a1 1 0 01-1.414 1.414L10 11.414l-4.293 4.293a1 1 0 01-1.414-1.414L8.586 10 4.293 5.707a1 1 0 010-1.414z"
                                clip-rule="evenodd" />
                        </svg>
                    </button>
                </div>
            @endif
        </div>
        @include('components.navbar.navbarItems')

        @yield('content')

        @include('components.footer.footerItems')

        @stack('scripts')

        <script>
            // SweetAlert2 Flash Messages Handler
            document.addEventListener('DOMContentLoaded', function() {
                // --- Logika Banner Navbar ---
                const bannerContainer = document.getElementById('navbarBannerContainer');
                const bannerElement = document.getElementById('navbarBanner');
                const closeButton = document.getElementById('closeNavbarBanner');

                // Pastikan elemen banner ada
                if (bannerElement && bannerContainer) {
                    const bannerHash = bannerElement.getAttribute('data-banner-hash');
                    const BANNER_LS_KEY = 'satupintu_navbar_banner_dismissed_hash'; // Key untuk localStorage

                    // 1. Periksa apakah banner pernah ditutup sebelumnya
                    const dismissedHash = localStorage.getItem(BANNER_LS_KEY);

                    // 2. Periksa apakah ada "pembaruan" (teks banner berubah)
                    const isBannerUpdated = dismissedHash !== bannerHash;

                    // 3. Tampilkan banner jika belum ditutup ATAU ada pembaruan
                    if (!dismissedHash || isBannerUpdated) {
                        bannerContainer.style.display = 'block'; // Tampilkan banner
                    }

                    // 4. Tambahkan event listener untuk tombol tutup
                    if (closeButton) {
                        closeButton.addEventListener('click', function() {
                            // Sembunyikan banner secara visual
                            bannerContainer.style.display = 'none';

                            // Simpan hash banner saat ini ke localStorage
                            // Ini menandai bahwa banner dengan teks ini sudah dilihat/ditutup
                            if (bannerHash) {
                                try {
                                    localStorage.setItem(BANNER_LS_KEY, bannerHash);
                                    console.log('[LAYOUT] Banner navbar disembunyikan dan hash disimpan:',
                                        bannerHash);
                                } catch (e) {
                                    console.error('[LAYOUT] Gagal menyimpan status banner ke localStorage:', e);
                                    // Jika gagal simpan (misal quota penuh), banner akan muncul lagi saat reload
                                }
                            }
                        });
                    }
                } else {
                    console.log('[LAYOUT] Banner navbar tidak ditemukan atau dinonaktifkan.');
                }

                // Handle Laravel flash messages
                @if (session('success'))
                    Swal.fire({
                        icon: 'success',
                        title: 'Berhasil!',
                        text: '{{ session('success') }}',
                        confirmButtonColor: '#ec4899',
                        confirmButtonText: 'OK'
                    });
                @endif

                @if (session('error'))
                    Swal.fire({
                        icon: 'error',
                        title: 'Oops...',
                        text: '{{ session('error') }}',
                        confirmButtonColor: '#ec4899',
                        confirmButtonText: 'OK'
                    });
                @endif

                @if (session('warning'))
                    Swal.fire({
                        icon: 'warning',
                        title: 'Peringatan!',
                        text: '{{ session('warning') }}',
                        confirmButtonColor: '#ec4899',
                        confirmButtonText: 'OK'
                    });
                @endif

                @if (session('info'))
                    Swal.fire({
                        icon: 'info',
                        title: 'Informasi',
                        text: '{{ session('info') }}',
                        confirmButtonColor: '#ec4899',
                        confirmButtonText: 'OK'
                    });
                @endif

                // Handle validation errors
                @if ($errors->any())
                    Swal.fire({
                        icon: 'error',
                        title: 'Terjadi Kesalahan',
                        html: '<ul class="text-left">@foreach ($errors->all() as $error)<li>{{ $error }}</li>@endforeach</ul>',
                        confirmButtonColor: '#ec4899',
                        confirmButtonText: 'OK'
                    });
                @endif
            });

            // Global function for custom alerts
            function showAlert(type, title, message) {
                Swal.fire({
                    icon: type,
                    title: title,
                    text: message,
                    confirmButtonColor: '#ec4899',
                    confirmButtonText: 'OK'
                });
            }

            // Global function for confirmation dialogs
            function showConfirm(title, message, callback) {
                Swal.fire({
                    title: title,
                    text: message,
                    icon: 'warning',
                    showCancelButton: true,
                    confirmButtonColor: '#ec4899',
                    cancelButtonColor: '#6b7280',
                    confirmButtonText: 'Ya',
                    cancelButtonText: 'Batal'
                }).then((result) => {
                    if (result.isConfirmed && callback) {
                        callback();
                    }
                });
            }
        </script>
    </div>
</body>

</html>
