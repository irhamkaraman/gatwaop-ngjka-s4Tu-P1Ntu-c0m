@extends('layouts.appLayout')

@section('title', 'Lupa Kata Sandi')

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
                    <h1 class="font-heading text-white text-4xl font-bold mb-4">Lupa Kata Sandi</h1>
                    <p class="text-gray-400 mb-8">Masukkan email Anda dan kami akan mengirimkan link untuk mereset kata sandi
                        Anda.</p>

                    @if (session('success'))
                        <div class="mb-4 text-sm" style="color: green; font-weight: bold;">
                            {{ session('success') }}
                        </div>
                    @endif

                    <form method="POST" action="{{ route('password.email') }}">
                        @csrf

                        <label class="block text-sm mb-2 text-white font-medium" for="email">Email</label>
                        <input
                            class="px-4 py-3 mb-2 rounded-full border border-white border-opacity-10 bg-white bg-opacity-5 text-sm placeholder-white placeholder-opacity-50 text-white focus:border-white focus:border focus:border-opacity-50 transition duration-200 outline-none w-full"
                            type="email" id="email" name="email" placeholder="john@email.com"
                            value="{{ old('email') }}" required autofocus />

                        @error('email')
                            <p class="text-red-500 text-xs mb-4">{{ $message }}</p>
                        @enderror

                        <button
                            style="margin: 20px 0px;"
                            class="group relative inline-block w-full p-0.5 font-semibold overflow-hidden rounded-full shadow-pink hover:shadow-none focus:shadow-none"
                            type="submit">
                            <div class="absolute inset-0 bg-gradient-to-b from-pink-400 to-pink-500 rounded-full"></div>
                            <div
                                class="relative z-10 flex justify-center items-center py-2 px-4 bg-pink-500 group-hover:bg-pink-600 group-focus:bg-pink-600 rounded-full transition duration-200">
                                <p class="text-white text-center">Kirim Link Reset Kata Sandi</p>
                            </div>
                        </button>
                    </form>

                    <div class="text-center">
                        <a href="{{ route('login') }}"
                            class="text-sm text-white hover:text-opacity-70 transition duration-200">
                            Kembali ke Login
                        </a>
                    </div>
                </div>
            </div>
            <div class="w-full lg:w-1/2 p-4">
                <img class="ml-auto object-cover rounded-2xl" style="height:850px"
                    src="{{ asset('assets/img/gambar_login.png') }}" alt="" />
            </div>
        </div>
    </section>
@endsection
