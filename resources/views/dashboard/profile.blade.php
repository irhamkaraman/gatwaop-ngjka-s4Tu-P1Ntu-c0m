@extends('layouts.appLayout')

@section('title', 'Edit Profile')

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
    </style>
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
                            Edit Profile
                        </h2>
                        <button type="submit" onclick="window.history.back()"
                            style="background-color: #DC2626; color: white; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 600; transition: all 0.3s; display: flex; align-items: center; gap: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); cursor: pointer;"
                            onmouseover="this.style.backgroundColor='#B91C1C'"
                            onmouseout="this.style.backgroundColor='#DC2626'">
                            <span>Kembali</span>
                        </button>
                    </div>
                </div>

                <div
                    style="display: flex; flex-direction: column; gap: 1.5rem; max-width: 48rem; margin-left: auto; margin-right: auto;">
                    <form action="{{ route('user.profile.update') }}" method="POST" style="margin-top: 1.5rem;">
                        @csrf
                        @method('PUT')

                        <div
                            style="background-color: rgba(0, 0, 0, 0.3); border-radius: 0.5rem; padding: 3rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                            <div style="margin-bottom: 2rem;">
                                <label for="name"
                                    style="display: block; color: white; font-weight: 500; margin-bottom: 0.5rem;">Nama</label>
                                <input type="text" name="name" id="name"
                                    value="{{ old('name', auth()->user()->name) }}"
                                    style="width: 100%; padding: 1rem 1.5rem; border: 1px solid #4B5563; border-radius: 0.5rem; background-color: rgba(0, 0, 0, 0.3); color: white; outline: none; transition: all 0.3s;"
                                    required>
                                @error('name')
                                    <p style="margin-top: 0.25rem; color: #DC2626; font-size: 0.875rem;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div style="margin-bottom: 2rem;">
                                <label for="email"
                                    style="display: block; color: white; font-weight: 500; margin-bottom: 0.5rem;">Email</label>
                                <input type="email" name="email" id="email"
                                    value="{{ old('email', auth()->user()->email) }}"
                                    style="width: 100%; padding: 1rem 1.5rem; border: 1px solid #4B5563; border-radius: 0.5rem; background-color: rgba(0, 0, 0, 0.3); color: white; outline: none; transition: all 0.3s; cursor: not-allowed; opacity: 0.7;"
                                    required disabled>
                                @error('email')
                                    <p style="margin-top: 0.25rem; color: #DC2626; font-size: 0.875rem;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div style="margin-bottom: 2rem;">
                                <label for="phone"
                                    style="display: block; color: white; font-weight: 500; margin-bottom: 0.5rem;">Nomor
                                    Telepon</label>
                                <input type="tel" name="phone" id="phone"
                                    value="{{ old('phone', auth()->user()->phone) }}"
                                    style="width: 100%; padding: 1rem 1.5rem; border: 1px solid #4B5563; border-radius: 0.5rem; background-color: rgba(0, 0, 0, 0.3); color: white; outline: none; transition: all 0.3s;"
                                    required>
                                @error('phone')
                                    <p style="margin-top: 0.25rem; color: #DC2626; font-size: 0.875rem;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div style="margin-bottom: 2rem;">
                                <label for="password"
                                    style="display: block; color: white; font-weight: 500; margin-bottom: 0.5rem;">Kata
                                    Sandi Baru</label>
                                <input type="password" name="password" id="password"
                                    style="width: 100%; padding: 1rem 1.5rem; border: 1px solid #4B5563; border-radius: 0.5rem; background-color: rgba(0, 0, 0, 0.3); color: white; outline: none; transition: all 0.3s;">
                                @error('password')
                                    <p style="margin-top: 0.25rem; color: #DC2626; font-size: 0.875rem;">{{ $message }}</p>
                                @enderror
                            </div>

                            <div style="margin-bottom: 2rem;">
                                <label for="password_confirmation"
                                    style="display: block; color: white; font-weight: 500; margin-bottom: 0.5rem;">Konfirmasi
                                    Kata Sandi</label>
                                <input type="password" name="password_confirmation" id="password_confirmation"
                                    style="width: 100%; padding: 1rem 1.5rem; border: 1px solid #4B5563; border-radius: 0.5rem; background-color: rgba(0, 0, 0, 0.3); color: white; outline: none; transition: all 0.3s;">
                            </div>

                            <div style="display: flex; justify-content: flex-end;">
                                <button type="submit"
                                    style="background-color: #DB2777; color: white; padding: 0.5rem 1.5rem; border-radius: 0.5rem; font-weight: 600; transition: all 0.3s; cursor: pointer;"
                                    onmouseover="this.style.backgroundColor='#BE185D'"
                                    onmouseout="this.style.backgroundColor='#DB2777'">
                                    Simpan Perubahan
                                </button>
                            </div>
                        </div>
                    </form>
                </div>

                <div
                    style="background-color: rgba(0, 0, 0, 0.3); max-width: 48rem; margin-left: auto; margin-right: auto; margin-top: 4rem; border-radius: 0.5rem; padding: 3rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); border: 1px solid #7F1D1D;">
                    <div style="margin-bottom: 1.5rem;">
                        <h3 class="text-white text-xl font-bold" style="margin: 0 0 1rem 0; color: #FECACA;">
                            <svg xmlns="http://www.w3.org/2000/svg"
                                style="display: inline-block; width: 1.5rem; height: 1.5rem; margin-right: 0.5rem;"
                                fill="none" viewBox="0 0 24 24" stroke="currentColor">
                                <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                                    d="M19 7l-.867 12.142A2 2 0 0116.138 21H7.862a2 2 0 01-1.995-1.858L5 7m5 4v6m4-6v6m1-10V4a1 1 0 00-1-1h-4a1 1 0 00-1 1v3M4 7h16" />
                            </svg>
                            Hapus Akun Secara Permanen
                        </h3>
                        <p style="color: #FECACA; margin: 0;">
                            <strong>Peringatan:</strong> Tindakan ini tidak dapat dibatalkan. Menghapus akun Anda akan:
                        </p>
                        <ul style="color: #FECACA; margin: 0.5rem 0 0 1.25rem; padding-left: 0.5rem;">
                            <li>Menghapus semua data profil Anda secara permanen.</li>
                            <li>Mengakhiri langganan Anda (jika ada).</li>
                            <li>Menghapus riwayat pembayaran Anda.</li>
                            <li>Menghapus akses ke semua fitur aplikasi.</li>
                        </ul>
                    </div>

                    <div style="display: flex; justify-content: flex-end; margin-top: 1.5rem;">
                        <button type="button" id="deleteAccountBtn"
                            style="background-color: #7F1D1D; color: white; padding: 0.5rem 1.5rem; border-radius: 0.5rem; font-weight: 600; transition: all 0.3s; cursor: pointer; border: none;"
                            onmouseover="this.style.backgroundColor='#991B1B'"
                            onmouseout="this.style.backgroundColor='#7F1D1D'">
                            Hapus Akun Saya
                        </button>
                    </div>
                </div>

            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const deleteBtn = document.getElementById('deleteAccountBtn');
            if (deleteBtn) {
                deleteBtn.addEventListener('click', function() {
                    Swal.fire({
                        title: 'Hapus Akun Secara Permanen?',
                        html: `
                            <div class="delete-account-dialog">
                                <div class="warning-message">
                                    Tindakan ini tidak dapat dibatalkan.
                                </div>
                                <div class="confirmation-text">
                                    Untuk mengonfirmasi, silakan masukkan kata sandi Anda:
                                </div>
                                <input
                                    type="password"
                                    id="swal-input-password"
                                    class="swal2-input password-input"
                                    placeholder="Kata Sandi Anda"
                                >
                                @if ($errors->has('delete_password'))
                                    <div class="error-message">
                                        {{ $errors->first('delete_password') }}
                                    </div>
                                @endif
                            </div>
                        `,
                        customClass: {
                            popup: 'delete-account-popup'
                        },
                        showClass: {
                            popup: 'animate__animated animate__fadeIn'
                        },
                        hideClass: {
                            popup: 'animate__animated animate__fadeOut'
                        },
                        didOpen: () => {
                            // Add styles dynamically
                            const style = document.createElement('style');
                            style.textContent = `
                                .delete-account-dialog {
                                    padding: 1rem;
                                    text-align: left;
                                }
                                .warning-message {
                                    color: #7F1D1D;
                                    font-weight: bold;
                                    margin-bottom: 1rem;
                                }
                                .confirmation-text {
                                    margin-bottom: 1rem;
                                }
                                .password-input {
                                    width: 100% !important;
                                    margin: 0.5rem 0 !important;
                                }
                                .error-message {
                                    color: #EF4444;
                                    font-size: 0.875rem;
                                    margin-top: 0.5rem;
                                }
                                .delete-account-popup {
                                    border-radius: 0.5rem;
                                    padding: 1.5rem;
                                }
                            `;
                            document.head.appendChild(style);
                        },
                        icon: 'warning',
                        showCancelButton: true,
                        confirmButtonText: 'Ya, Hapus Akun!',
                        cancelButtonText: 'Batal',
                        confirmButtonColor: '#7F1D1D',
                        cancelButtonColor: '#6B7280',
                        reverseButtons: true,
                        preConfirm: () => {
                            const password = Swal.getPopup().querySelector(
                                '#swal-input-password').value;
                            if (!password) {
                                Swal.showValidationMessage('Kata sandi diperlukan!');
                                return false;
                            }
                            return {
                                password: password
                            };
                        }
                    }).then((result) => {
                        if (result.isConfirmed) {
                            // Show loading state
                            Swal.fire({
                                title: 'Menghapus Akun...',
                                html: 'Mohon tunggu sebentar, akun Anda sedang dihapus.',
                                allowOutsideClick: false,
                                showConfirmButton: false,
                                didOpen: () => {
                                    Swal.showLoading();
                                }
                            });

                            const password = result.value.password;
                            // Create and submit form
                            const form = document.createElement('form');
                            form.method = 'POST';
                            form.action = '{{ route('user.profile.delete') }}';

                            const csrfToken = document.createElement('input');
                            csrfToken.type = 'hidden';
                            csrfToken.name = '_token';
                            csrfToken.value = '{{ csrf_token() }}';
                            form.appendChild(csrfToken);

                            const methodField = document.createElement('input');
                            methodField.type = 'hidden';
                            methodField.name = '_method';
                            methodField.value = 'DELETE';
                            form.appendChild(methodField);

                            const passwordField = document.createElement('input');
                            passwordField.type = 'hidden';
                            passwordField.name = 'delete_password';
                            passwordField.value = password;
                            form.appendChild(passwordField);

                            document.body.appendChild(form);
                            form.submit();
                        }
                    });
                });
            }
        });
    </script>
@endpush
