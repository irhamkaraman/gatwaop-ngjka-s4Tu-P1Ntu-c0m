@extends('layouts.appLayout')

@section('title', 'Error ')

@push('styles')
    <style>
        /*! purgecss start ignore */
        .error-container {
            display: flex;
            flex-direction: column;
            align-items: center;
            justify-content: center;
            min-height: 70vh;
            /* Tinggi minimum container error */
            text-align: center;
            padding: 2rem;
            position: relative;
            z-index: 10;
            background: rgba(45, 27, 36, 0.6);
            /* Latar belakang semi-transparan pink gelap */
            border-radius: 1rem;
            box-shadow: 0 20px 25px -5px rgba(0, 0, 0, 0.3), 0 10px 10px -5px rgba(0, 0, 0, 0.1);
            border: 1px solid #5A3E4D;
            max-width: 90%;
            margin: 2rem auto;
        }

        .error-code {
            font-size: 6rem;
            font-weight: 800;
            color: #F8BBD0;
            /* Pink cerah untuk kode error */
            margin: 0;
            line-height: 1;
            text-shadow: 3px 3px 6px rgba(0, 0, 0, 0.5);
        }

        .error-title {
            font-size: 2rem;
            font-weight: 700;
            color: #F3E8EE;
            /* Putih keunguan cerah */
            margin: 1.5rem 0 1rem 0;
        }

        .error-message {
            font-size: 1.2rem;
            color: #C7A8B4;
            /* Abu-abu muda pink */
            margin-bottom: 2rem;
            max-width: 600px;
            line-height: 1.6;
        }

        .detail-error-message {
            background-color: #2c1a22;
            padding: 2px 6px;
            border-radius: 4px;
            color: #ff69b4;
            margin-right: 4px;
            border: 1px solid #ff69b4;
            box-shadow: 0 0 5px rgba(255, 105, 180, 0.3);
        }

        .error-icon {
            font-size: 4rem;
            margin-bottom: 1.5rem;
            color: #DB2777;
            /* Pink aksen */
        }

        .back-button {
            background-color: #DB2777;
            /* Pink aksen */
            color: white;
            border: none;
            padding: 0.75rem 1.5rem;
            border-radius: 0.5rem;
            cursor: pointer;
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: background-color 0.3s ease, transform 0.2s ease;
        }

        .back-button:hover {
            background-color: #BE185D;
            /* Pink lebih gelap saat hover */
            transform: translateY(-2px);
        }

        .back-button:active {
            transform: translateY(0);
        }

        /* Responsive */
        @media (max-width: 768px) {
            .error-code {
                font-size: 4rem;
            }

            .error-title {
                font-size: 1.5rem;
            }

            .error-message {
                font-size: 1rem;
            }
        }

        @media (max-width: 480px) {
            .error-code {
                font-size: 3rem;
            }

            .error-icon {
                font-size: 3rem;
            }

            .error-container {
                padding: 1.5rem;
            }
        }

        /*! purgecss end ignore */
    </style>
@endpush

@section('content')
    <section class="bg-darkPink-900 relative py-28 md:py-28" style="min-height: 100vh;">
        <div class="absolute top-0 left-0 w-full h-full">
            <img class="w-full h-full object-cover" src="{{ asset('assets/img/lines-dashboard.svg') }}"
                alt="Background Lines" />
        </div>
        <div class="container mx-auto px-4">
            <div class="error-container">
                @yield('error-content')
            </div>
        </div>
    </section>
@endsection
