@extends('layouts.appLayout')

@section('title', 'Login')

@push('styles')
    <style>
        .text-red-500 {
            color: #f56565;
        }
    </style>
@endpush

@section('content')
    <section class="bg-darkPink-900 pr-6 pl-6 lg:pl-28 py-6">
        <div class="flex flex-wrap -m-4">
            <div class="w-full lg:w-1/2 p-4">
                <div class="flex flex-col justify-center h-full max-w-md mx-auto">
                    <h1 class="font-heading text-white text-4xl font-bold mb-4">Login</h1>
                    <p class="text-gray-400 mb-8"><span>Belum memiliki akun?</span> <a
                            class="text-white font-bold hover:text-opacity-70 transition duration-200"
                            href="{{ route('register') }}">Daftar</a></p>
                    <form action="{{ route('login') }}" method="POST">
                        @csrf
                        <label class="block text-sm mb-2 mt-4 text-white font-medium" for="email">Email</label>
                        <input
                            class="px-4 py-3 mb-4 rounded-full border border-white border-opacity-10 bg-white bg-opacity-5 text-sm placeholder-white placeholder-opacity-50 text-white focus:border-white focus:border focus:border-opacity-50 transition duration-200 outline-none w-full"
                            type="email" id="email" name="email" placeholder="john@email.com" value="{{ old('email') }}"
                            required />
                        @error('email')
                            <p class="text-red-500 text-xs mb-4">{{ $message }}</p>
                        @enderror
                        <label class="block text-sm mb-2 mt-4 text-white font-medium" for="password">Password</label>
                        <div class="rounded-full border border-white border-opacity-10 bg-white bg-opacity-5 px-4 py-3 flex items-center mb-8"
                            x-data="{ visible: false }">
                            <input
                                class="flex-1 bg-transparent text-sm placeholder-white placeholder-opacity-50 text-white transition duration-200 outline-none"
                                type="password" :type="visible ? 'text' : 'password'" id="password" name="password"
                                placeholder="Enter password" required />
                            @error('password')
                                <p class="text-red-500 text-xs mb-4">{{ $message }}</p>
                            @enderror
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
                        <div class="flex items-center justify-between mb-6">
                            <div class="flex items-center gap-2">
                                <input type="checkbox" id="remember" name="remember"
                                    class="w-4 h-4 rounded border-white border-opacity-10 bg-white bg-opacity-5 text-darkPink-500 focus:ring-darkPink-500 transition duration-200 hover:border-darkPink-400">
                                <label for="remember"
                                    class="text-sm text-white hover:text-opacity-70 transition duration-200">Ingat
                                    Saya</label>
                            </div>
                            <a href="{{ route('password.request') }}"
                                class="text-sm text-white hover:text-opacity-70 transition duration-200">
                                Lupa Kata Sandi?
                            </a>
                        </div>
                        <button
                            class="group relative inline-block w-full mb-6 p-0.5 font-semibold overflow-hidden rounded-full shadow-pink hover:shadow-none focus:shadow-none"
                            type="submit">
                            <div class="absolute inset-0 bg-gradient-to-b from-pink-400 to-pink-500 rounded-full"></div>
                            <div
                                class="relative z-10 flex justify-center items-center py-2 px-4 bg-pink-500 group-hover:bg-pink-600 group-focus:bg-pink-600 rounded-full transition duration-200">
                                <p class="text-white text-center">Log in</p>
                            </div>
                        </button>
                    </form>
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4"><img class="ml-auto object-cover rounded-2xl" style="height:850px"
                    src="{{ asset('assets/img/gambar_login.png') }}" alt="" /></div>
        </div>
    </section>
    <section class="bg-darkPink-900 py-28">
        <div class="container mx-auto px-4">
            <div
                class="rounded-3xl w-full px-7 md:px-14 py-20 bg-gradient-to-t from-pink-300 via-pink-700 to-darkPink-900 relative h-96">
                <div class="relative z-50 flex flex-col justify-center items-start h-full">
                    <h1 class="font-heading text-white text-4xl md:text-5xl font-bold mb-10 max-w-md md:max-w-xl">Kesulitan
                        untuk Login?</h1>
                    <p class="text-white text-xl mb-8">Jangan khawatir! Kami siap membantu jika Anda mengalami masalah saat
                        login.</p>
                    <div
                        class="relative z-50 flex items-center py-3 px-5 bg-white group-hover:bg-white group-focus:bg-white group-hover:bg-opacity-80 group-focus:bg-opacity-80 rounded-full transition duration-200">
                        <a class="text-pinkSecondary-900 flex items-center" href="https://instagram.com/satu_pintu.id"
                            target="_blank">
                            <svg class="w-6 h-6 mr-2" fill="currentColor" viewBox="0 0 24 24"
                                xmlns="http://www.w3.org/2000/svg">
                                <path
                                    d="M12 2.163c3.204 0 3.584.012 4.85.07 3.252.148 4.771 1.691 4.919 4.919.058 1.265.069 1.645.069 4.849 0 3.205-.012 3.584-.069 4.849-.149 3.225-1.664 4.771-4.919 4.919-1.266.058-1.644.07-4.85.07-3.204 0-3.584-.012-4.849-.07-3.26-.149-4.771-1.699-4.919-4.92-.058-1.265-.07-1.644-.07-4.849 0-3.204.013-3.583.07-4.849.149-3.227 1.664-4.771 4.919-4.919 1.266-.057 1.645-.069 4.849-.069zm0-2.163c-3.259 0-3.667.014-4.947.072-4.358.2-6.78 2.618-6.98 6.98-.059 1.281-.073 1.689-.073 4.948 0 3.259.014 3.668.072 4.948.2 4.358 2.618 6.78 6.98 6.98 1.281.058 1.689.072 4.948.072 3.259 0 3.668-.014 4.948-.072 4.354-.2 6.782-2.618 6.979-6.98.059-1.28.073-1.689.073-4.948 0-3.259-.014-3.667-.072-4.947-.196-4.354-2.617-6.78-6.979-6.98-1.281-.059-1.69-.073-4.949-.073zm0 5.838c-3.403 0-6.162 2.759-6.162 6.162s2.759 6.163 6.162 6.163 6.162-2.759 6.162-6.163c0-3.403-2.759-6.162-6.162-6.162zm0 10.162c-2.209 0-4-1.79-4-4 0-2.209 1.791-4 4-4s4 1.791 4 4c0 2.21-1.791 4-4 4zm6.406-11.845c-.796 0-1.441.645-1.441 1.44s.645 1.44 1.441 1.44c.795 0 1.439-.645 1.439-1.44s-.644-1.44-1.439-1.44z" />
                            </svg>
                            Hubungi kami di @satu_pintu.id
                        </a>
                    </div>
                </div>
                <img class="absolute right-0 top-0 object-cover h-full rounded-3xl"
                    src="{{ asset('assets/img/illustration-pink.svg') }}" alt="" />
            </div>
        </div>
    </section>
@endsection
