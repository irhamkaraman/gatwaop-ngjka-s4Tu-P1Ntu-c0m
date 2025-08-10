<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\SubscriptionPlan;
use App\Models\Anyone;
use App\Models\PaymentTransaction;
use App\Services\PaymentGatewayService;
use Carbon\Carbon;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Session;
use Illuminate\Support\Str;

class PaymentGatewayController extends Controller
{

    public function index()
    {
        // 1. Ambil plan langganan yang aktif
        $subscriptionPlans = SubscriptionPlan::where('is_active', true)->get();

        // 2. Ambil transaksi PENDING milik pengguna yang sedang login
        //    Karena relasi 'paymentTransactions' belum didefinisikan di model Anyone,
        //    kita ambil langsung dari model PaymentTransaction.
        $pendingTransactions = PaymentTransaction::where('anyone_id', Auth::id()) // Filter berdasarkan ID user yang login
            ->where('status', 'pending') // Filter berdasarkan status
            ->with('subscriptionPlan') // Eager load relasi plan untuk efisiensi
            ->orderBy('created_at', 'desc') // Urutkan dari yang terbaru
            ->get();

        // 3. Kirimkan kedua data ke view
        return view('dashboard.payment.index', compact('subscriptionPlans', 'pendingTransactions'));
    }


    public function processPayment(Request $request)
    {
        try {
            // 1. Validasi hanya plan
            $validatedData = $request->validate([
                'subscription_plan' => 'required|exists:subscription_plans,id',
            ]);

            $user = Auth::user();
            if (!$user) {
                return back()->with('error', 'User not authenticated')->withInput();
            }

            $checkPayment = PaymentTransaction::where('anyone_id', $user->id)
                ->orderBy('created_at', 'desc') // Ambil yang terbaru dulu
                ->first();

            if ($checkPayment) {
                // Cek apakah ada transaksi pending yang masih valid
                if (
                    $checkPayment->status === 'pending' &&
                    $checkPayment->payment_url
                ) {
                    return back()->with('error', 'Anda sudah memiliki langganan pending yang belum dibayar. Silakan selesaikan pembayaran atau hubungi support jika ada kesulitan.')->withInput();
                }

                if ($user->subscription_status === 'active' && $user->subscription_expires_at && now()->diffInDays(Carbon::parse($user->subscription_expires_at)) > 6) {
                    // User sudah punya langganan aktif
                    return back()->with('error', 'Anda sudah memiliki langganan aktif. Silakan tunggu hingga langganan sebelumnya berakhir sebelum membeli yang baru.')->withInput();
                }
            }

            $subscriptionPlan = SubscriptionPlan::findOrFail($validatedData['subscription_plan']);

            // 2. Siapkan payload untuk membuat invoice di Mayar
            // Pastikan expiredAt dalam format ISO 8601 string
            $expiredAt = now()->addDay(); // Carbon instance
            $payload = [
                'name' => $user->name,
                'email' => $user->email,
                'mobile' => $user->phone ?? '',
                'redirectUrl' => route('user.dashboard'),
                'description' => $subscriptionPlan->description,
                'expiredAt' => $expiredAt->toISOString(),
                'items' => [
                    [
                        'quantity' => 1,
                        'rate' => (float) $subscriptionPlan->price,
                        'description' => $subscriptionPlan->description
                    ]
                ]
            ];

            // 3. Kirim request ke API Mayar untuk buat invoice
            // PERBAIKAN UTAMA: Gunakan withHeader secara eksplisit untuk Authorization
            // Ambil API Key dari .env
            $apiKey = env('PAYMENT_API_KEY');

            // Log API Key (HANYA untuk debugging, HAPUS di produksi!)
            // Log::debug('Raw API Key used:', ['key_start' => substr($apiKey, 0, 20) . '...']);

            // Pastikan API Key tidak kosong
            if (empty($apiKey)) {
                Log::error('PAYMENT_API_KEY is not set in .env');
                throw new \Exception('Konfigurasi pembayaran tidak lengkap. Silakan hubungi administrator.');
            }

            $response = Http::withHeader('Authorization', 'Bearer ' . $apiKey) // <- PERUBAHAN PENTING DI SINI
                ->withHeaders(['Content-Type' => 'application/json'])
                ->timeout(30)
                ->post(env('PAYMENT_API_URL') . '/invoice/create', $payload);

            if (!$response->successful()) {
                Log::error('Mayar API Error on Invoice Create', [
                    'status' => $response->status(),
                    'body' => $response->body(), // Ini akan menunjukkan detail error dari Mayar
                    'user_id' => $user->id,
                    'plan_id' => $subscriptionPlan->id,
                    'request_payload' => $payload // Untuk debugging
                ]);
                // Tampilkan pesan error yang lebih spesifik dari API jika tersedia
                $errorMessage = 'Gagal membuat invoice di Mayar.';
                $responseBody = json_decode($response->body(), true);
                if (isset($responseBody['messages'])) {
                    $errorMessage .= ' (' . $responseBody['messages'] . ')';
                } elseif (isset($responseBody['message'])) {
                    $errorMessage .= ' (' . $responseBody['message'] . ')';
                }
                $errorMessage .= ' (HTTP ' . $response->status() . ')';
                throw new \Exception($errorMessage);
            }

            $responseData = $response->json();

            // 4. Cek error dari API Mayar (jika API mengembalikan error dalam body meski HTTP 200)
            // Tapi berdasarkan contoh, statusCode 200 berarti sukses
            if (isset($responseData['error'])) {
                Log::error('Mayar API Error in response body', [
                    'error' => $responseData['error'],
                    'user_id' => $user->id,
                    'plan_id' => $subscriptionPlan->id
                ]);
                throw new \Exception('Mayar API Error: ' . ($responseData['error']['message'] ?? 'Unknown error'));
            }

            // 5. Periksa apakah respon memiliki struktur yang diharapkan
            if (!isset($responseData['statusCode']) || $responseData['statusCode'] != 200) {
                Log::error('Unexpected status code from Mayar API', [
                    'full_response' => $responseData,
                    'user_id' => $user->id,
                    'plan_id' => $subscriptionPlan->id
                ]);
                $message = 'Unexpected response status from Mayar API.';
                if (isset($responseData['messages'])) {
                    $message .= ' (' . $responseData['messages'] . ')';
                } elseif (isset($responseData['message'])) {
                    $message .= ' (' . $responseData['message'] . ')';
                }
                $message .= ' (Code: ' . ($responseData['statusCode'] ?? 'N/A') . ')';
                throw new \Exception($message);
            }

            if (!isset($responseData['data']) || !is_array($responseData['data'])) {
                Log::error('Invalid data structure in Mayar API response', [
                    'full_response' => $responseData,
                    'user_id' => $user->id,
                    'plan_id' => $subscriptionPlan->id
                ]);
                throw new \Exception('Invalid data structure in Mayar API response');
            }

            $invoiceData = $responseData['data'];

            // PERBAIKAN: Gunakan 'link' alih-alih 'paymentUrl' (sudah benar sebelumnya)
            if (!isset($invoiceData['id']) || !isset($invoiceData['link'])) {
                Log::error('Missing required fields (id or link) in Mayar API response data', [
                    'invoice_data' => $invoiceData,
                    'user_id' => $user->id,
                    'plan_id' => $subscriptionPlan->id
                ]);
                throw new \Exception('Invalid response from Mayar API: Missing id or link');
            }

            // 6. Simpan Transaksi di Database
            $paymentTransaction = PaymentTransaction::create([
                'anyone_id' => $user->id,
                'subscription_plan_id' => $subscriptionPlan->id,
                'payment_id' => $invoiceData['transactionId'] ?? null,
                'reference_id' => $invoiceData['id'], // ID invoice Mayar
                'amount' => $subscriptionPlan->price,
                'tax' => 0,
                'total_amount' => $subscriptionPlan->price,
                'payment_method' => 'mayar_redirect', // Tandai bahwa pembayaran dilakukan via redirect Mayar
                'status' => 'pending',
                // PERBAIKAN: Gunakan 'link' alih-alih 'paymentUrl'
                'payment_url' => $invoiceData['link'],
                'expires_at' => isset($invoiceData['expiredAt']) ? Carbon::createFromTimestampMs($invoiceData['expiredAt']) : $expiredAt,
                'payment_details' => null,
            ]);

            Anyone::where('id', $user->id)->update([
                'pending_order_id' => $invoiceData['id'],
                'pending_payment_data' => json_encode($invoiceData)
            ]);

            // 7. Redirect langsung ke halaman pembayaran Mayar
            // PERBAIKAN: Gunakan 'link' alih-alih 'paymentUrl'
            return redirect()->away($invoiceData['link']);
        } catch (\Illuminate\Validation\ValidationException $e) {
            return back()->withErrors($e->errors())->withInput();
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            return back()->with('error', 'Subscription plan not found')->withInput();
        } catch (\Exception $e) {
            Log::error('Failed to process payment', [
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            return back()->with('error', 'Failed to process payment. Please try again. ' . $e->getMessage())->withInput();
        }
    }

    /**
     * Handle Mayar webhook callbacks for various events.
     * This method should only receive POST requests.
     */
    public function callback(Request $request)
    {
        // Log seluruh payload untuk debugging
        Log::info('Mayar Webhook Callback Received', [
            'payload' => $request->all(),
            'headers' => $request->headers->all(),
            'ip' => $request->ip() // Tambahkan IP untuk keamanan/logging tambahan
        ]);

        try {
            // --- 1. Verifikasi Signature (Sangat Disarankan) ---
            // Implementasikan verifikasi signature dari Mayar jika tersedia.
            // Contoh placeholder (gantilah dengan logika sebenarnya jika secret key tersedia):
            /*
        $signature = $request->header('X-Mayar-Signature');
        if (!$signature) {
             Log::warning('Missing Mayar signature header');
             return response()->json(['message' => 'Missing signature header'], 400);
        } else {
            $computedSignature = hash_hmac('sha256', $request->getContent(), env('MAYAR_WEBHOOK_SECRET'));
            if (!hash_equals($signature, $computedSignature)) {
                Log::warning('Invalid Mayar callback signature');
                return response()->json(['message' => 'Invalid signature'], 400);
            }
        }
        */

            // --- 2. Ambil data dari payload ---
            $payload = $request->all();
            $event = $payload['event'] ?? null;

            if (!$event) {
                Log::error('Missing event type in Mayar webhook payload', ['payload' => $payload]);
                return response()->json(['message' => 'Missing event type'], 400); // Bad request jika tidak ada event
            }

            // --- 3. Proses berdasarkan jenis event ---
            switch ($event) {
                case 'payment.received':
                    return $this->handlePaymentReceived($payload);
                case 'payment.reminder':
                    return $this->handlePaymentReminder($payload);
                default:
                    Log::info('Ignoring unsupported Mayar event', ['event' => $event]);
                    return response()->json(['message' => 'Event ignored'], 200);
            }
        } catch (\Exception $e) {
            Log::error('Critical Error processing Mayar webhook: ' . $e->getMessage(), [
                'trace' => $e->getTraceAsString(),
                'payload' => $request->all(),
                'file' => $e->getFile(),
                'line' => $e->getLine()
            ]);
            // Kembalikan 500 untuk error server, mungkin Mayar akan retry
            return response()->json(['message' => 'Internal server error'], 500);
        }
    }

    /**
     * Handle payment.received event.
     * Updates transaction, activates subscription, and clears reminder cache.
     */
    private function handlePaymentReceived(array $payload)
    {
        Log::info('Processing payment.received event', ['invoice_id' => $payload['data']['id'] ?? 'N/A']);

        // Ambil data utama dari payload
        $mayarInvoiceId = $payload['data']['id'] ?? null;
        $transactionStatus = $payload['data']['transactionStatus'] ?? null;
        $mayarTransactionId = $payload['data']['transactionId'] ?? null;
        $updatedAt = $payload['data']['updatedAt'] ?? null;
        $customerEmail = $payload['data']['customerEmail'] ?? null;

        // Validasi data wajib
        if (!$mayarInvoiceId || !$transactionStatus || !$customerEmail) {
            Log::error('Missing required data in Mayar payment.received webhook', [
                'payload_keys' => array_keys($payload),
                'data_keys' => array_keys($payload['data']), // Log keys dari 'data' juga untuk debugging
                'id' => $mayarInvoiceId,
                'transactionStatus' => $transactionStatus,
                'merchantEmail' => $customerEmail,
                'transactionId' => $mayarTransactionId,
                'updatedAt' => $updatedAt
            ]);
            return response()->json(['message' => 'Missing required data'], 200);
        }

        $findAnyone = Anyone::where('email', $customerEmail)->first();

        if (!$findAnyone) {
            Log::warning('Anyone not found for payment.received webhook', [
                'customer_email' => $customerEmail
            ]);
            return response()->json(['message' => 'Anyone not found'], 200);
        }

        // Cari transaksi di database
        $transaction = PaymentTransaction::where('anyone_id', $findAnyone->id)->first();

        if (!$transaction) {
            Log::warning('Transaction not found for payment.received webhook', [
                'reference_id' => $mayarInvoiceId,
                'customer_email' => $customerEmail
            ]);
            return response()->json(['message' => 'Transaction not found'], 200);
        }

        // Hanya proses jika status adalah 'paid'
        if (strtolower($transactionStatus) !== 'paid') {
            Log::info('Ignoring payment.received with non-paid status', [
                'transaction_id' => $transaction->id,
                'status' => $transactionStatus
            ]);
            return response()->json(['message' => 'Status not paid, ignored'], 200);
        }

        // Jika sudah paid, abaikan
        if ($transaction->status === 'paid') {
            Log::info('Transaction already marked as paid', ['transaction_id' => $transaction->id]);
            // Hapus cache reminder terkait jika ada (keamanan tambahan)
            $this->clearReminderCache($transaction->anyone_id ?? null, $mayarInvoiceId);
            return response()->json(['message' => 'Transaction already paid'], 200);
        }

        // --- Update Transaksi ---
        $transaction->status = 'paid';
        if ($updatedAt) {
            try {
                $transaction->paid_at = Carbon::parse($updatedAt);
            } catch (\Exception $e) {
                Log::warning('Failed to parse paid_at, using current time', ['error' => $e->getMessage()]);
                $transaction->paid_at = now();
            }
        } else {
            $transaction->paid_at = now();
        }
        if ($mayarTransactionId) {
            $transaction->payment_id = $mayarTransactionId;
        }
        $transaction->save();

        Log::info('Payment transaction updated to paid', [
            'transaction_id' => $transaction->id,
            'reference_id' => $mayarInvoiceId
        ]);

        // --- HAPUS CACHE REMINDER ---
        // Hapus cache reminder untuk user ini dan invoice ini
        $this->clearReminderCache($transaction->anyone_id ?? null, $mayarInvoiceId);
        Log::info('Cleared reminder cache for paid transaction', [
            'anyone_id' => $transaction->anyone_id ?? 'N/A',
            'invoice_id' => $mayarInvoiceId
        ]);

        // --- Aktifkan Langganan ---
        $user = $transaction->anyone;
        $plan = $transaction->subscriptionPlan;

        if ($user && $plan) {
            try {
                $this->activateUserSubscription($user, $plan);
                Log::info('User subscription activated/updated', [
                    'user_id' => $user->id,
                    'plan_id' => $plan->id
                ]);
            } catch (\Exception $e) {
                Log::error('Error activating user subscription', [
                    'exception' => $e->getMessage(),
                    'user_id' => $user->id,
                    'transaction_id' => $transaction->id
                ]);
                // Jangan return error ke Mayar karena transaksi sudah sukses
            }
        } else {
            Log::warning('User or Plan not found for transaction', [
                'transaction_id' => $transaction->id,
                'anyone_id' => $transaction->anyone_id ?? null,
                'plan_id' => $transaction->subscription_plan_id ?? null
            ]);
        }

        return response()->json(['message' => 'Payment received processed successfully'], 200);
    }

    /**
     * Handle payment.reminder event.
     * Stores the payment URL in cache for the user.
     */
    // private function handlePaymentReminder(array $payload)
    // {
    //     Log::info('Processing payment.reminder event', ['invoice_id' => $payload['data']['id'] ?? 'N/A' ?? 'N/A']);

    //     // --- PERUBAHAN DISINI ---
    //     // Akses data utama dari key 'data' dalam payload
    //     $data = $payload['data'] ?? [];

    //     // Ambil data dari $data (bukan langsung dari $payload)
    //     $mayarInvoiceId = $data['id'] ?? null;
    //     $customerEmail = $data['customerEmail'] ?? null;
    //     $paymentUrl = $data['paymentUrl'] ?? null; // URL pembayaran dari reminder
    //     // --- AKHIR PERUBAHAN ---

    //     // Validasi data wajib
    //     if (!$mayarInvoiceId || !$paymentUrl) {
    //         Log::error('Missing required data in Mayar payment.reminder webhook', [
    //             'payload_keys' => array_keys($payload),
    //             'data_keys' => array_keys($data), // Log keys dari 'data' juga untuk debugging
    //             'id' => $mayarInvoiceId,
    //             'paymentUrl' => $paymentUrl
    //         ]);
    //         return response()->json(['message' => 'Missing required data for reminder'], 200);
    //     }

    //     $findAnyone = Anyone::where('email', $customerEmail)->first();

    //     if (!$findAnyone) {
    //         Log::warning('Anyone not found for payment.received webhook', [
    //             'customer_email' => $customerEmail
    //         ]);
    //         return response()->json(['message' => 'Anyone not found'], 200);
    //     }

    //     // Cari transaksi untuk mendapatkan user_id
    //     $transaction = PaymentTransaction::where('anyone_id', $findAnyone->id)->first();

    //     if (!$transaction) {
    //         Log::warning('Transaction not found for payment.reminder webhook', [
    //             'reference_id' => $mayarInvoiceId,
    //             'customer_email' => $customerEmail
    //         ]);
    //         return response()->json(['message' => 'Transaction not found for reminder'], 200);
    //     }

    //     $anyoneId = $transaction->anyone_id;

    //     if (!$anyoneId) {
    //         Log::warning('Anyone ID not found for transaction in reminder', [
    //             'transaction_id' => $transaction->id,
    //             'reference_id' => $mayarInvoiceId
    //         ]);
    //         return response()->json(['message' => 'User not associated with transaction'], 200);
    //     }

    //     // --- SIMPAN KE CACHE ---
    //     $cacheKey = "mayar_reminder_url_{$anyoneId}_{$mayarInvoiceId}";
    //     $expiresAt = now()->addMinutes(29);

    //     Session::put($cacheKey, $paymentUrl, $expiresAt);

    //     Log::info('Stored reminder payment URL in cache/session', [
    //         'cache_key' => $cacheKey,
    //         'user_id' => $anyoneId,
    //         'invoice_id' => $mayarInvoiceId,
    //         'payment_url' => $paymentUrl, // Tambahkan payment_url untuk log yang lebih jelas
    //         'expires_at' => $expiresAt->toISOString()
    //     ]);

    //     return response()->json(['message' => 'Payment reminder processed and cached'], 200);
    // }

    /**
     * Clear reminder cache for a specific user and/or invoice.
     * Helps prevent stale reminders from being shown.
     */
    private function clearReminderCache(?int $anyoneId = null, ?string $invoiceId = null)
    {
        if ($anyoneId) {
            // Jika Anda menyimpan berdasarkan user, Anda bisa hapus semua reminder untuk user tsb
            // Namun, cara penyimpanan di handlePaymentReminder menyimpan berdasarkan user+invoice
            // Jadi ini lebih kompleks jika ingin hapus semua untuk user.
            // Untuk sekarang, kita fokus pada hapus berdasarkan invoice.
        }

        if ($anyoneId && $invoiceId) {
            $cacheKey = "mayar_reminder_url_{$anyoneId}_{$invoiceId}";
            Session::forget($cacheKey);
            // Atau Cache::forget($cacheKey);
            Log::debug("Attempted to clear reminder cache key: {$cacheKey}");
        } elseif ($invoiceId) {
            // Jika hanya ada invoiceId, kita tidak bisa bentuk key tanpa anyoneId.
            // Mungkin perlu pendekatan berbeda jika menyimpan list invoice_id per user.
            Log::debug("Cannot clear reminder cache: missing anyone_id for invoice {$invoiceId}");
        }
        // Jika tidak ada parameter, tidak lakukan apa-apa.
    }

    /**
     * Aktifkan atau perbarui langganan pengguna berdasarkan plan yang dibeli.
     * Dipanggil dari callback/webhook ketika pembayaran berhasil.
     *
     * @param Anyone $user Model pengguna yang sudah diambil dari relasi.
     * @param SubscriptionPlan $plan Model plan yang sudah diambil dari relasi.
     * @return void
     */
    private function activateUserSubscription($user, $plan)
    {
        try {
            // 1. Validasi input
            if (!$user || !$plan) {
                Log::warning('activateUserSubscription: Invalid user or plan provided', [
                    'user_id' => $user?->id,
                    'plan_id' => $plan?->id
                ]);
                return; // Keluar jika data tidak valid
            }

            Log::info('Activating/Updating subscription for user', [
                'user_id' => $user->id,
                'user_email' => $user->email,
                'plan_id' => $plan->id,
                'plan_name' => $plan->name
            ]);

            // 2. Tentukan durasi langganan
            // Asumsi: Tabel subscription_plans memiliki field 'duration_in_days' (integer)
            // Jika tidak, sesuaikan logika ini (misalnya, pakai switch case berdasarkan $plan->name)
            $durationInDays = $plan->duration_days ?? 30; // Default 30 hari jika tidak ada

            // 3. Hitung tanggal aktivasi dan kadaluarsa
            $activationDate = now(); // Tanggal saat ini sebagai tanggal aktivasi
            $expiryDate = $activationDate->copy()->addDays($durationInDays);

            // 4. Siapkan data untuk di-update
            $updateData = [
                // 'role' => $plan->name, // Hapus komentar jika ingin memperbarui role berdasarkan plan
                'subscription_plan' => $plan->name, // Nama plan dari tabel subscription_plans
                'is_active' => true, // Aktifkan akun pengguna
                'subscription_status' => 'active', // Status langganan aktif
                'subscription_activated_at' => $activationDate, // Tanggal aktivasi
                'subscription_expires_at' => $expiryDate, // Tanggal kadaluarsa
                'payment_status' => 'paid', // Status pembayaran
                // Jika ada field lain yang perlu di-update, tambahkan di sini
                // Misalnya: 'last_payment_at' => now()
            ];

            // 5. Perbarui data pengguna
            $user->update($updateData); // Metode update massal Eloquent

            Log::info('User subscription activated/updated successfully', [
                'user_id' => $user->id,
                'updated_data' => $updateData
            ]);

            // 6. (Opsional) Kirim notifikasi, log aktivitas, dll.
            // event(new SubscriptionActivated($user, $plan)); // Jika menggunakan Event Broadcasting
            // Notification::send($user, new SubscriptionActivatedNotification($plan));

        } catch (\Exception $e) {
            Log::error('Error activating/updating user subscription', [
                'exception' => $e->getMessage(),
                'user_id' => $user?->id,
                'plan_id' => $plan?->id,
                'trace' => $e->getTraceAsString()
            ]);
            // Anda bisa memilih untuk melempar exception lagi atau menanganinya secara diam-diam
            // throw $e; // Lemparkan kembali jika ingin menghentikan proses callback
        }
    }

    public function destroyPending(Request $request, string $referenceId)
    {
        try {
            $user = Auth::user();

            // Cari transaksi pending milik user berdasarkan reference_id
            // Karena relasi 'paymentTransactions' tidak didefinisikan, akses langsung model PaymentTransaction
            $transaction = PaymentTransaction::where('anyone_id', $user->id) // Filter berdasarkan user yang login
                ->where('reference_id', $referenceId) // Filter berdasarkan reference_id
                ->where('status', 'pending') // Pastikan hanya pending yang bisa dihapus
                ->firstOrFail(); // Akan error 404 jika tidak ditemukan

            // Hapus transaksi
            $transaction->delete();

            return back()->with('success', 'Transaksi pending berhasil dihapus.');
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Catch khusus jika transaksi tidak ditemukan atau tidak memenuhi kriteria
            return back()->with('error', 'Transaksi tidak ditemukan atau tidak dalam status pending.');
        } catch (\Exception $e) {
            // Catch untuk error lainnya
            Log::error('Error deleting pending transaction', [
                'exception' => $e,
                'reference_id' => $referenceId ?? 'N/A', // Gunakan null coalescing untuk mencegah error jika $referenceId tidak terdefinisi
                'user_id' => $user->id ?? 'N/A' // Gunakan null coalescing untuk mencegah error jika $user tidak terdefinisi
            ]);
            return back()->with('error', 'Gagal menghapus transaksi. Silakan coba lagi.');
        }
    }

    /**
     * Menampilkan riwayat transaksi pembayaran yang sudah berhasil (paid).
     */
    public function history(Request $request)
    {
        try {
            $user = Auth::user();

            // Ambil transaksi PAID milik pengguna yang sedang login
            $paidTransactions = PaymentTransaction::where('anyone_id', $user->id)
                ->where('status', 'paid') // Filter berdasarkan status 'paid'
                ->with('subscriptionPlan') // Eager load relasi plan
                ->orderBy('paid_at', 'desc') // Urutkan berdasarkan tanggal pembayaran, terbaru dulu
                ->paginate(10); // Pagination, 10 item per halaman

            return view('dashboard.payment.history', compact('paidTransactions'));
        } catch (\Exception $e) {
            Log::error('Error fetching payment history', [
                'exception' => $e,
                'user_id' => $user->id ?? 'N/A'
            ]);
            return back()->with('error', 'Gagal memuat riwayat pembayaran. Silakan coba lagi.');
        }
    }
}
