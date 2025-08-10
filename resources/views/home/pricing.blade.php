@extends('layouts.appLayout')

@section('title', 'Harga')

@section('content')
    <section class="bg-darkPink-900 py-24">
        <div class="container mx-auto px-4">
            <h1 class="font-heading text-white text-center text-5xl font-bold mb-4">Paket Langganan</h1>
            <p class="text-white text-center text-opacity-70 mb-10">Pilih paket langganan yang sesuai dengan kebutuhanmu.</p>
            <div class="overflow-x-auto">
                <div class="flex items-end lg:justify-center gap-8">
                    @foreach ($plans as $index => $plan)
                        <div
                            class="flex-shrink-0 rounded-2xl border border-white border-opacity-30 @if ($index == 1) border-pink-500 @endif">
                            @if ($index == 1)
                                <div class="flex items-center justify-center gap-2 mb-2 bg-pink-500 px-3 py-2">
                                    <svg xmlns="http://www.w3.org/2000/svg" width="16" height="16" viewbox="0 0 16 16"
                                        fill="none">
                                        <path fill-rule="evenodd" clip-rule="evenodd"
                                            d="M6.00001 3C6.10865 3.00002 6.21433 3.03543 6.30105 3.10087C6.38778 3.1663 6.45083 3.2582 6.48067 3.36267L7.02267 5.26C7.13937 5.66861 7.3583 6.04073 7.65879 6.34122C7.95927 6.6417 8.33139 6.86063 8.74001 6.97733L10.6373 7.51933C10.7417 7.54924 10.8336 7.61232 10.8989 7.69904C10.9643 7.78576 10.9996 7.8914 10.9996 8C10.9996 8.1086 10.9643 8.21424 10.8989 8.30096C10.8336 8.38768 10.7417 8.45076 10.6373 8.48067L8.74001 9.02267C8.33139 9.13937 7.95927 9.3583 7.65879 9.65878C7.3583 9.95927 7.13937 10.3314 7.02267 10.74L6.48067 12.6373C6.45077 12.7417 6.38769 12.8336 6.30097 12.8989C6.21425 12.9643 6.1086 12.9996 6.00001 12.9996C5.89141 12.9996 5.78577 12.9643 5.69905 12.8989C5.61233 12.8336 5.54925 12.7417 5.51934 12.6373L4.97734 10.74C4.86064 10.3314 4.64171 9.95927 4.34122 9.65878C4.04074 9.3583 3.66862 9.13937 3.26001 9.02267L1.36267 8.48067C1.25828 8.45076 1.16645 8.38768 1.10109 8.30096C1.03572 8.21424 1.00037 8.1086 1.00037 8C1.00037 7.8914 1.03572 7.78576 1.10109 7.69904C1.16645 7.61232 1.25828 7.54924 1.36267 7.51933L3.26001 6.97733C3.66862 6.86063 4.04074 6.6417 4.34122 6.34122C4.64171 6.04073 4.86064 5.66861 4.97734 5.26L5.51934 3.36267C5.54918 3.2582 5.61223 3.1663 5.69896 3.10087C5.78568 3.03543 5.89136 3.00002 6.00001 3ZM12 1C12.1116 0.999938 12.2199 1.03718 12.3079 1.10579C12.3958 1.17441 12.4583 1.27046 12.4853 1.37867L12.6573 2.06933C12.8147 2.696 13.304 3.18533 13.9307 3.34267L14.6213 3.51467C14.7298 3.54152 14.8261 3.6039 14.8949 3.69187C14.9637 3.77983 15.0011 3.88831 15.0011 4C15.0011 4.11169 14.9637 4.22017 14.8949 4.30813C14.8261 4.3961 14.7298 4.45848 14.6213 4.48533L13.9307 4.65733C13.304 4.81467 12.8147 5.304 12.6573 5.93067L12.4853 6.62133C12.4585 6.72975 12.3961 6.82605 12.3081 6.89489C12.2202 6.96372 12.1117 7.00112 12 7.00112C11.8883 7.00112 11.7798 6.96372 11.6919 6.89489C11.6039 6.82605 11.5415 6.72975 11.5147 6.62133L11.3427 5.93067C11.2657 5.62295 11.1066 5.34193 10.8824 5.11765C10.6581 4.89337 10.3771 4.73426 10.0693 4.65733L9.37867 4.48533C9.27026 4.45848 9.17395 4.3961 9.10512 4.30813C9.03629 4.22017 8.99889 4.11169 8.99889 4C8.99889 3.88831 9.03629 3.77983 9.10512 3.69187C9.17395 3.6039 9.27026 3.54152 9.37867 3.51467L10.0693 3.34267C10.3771 3.26574 10.6581 3.10663 10.8824 2.88235C11.1066 2.65807 11.2657 2.37705 11.3427 2.06933L11.5147 1.37867C11.5417 1.27046 11.6042 1.17441 11.6922 1.10579C11.7801 1.03718 11.8885 0.999938 12 1ZM11 10C11.105 9.99994 11.2074 10.0329 11.2926 10.0943C11.3778 10.1557 11.4415 10.2424 11.4747 10.342L11.7373 11.1307C11.8373 11.4287 12.0707 11.6633 12.3693 11.7627L13.158 12.026C13.2573 12.0593 13.3436 12.123 13.4048 12.2081C13.466 12.2931 13.4989 12.3952 13.4989 12.5C13.4989 12.6048 13.466 12.7069 13.4048 12.7919C13.3436 12.877 13.2573 12.9407 13.158 12.974L12.3693 13.2373C12.0713 13.3373 11.8367 13.5707 11.7373 13.8693L11.474 14.658C11.4407 14.7573 11.377 14.8436 11.2919 14.9048C11.2069 14.966 11.1048 14.9989 11 14.9989C10.8952 14.9989 10.7931 14.966 10.7081 14.9048C10.623 14.8436 10.5593 14.7573 10.526 14.658L10.2627 13.8693C10.2136 13.7222 10.1309 13.5885 10.0212 13.4788C9.91152 13.3691 9.77782 13.2864 9.63067 13.2373L8.84201 12.974C8.7427 12.9407 8.65637 12.877 8.59521 12.7919C8.53404 12.7069 8.50114 12.6048 8.50114 12.5C8.50114 12.3952 8.53404 12.2931 8.59521 12.2081C8.65637 12.123 8.7427 12.0593 8.84201 12.026L9.63067 11.7627C9.92867 11.6627 10.1633 11.4293 10.2627 11.1307L10.526 10.342C10.5592 10.2425 10.6228 10.1559 10.7078 10.0945C10.7929 10.0331 10.8951 10.0001 11 10Z"
                                            fill="white" style="fill:white;fill-opacity:1;"></path>
                                    </svg>
                                    <p class="text-white uppercase text-xs font-semibold">REKOMENDASI</p>
                                </div>
                            @endif
                            <div
                                class="rounded-2xl bg-darkPink-900 p-8 @if ($index == 1) border-pink-500 @endif">
                                <p class="text-white text-2xl font-semibold mb-6">{{ $plan->name }}</p>
                                <div class="flex items-end gap-1 flex-wrap mb-8">
                                    <h2 class="text-white text-5xl font-semibold">
                                        {{ number_format($plan->price, 0, ',', '.') }}</h2><span
                                        class="text-white text-opacity-50 mb-1">/ {{ $plan->duration_days }} hari</span>
                                </div>
                                <a class="group relative inline-block mb-8 p-0.5 font-semibold overflow-hidden rounded-full @if ($index == 1) shadow-pink hover:shadow-none focus:shadow-none @endif"
                                    href="{{ auth()->check() ? route('payment.index') : route('login') }}">
                                    <div
                                        class="absolute inset-0 bg-gradient-to-b @if ($index == 1) from-pink-400 to-pink-500 @else from-white to-gray-500 @endif opacity-40 group-focus:opacity-20 rounded-full">
                                    </div>
                                    <div
                                        class="relative z-50 flex items-center py-2 px-4 @if ($index == 1) bg-pink-500 group-hover:bg-pink-600 group-focus:bg-pink-600 @else bg-white group-hover:bg-opacity-80 group-focus:bg-opacity-80 @endif rounded-full transition duration-200">
                                        <p
                                            class="@if ($index == 1) text-white @else text-pinkSecondary-900 @endif">
                                            Coba Sekarang</p>
                                    </div>
                                </a>
                                <div class="w-full h-px bg-white bg-opacity-10 mb-8"></div>
                                <ul class="flex flex-col gap-3">
                                    @foreach ($plan->features as $feature)
                                        <li class="flex items-center gap-3">
                                            <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20"
                                                opacity="0.5" viewbox="0 0 20 20" fill="none">
                                                <path
                                                    d="M10 1.66663C5.40002 1.66663 1.66669 5.39996 1.66669 9.99996C1.66669 14.6 5.40002 18.3333 10 18.3333C14.6 18.3333 18.3334 14.6 18.3334 9.99996C18.3334 5.39996 14.6 1.66663 10 1.66663ZM9.10835 14.2916C9.10835 14.375 9.09169 14.45 9.05835 14.5333C8.99169 14.6833 8.87502 14.8083 8.71669 14.875C8.64169 14.9083 8.55835 14.925 8.47502 14.925C8.39169 14.925 8.31669 14.9083 8.23335 14.875C8.15835 14.8416 8.09169 14.8 8.03335 14.7416L5.50002 12.2083C5.25835 11.9666 5.25835 11.5666 5.50002 11.325C5.74169 11.0833 6.14169 11.0833 6.38335 11.325L7.85002 12.7916V5.70829C7.85002 5.36663 8.13335 5.08329 8.47502 5.08329C8.81669 5.08329 9.10002 5.36663 9.10002 5.70829V14.2916H9.10835ZM14.4917 8.68329C14.3667 8.80829 14.2084 8.86663 14.05 8.86663C13.8917 8.86663 13.7334 8.80829 13.6084 8.68329L12.1417 7.21663V14.3C12.1417 14.6416 11.8584 14.925 11.5167 14.925C11.175 14.925 10.8917 14.6416 10.8917 14.3V5.70829C10.8917 5.62496 10.9084 5.54996 10.9417 5.46663C11.0084 5.31663 11.125 5.19163 11.2834 5.12496C11.4334 5.05829 11.6084 5.05829 11.7584 5.12496C11.8334 5.15829 11.9 5.19996 11.9584 5.25829L14.4917 7.79163C14.7334 8.04163 14.7334 8.43329 14.4917 8.68329Z"
                                                    fill="white" style="fill:white;fill-opacity:1;"></path>
                                            </svg><span class="text-white">{{ $feature }}</span>
                                        </li>
                                    @endforeach
                                </ul>
                            </div>
                        </div>
                    @endforeach
                </div>
            </div>
        </div>
    </section>
    <section class="bg-darkPink-900 py-28">
        <div class="container mx-auto px-4">
            <h1 class="font-heading text-white text-4xl text-center font-semibold mb-6">FAQs</h1>
            <p class="text-center text-gray-400 mb-24">Temukan jawaban untuk semua pertanyaanmu di sini.</p>
            <div class="flex flex-wrap -mx-4 mb-16">
                @foreach ($faqs->chunk(ceil($faqs->count() / 2)) as $faqChunk)
                    <div class="w-full lg:w-1/2 px-4">
                        @foreach ($faqChunk as $faq)
                            <div class="py-12 border-t border-white border-opacity-10">
                                <p class="text-white text-lg font-semibold mb-2">{{ $faq->question }}</p>
                                <p class="text-gray-400 max-w-lg">{{ $faq->answer }}</p>
                            </div>
                        @endforeach
                    </div>
                @endforeach
            </div>
            <div class="p-8 rounded-2xl bg-pinkSecondary-900 flex items-start justify-between flex-wrap gap-4">
                <div>
                    <p class="text-white text-xl font-medium mb-2">Masih ada pertanyaan?</p>
                    <p class="text-gray-400 text-lg">Tidak menemukan jawaban yang kamu cari? Silakan hubungi admin kami di
                        Instagram.</p>
                </div><a
                    class="group relative inline-block p-0.5 font-semibold overflow-hidden rounded-full shadow-pink hover:shadow-none focus:shadow-none"
                    href="https://instagram.com/satu_pintu.id" target="_blank">
                    <div class="absolute inset-0 bg-gradient-to-b from-pink-400 to-pink-500 rounded-full"></div>
                    <div
                        class="relative z-50 flex items-center py-3 px-5 bg-pink-500 group-hover:bg-pink-600 group-focus:bg-pink-600 rounded-full transition duration-200">
                        <p class="mr-3 text-white">Hubungi Admin</p>
                        <svg xmlns="http://www.w3.org/2000/svg" width="20" height="20" viewbox="0 0 20 20"
                            fill="none">
                            <path d="M6.875 3.75L13.125 10L6.875 16.25" stroke="white"
                                style="stroke:white;stroke-opacity:1;" stroke-width="2" stroke-linecap="round"
                                stroke-linejoin="round"></path>
                        </svg>
                    </div>
                </a>
            </div>
        </div>
    </section>
@endsection
