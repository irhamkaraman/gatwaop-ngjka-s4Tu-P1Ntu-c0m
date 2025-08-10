@extends('layouts.appLayout')

@section('title', 'Daftar')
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
                <h1 class="font-heading text-white text-center text-4xl font-bold mb-4">Buat Akun Baru</h1>
                <p class="text-center text-gray-400 text-sm mb-8"><span>Sudah memiliki akun?</span> <a
                        class="text-pink-500 font-semibold hover:text-pink-600 transition duration-200"
                        href="{{ route('login') }}">Login</a></p>
                <form method="POST" action="{{ route('register') }}">
                    @csrf

                    <label class="block text-sm mb-2 text-white font-medium" for="name">Nama Lengkap</label>
                    <input
                        class="px-4 py-3 mb-4 rounded-full border border-white border-opacity-10 bg-white bg-opacity-5 text-sm placeholder-white placeholder-opacity-50 text-white focus:border-white focus:border focus:border-opacity-50 transition duration-200 outline-none w-full"
                        type="text" id="name" name="name" placeholder="Masukkan nama lengkap"
                        value="{{ old('name') }}" maxlength="30" required />
                    @error('name')
                        <p class="text-red-500 text-xs mb-4">{{ $message }}</p>
                    @enderror

                    <label class="block text-sm mb-2 text-white font-medium" for="email">Email</label>
                    <input
                        class="px-4 py-3 mb-4 rounded-full border border-white border-opacity-10 bg-white bg-opacity-5 text-sm placeholder-white placeholder-opacity-50 text-white focus:border-white focus:border focus:border-opacity-50 transition duration-200 outline-none w-full"
                        type="email" id="email" name="email" placeholder="john@email.com"
                        value="{{ old('email') }}" required />
                    @error('email')
                        <p class="text-red-500 text-xs mb-4">{{ $message }}</p>
                    @enderror

                    <label class="block text-sm mb-2 text-white font-medium" for="phone">Nomor WhatsApp</label>
                    <input
                        class="px-4 py-3 mb-4 rounded-full border border-white border-opacity-10 bg-white bg-opacity-5 text-sm placeholder-white placeholder-opacity-50 text-white focus:border-white focus:border focus:border-opacity-50 transition duration-200 outline-none w-full"
                        type="tel" id="phone" name="phone" placeholder="081234567890" value="{{ old('phone') }}"
                        maxlength="15" pattern="[0-9]{1,15}" required />
                    @error('phone')
                        <p class="text-red-500 text-xs mb-4">{{ $message }}</p>
                    @enderror

                    <label class="block text-sm mb-2 text-white font-medium" for="password">Kata Sandi</label>
                    <div class="rounded-full border border-white border-opacity-10 bg-white bg-opacity-5 px-4 py-3 flex items-center mb-4"
                        x-data="{ visible: false }">
                        <input
                            class="flex-1 bg-transparent text-sm placeholder-white placeholder-opacity-50 text-white transition duration-200 outline-none"
                            :type="visible ? 'text' : 'password'" id="password" name="password"
                            placeholder="Masukkan kata sandi" required />
                        <svg x-on:click="visible = !visible" xmlns="http://www.w3.org/2000/svg" width="16"
                            height="16" viewbox="0 0 16 16" fill="none">
                            <g opacity="0.5">
                                <path
                                    d="M13.7445 6.36839L13.7446 6.36857C14.0157 6.79424 14.1663 7.3838 14.1663 7.99912C14.1663 8.61458 14.0157 9.20179 13.7454 9.62345L13.7447 9.62455C13.0069 10.7821 12.1122 11.6786 11.1304 12.2878C10.1493 12.8899 9.08596 13.2066 7.99967 13.2066C5.83421 13.2066 3.72502 11.9415 2.25517 9.62537L2.25473 9.62468C1.98347 9.1988 1.83301 8.61081 1.83301 7.99662C1.83301 7.3825 1.98344 6.79456 2.25465 6.36869C2.99243 5.21114 3.88718 4.31462 4.86891 3.70547C5.85008 3.10332 6.91339 2.78662 7.99967 2.78662C10.1646 2.78662 12.2742 4.05784 13.7445 6.36839ZM4.80634 7.99995C4.80634 9.76196 6.22939 11.1933 7.99967 11.1933C9.76996 11.1933 11.193 9.76196 11.193 7.99995C11.193 6.23795 9.76996 4.80662 7.99967 4.80662C6.22939 4.80662 4.80634 6.23795 4.80634 7.99995Z"
                                    fill="white" stroke="white"
                                    style="fill:white;fill-opacity:1;stroke:white;stroke-opacity:1;"></path>
                                <path
                                    d="M7.99961 6.09326C6.95294 6.09326 6.09961 6.94659 6.09961 7.99993C6.09961 9.04659 6.95294 9.89993 7.99961 9.89993C9.04628 9.89993 9.90628 9.04659 9.90628 7.99993C9.90628 6.95326 9.04628 6.09326 7.99961 6.09326Z"
                                    fill="white" style="fill:white;fill-opacity:1;"></path>
                            </g>
                        </svg>
                    </div>
                    @error('password')
                        <p class="text-red-500 text-xs mb-4">{{ $message }}</p>
                    @enderror

                    <label class="block text-sm mb-2 text-white font-medium" for="password_confirmation">Konfirmasi Kata
                        Sandi</label>
                    <div class="rounded-full border border-white border-opacity-10 bg-white bg-opacity-5 px-4 py-3 flex items-center mb-6"
                        x-data="{ visible: false }">
                        <input
                            class="flex-1 bg-transparent text-sm placeholder-white placeholder-opacity-50 text-white transition duration-200 outline-none"
                            :type="visible ? 'text' : 'password'" id="password_confirmation" name="password_confirmation"
                            placeholder="Konfirmasi kata sandi" required />
                        <svg x-on:click="visible = !visible" xmlns="http://www.w3.org/2000/svg" width="16"
                            height="16" viewbox="0 0 16 16" fill="none">
                            <g opacity="0.5">
                                <path
                                    d="M13.7445 6.36839L13.7446 6.36857C14.0157 6.79424 14.1663 7.3838 14.1663 7.99912C14.1663 8.61458 14.0157 9.20179 13.7454 9.62345L13.7447 9.62455C13.0069 10.7821 12.1122 11.6786 11.1304 12.2878C10.1493 12.8899 9.08596 13.2066 7.99967 13.2066C5.83421 13.2066 3.72502 11.9415 2.25517 9.62537L2.25473 9.62468C1.98347 9.1988 1.83301 8.61081 1.83301 7.99662C1.83301 7.3825 1.98344 6.79456 2.25465 6.36869C2.99243 5.21114 3.88718 4.31462 4.86891 3.70547C5.85008 3.10332 6.91339 2.78662 7.99967 2.78662C10.1646 2.78662 12.2742 4.05784 13.7445 6.36839ZM4.80634 7.99995C4.80634 9.76196 6.22939 11.1933 7.99967 11.1933C9.76996 11.1933 11.193 9.76196 11.193 7.99995C11.193 6.23795 9.76996 4.80662 7.99967 4.80662C6.22939 4.80662 4.80634 6.23795 4.80634 7.99995Z"
                                    fill="white" stroke="white"
                                    style="fill:white;fill-opacity:1;stroke:white;stroke-opacity:1;"></path>
                                <path
                                    d="M7.99961 6.09326C6.95294 6.09326 6.09961 6.94659 6.09961 7.99993C6.09961 9.04659 6.95294 9.89993 7.99961 9.89993C9.04628 9.89993 9.90628 9.04659 9.90628 7.99993C9.90628 6.95326 9.04628 6.09326 7.99961 6.09326Z"
                                    fill="white" style="fill:white;fill-opacity:1;"></path>
                            </g>
                        </svg>
                    </div>

                    <button
                        class="group relative inline-block w-full mb-8 p-0.5 font-semibold overflow-hidden rounded-full shadow-pink hover:shadow-none focus:shadow-none"
                        type="submit">
                        <div class="absolute inset-0 bg-gradient-to-b from-pink-400 to-pink-500 rounded-full"></div>
                        <div
                            class="relative z-10 flex justify-center items-center py-2 px-4 bg-pink-500 group-hover:bg-pink-600 group-focus:bg-pink-600 rounded-full transition duration-200">
                            <p class="text-white text-center">Daftar</p>
                        </div>
                    </button>
                    <p class="text-center text-gray-500 text-xs max-w-xs mx-auto"><span>Anda menyatakan bahwa Anda telah
                            membaca dan menyetujui</span> <span class="font-bold">Ketentuan</span> <span>dan</span> <span
                            class="font-bold">Kebijakan Privasi.</span></p>
                </form>
            </div>
        </div>
    </section>
@endsection
