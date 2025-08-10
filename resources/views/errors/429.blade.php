{{-- resources/views/errors/429.blade.php --}}
@extends('layouts.errorLayout')

@section('title', '429 Too Many Requests')

@section('error-content')
    <div class="error-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M13 10V3L4 14h7v7l9-11h-7z" />
        </svg>
    </div>
    <h1 class="error-code">429</h1>
    <h2 class="error-title">Terlalu Banyak Permintaan</h2>
    <p class="error-message">
        Maaf, Anda telah melakukan terlalu banyak permintaan dalam waktu singkat. Silakan coba lagi nanti.
        <br>
        <br>
        <span class="detail-error-message">Detail Kesalahan: {{ $exception->getMessage() }}</span>
    </p>
    <button onclick="location.reload()" class="back-button">
        <svg xmlns="http://www.w3.org/2000/svg" class="h-5 w-5" viewBox="0 0 20 20" fill="currentColor">
            <path fill-rule="evenodd"
                d="M4 2a1 1 0 011 1v2.101a7.002 7.002 0 0111.601 2.566 1 1 0 11-1.885.666A5.002 5.002 0 005.999 7H9a1 1 0 010 2H4a1 1 0 01-1-1V3a1 1 0 011-1zm.008 9.057a1 1 0 011.276.61A5.002 5.002 0 0014.001 13H11a1 1 0 110-2h5a1 1 0 011 1v5a1 1 0 11-2 0v-2.101a7.002 7.002 0 01-11.601-2.566 1 1 0 01.61-1.276z"
                clip-rule="evenodd" />
        </svg>
        Coba Lagi
    </button>
@endsection
