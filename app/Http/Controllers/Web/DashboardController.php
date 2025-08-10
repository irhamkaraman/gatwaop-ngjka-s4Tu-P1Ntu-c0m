<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Extension;
use App\Models\ImportantInfo;
use Illuminate\Http\RedirectResponse;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Log;
use Illuminate\Validation\Rules\Password;

class DashboardController extends Controller
{
    public function __construct()
    {
        $this->middleware('auth:anyone');
    }

    public function index()
    {
        /** @var \App\Models\Anyone $user */
        $user = Auth::guard('anyone')->user();

        if ($user->email_verified_at === null) {
            return redirect()->route('password.verify-otp-form')->with('warning', 'Silakan verifikasi email Anda terlebih dahulu.');
        }

        // Check if no_subscription message exists in query params
        if (request()->query('message') === 'no_subscription') {
            return redirect()->route('payment.index');
        }

        $importantInfos = ImportantInfo::getDisplayableInfos();

        // Check if subscription is expired and update status if needed
        if ($user->isSubscriptionExpired()) {
            // Only update if not already expired to avoid unnecessary database calls
            if ($user->subscription_status !== 'expired') {
                $user->update([
                    'subscription_status' => 'expired',
                    'payment_status' => 'expired',
                    'subscription_plan' => null,
                    'role' => 'none',
                    'is_active' => false,
                ]);

                // Refresh user model to get updated data
                $user->refresh();
            }
        }

        // Calculate days until expiry
        $daysLeft = $user->getDaysUntilExpiry();

        // Show warning if subscription is expired or within 3 days of expiry
        $showWarning = $daysLeft !== null && ($daysLeft <= 3 || $user->isSubscriptionExpired());
        // dd($showWarning);


        if ($user->subscription_status === 'active') {
            $latestExtension = Extension::latest()->first();
        } else {
            $latestExtension = null;
        }

        return view('dashboard.index', compact('user', 'importantInfos', 'daysLeft', 'showWarning', 'latestExtension'));
    }

    public function profile()
    {
        /** @var \App\Models\Anyone $user */
        $user = Auth::guard('anyone')->user();

        return view('dashboard.profile', compact('user'));
    }

    public function updateProfile(Request $request)
    {
        /** @var \App\Models\Anyone $user */
        $user = Auth::guard('anyone')->user();

        $request->validate([
            'name' => 'required|string|max:255',
            'phone' => 'required|string|max:20|regex:/^[0-9]+$/',
            'password' => [
                'nullable',
                'string',
                'min:8',
                'confirmed',
                Password::min(8)
                    ->mixedCase()
                    ->numbers()
            ]
        ], [
            'name.required' => 'Nama tidak boleh kosong.',
            'name.string' => 'Nama harus berupa teks.',
            'name.max' => 'Nama maksimal 255 karakter.',
            'phone.required' => 'Nomor telepon tidak boleh kosong.',
            'phone.string' => 'Nomor telepon harus berupa teks.',
            'phone.max' => 'Nomor telepon maksimal 20 karakter.',
            'phone.regex' => 'Nomor telepon harus berupa angka.',
            'password.string' => 'Kata sandi harus berupa teks.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.confirmed' => 'Konfirmasi kata sandi tidak cocok.',
            'password.mixed' => 'Kata sandi harus mengandung huruf besar dan kecil.',
            'password.numbers' => 'Kata sandi harus mengandung angka.'
        ]);

        $user->update($request->only('name', 'phone'));

        if ($request->filled('password')) {
            $user->password = bcrypt($request->password);
            $user->save();
        }

        return redirect()->route('user.profile.edit')->with('success', 'Profil berhasil diperbarui.');
    }

    public function deleteAccount(Request $request): RedirectResponse
    {
        /** @var \App\Models\Anyone $user */
        $user = Auth::guard('anyone')->user();

        // Validasi password yang dikirimkan
        $request->validate([
            'delete_password' => 'required|string|min:1',
        ], [
            'delete_password.required' => 'Kata sandi diperlukan untuk konfirmasi penghapusan.',
        ]);

        // Periksa apakah password yang dimasukkan cocok dengan password user saat ini
        if (!Hash::check($request->input('delete_password'), $user->password)) {
            return back()->withErrors(['delete_password' => 'Kata sandi yang Anda masukkan salah.'])->withInput();
        }

        // Jika password benar, hapus akun
        try {
            $userId = $user->id; // Simpan ID untuk log jika perlu
            $user->delete(); // Hapus akun dari database

            // Logout pengguna setelah akun dihapus
            Auth::guard('anyone')->logout();

            // Redirect ke halaman login dengan pesan sukses
            return redirect()->route('login')->with('success', 'Akun Anda telah berhasil dihapus secara permanen.');
        } catch (\Exception $e) {
            // Tangani error jika penghapusan gagal (meski kemungkinan kecil)
            Log::error('Error deleting user account', [
                'user_id' => $userId ?? $user->id ?? 'N/A',
                'exception' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);
            return back()->with('error', 'Terjadi kesalahan saat menghapus akun. Silakan coba lagi atau hubungi support.');
        }
    }
}
