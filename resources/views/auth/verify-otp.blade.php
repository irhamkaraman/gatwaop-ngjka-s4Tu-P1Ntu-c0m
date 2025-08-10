@extends('layouts.appLayout')

@section('title', 'Verifikasi Kode OTP')

@push('styles')
    <style>
        .text-red-500 {
            color: #f56565;
        }
    </style>
@endpush

@section('content')
    <section class="bg-darkPink-900 relative py-28 md:py-28">
        <div class="absolute top-0 left-0 w-full h-full"><img class="w-full h-full object-cover"
                src="{{ asset('assets/img/lines.svg') }}" alt="" /></div>
        <div class="container mx-auto px-4">
            <div class="max-w-sm mx-auto relative z-10"><img class="h-16 mb-4 mx-auto"
                    src="{{ asset('assets/img/logo_satu_pintu.png') }}" alt="" />
                <h1 class="font-heading text-white text-center text-4xl font-bold mb-4">Verifikasi Email</h1>
                <p class="text-center text-gray-400 text-sm mb-8">Masukkan kode verifikasi yang telah dikirim ke email <span
                        class="font-semibold text-white">{{ $email }}</span></p>

                <form method="POST" action="{{ route('password.verify-otp') }}">
                    @csrf
                    <input type="hidden" name="email" value="{{ $email }}">

                    <div class="flex justify-between gap-2 mb-6">
                        @for ($i = 1; $i <= 6; $i++)
                            <input
                                class="w-12 h-12 text-center px-0 py-0 rounded-lg border border-white border-opacity-10 bg-white bg-opacity-5 text-2xl text-white focus:border-white focus:border focus:border-opacity-50 transition duration-200 outline-none"
                                type="text" name="otp_{{ $i }}" id="otp_{{ $i }}" maxlength="1"
                                pattern="[0-9]" inputmode="numeric" autocomplete="off" required />
                        @endfor
                    </div>

                    @error('otp')
                        <p class="text-red-500 text-xs text-center mb-4">{{ $message }}</p>
                    @enderror

                    <button
                        class="group relative inline-block w-full mb-4 p-0.5 font-semibold overflow-hidden rounded-full shadow-pink hover:shadow-none focus:shadow-none"
                        type="submit">
                        <div class="absolute inset-0 bg-gradient-to-b from-pink-400 to-pink-500 rounded-full"></div>
                        <div
                            class="relative z-10 flex justify-center items-center py-2 px-4 bg-pink-500 group-hover:bg-pink-600 group-focus:bg-pink-600 rounded-full transition duration-200">
                            <p class="text-white text-center">Verifikasi</p>
                        </div>
                    </button>

                </form>
                <div class="flex items-center justify-center flex-col gap-1 text-center text-gray-400 text-sm">
                    <span>Tidak menerima kode?</span>
                    <form action="{{ route('password.resend-otp') }}" method="POST" class="flex items-center">
                        <input type="hidden" name="email" value="{{ $email }}">
                        @csrf
                        <button type="submit"
                            class="text-pink-500 font-semibold hover:text-pink-600 transition duration-200">
                            Kirim ulang
                        </button>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection

@push('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const otpInputs = document.querySelectorAll('input[name^="otp_"]');

            otpInputs.forEach((input, index) => {
                // Handle input event untuk angka
                input.addEventListener('input', function(e) {
                    const value = e.target.value;

                    // Hanya izinkan angka
                    if (!/^[0-9]$/.test(value) && value !== '') {
                        e.target.value = '';
                        return;
                    }

                    // Pindah ke input berikutnya jika sudah diisi
                    if (value.length === 1 && index < otpInputs.length - 1) {
                        otpInputs[index + 1].focus();
                    }
                });

                // Handle keydown untuk backspace
                input.addEventListener('keydown', function(e) {
                    if (e.key === 'Backspace' && e.target.value === '' && index > 0) {
                        otpInputs[index - 1].focus();
                    }
                });

                // Handle paste event
                input.addEventListener('paste', function(e) {
                    e.preventDefault();
                    const pasteData = e.clipboardData.getData('text');
                    const numbers = pasteData.replace(/[^0-9]/g, '').split('');

                    numbers.forEach((num, i) => {
                        if (index + i < otpInputs.length) {
                            otpInputs[index + i].value = num;
                        }
                    });

                    // Fokus ke input terakhir yang terisi atau berikutnya
                    const nextIndex = Math.min(index + numbers.length, otpInputs.length - 1);
                    otpInputs[nextIndex].focus();
                });
            });
        });
    </script>
@endpush
