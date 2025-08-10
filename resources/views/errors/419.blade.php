{{-- resources/views/errors/419.blade.php --}}
@extends('layouts.errorLayout')

@section('title', '419 Page Expired')

@section('error-content')
    <div class="error-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 8v4l3 3m6-3a9 9 0 11-18 0 9 9 0 0118 0z" />
        </svg>
    </div>
    <h1 class="error-code">419</h1>
    <h2 class="error-title">Sesi Telah Berakhir</h2>
    <p class="error-message">
        Maaf, sesi Anda telah berakhir. Silakan refresh halaman atau login kembali.
        <br>
        <br>
        <span class="detail-error-message">
            Detail Kesalahan : {{ $exception->getMessage() }}
        </span>
    </p>
    <a href="{{ url()->previous() != request()->url() ? url()->previous() : '/' }}" class="back-button">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd"
                d="M9.707 16.707a1 1 0 01-1.414 0l-6-6a1 1 0 010-1.414l6-6a1 1 0 011.414 1.414L5.414 9H17a1 1 0 110 2H5.414l4.293 4.293a1 1 0 010 1.414z"
                clip-rule="evenodd" />
        </svg>
        Kembali
    </a>
@endsection
