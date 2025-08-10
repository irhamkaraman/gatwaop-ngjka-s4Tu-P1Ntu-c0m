@extends('layouts.appLayout')

@section('title', 'Akses Situs - ' . $site->name)

@push('styles')
    <style>
        /* Layout */
        .site-access-container {
            max-width: 1000px;
            margin: 0 auto;
            padding: 2rem 1rem;
            position: relative;
            z-index: 1000;
        }

        .site-access-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 2rem;
            padding-bottom: 1rem;
            border-bottom: 1px solid #5A3E4D;
        }

        .site-access-title {
            font-size: 1.8rem;
            font-weight: 700;
            color: #F8BBD0;
            /* Pink Cerah untuk Judul */
            margin: 0;
        }

        .back-button {
            background-color: #5A3E4D;
            /* Warna tombol kembali */
            color: #F3E8EE;
            border: none;
            padding: 0.5rem 1rem;
            border-radius: 0.5rem;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: background-color 0.3s ease;
            font-weight: 500;
        }

        .back-button:hover {
            background-color: #725567;
            /* Warna hover */
        }

        /* Site Card */
        .site-card-detail {
            background: rgba(45, 27, 36, 0.7);
            /* Latar belakang card dengan transparansi */
            border-radius: 1rem;
            padding: 2rem;
            margin-bottom: 2rem;
            box-shadow: 0 10px 15px -3px rgba(0, 0, 0, 0.3), 0 4px 6px -2px rgba(0, 0, 0, 0.1);
            border: 1px solid #5A3E4D;
        }

        .site-card-header {
            display: flex;
            align-items: flex-start;
            gap: 1.5rem;
            margin-bottom: 1.5rem;
        }

        .site-logo-placeholder {
            width: 80px;
            height: 80px;
            border-radius: 1rem;
            background-color: #5A3E4D;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 2rem;
            font-weight: bold;
            color: #F8BBD0;
            flex-shrink: 0;
            /* Jika ada logo asli, override ini */
            background-size: cover;
            background-position: center;
        }

        .site-info {
            flex-grow: 1;
        }

        .site-name {
            font-size: 1.5rem;
            font-weight: 700;
            color: #F8BBD0;
            margin: 0 0 0.5rem 0;
        }

        .site-url {
            font-size: 0.9rem;
            color: #C7A8B4;
            margin: 0 0 0.5rem 0;
            word-break: break-all;
        }

        .site-description {
            font-size: 1rem;
            color: #E2D1DA;
            line-height: 1.5;
            margin: 0;
        }

        /* Alternative Accounts Section */
        .accounts-section {
            margin-top: 2rem;
        }

        .accounts-section-title {
            font-size: 1.3rem;
            font-weight: 600;
            color: #F3E8EE;
            margin-bottom: 1rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .accounts-list {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        .account-item {
            background: rgba(90, 62, 77, 0.5);
            /* Latar belakang item akun */
            border-radius: 0.75rem;
            padding: 1.25rem;
            margin-bottom: 1rem;
            border: 1px solid #725567;
        }

        .account-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 0.75rem;
        }

        .account-name {
            font-size: 1.1rem;
            font-weight: 600;
            color: #F3E8EE;
            margin: 0;
        }

        .account-status-badge {
            display: inline-block;
            padding: 0.25rem 0.75rem;
            border-radius: 9999px;
            /* Bulat */
            font-size: 0.8rem;
            font-weight: 600;
        }

        .status-active {
            background-color: #10B981;
            /* Hijau untuk aktif */
            color: #065F46;
        }

        .status-inactive {
            background-color: #6B7280;
            /* Abu-abu untuk tidak aktif */
            color: #1F2937;
        }

        .account-details {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 1rem;
            margin-bottom: 1rem;
        }

        .account-detail-item {
            display: flex;
            flex-direction: column;
        }

        .account-detail-label {
            font-size: 0.8rem;
            color: #C7A8B4;
            margin-bottom: 0.25rem;
        }

        .account-detail-value-container {
            background-color: rgba(90, 62, 77, 0.5);
            padding: 0.5rem;
            border-radius: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .account-detail-value {
            font-size: 0.95rem;
            color: #F3E8EE;
            word-break: break-all;
            flex-grow: 1;
            min-width: 0;
            /* Untuk truncate */
        }

        .copy-button {
            background-color: #4B5563;
            /* Abu-abu tua */
            color: white;
            border: none;
            border-radius: 0.25rem;
            padding: 0.25rem 0.5rem;
            cursor: pointer;
            font-size: 0.75rem;
            white-space: nowrap;
            flex-shrink: 0;
            transition: background-color 0.2s ease;
        }

        .copy-button:hover {
            background-color: #6B7280;
            /* Abu-abu lebih terang saat hover */
        }

        .copy-button.copied {
            background-color: #10B981;
            /* Hijau jika berhasil disalin */
        }

        .open-site-button {
            background-color: #DB2777;
            /* Warna aksen pink */
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
            width: 100%;
            transition: background-color 0.3s ease;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 0.5rem;
        }

        .open-site-button:hover {
            background-color: #BE185D;
            /* Warna hover pink */
        }

        .open-site-button:disabled {
            background-color: #4B5563;
            /* Abu-abu jika disabled */
            cursor: not-allowed;
        }

        /* Jika tidak ada akun */
        .no-accounts-message {
            text-align: center;
            padding: 2rem;
            color: #C7A8B4;
            font-style: italic;
            border: 1px dashed #5A3E4D;
            border-radius: 0.75rem;
            background: rgba(45, 27, 36, 0.5);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .site-card-header {
                flex-direction: column;
                align-items: center;
                text-align: center;
            }

            .site-info {
                width: 100%;
            }

            .account-details {
                grid-template-columns: 1fr;
            }

            .site-access-header {
                flex-direction: column;
                gap: 1rem;
                align-items: flex-start;
            }
        }
    </style>
@endpush

@section('content')
    <section class="bg-darkPink-900 relative py-28 md:py-28" style="min-height: 100vh;">
        <div class="absolute top-0 left-0 w-full h-full"><img class="w-full h-full object-cover"
                src="{{ asset('assets/img/lines-dashboard.svg') }}" alt="" /></div>
        <div class="site-access-container">
            <div class="site-access-header">
                <h1 class="site-access-title">Akses Situs</h1>
                <a href="{{ route('user.dashboard') }}" class="back-button">
                    <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                        <path fill-rule="evenodd"
                            d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                            clip-rule="evenodd" />
                    </svg>
                    Kembali ke Dashboard
                </a>
            </div>

            <div class="site-card-detail">
                <div class="site-card-header">
                    <div class="site-logo-placeholder"
                        @if ($site->logo_path) style="background-image: url('{{ Storage::url($site->logo_path) }}');" @endif>
                        @if (!$site->logo_path)
                            {{ strtoupper(substr($site->name, 0, 1)) }}
                        @endif
                    </div>
                    <div class="site-info">
                        <h2 class="site-name">{{ $site->name }}</h2>
                        <p class="site-description">{{ $site->description ?? 'Tidak ada deskripsi untuk situs ini.' }}</p>
                    </div>
                </div>

                <div class="accounts-section">
                    <h3 class="accounts-section-title">
                        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
                            <path fill-rule="evenodd" d="M10 9a3 3 0 100-6 3 3 0 000 6zm-7 9a7 7 0 1114 0H3z"
                                clip-rule="evenodd" />
                        </svg>
                        Akun Alternatif Tersedia
                    </h3>

                    @if (is_array($site->alternative_accounts) && count($site->alternative_accounts) > 0)
                        <ul class="accounts-list">
                            @foreach ($site->alternative_accounts as $account)
                                @if ($account['is_active'] ?? false)
                                    <li class="account-item">
                                        <div class="account-header">
                                            <h4 class="account-name">{{ $account['account_name'] ?? 'Akun Tidak Bernama' }}
                                            </h4>
                                            <span class="account-status-badge status-active">Aktif</span>
                                        </div>
                                        <div class="account-details">
                                            <div class="account-detail-item">
                                                <span class="account-detail-label">Username/Email</span>
                                                <div class="account-detail-value-container">
                                                    <span class="account-detail-value"
                                                        id="username-{{ $loop->index }}">{{ $account['username'] ?? '-' }}</span>
                                                    <button class="copy-button"
                                                        data-clipboard-target="#username-{{ $loop->index }}"
                                                        title="Salin Username">
                                                        Salin
                                                    </button>
                                                </div>
                                            </div>
                                            <div class="account-detail-item">
                                                <span class="account-detail-label">Password</span>
                                                <div class="account-detail-value-container">
                                                    <span class="account-detail-value"
                                                        id="password-{{ $loop->index }}">{{ $account['password'] ?? '-' }}</span>
                                                    <button class="copy-button"
                                                        data-clipboard-target="#password-{{ $loop->index }}"
                                                        title="Salin Password">
                                                        Salin
                                                    </button>
                                                </div>
                                            </div>
                                        </div>
                                        <a href="https://{{ $site->domain }}" target="_blank" class="open-site-button"
                                            data-username="{{ $account['username'] ?? '' }}"
                                            data-password="{{ $account['password'] ?? '' }}">
                                            <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20"
                                                fill="currentColor">
                                                <path fill-rule="evenodd"
                                                    d="M10 18a8 8 0 100-16 8 8 0 000 16zM9.555 7.168A1 1 0 008 8v4a1 1 0 001.555.832l3-2a1 1 0 000-1.664l-3-2z"
                                                    clip-rule="evenodd" />
                                            </svg>
                                            Buka Situs & Isi Otomatis
                                        </a>
                                    </li>
                                @endif
                            @endforeach
                        </ul>
                    @else
                        <div class="no-accounts-message">
                            Tidak ada akun alternatif aktif yang tersedia untuk situs ini.
                        </div>
                    @endif
                </div>
            </div>
        </div>
    </section>

    <script>
        document.addEventListener('DOMContentLoaded', function() {
            // Fungsi untuk menyalin teks
            function copyToClipboard(text, buttonElement) {
                if (!text || text === '-') {
                    Swal.fire({
                        icon: 'info',
                        title: 'Tidak Ada Data',
                        text: 'Tidak ada teks untuk disalin.',
                        confirmButtonColor: '#DB2777'
                    });
                    return;
                }

                navigator.clipboard.writeText(text).then(() => {
                    // Beri feedback visual
                    const originalText = buttonElement.textContent;
                    buttonElement.textContent = 'Disalin!';
                    buttonElement.classList.add('copied');
                    setTimeout(() => {
                        buttonElement.textContent = originalText;
                        buttonElement.classList.remove('copied');
                    }, 2000); // Kembalikan teks setelah 2 detik
                }).catch(err => {
                    console.error('Gagal menyalin teks: ', err);
                    Swal.fire({
                        icon: 'error',
                        title: 'Gagal Menyalin',
                        text: 'Terjadi kesalahan saat menyalin teks. Silakan coba lagi atau salin secara manual.',
                        confirmButtonColor: '#DB2777'
                    });
                });
            }

            // Event listener untuk tombol salin
            document.querySelectorAll('.copy-button').forEach(button => {
                button.addEventListener('click', function() {
                    const targetSelector = this.getAttribute('data-clipboard-target');
                    if (targetSelector) {
                        const targetElement = document.querySelector(targetSelector);
                        if (targetElement) {
                            copyToClipboard(targetElement.textContent, this);
                        }
                    }
                });
            });

            // Event listener untuk tombol "Buka Situs & Isi Otomatis"
            document.querySelectorAll('.open-site-button').forEach(button => {
                button.addEventListener('click', function(e) {
                    e.preventDefault(); // Mencegah link default

                    const url = this.getAttribute('href');
                    const username = this.getAttribute('data-username');
                    const password = this.getAttribute('data-password');

                    if (!url || url === '#') {
                        Swal.fire({
                            icon: 'error',
                            title: 'URL Tidak Valid',
                            text: 'URL situs tidak tersedia.',
                            confirmButtonColor: '#DB2777'
                        });
                        return;
                    }

                    // Buka situs di tab baru
                    const newTab = window.open(url, '_blank');

                    if (newTab) {
                        // Tampilkan notifikasi SweetAlert2
                        Swal.fire({
                            title: 'Situs Dibuka',
                            html: `
                                 <p>Situs telah dibuka di tab baru.</p>
                                 <p><strong>Username:</strong> <span id="swal-username">${username || '-'}</span> <button id="swal-copy-username" class="copy-button" style="margin-left: 5px; padding: 2px 6px; font-size: 0.8em;">Salin</button></p>
                                 <p><strong>Password:</strong> <span id="swal-password">${password || '-'}</span> <button id="swal-copy-password" class="copy-button" style="margin-left: 5px; padding: 2px 6px; font-size: 0.8em;">Salin</button></p>
                                 <p style="margin-top: 15px; font-style: italic;">Anda dapat menggunakan tombol "Salin" di atas untuk menyalin kredensial.</p>
                             `,
                            icon: 'info',
                            confirmButtonText: 'OK',
                            confirmButtonColor: '#DB2777',
                            didOpen: () => {
                                // Tambahkan event listener untuk tombol salin di dalam Swal
                                document.getElementById('swal-copy-username')
                                    ?.addEventListener('click', () => {
                                        const usernameText = document
                                            .getElementById('swal-username')
                                            ?.textContent || '';
                                        if (usernameText) {
                                            navigator.clipboard.writeText(
                                                usernameText).then(() => {
                                                const btn = document
                                                    .getElementById(
                                                        'swal-copy-username'
                                                        );
                                                if (btn) {
                                                    btn.textContent = '✓';
                                                    setTimeout(() => btn
                                                        .textContent =
                                                        'Salin', 1500);
                                                }
                                            }).catch(err => console.error(
                                                'Gagal menyalin username dari Swal:',
                                                err));
                                        }
                                    });
                                document.getElementById('swal-copy-password')
                                    ?.addEventListener('click', () => {
                                        const passwordText = document
                                            .getElementById('swal-password')
                                            ?.textContent || '';
                                        if (passwordText) {
                                            navigator.clipboard.writeText(
                                                passwordText).then(() => {
                                                const btn = document
                                                    .getElementById(
                                                        'swal-copy-password'
                                                        );
                                                if (btn) {
                                                    btn.textContent = '✓';
                                                    setTimeout(() => btn
                                                        .textContent =
                                                        'Salin', 1500);
                                                }
                                            }).catch(err => console.error(
                                                'Gagal menyalin password dari Swal:',
                                                err));
                                        }
                                    });
                            }
                        });
                    } else {
                        // Jika popup diblokir
                        Swal.fire({
                            icon: 'warning',
                            title: 'Popup Diblokir',
                            text: 'Browser Anda mungkin telah memblokir popup. Silakan izinkan popup untuk situs ini dan coba lagi, atau salin kredensial di bawah ini secara manual.',
                            confirmButtonColor: '#DB2777'
                        });
                        // Tampilkan kredensial di alert sebagai fallback
                        alert(
                            `Popup diblokir. Silakan izinkan popup.\n\n` +
                            `Atau salin kredensial berikut secara manual:\n` +
                            `Username: ${username}\n` +
                            `Password: ${password}\n` +
                            `URL: ${url}`
                        );
                    }
                });
            });
        });
    </script>
@endsection
