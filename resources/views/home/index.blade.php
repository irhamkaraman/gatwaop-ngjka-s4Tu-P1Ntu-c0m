@extends('layouts.appLayout')

{{-- Judul yang Lebih Spesifik dan Menarik --}}
@section('title', 'Satu Pintu - Akses Semua Aplikasi Premium Anda dalam Satu Klik')

{{-- Deskripsi yang Kaya Informasi --}}
@section('description',
    'Satu Pintu memudahkan Anda mengakses puluhan akun aplikasi premium hanya dengan satu kali login.
    Nikmati kemudahan, keamanan, dan efisiensi tanpa batas. Bergabunglah sekarang!')

    {{-- Keywords yang Lebih Luas dan Relevan --}}
@section('keywords',
    'Satu Pintu, login otomatis, akses aplikasi premium, manajemen akun, ekstensi browser, cookie
    injection, akun premium, productivity tools, keamanan online, efisiensi kerja, dashboard')

    @push('seo')
        {{-- Canonical URL untuk mencegah duplikasi konten --}}
        <link rel="canonical" href="{{ route('user.dashboard') }}" />

        {{-- Open Graph / Facebook --}}
        <meta property="og:title" content="Satu Pintu - Akses Semua Aplikasi Premium Anda dalam Satu Klik" />
        <meta property="og:description"
            content="Hemat waktu dan tenaga. Kelola dan akses semua akun aplikasi premium Anda dari satu tempat yang aman dan mudah dengan ekstensi browser Satu Pintu." />
        <meta property="og:image" content="{{ asset('assets/img/og-image-dashboard.png') }}" /> {{-- Gunakan gambar OG khusus yang menarik --}}
        <meta property="og:image:alt" content="Dashboard Satu Pintu - Akses Mudah ke Puluhan Aplikasi Premium" />
        <meta property="og:url" content="{{ route('user.dashboard') }}" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="id_ID" />
        <meta property="og:site_name" content="{{ config('app.name') }}" />

        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="Satu Pintu - Akses Semua Aplikasi Premium Anda dalam Satu Klik" />
        <meta name="twitter:description"
            content="Hemat waktu dan tenaga. Kelola dan akses semua akun aplikasi premium Anda dari satu tempat yang aman dan mudah dengan ekstensi browser Satu Pintu." />
        <meta name="twitter:image" content="{{ asset('assets/img/og-image-dashboard.png') }}" /> {{-- Gunakan gambar yang sama dengan OG atau yang dioptimalkan untuk Twitter --}}
        <meta name="twitter:image:alt" content="Dashboard Satu Pintu - Akses Mudah ke Puluhan Aplikasi Premium" />
        {{-- Jika Anda memiliki akun Twitter resmi, tambahkan:
        <meta name="twitter:site" content="@SatuPintuID" />
        <meta name="twitter:creator" content="@SatuPintuID" />
        --}}

        {{-- Meta Tags Tambahan untuk SEO --}}
        <meta name="robots" content="index, follow" /> {{-- Pastikan halaman ini bisa diindeks --}}
        <meta name="author" content="{{ config('app.name') }}" />
        {{-- <meta name="publisher" content="{{ config('app.name') }}" /> --}} {{-- Opsional --}}
        <meta name="geo.region" content="ID" /> {{-- Sesuaikan dengan lokasi utama target Anda --}}
        {{-- <meta name="geo.placename" content="Kota, Negara" /> --}} {{-- Lebih spesifik jika perlu --}}
        <meta name="language" content="id" />

        {{-- Structured Data (JSON-LD) - Contoh untuk Organization --}}
        {{-- Letakkan ini di dalam tag <head> atau sebelum penutup </body> --}}
        <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "{{ config('app.name') }}",
      "url": "{{ url('/') }}",
      "logo": "{{ asset('assets/img/logo_satu_pintu.png') }}",
      "sameAs": [
        "https://www.instagram.com/satu_pintu.id"
      ],
      "description": "Platform untuk mengakses dan mengelola puluhan akun aplikasi premium dengan mudah dan aman menggunakan ekstensi browser."
    }
    </script>

        {{-- Structured Data (JSON-LD) - Contoh untuk WebPage --}}
        <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebPage",
      "name": "Dashboard Pengguna - {{ config('app.name') }}",
      "description": "Dashboard utama pengguna {{ config('app.name') }} untuk mengakses dan mengelola akun aplikasi premium mereka.",
      "url": "{{ route('user.dashboard') }}",
      "dateModified": "{{ now()->toIso8601String() }}", // Tanggal halaman dimuat/modify terakhir
      "inLanguage": "id",
      "isPartOf": {
        "@type": "WebSite",
        "name": "{{ config('app.name') }}",
        "url": "{{ url('/') }}"
      },
      "potentialAction": {
        "@type": "SearchAction",
        "target": "{{ route('features') }}?q={search_term_string}", // Sesuaikan dengan route pencarian Anda jika ada
        "query-input": "required name=search_term_string"
      }
    }
    </script>
    @endpush

@section('content')
    <section class="bg-darkPink-900 py-28">
        <div class="container max-w-6xl mx-auto px-4">
            <p class="uppercase text-sweetPink-400 text-xs tracking-widest mb-4">Fitur</p>
            <h1 class="font-heading text-white text-4xl md:text-5xl font-bold mb-4">Fitur Satu Pintu</h1>
            <p class="text-white text-opacity-70 text-lg max-w-xl mb-20">Sebuah ekstensi browser yang memungkinkan
                Anda untuk login ke website premium favorit Anda hanya dengan satu kali login.</p>
            <div class="rounded-2xl border border-white border-opacity-20 py-6 pr-6 pl-6 md:pl-14 mb-10">
                <div class="flex flex-wrap items-center -m-4 mb-6">
                    <div class="w-full lg:w-1/3 p-4">
                        <h2 class="font-heading text-white text-4xl font-bold max-w-xs">Simple Login</h2>
                    </div>
                    <div class="w-full lg:w-2/3 p-4">
                        <div
                            class="rounded-xl px-6 md:px-12 py-14 bg-gradient-to-b from-pink-300 via-pink-700 to-darkPink-900">
                            <img class="rounded-xl object-cover w-full h-full" style="height:288px"
                                src="{{ asset('assets/img/auto-login-extension.png') }}" alt="" />
                        </div>
                    </div>
                </div>
                <div class="flex flex-wrap justify-between gap-6">
                    <div class="flex items-center gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20"
                            fill="none">
                            <path
                                d="M4.16666 10.8333L5.73222 12.3988C6.70853 13.3752 8.29145 13.3752 9.26774 12.3988L15.8333 5.83325"
                                stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="1.5"
                                stroke-linecap="round"></path>
                        </svg>
                        <p class="text-white text-sm">Login otomatis ke website favorit</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20"
                            fill="none">
                            <path
                                d="M4.16666 10.8333L5.73222 12.3988C6.70853 13.3752 8.29145 13.3752 9.26774 12.3988L15.8333 5.83325"
                                stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="1.5"
                                stroke-linecap="round"></path>
                        </svg>
                        <p class="text-white text-sm">Auto Login ke Ekstensi Satu Pintu</p>
                    </div>
                    <div class="flex items-center gap-4">
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20"
                            fill="none">
                            <path
                                d="M4.16666 10.8333L5.73222 12.3988C6.70853 13.3752 8.29145 13.3752 9.26774 12.3988L15.8333 5.83325"
                                stroke="white" style="stroke:white;stroke-opacity:1;" stroke-width="1.5"
                                stroke-linecap="round"></path>
                        </svg>
                        <p class="text-white text-sm">Lebih Banyak Website Premium</p>
                    </div>
                </div>
            </div>
            <div class="rounded-2xl border border-white border-opacity-20 py-6 pr-6 pl-6 md:pl-14 mb-10">
                <div class="flex flex-wrap items-center -m-4">
                    <div class="w-full lg:w-1/3 p-4">
                        <h2 class="font-heading text-white text-4xl font-bold max-w-xs">Akses Banyak Website Premium
                        </h2>
                    </div>
                    <div class="w-full lg:w-2/3 p-4">
                        <div
                            class="rounded-xl px-6 md:px-12 py-14 bg-gradient-to-t from-pink-300 via-pink-700 to-darkPink-900">
                            <img class="rounded-xl object-cover w-full h-full" style="height:288px"
                                src="{{ asset('assets/img/website-premium.png') }}" alt="" />
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <section class="bg-darkPink-900 pt-20 pb-44" x-data="{ activeSlide: 1, slideCount: {{ count($testimonials) }} }">
        <div class="container mx-auto px-4">
            <div class="max-w-3xl mx-auto">
                <img class="mx-auto mb-10" src="template-assets/images/testimonials/quote.svg" alt="" />
                <div class="overflow-hidden">
                    <div class="whitespace-nowrap transition-transform duration-500 ease-in-out"
                        :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'">
                        @foreach ($testimonials as $testimonial)
                            <div class="inline-block w-full whitespace-normal">
                                <h1
                                    class="font-heading text-center text-white text-3xl md:text-5xl font-semibold mb-10 max-w-md md:max-w-3xl mx-auto">
                                    <span>{{ $testimonial->text_start }}</span>
                                    <span class="text-pink-500">{{ $testimonial->text_highlight }}</span>
                                    <span>{{ $testimonial->text_end }}</span>
                                </h1>
                            </div>
                        @endforeach
                    </div>
                </div>
                <div class="w-px h-20 mx-auto bg-white bg-opacity-20 mb-6"></div>
                <div class="flex justify-between gap-4 mb-8 sm:mb-0">
                    <div class="hidden sm:block">
                        <a class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full shadow-pink hover:shadow-none focus:shadow-none"
                            href="#"
                            x-on:click.prevent="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount">
                            <div class="absolute inset-0 bg-gradient-to-b from-pink-400 to-pink-500 rounded-full">
                            </div>
                            <div
                                class="relative z-50 flex items-center py-2 px-4 w-14 h-14 bg-pink-500 group-hover:bg-pink-600 group-focus:bg-pink-600 rounded-full transition duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewbox="0 0 24 24" fill="none">
                                    <path d="M15.75 19.5L8.25 12L15.75 4.5" stroke="white"
                                        style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </svg>
                            </div>
                        </a>
                    </div>
                    <div class="overflow-hidden">
                        <div class="whitespace-nowrap transition-transform duration-500 ease-in-out"
                            :style="'transform: translateX(-' + (activeSlide - 1) * 100.5 + '%)'">
                            @foreach ($testimonials as $testimonial)
                                <div class="inline-block w-full whitespace-normal">
                                    <div
                                        class="rounded-full mx-auto bg-white bg-opacity-10 flex flex-row items-center justify-center gap-4 w-60 py-5">
                                        <div>
                                            <p class="text-white font-semibold">
                                                {{ $testimonial->author_name }}</p>
                                            <p class="text-gray-400 text-sm">{{ $testimonial->author_title }}
                                            </p>
                                        </div>
                                    </div>
                                </div>
                            @endforeach
                        </div>
                    </div>
                    <div class="hidden sm:block">
                        <a class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full shadow-pink hover:shadow-none focus:shadow-none"
                            href="#"
                            x-on:click.prevent="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1">
                            <div class="absolute inset-0 bg-gradient-to-b from-pink-400 to-pink-500 rounded-full">
                            </div>
                            <div
                                class="relative z-50 flex items-center py-2 px-4 w-14 h-14 bg-pink-500 group-hover:bg-pink-600 group-focus:bg-pink-600 rounded-full transition duration-200">
                                <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24"
                                    viewbox="0 0 24 24" fill="none">
                                    <path d="M8.25 4.5L15.75 12L8.25 19.5" stroke="white"
                                        style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round"
                                        stroke-linejoin="round"></path>
                                </svg>
                            </div>
                        </a>
                    </div>
                </div>
                <div class="flex sm:hidden justify-center gap-4">
                    <a class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full shadow-pink hover:shadow-none focus:shadow-none"
                        href="#" x-on:click.prevent="activeSlide = activeSlide > 1 ? activeSlide - 1 : slideCount">
                        <div class="absolute inset-0 bg-gradient-to-b from-pink-400 to-pink-500 rounded-full">
                        </div>
                        <div
                            class="relative z-50 flex items-center py-2 px-4 w-14 h-14 bg-pink-500 group-hover:bg-pink-600 group-focus:bg-pink-600 rounded-full transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24"
                                fill="none">
                                <path d="M15.75 19.5L8.25 12L15.75 4.5" stroke="white"
                                    style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </a>
                    <a class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full shadow-pink hover:shadow-none focus:shadow-none"
                        href="#" x-on:click.prevent="activeSlide = activeSlide < slideCount ? activeSlide + 1 : 1">
                        <div class="absolute inset-0 bg-gradient-to-b from-pink-400 to-pink-500 rounded-full">
                        </div>
                        <div
                            class="relative z-50 flex items-center py-2 px-4 w-14 h-14 bg-pink-500 group-hover:bg-pink-600 group-focus:bg-pink-600 rounded-full transition duration-200">
                            <svg xmlns="http://www.w3.org/2000/svg" width="24" height="24" viewbox="0 0 24 24"
                                fill="none">
                                <path d="M8.25 4.5L15.75 12L8.25 19.5" stroke="white"
                                    style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </svg>
                        </div>
                    </a>
                </div>
            </div>
        </div>
    </section>
    <section class="bg-darkPink-900 py-28">
        <div class="container mx-auto px-4">
            <div
                class="rounded-3xl w-full px-7 md:px-14 py-20 bg-gradient-to-t from-pink-300 via-pink-700 to-darkPink-900 relative h-96">
                <div class="relative z-50 flex flex-col justify-center items-start h-full">
                    <h1 class="font-heading text-white text-4xl md:text-5xl font-bold mb-10 max-w-md md:max-w-xl">
                        Terdapat Apa Saja Website Premium yang Tersedia?</h1><a
                        class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full"
                        href="#">
                        <div
                            class="absolute inset-0 bg-gradient-to-b from-white to-gray-500 group-focus:to-white opacity-40 group-focus:opacity-20 rounded-full">
                        </div>
                    </a>
                    <div
                        class="relative z-50 flex items-center py-3 px-5 bg-white group-hover:bg-white group-focus:bg-white group-hover:bg-opacity-80 group-focus:bg-opacity-80 rounded-full transition duration-200">
                        <a class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full"
                            href="#"> </a><a class="text-pinkSecondary-900" href="{{ route('features') }}">Lihat
                            Fitur</a>
                    </div>
                </div><img class="absolute right-0 top-0 object-cover h-full rounded-3xl"
                    src="{{ asset('assets/img/illustration-pink.svg') }}" alt="" />
            </div>
        </div>
    </section>
@endsection
