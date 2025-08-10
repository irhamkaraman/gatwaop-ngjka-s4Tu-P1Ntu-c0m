<?php

namespace App\Http\Controllers\Api;

use App\Http\Controllers\Controller;
use App\Models\Anyone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Hash;
use Illuminate\Validation\ValidationException;

class AuthController extends Controller
{
    /**
     * Login pengguna elite/premium
     */
    public function login(Request $request)
    {
        try {
            $request->validate([
                'email' => 'required|email',
                'password' => 'required',
            ]);
        } catch (ValidationException $e) {
            return redirect()->back()->with('message', 'Data tidak valid. Mohon periksa email dan password Anda.');
        }

        try {
            $user = Anyone::where('email', $request->email)
                ->where('is_active', true)
                ->first();

            if (!$user || !Hash::check($request->password, $user->password)) {
                return redirect()->back()->with('message', 'Email atau password salah.');
            }

            // Check if subscription is expired
            if ($user->isSubscriptionExpired()) {
                return redirect()->back()->with('message', 'Akun belum diaktivasi. Masa aktif akun Anda telah berakhir.');
            }

            // Handle active session - kick previous session
            $activeSessionKey = 'active_session_' . $user->id;
            $existingSession = \Illuminate\Support\Facades\Cache::get($activeSessionKey);

            if ($existingSession) {
                // Revoke previous token
                try {
                    $previousTokenId = $existingSession['token_id'] ?? null;
                    if ($previousTokenId) {
                        $user->tokens()->where('id', $previousTokenId)->delete();
                    }
                } catch (\Exception $e) {
                    // Log error but continue
                    \Illuminate\Support\Facades\Log::warning('Failed to revoke previous token', [
                        'user_id' => $user->id,
                        'error' => $e->getMessage()
                    ]);
                }
            }

            // Create new token
            $token = $user->createToken('extension-token')->plainTextToken;

            // Store active session info in cache (overwrite previous)
            $sessionData = [
                'token_id' => explode('|', $token)[0],
                'device_info' => [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'login_at' => now()->format('Y-m-d H:i:s'),
                ],
                'created_at' => now(),
            ];

            \Illuminate\Support\Facades\Cache::put($activeSessionKey, $sessionData, 60 * 24 * 1); // 1 days

            session()->flash('success', 'Login berhasil');

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'subscription_expires_at' => $user->subscription_expires_at?->format('Y-m-d H:i:s'),
                    'subscription_active' => $user->isSubscriptionActive(),
                    'days_until_expiry' => $user->getDaysUntilExpiry(),
                ],
                'token' => $token,
            ]);
        } catch (\Exception $e) {
            return redirect()->back()->with('message', 'Terjadi kesalahan server. Silakan coba lagi.');
        }
    }

    /**
     * Logout pengguna
     */
    public function logout(Request $request)
    {
        try {
            $user = $request->user();

            // Remove active session from cache
            $activeSessionKey = 'active_session_' . $user->id;
            \Illuminate\Support\Facades\Cache::forget($activeSessionKey);

            // Delete current access token
            $user->currentAccessToken()->delete();

            return redirect()->route('login')->with('success', 'Logout berhasil');
        } catch (\Exception $e) {
            return redirect()->route('login')->with('error', 'Terjadi kesalahan saat logout.');
        }
    }

    public function me(Request $request)
    {
        try {
            $user = $request->user();

            // Check if subscription is expired and update status if needed
            if ($user->isSubscriptionExpired()) {
                // Update status if not already expired
                if ($user->subscription_status !== 'expired') {
                    $user->update([
                        'subscription_status' => 'expired',
                        'subscription_plan' => null,
                        'role' => 'none',
                        'is_active' => false,
                    ]);
                }

                return response()->json([
                    'success' => false,
                    'message' => 'Akun belum diaktivasi. Masa aktif akun Anda telah berakhir.',
                    'subscription_expired' => true,
                    'redirect_url' => route('payment.index'),
                ], 403);
            }

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'subscription_expires_at' => $user->subscription_expires_at?->format('Y-m-d H:i:s'),
                    'subscription_active' => $user->isSubscriptionActive(),
                    'days_until_expiry' => $user->getDaysUntilExpiry(),
                ],
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak dapat mengambil data pengguna.',
            ], 500);
        }
    }



    /**
     * Check if user is logged in from web and return token for extension
     */
    public function checkExtensionLogin(Request $request)
    {
        // Check if user is authenticated via web session
        if (Auth::guard('anyone')->check()) {
            $user = Auth::guard('anyone')->user();

            /** @var \App\Models\Anyone $user */
            if ($user->isSubscriptionExpired()) {
                return response()->json([
                    'success' => false,
                    'message' => 'Akun belum diaktivasi. Masa aktif akun Anda telah berakhir.',
                ], 403);
            }

            // Create token for extension
            $token = $user->createToken('extension-token')->plainTextToken;

            return response()->json([
                'success' => true,
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                    'subscription_expires_at' => $user->subscription_expires_at?->format('Y-m-d H:i:s'),
                    'subscription_active' => $user->isSubscriptionActive(),
                    'days_until_expiry' => $user->getDaysUntilExpiry(),
                ],
                'token' => $token,
            ]);
        }

        return response()->json([
            'success' => false,
            'message' => 'Not authenticated'
        ], 401);
    }

    /**
     * Registrasi pengguna baru (opsional)
     */
    public function register(Request $request)
    {
        $request->validate([
            'name' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:anyones',
            'password' => 'required|string|min:8|confirmed',
        ]);

        $user = Anyone::create([
            'name' => $request->name,
            'email' => $request->email,
            'password' => Hash::make($request->password),
            'role' => 'none',
            'is_active' => true,
        ]);

        $token = $user->createToken('extension-token')->plainTextToken;

        return response()->json([
            'success' => true,
            'message' => 'Registrasi berhasil',
            'data' => [
                'user' => [
                    'id' => $user->id,
                    'name' => $user->name,
                    'email' => $user->email,
                    'role' => $user->role,
                ],
                'token' => $token,
            ]
        ], 201);
    }
}
