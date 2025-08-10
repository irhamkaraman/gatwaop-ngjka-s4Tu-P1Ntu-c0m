@php
    $navbarList = [
        [
            'name' => 'Home',
            'route' => route('home'),
        ],
        [
            'name' => 'Tentang',
            'route' => route('about'),
        ],
        [
            'name' => 'Fitur',
            'route' => route('features'),
        ],
        [
            'name' => 'Harga',
            'route' => route('pricing'),
        ],
        [
            'name' => 'Blog',
            'route' => route('blog'),
        ]
    ];

    $navbarNamePage = 'Satu Pintu';

    if (auth()->check()) {
        $navbarSign = 'Dashboard';
    } else {
        $navbarSign = 'Sign In';
    }

    $navbarLogo =
        '<a href="' .
        route('home') .
        '" class="flex items-center gap-3" x-data="{ colors: [\'#FF69B4\', \'#FF1493\', \'#C71585\', \'#DB7093\'], currentColorIndex: 0 }"
                            x-init="setInterval(() => { currentColorIndex = (currentColorIndex + 1) % colors.length }, 1000)">
                            <img src="' .
        asset('assets/img/logo_satu_pintu.png') .
        '" alt="Logo Satu Pintu"
                                width="40" />
                            <span class="font-heading text-2xl font-bold tracking-wider transition-all duration-500"
                                :style="{ \'text-shadow\': `0 0 10px ${colors[currentColorIndex]}`, \'color\': \'white\' }">
                                ' .
        $navbarNamePage .
        '
                            </span>
                        </a>';
@endphp

@if (Route::currentRouteName() == 'about')
    <section x-data="{ mobileNavOpen: false }">
        <nav class="py-5 bg-darkPink-900">
            <div class="container mx-auto px-4">
                <div class="flex items-center justify-between">
                    {!! $navbarLogo !!}
                    <div class="hidden lg:flex gap-2 p-1 rounded-full bg-white bg-opacity-10">
                        @foreach ($navbarList as $item)
                            <a class="px-3 py-2 rounded-full text-white text-sm hover:bg-white hover:bg-opacity-20 transition duration-200"
                                href="{{ $item['route'] }}">{{ $item['name'] }}</a>
                        @endforeach
                    </div>
                    <a class="hidden lg:flex items-center gap-2 text-white hover:text-pink-500 transition duration-200"
                        href="{{ auth()->check() ? route('user.dashboard') : route('login') }}">
                        <span class="text-sm font-medium">{{ $navbarSign }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16"
                            fill="none">
                            <path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </svg>
                    </a>
                    <button class="lg:hidden" x-on:click="mobileNavOpen = !mobileNavOpen">
                        <svg width="51" height="51" viewbox="0 0 56 56" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <rect width="56" height="56" rx="28" fill="white"></rect>
                            <path d="M37 32H19M37 24H19" stroke="black" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </nav>
        <div class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-xs z-50"
            :class="{ 'hidden': !mobileNavOpen, 'block': mobileNavOpen }">
            <div class="fixed inset-0 bg-black opacity-20" x-on:click="mobileNavOpen = !mobileNavOpen"></div>
            <nav class="relative p-8 w-full h-full bg-white overflow-y-auto">
                <div class="flex items-center justify-between"><a class="inline-block" href="#"></a>
                    <button x-on:click="mobileNavOpen = !mobileNavOpen">
                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 18L18 6M6 6L18 18" stroke="#111827" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>
                <ul class="flex flex-col gap-12 py-12 my-12">
                    @foreach ($navbarList as $item)
                        <li>
                            <a class="text-sm font-medium" href="{{ $item['route'] }}">
                                {{ $item['name'] }}
                            </a>
                        </li>
                    @endforeach
                </ul>
                <div class="text-center"><a
                        class="inline-flex items-center gap-2 text-black hover:text-opacity-80 transition duration-200"
                        href="{{ auth()->check() ? route('user.dashboard') : route('login') }}"><span
                            class="text-sm font-medium">{{ $navbarSign }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16"
                            fill="none">
                            <path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </svg></a></div>
            </nav>
        </div>
    </section>
@elseif (Route::currentRouteName() == 'home')
    <section class="bg-gradient-to-t from-pink-300 via-pink-700 to-darkPink-900" x-data="{ mobileNavOpen: false }">
        <div class="container mx-auto px-4">
            <nav class="py-5 border-b border-white border-opacity-10">
                <div class="container mx-auto px-4">
                    <div class="flex items-center justify-between">
                        {!! $navbarLogo !!}
                        <div class="hidden lg:flex gap-2 p-1 rounded-full bg-white bg-opacity-10">
                            @foreach ($navbarList as $item)
                                <a class="px-3 py-2 rounded-full text-white text-sm hover:bg-white hover:bg-opacity-20 transition duration-200"
                                    href="{{ $item['route'] }}">{{ $item['name'] }}</a>
                            @endforeach
                        </div>
                        <a class="hidden lg:flex items-center gap-2 text-white hover:text-pink-500 transition duration-200"
                            href="{{ auth()->check() ? route('user.dashboard') : route('login') }}"><span class="text-sm font-medium">{{ $navbarSign }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16"
                                fill="none">
                                <path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg></a>
                        <button class="lg:hidden" x-on:click="mobileNavOpen = !mobileNavOpen">
                            <svg width="51" height="51" viewbox="0 0 56 56" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <rect width="56" height="56" rx="28" fill="white"></rect>
                                <path d="M37 32H19M37 24H19" stroke="black" stroke-width="1.5" stroke-linecap="round"
                                    stroke-linejoin="round"></path>
                            </svg>
                        </button>
                    </div>
                </div>
            </nav>
            <div class="relative pt-24 pb-14"><img
                    class="hidden lg:block absolute left-16 xl:left-36 2xl:left-56 3xl:left-96 top-56"
                    src="{{ asset('assets/img/stars-pattern1.svg') }}" alt="" /><img
                    class="hidden lg:block absolute right-4 xl:right-36 2xl:right-56 3xl:right-96 top-56"
                    src="{{ asset('assets/img/stars-pattern2.svg') }}" alt="" />
                <div class="relative z-50">
                    <h1
                        class="font-heading text-white text-center text-4xl sm:text-5xl md:text-7xl font-bold max-w-6xl mx-auto mb-6">
                        Dapatkan Akses Website Premium dengan Satu Pintu
                    </h1>
                    <p class="text-center text-white max-w-xl mx-auto text-lg mb-12">Buka pintu menuju akses tak
                        terbatas!
                        Nikmati berbagai website premium favorit Anda hanya dengan satu kali login yang mudah dan aman.
                    </p>
                    <div class="mb-40 text-center">
                        <a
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
                    <div class="flex justify-center">
                        <img class="w-full lg:w-2/3 object-cover"
                            src="{{ asset('assets/img/extension-satu-pintu.png') }}" alt="" />
                    </div>
                </div>
            </div>
            <div class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-xs z-50"
                :class="{ 'hidden': !mobileNavOpen, 'block': mobileNavOpen }">
                <div class="fixed inset-0 bg-black opacity-20" x-on:click="mobileNavOpen = !mobileNavOpen"></div>
                <nav class="relative p-8 w-full h-full bg-white overflow-y-auto">
                    <div class="flex items-center justify-between"><a class="inline-block" href="#"><img
                                src="images/logo-black.svg" alt="" /></a>
                        <button x-on:click="mobileNavOpen = !mobileNavOpen">
                            <svg width="24" height="24" viewbox="0 0 24 24" fill="none"
                                xmlns="http://www.w3.org/2000/svg">
                                <path d="M6 18L18 6M6 6L18 18" stroke="#111827" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg>
                        </button>
                    </div>
                    <ul class="flex flex-col gap-12 py-12 my-12">
                        @foreach ($navbarList as $item)
                            <li>
                                <a class="text-sm font-medium" href="{{ $item['route'] }}">
                                    {{ $item['name'] }}
                                </a>
                            </li>
                        @endforeach
                    </ul>
                    <div class="text-center"><a
                            class="inline-flex items-center gap-2 text-black hover:text-opacity-80 transition duration-200"
                            href="{{ auth()->check() ? route('user.dashboard') : route('login') }}">
                            <span class="text-sm font-medium">{{ auth()->check() ? 'Dashboard' : 'Sign in' }}</span>
                            <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16"
                                viewbox="0 0 16 16" fill="none">
                                <path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2"
                                    stroke-linecap="round" stroke-linejoin="round"></path>
                            </svg></a></div>
                </nav>
            </div>
    </section>
@else
    <section x-data="{ mobileNavOpen: false }">
        <nav class="py-5 bg-darkPink-900">
            <div class="container mx-auto px-4">
                <div class="flex items-center justify-between">
                    {!! $navbarLogo !!}
                    <div class="hidden lg:flex gap-2 p-1 rounded-full bg-white bg-opacity-10">
                        @foreach ($navbarList as $item)
                            <a class="px-3 py-2 rounded-full text-white text-sm hover:bg-white hover:bg-opacity-20 transition duration-200"
                                href="{{ $item['route'] }}">{{ $item['name'] }}</a>
                        @endforeach
                    </div>
                    <a class="hidden lg:flex items-center gap-2 text-white hover:text-pink-500 transition duration-200"
                        href="{{ auth()->check() ? route('user.dashboard') : route('login') }}"><span class="text-sm font-medium">{{ auth()->check() ? 'Dashboard' : 'Sign in' }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16"
                            fill="none">
                            <path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg></a>
                    <button class="lg:hidden" x-on:click="mobileNavOpen = !mobileNavOpen">
                        <svg width="51" height="51" viewbox="0 0 56 56" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <rect width="56" height="56" rx="28" fill="white"></rect>
                            <path d="M37 32H19M37 24H19" stroke="black" stroke-width="1.5" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>
            </div>
        </nav>
        <div class="hidden fixed top-0 left-0 bottom-0 w-5/6 max-w-xs z-50"
            :class="{ 'hidden': !mobileNavOpen, 'block': mobileNavOpen }">
            <div class="fixed inset-0 bg-black opacity-20" x-on:click="mobileNavOpen = !mobileNavOpen"></div>
            <nav class="relative p-8 w-full h-full bg-white overflow-y-auto">
                <div class="flex items-center justify-between"><a class="inline-block" href="#"></a>
                    <button x-on:click="mobileNavOpen = !mobileNavOpen">
                        <svg width="24" height="24" viewbox="0 0 24 24" fill="none"
                            xmlns="http://www.w3.org/2000/svg">
                            <path d="M6 18L18 6M6 6L18 18" stroke="#111827" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </svg>
                    </button>
                </div>
                <ul class="flex flex-col gap-12 py-12 my-12">
                    @foreach ($navbarList as $item)
                        <li><a class="text-sm font-medium" href="{{ $item['route'] }}">{{ $item['name'] }}</a></li>
                    @endforeach
                </ul>
                <div class="text-center"><a
                        class="inline-flex items-center gap-2 text-black hover:text-opacity-80 transition duration-200"
                        href="{{ auth()->check() ? route('user.dashboard') : route('login') }}"><span class="text-sm font-medium">{{ auth()->check() ? 'Dashboard' : 'Sign in' }}</span>
                        <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16"
                            fill="none">
                            <path d="M5.5 3L10.5 8L5.5 13" stroke="currentColor" stroke-width="2"
                                stroke-linecap="round" stroke-linejoin="round"></path>
                        </svg></a></div>
            </nav>
        </div>
    </section>
@endif
