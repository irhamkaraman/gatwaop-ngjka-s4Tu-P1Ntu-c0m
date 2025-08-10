@extends('layouts.appLayout')

{{-- Judul yang Dioptimalkan --}}
@section('title', 'Fitur Satu Pintu - Akses Otomatis ke Puluhan Website Premium')

{{-- Deskripsi yang Dioptimalkan --}}
@section('description', 'Jelajahi fitur unggulan Satu Pintu dan akses otomatis ke puluhan website premium populer. Hemat
    waktu dengan login satu klik dan pembukuan otomatis.')

    {{-- Keywords yang Dioptimalkan --}}
@section('keywords', 'Satu Pintu, fitur, website didukung, aplikasi premium, login otomatis, ekstensi browser, puluhan
    website, akses instan, produktivitas')

    @push('seo')
        {{-- Canonical URL --}}
        <link rel="canonical" href="{{ route('features') }}" />

        {{-- Open Graph / Facebook --}}
        <meta property="og:title" content="Fitur Satu Pintu - Akses Otomatis ke Puluhan Website Premium" />
        <meta property="og:description"
            content="Temukan bagaimana Satu Pintu merevolusi cara Anda mengakses website dengan fitur login otomatis ke puluhan platform populer. Tingkatkan produktivitas Anda sekarang!" />
        <meta property="og:image" content="{{ asset('assets/img/og-image-features.png') }}" /> {{-- Gunakan gambar khusus --}}
        <meta property="og:image:alt" content="Ilustrasi Fitur Satu Pintu - Akses ke Puluhan Website" />
        <meta property="og:url" content="{{ route('features') }}" />
        <meta property="og:type" content="website" />
        <meta property="og:locale" content="id_ID" />
        <meta property="og:site_name" content="{{ config('app.name') }}" />

        {{-- Twitter Card --}}
        <meta name="twitter:card" content="summary_large_image" />
        <meta name="twitter:title" content="Fitur Satu Pintu - Akses Otomatis ke Puluhan Website Premium" />
        <meta name="twitter:description"
            content="Temukan bagaimana Satu Pintu merevolusi cara Anda mengakses website dengan fitur login otomatis ke puluhan platform populer. Tingkatkan produktivitas Anda sekarang!" />
        <meta name="twitter:image" content="{{ asset('assets/img/og-image-features.png') }}" /> {{-- Gunakan gambar yang sama --}}
        <meta name="twitter:image:alt" content="Ilustrasi Fitur Satu Pintu - Akses ke Puluhan Website" />

        {{-- Meta Tags Tambahan --}}
        <meta name="robots" content="index, follow" />
        <meta name="author" content="{{ config('app.name') }}" />

        {{-- Structured Data (JSON-LD) - WebPage --}}
        <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "WebPage",
      "name": "Fitur Satu Pintu - Akses Otomatis ke Puluhan Website Premium",
      "description": "Jelajahi fitur unggulan Satu Pintu dan akses otomatis ke puluhan website premium populer. Hemat waktu dengan login satu klik dan pembukuan otomatis.",
      "url": "{{ route('features') }}",
      "dateModified": "{{ now()->toIso8601String() }}",
      "inLanguage": "id",
      "isPartOf": {
        "@type": "WebSite",
        "name": "{{ config('app.name') }}",
        "url": "{{ url('/') }}"
      },
      "mainEntity": {
        "@type": "SoftwareApplication",
        "name": "Ekstensi Browser Satu Pintu",
        "operatingSystem": "Windows 10, macOS 10.14, Chrome OS, Linux",
        "offers": {
          "@type": "Offer",
          "price": "0",
          "priceCurrency": "IDR"
        }
      }
    }
    </script>

        {{-- Structured Data (JSON-LD) - ItemList untuk Situs --}}
        @if (isset($premiumSites) && isset($eliteSites))
            <script type="application/ld+json">
    {
      "@context": "https://schema.org",
      "@type": "ItemList",
      "name": "Website yang Didukung oleh Satu Pintu",
      "description": "Daftar puluhan website premium yang dapat diakses secara otomatis melalui ekstensi browser Satu Pintu.",
      "numberOfItems": {{ $premiumSites->count() + $eliteSites->count() }},
      "itemListElement": [
        @foreach ($premiumSites as $index => $site)
        {
          "@type": "WebSite",
          "position": {{ $index + 1 }},
          "name": "{{ $site->name }}",
          "url": "{{ $site->url ?? '#' }}",
          "description": "{{ $site->description ?? 'Website Premium yang didukung oleh Satu Pintu' }}"
        }@if(!$loop->last),@endif
        @endforeach
        @foreach ($eliteSites as $site)
        ,
        {
          "@type": "WebSite",
          "position": {{ $loop->iteration + $premiumSites->count() }},
          "name": "{{ $site->name }}",
          "url": "{{ $site->url ?? '#' }}",
          "description": "{{ $site->description ?? 'Website Elite yang didukung oleh Satu Pintu' }}"
        }
        @endforeach
      ]
    }
    </script>
        @endif

    @endpush

    @push('styles')
        <script src="https://cdn.jsdelivr.net/npm/@tailwindcss/browser@4"></script>
    @endpush

@section('content')
    <section class="bg-darkPink-900">
        <div class="min-h-screen relative">
            <div class="container mx-auto px-4 py-16">
                <!-- Header Section -->
                <div class="text-center mb-12">
                    <h1 class="font-heading text-white text-4xl md:text-5xl font-bold mb-4">
                        Website yang Didukung
                    </h1>
                    <p class="text-white text-opacity-70 text-lg max-w-2xl mx-auto">
                        Satu Pintu mendukung pembukuan otomatis untuk berbagai website populer.
                        Pilih paket langganan Anda untuk melihat website yang tersedia.
                    </p>
                </div>

                <!-- Tab Navigation -->
                <div class="flex justify-center mb-8">
                    <div class="bg-white/10 backdrop-blur-sm rounded-full p-1 flex space-x-1">
                        <button id="premium-tab" onclick="switchTab('premium')"
                            class="px-6 py-3 rounded-full text-white font-semibold transition-all duration-300 tab-btn active">
                            <span class="flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path
                                        d="M9.049 2.927c.3-.921 1.603-.921 1.902 0l1.07 3.292a1 1 0 00.95.69h3.462c.969 0 1.371 1.24.588 1.81l-2.8 2.034a1 1 0 00-.364 1.118l1.07 3.292c.3.921-.755 1.688-1.54 1.118l-2.8-2.034a1 1 0 00-1.175 0l-2.8 2.034c-.784.57-1.838-.197-1.539-1.118l1.07-3.292a1 1 0 00-.364-1.118L2.98 8.72c-.783-.57-.38-1.81.588-1.81h3.461a1 1 0 00.951-.69l1.07-3.292z" />
                                </svg>
                                <span>Premium</span>
                            </span>
                        </button>
                        <button id="elite-tab" onclick="switchTab('elite')"
                            class="px-6 py-3 rounded-full text-white font-semibold transition-all duration-300 tab-btn">
                            <span class="flex items-center space-x-2">
                                <svg class="w-5 h-5" fill="currentColor" viewBox="0 0 20 20">
                                    <path d="M9 12l2 2 4-4m6 2a9 9 0 11-18 0 9 9 0 0118 0z" />
                                </svg>
                                <span>Elite</span>
                            </span>
                        </button>
                    </div>
                </div>

                <!-- Content Sections -->
                <div id="premium-content" class="tab-content active">
                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-white mb-2">Paket Premium</h2>
                        <p class="text-white text-opacity-70">{{ $premiumSites->count() }}+ Website Premium dengan paket
                            tambahan {{ $eliteSites->count() }}+ Website Elite</p>
                    </div>
                    <div class="grid grid-cols-3 md:grid-cols-6 gap-4 md:gap-6 max-w-6xl mx-auto">
                        @foreach ($premiumSites as $site)
                            <div
                                class="bg-white/10 backdrop-blur-sm rounded-xl p-4 md:p-6 hover:bg-white/20 transition-all duration-300 transform hover:scale-105">
                                <div class="flex justify-center mb-3 md:mb-4">
                                    <img src="{{ asset('storage/' . $site->logo_path) }}" alt="{{ $site->name }}"
                                        class="w-12 h-12 md:w-16 md:h-16 rounded-lg object-cover">
                                </div>
                                <h3 class="text-white text-center font-semibold text-xs md:text-sm">{{ $site->name }}
                                </h3>
                            </div>
                        @endforeach
                    </div>
                </div>

                <div id="elite-content" class="tab-content" style="display: none;">
                    <div class="text-center mb-8">
                        <h2 class="text-2xl font-bold text-white mb-2">Paket Elite</h2>
                        <p class="text-white text-opacity-70">{{ $eliteSites->count() }}+ Website Elite dengan paket murah
                        </p>
                    </div>
                    <div class="grid grid-cols-3 md:grid-cols-6 gap-4 md:gap-6 max-w-6xl mx-auto">
                        @foreach ($eliteSites as $site)
                            <div
                                class="bg-white/10 backdrop-blur-sm rounded-xl p-4 md:p-6 hover:bg-white/20 transition-all duration-300 transform hover:scale-105">
                                <div class="flex justify-center mb-3 md:mb-4">
                                    <img src="{{ asset('storage/' . $site->logo_path) }}" alt="{{ $site->name }}"
                                        class="w-12 h-12 md:w-16 md:h-16 rounded-lg object-cover">
                                </div>
                                <h3 class="text-white text-center font-semibold text-xs md:text-sm">{{ $site->name }}
                                </h3>
                            </div>
                        @endforeach
                    </div>
                </div>

                <!-- Upgrade Section -->
                <div class="text-center mt-16">
                    <div class="bg-gradient-to-r from-pink-500 to-pink-600 rounded-2xl p-8 max-w-2xl mx-auto">
                        <h3 class="text-white text-2xl font-bold mb-4">Ingin Akses Dengan Banyak Website?</h3>
                        <p class="text-white text-opacity-90 mb-6">
                            Silahkan langganan paket Premium atau Elite untuk mendapatkan akses ke lebih banyak website.
                        </p>
                        <a href="{{ route('pricing') }}"
                            class="bg-white text-pink-500 px-8 py-3 rounded-full font-bold hover:bg-gray-100 transition-colors">
                            Langganan Sekarang
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

@endsection
@push('scripts')
    <script>
        function switchTab(tabName) {
            // Hide all tab contents
            document.querySelectorAll('.tab-content').forEach(content => {
                content.style.display = 'none';
                content.classList.remove('active');
            });

            // Remove active class from all tabs
            document.querySelectorAll('.tab-btn').forEach(btn => {
                btn.classList.remove('active');
            });

            // Show selected tab content with animation
            const selectedContent = document.getElementById(tabName + '-content');
            selectedContent.style.display = 'block';
            // Trigger reflow to ensure animation plays
            void selectedContent.offsetWidth;
            selectedContent.classList.add('active');

            // Add active class to selected tab
            document.getElementById(tabName + '-tab').classList.add('active');
        }

        // Add active tab styling
        const style = document.createElement('style');
        style.textContent = `
    .tab-btn.active {
        background: rgba(255, 255, 255, 0.2);
        backdrop-filter: blur(10px);
    }

    .tab-content {
        opacity: 0;
        transform: translateY(10px);
    }

    .tab-content.active {
        animation: fadeIn 0.3s ease-in-out forwards;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
`;
        document.head.appendChild(style);
    </script>
@endpush
