@php
    $footerTextLogo =
        '<a href="' .
        route('home') .
        '" class="flex items-center gap-3" x-data="{ colors: [\'#FF69B4\', \'#FF1493\', \'#C71585\', \'#DB7093\'], currentColorIndex: 0 }" x-init="setInterval(() => { currentColorIndex = (currentColorIndex + 1) % colors.length }, 1000)">';
    $footerTextLogo .=
        '<span class="font-heading text-2xl font-bold tracking-wider transition-all duration-500" :style="{ \'text-shadow\': `0 0 10px ${colors[currentColorIndex]}`, \'color\': \'white\' }">';
    $footerTextLogo .= isset($navbarNamePage) ? $navbarNamePage : 'Satu Pintu';
    $footerTextLogo .= '</span></a>';
@endphp
<section class="bg-darkPink-900 py-20">
    <div class="container mx-auto px-4">
        <div class="pb-20 border-b border-white border-opacity-30 mb-10">
            <div class="flex flex-wrap justify-between -m-4">
                <div class="w-full lg:w-1/6 p-4 flex flex-col gap-4">
                    <a class="flex items-center" href="{{ route('home') }}">
                        <img class="h-16" src="{{ asset('assets/img/logo_satu_pintu.png') }}" alt="" />
                    </a>
                    {!! $footerTextLogo !!}
                </div>
                <div class="w-full sm:w-1/2 lg:w-1/6 p-4">
                    <ul class="flex flex-col gap-6">
                        <li><a class="text-white hover:text-opacity-70 text-xl transition duration-200"
                                href="{{ route('pricing') }}">Harga</a></li>
                        <li><a class="text-white hover:text-opacity-70 text-xl transition duration-200"
                                href="{{ route('features') }}">Fitur</a></li>
                    </ul>
                </div>
                <div class="w-full sm:w-1/2 lg:w-1/6 p-4">
                    <ul class="flex flex-col gap-6">
                        <li><a class="text-white hover:text-opacity-70 text-xl transition duration-200"
                                href="{{ route('about') }}">Tentang</a></li>
                        <li><a class="text-white hover:text-opacity-70 text-xl transition duration-200"
                                href="{{ route('blog') }}">Blog</a></li>
                    </ul>
                </div>
                <div class="w-full sm:w-1/2 lg:w-1/6 p-4">
                    <ul class="flex flex-col gap-6">
                        <li><a class="text-white hover:text-opacity-70 text-xl transition duration-200"
                                href="https://instagram.com/satu_pintu.id">Kontak Kami</a></li>
                        <li><a class="text-white hover:text-opacity-70 text-xl transition duration-200"
                                href="https://instagram.com/satu_pintu.id">Privacy Policy</a></li>
                    </ul>
                </div>
            </div>
        </div>
        <div class="flex justify-between items-center flex-wrap gap-6">
            <p class="text-white">© Satu Pintu. All rights reserved.</p>
            {{-- <div class="flex flex-wrap gap-6">
                <a href="#">
                    <img src="template-assets/images/logos/twitter-x-logo.svg" alt="" />
                </a>
            </div> --}}
        </div>
    </div>
</section>
