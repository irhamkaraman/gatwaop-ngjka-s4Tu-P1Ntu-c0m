{{-- resources/views/errors/403.blade.php --}}
@extends('layouts.errorLayout')

@section('title', '403 Forbidden')

@section('error-content')
    <div class="error-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M18.364 18.364A9 9 0 005.636 5.636m12.728 12.728A9 9 0 015.636 5.636m12.728 12.728L5.636 5.636" />
        </svg>
    </div>
    <h1 class="error-code">403</h1>
    <h2 class="error-title">Akses Dilarang</h2>
    <p class="error-message">
        Maaf, Anda tidak diizinkan untuk mengakses halaman ini.
        <br>
        <br>
        <span class="detail-error-message">Detail Kesalahan: {{ $exception->getMessage() }}</span>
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
