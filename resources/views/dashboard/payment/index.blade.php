@extends('layouts.appLayout')

@section('title', 'Pembelian')

@push('styles')
    <style>
        .text-red-600 {
            color: #DC2626;
        }

        .text-yellow-600 {
            color: #F59E0B;
        }

        .text-green-600 {
            color: #22C55E;
        }

        /* Tambahkan style untuk daftar transaksi pending */
        .pending-transactions-list {
            list-style: none;
            padding: 0;
            margin: 0 0 1.5rem 0;
        }

        .pending-transaction-item {
            background-color: rgba(255, 255, 255, 0.05);
            border: 1px solid #4B5563;
            border-radius: 0.5rem;
            padding: 1rem;
            margin-bottom: 0.75rem;
            display: flex;
            flex-wrap: wrap;
            /* Izinkan wrapping untuk tombol pada layar kecil */
            justify-content: space-between;
            align-items: center;
            gap: 0.5rem;
            /* Tambahkan sedikit jarak antar elemen */
        }

        .pending-transaction-details {
            flex-grow: 1;
            min-width: 0;
            /* Izinkan teks untuk truncate */
        }

        .pending-transaction-title {
            color: white;
            font-weight: 500;
            margin-bottom: 0.25rem;
            /* Tambahkan truncate untuk judul panjang */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pending-transaction-info {
            color: #9CA3AF;
            font-size: 0.875rem;
            /* Tambahkan truncate untuk info */
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .pending-transaction-actions {
            display: flex;
            gap: 0.5rem;
            /* Jarak antar tombol */
        }

        .delete-pending-btn,
        .pay-pending-btn {
            all: unset;
            /* Reset all styles first */
            color: white;
            border: none;
            padding: 0.25rem 0.75rem !important;
            border-radius: 0.25rem;
            cursor: pointer;
            font-size: 0.875rem;
            transition: background-color 0.2s;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            justify-content: center;
            /* Force override any inherited styles */
            box-sizing: border-box !important;
            margin: 0 !important;
        }

        .delete-pending-btn {
            background-color: #4B5563;
            /* Warna abu-abu tua */
        }

        .delete-pending-btn:hover {
            background-color: #DC2626;
            /* Merah saat hover */
        }

        .pay-pending-btn {
            background-color: #10B981;
            /* Warna hijau untuk Bayar */
        }

        .pay-pending-btn:hover {
            background-color: #059669;
            /* Hijau gelap saat hover */
        }

        /* Tambahkan style untuk status badge */
        .status-badge {
            display: inline-block;
            padding: 0.2em 0.6em;
            font-size: 75%;
            font-weight: 700;
            line-height: 1;
            text-align: center;
            white-space: nowrap;
            vertical-align: baseline;
            border-radius: 0.375rem;
        }

        .status-badge-pending {
            background-color: #F59E0B;
            /* Kuning untuk pending */
            color: #000;
        }

        .status-badge-paid {
            background-color: #10B981;
            /* Hijau untuk paid */
            color: #fff;
        }

        .status-badge-expired {
            background-color: #EF4444;
            /* Merah untuk expired */
            color: #fff;
        }

        /* ... (style lainnya tetap sama) ... */
    </style>
@endpush

@section('content')
    <section class="bg-darkPink-900 relative py-28 md:py-28" style="min-height: 100vh;">
        <div class="absolute top-0 left-0 w-full h-full">
            <img class="w-full h-full object-cover" src="{{ asset('assets/img/lines-dashboard.svg') }}" alt="" />
        </div>
        <div class="container mx-auto px-4">
            <div class="mx-auto relative z-10">
                <div class="p-4 md:p-6 rounded-lg mb-6">
                    <div class="flex flex-col md:flex-row justify-between items-center gap-4 md:gap-0">
                        <h2 class="text-white text-xl md:text-2xl lg:text-3xl font-bold text-center md:text-left">
                            Pembelian
                        </h2>
                        <button type="button" onclick="window.location.href='{{ route('user.dashboard') }}'"
                            style="background-color: #DC2626; color: white; padding: 0.5rem 1rem; border-radius: 0.5rem; font-weight: 600; transition: all 0.3s; display: flex; align-items: center; gap: 0.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); cursor: pointer;"
                            onmouseover="this.style.backgroundColor='#B91C1C'"
                            onmouseout="this.style.backgroundColor='#DC2626'">
                            <span>Kembali</span>
                        </button>
                    </div>
                </div>

                <div
                    style="max-width: 48rem; margin-left: auto; margin-right: auto; background-color: rgba(0, 0, 0, 0.3); border-radius: 0.5rem; padding: 3rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1); margin-bottom: 1.5rem;">
                    <div style="color: #FFF; font-size: 0.875rem; line-height: 1.5;">
                        <p style="font-weight: 600; margin-bottom: 0.5rem;">⚠️ Perhatian:</p>
                        <p>Jika Anda menerima pesan "<span style="color: #F87171;">(You can only make 20 requests every
                                minutes) (HTTP 429)</span>", ini menandakan server merchant sedang dalam antrian. Silakan
                            tunggu selama 1 menit, kemudian coba lakukan pembayaran kembali.</p>
                    </div>
                </div>

                <div
                    style="display: flex; flex-direction: column; gap: 1.5rem; max-width: 48rem; margin-left: auto; margin-right: auto;">



                    {{-- Bagian Transaksi Pending --}}
                    @if ($pendingTransactions->isNotEmpty())
                        <div
                            style="background-color: rgba(0, 0, 0, 0.3); border-radius: 0.5rem; padding: 1.5rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                            <h3 style="color: white; font-weight: 600; margin-bottom: 1rem;">Transaksi Pending</h3>
                            <ul class="pending-transactions-list">
                                @foreach ($pendingTransactions as $transaction)
                                    <li class="pending-transaction-item">
                                        <div class="pending-transaction-details">
                                            <div class="pending-transaction-title">
                                                {{ $transaction->subscriptionPlan->name ?? 'Plan Tidak Diketahui' }}
                                                <span class="status-badge status-badge-{{ $transaction->status }}">
                                                    {{ ucfirst($transaction->status) }}
                                                </span>
                                            </div>
                                            <div class="pending-transaction-info">
                                                ID: {{ $transaction->reference_id }} |
                                                Jumlah: Rp {{ number_format($transaction->total_amount, 0, ',', '.') }} |
                                                Dibuat: {{ $transaction->created_at->format('d M Y H:i') }}
                                                @if ($transaction->expires_at)
                                                    | Kadaluarsa: {{ $transaction->expires_at->format('d M Y H:i') }}
                                                @endif
                                            </div>
                                        </div>
                                        <div class="pending-transaction-actions">
                                            {{-- Tombol Bayar Sekarang --}}
                                            @if ($transaction->payment_url)
                                                <a href="{{ $transaction->payment_url }}" target="_blank"
                                                    class="pay-pending-btn">
                                                    Bayar
                                                </a>
                                            @else
                                                @if ($transaction->link_field_name_dari_db ?? null)
                                                    <a href="https://satupintu.myr.id/invoices/{{ $transaction->link_field_name_dari_db }}"
                                                        target="_blank" class="pay-pending-btn">
                                                        Bayar
                                                    </a>
                                                @else
                                                    <span class="text-gray-500 text-sm">Link tidak tersedia</span>
                                                @endif
                                            @endif

                                            {{-- Tombol Hapus dengan SweetAlert2 --}}
                                            <button type="button" class="delete-pending-btn"
                                                onclick="showConfirm('Hapus Transaksi?', 'Apakah Anda yakin ingin menghapus transaksi ini?', () => { document.getElementById('delete-form-{{ $transaction->reference_id }}').submit(); })">
                                                Hapus
                                            </button>
                                            <form id="delete-form-{{ $transaction->reference_id }}"
                                                action="{{ route('payment.pending.destroy', $transaction->reference_id) }}"
                                                method="POST" style="display: none;">
                                                @csrf
                                                @method('DELETE')
                                            </form>
                                        </div>
                                    </li>
                                @endforeach
                            </ul>
                        </div>
                    @endif

                    {{-- Form Pemilihan Plan --}}
                    <form action="{{ route('payment.process') }}" method="POST">
                        @csrf

                        <div
                            style="background-color: rgba(0, 0, 0, 0.3); border-radius: 0.5rem; padding: 3rem; box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1);">
                            <div style="margin-bottom: 2rem;">
                                <label for="subscription_plan"
                                    style="display: block; color: white; font-weight: 500; margin-bottom: 0.5rem;">Plan
                                    Langganan</label>
                                <select name="subscription_plan" id="subscription_plan"
                                    style="width: 100%; padding: 1rem 1.5rem; border: 1px solid #4B5563; border-radius: 0.5rem; background-color: rgba(0, 0, 0, 0.3); color: white; outline: none; transition: all 0.3s;"
                                    required>
                                    <option value="">Pilih Plan Langganan</option>
                                    @foreach ($subscriptionPlans as $plan)
                                        <option value="{{ $plan->id }}" data-price="{{ $plan->price }}">
                                            {{ $plan->name }} - Rp {{ number_format($plan->price, 0, ',', '.') }}/bulan
                                        </option>
                                    @endforeach
                                </select>
                                @error('subscription_plan')
                                    <p style="margin-top: 0.25rem; color: #DC2626; font-size: 0.875rem;">{{ $message }}
                                    </p>
                                @enderror
                            </div>

                            <div style="display: flex; justify-content: flex-end;">
                                <button type="submit"
                                    style="background-color: #DB2777; color: white; padding: 0.5rem 1.5rem; border-radius: 0.5rem; font-weight: 600; transition: all 0.3s; cursor: pointer;"
                                    onmouseover="this.style.backgroundColor='#BE185D'"
                                    onmouseout="this.style.backgroundColor='#DB2777'">
                                    Bayar Sekarang
                                </button>
                            </div>
                        </div>
                    </form>
                </div>
            </div>
        </div>
    </section>
@endsection
