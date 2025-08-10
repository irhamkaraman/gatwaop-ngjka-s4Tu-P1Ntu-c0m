{{-- resources/views/errors/500.blade.php --}}
@extends('layouts.errorLayout')

@section('title', '500 Internal Server Error')

@section('error-content')
    <div class="error-icon">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke="currentColor">
            <path stroke-linecap="round" stroke-linejoin="round" stroke-width="2"
                d="M12 9v2m0 4h.01m-6.938 4h13.856c1.54 0 2.502-1.667 1.732-3L13.732 4c-.77-1.333-2.694-1.333-3.464 0L3.34 16c-.77 1.333.192 3 1.732 3z" />
        </svg>
    </div>
    <h1 class="error-code">500</h1>
    <h2 class="error-title">Kesalahan Server</h2>
    <p class="error-message">
        Maaf, terjadi kesalahan di server kami. Tim teknis kami telah diberitahu dan sedang memperbaikinya.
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
