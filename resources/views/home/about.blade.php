@extends('layouts.appLayout')

{{-- Judul yang Lebih Spesifik dan Menarik untuk SEO --}}
@section('title', 'Tentang Satu Pintu - Tim Kami & Visi Membuka Akses Digital Indonesia')

{{-- Deskripsi yang Kaya Informasi untuk SEO --}}
@section('description', 'Kenali tim di balik Satu Pintu dan visi kami dalam merevolusi akses digital di Indonesia.
    Temukan bagaimana ekstensi browser kami memberikan kemudahan dan keamanan akses ke puluhan aplikasi premium.')

    {{-- Keywords yang Relevan untuk Halaman About --}}
@section('keywords', 'Satu Pintu, tentang kami, tim, visi, misi, ekstensi browser, akses digital, Indonesia, startup,
    teknologi, software')

    @push('seo')
        {{-- Canonical URL untuk mencegah duplikasi konten --}}
        <link rel="canonical" href="{{ route('about') }}" />

        {{-- Open Graph / Facebook --}}
        <meta property="og:title" content="Tentang Satu Pintu - Tim Kami & Visi Membuka Akses Digital Indonesia" />
        <meta property="og:description"
            content="Kenali tim visioner di balik Satu Pintu dan bagaimana ekstensi browser inovatif kami memberdayakan jutaan pengguna Indonesia dengan akses instan ke dunia digital." />
        <meta property="og:image" content="{{ asset('assets/img/og-image-about.png') }}" /> {{-- Gunakan gambar OG khusus untuk halaman About --}}
        <meta property="og:image:alt" content="Tim Satu Pintu di Indonesia" />
        <meta property="og:url" content="{{ route('about') }}" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="id_ID" />
        <meta property="og:site_name" content="{{ config('app.name') }}" />

        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="Tentang Satu Pintu - Tim Kami & Visi Membuka Akses Digital Indonesia" />
        <meta name="twitter:description"
            content="Kenali tim visioner di balik Satu Pintu dan bagaimana ekstensi browser inovatif kami memberdayakan jutaan pengguna Indonesia dengan akses instan ke dunia digital." />
        <meta name="twitter:image" content="{{ asset('assets/img/og-image-about.png') }}" /> {{-- Gunakan gambar yang sama dengan OG --}}
        <meta name="twitter:image:alt" content="Tim Satu Pintu di Indonesia" />
        {{-- Jika Anda memiliki akun Twitter resmi, tambahkan:
    <meta name="twitter:site" content="@SatuPintuID" />
    <meta name="twitter:creator" content="@SatuPintuID" />
    --}}

        {{-- Meta Tags Tambahan untuk SEO --}}
        <meta name="robots" content="index, follow" /> {{-- Pastikan halaman ini bisa diindeks --}}
        <meta name="author" content="{{ config('app.name') }}" />
        <meta name="geo.region" content="ID" />
        <meta name="language" content="id" />

        {{-- Structured Data (JSON-LD) - Organization --}}
        {{-- Ini akan menimpa structured data dari halaman lain jika diperlukan --}}
        <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "Organization",
      "name": "{{ config('app.name') }}",
      "url": "{{ url('/') }}",
      "logo": "{{ asset('assets/img/logo_satu_pintu.png') }}",
      "foundingDate": "2025", {{-- Sesuaikan dengan tahun berdiri sebenarnya --}}
      "founders": [
        {
          "@type": "Person",
          "name": "Nama Founder 1"
        }
        {{-- Tambahkan lebih banyak founder jika diperlukan
        ,
        {
          "@type": "Person",
          "name": "Nama Founder 2"
        }
        --}}
      ],
      "sameAs": [
        "https://www.instagram.com/satu_pintu.id"
      ],
      "description": "Satu Pintu adalah platform inovatif yang menyederhanakan akses ke puluhan aplikasi dan layanan digital premium melalui ekstensi browser yang aman dan mudah digunakan, memberdayakan individu dan bisnis di seluruh Indonesia."
    }
    </script>

        {{-- Structured Data (JSON-LD) - AboutPage --}}
        <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "AboutPage",
      "name": "Tentang {{ config('app.name') }}",
      "description": "Pelajari lebih lanjut tentang visi, misi, dan tim di balik {{ config('app.name') }}, platform yang merevolusi akses digital di Indonesia.",
      "url": "{{ route('about') }}",
      "mainEntity": {
        "@type": "Organization",
        "name": "{{ config('app.name') }}",
        "url": "{{ url('/') }}",
        "logo": "{{ asset('assets/img/logo_satu_pintu.png') }}",
        "foundingDate": "2025"
      }
    }
    </script>
    @endpush

@section('content')
    <section class="bg-darkPink-900 pb-28">
        <div class="bg-gradient-to-b from-pink-300 via-pink-700 to-darkPink-900 relative pt-32 pb-48 md:pb-64">
            <div class="container mx-auto px-4">
                <h1
                    class="font-heading text-white text-center text-4xl sm:text-5xl md:text-7xl font-bold max-w-sm sm:max-w-xl md:max-w-4xl mx-auto">
                    Tim Satu Pintu: Membuka Akses Digital Indonesia</h1>
            </div>
        </div>
        <div class="pt-24">
            <div class="container mx-auto px-4">
                <div class="flex flex-wrap -m-4 mb-48">
                    <div class="w-full lg:w-1/2 p-4">
                        <div class="rounded-3xl p-12 bg-gradient-to-t from-blue-300 via-blue-700 to-darkBlue-900 h-full">
                            <div class="flex items-center flex-wrap gap-4 mb-6">
                                <p class="uppercase text-white text-opacity-70 text-lg font-medium">EKSTENSI SATU PINTU</p>
                            </div>
                            <p class="text-white text-2xl font-semibold max-w-md">Mengubah cara Indonesia mengakses dunia
                                digital - satu klik untuk semua kebutuhan online Anda dengan keamanan dan kemudahan terbaik.
                            </p>
                        </div>
                    </div>
                    <div class="w-full lg:w-1/2 p-4">
                        <div class="rounded-3xl p-4 bg-gradient-to-b from-blue-300 via-blue-700 to-darkBlue-900 h-full">
                            <div class="rounded-2xl bg-darkBlue-900 p-12 ">
                                <div class="flex flex-wrap justify-between gap-6">
                                    <div>
                                        <p class="text-white text-4xl font-bold mb-1">2025</p>
                                        <p class="text-white text-opacity-70">Lahir di Indonesia</p>
                                    </div>
                                    <div>
                                        <p class="text-white text-4xl font-bold mb-1">850+</p>
                                        <p class="text-white text-opacity-70">Pengguna Setia</p>
                                    </div>
                                    <div>
                                        <p class="text-white text-4xl font-bold mb-1">90+</p>
                                        <p class="text-white text-opacity-70">Website Premium</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- Join Our Community Section -->
                @if ($communitySetting && $communitySetting->about_section_enabled)
                    <div class="bg-pinkSecondary-900 rounded-3xl py-20 px-4">
                        <p class="uppercase text-center text-sweetPink-400 tracking-widest text-xs mb-4">
                            {{ $communitySetting->about_section_pretitle ?? 'KOMUNITAS SATU PINTU' }}
                        </p>
                        <h2 class="font-heading text-white text-center text-4xl md:text-5xl font-bold mb-4">
                            {{ $communitySetting->about_section_title ?? 'Bergabung di Channel WhatsApp Kami' }}
                        </h2>
                        <p class="text-white text-opacity-70 mb-10 text-center max-w-4xl mx-auto">
                            {{ $communitySetting->about_section_description ?? 'Jadilah yang pertama tahu! Dapatkan update terbaru ekstensi Satu Pintu, fitur-fitur premium, tips keamanan online, dan promo spesial langsung dari tim kami. Komunitas aktif dengan pengguna Satu Pintu siap berbagi pengalaman.' }}
                        </p>
                        <div class="flex justify-center">
                            <a class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full shadow-pink"
                                href="{{ $communitySetting->about_section_button_url ?? '#' }}">
                                <div
                                    class="absolute inset-0 bg-gradient-to-b from-white to-gray-500 group-focus:to-white opacity-40 group-focus:opacity-20 rounded-full">
                                </div>
                                <div
                                    class="relative z-50 flex items-center py-3 px-5 bg-white group-hover:bg-opacity-80 group-focus:bg-opacity-80 rounded-full transition duration-200">
                                    <p class="text-pinkSecondary-900">
                                        {{ $communitySetting->about_section_button_text ?? 'Bergabung Sekarang' }}</p>
                                </div>
                            </a>
                        </div>
                    </div>
                @endif
            </div>
        </div>
    </section>
    <section class="bg-darkPink-900 pt-24 pb-10">
        <div class="container mx-auto px-4">
            <div class="pb-24 mb-24 border-b border-white border-opacity-20 border-dashed">
                <div class="flex items-start justify-between flex-wrap gap-6">
                    <div class="order-last sm:order-first">
                        <h1 class="font-heading text-white text-4xl md:text-6xl font-bold mb-6">Satu Pintu, Akses Tanpa
                            Batas</h1><a
                            class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full"
                            href="{{ auth()->check() ? route('payment.index') : route('login') }}">
                            <div
                                class="absolute inset-0 bg-gradient-to-b from-white to-gray-500 group-focus:to-white opacity-40 group-focus:opacity-20 rounded-full">
                            </div>
                            <div
                                class="relative z-50 flex items-center py-2 px-4 bg-white group-hover:bg-opacity-80 group-focus:bg-opacity-80 rounded-full transition duration-200">
                                <p class="text-pinkSecondary-900">Coba Sekarang</p>
                            </div>
                        </a>
                    </div>
                    <div class="relative">
                        <div class="absolute left-0 top-0 bg-pink-500 blur-xl filter opacity-50 h-full w-full"></div><img
                            class="h-16 relative z-50" src="{{ asset('assets/img/logo_satu_pintu.png') }}"
                            alt="Logo Satu Pintu" />
                    </div>
                </div>
            </div>

            <h2 class="font-heading text-white text-4xl font-bold mb-4">Benefit Berlangganan Satu Pintu</h2>
            <p class="text-white text-opacity-70 mb-16 max-w-2xl">Pilih paket yang sesuai dengan kebutuhan bisnis Anda dan
                nikmati kemudahan pembukuan otomatis dengan Satu Pintu.</p>
            <div class="flex justify-center flex-wrap">
                @php
                    $chunks = array_chunk($benefits->toArray(), 3);
                @endphp
                @foreach ($chunks as $index => $benefitRow)
                    <div class="flex flex-wrap -m-4 {{ $index === 0 ? 'lg:mb-16' : 'mb-24' }}">
                        @foreach ($benefitRow as $benefit)
                            <div class="w-full lg:w-1/3 p-4">
                                <div class="bg-gradient-to-b from-pink-300 via-pink-700 to-darkPink-900 rounded-2xl p-px">
                                    <div class="bg-darkPink-900 rounded-2xl p-8">
                                        <p class="text-white text-lg font-semibold mb-2">{{ $benefit['title'] }}</p>
                                        <p class="text-white text-opacity-70 max-w-xs">{{ $benefit['description'] }}</p>
                                    </div>
                                </div>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
        </div>
    </section>
@endsection
