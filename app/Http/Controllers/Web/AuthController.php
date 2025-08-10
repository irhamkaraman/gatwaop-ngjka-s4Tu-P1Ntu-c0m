<?php

namespace App\Http\Controllers\Web;

use App\Http\Controllers\Controller;
use App\Models\Anyone;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;
use Illuminate\Support\Facades\Hash;
use Illuminate\Support\Facades\Password as PasswordFacade;
use Illuminate\Validation\ValidationException;
use Illuminate\Validation\Rules\Password;
use Illuminate\Support\Str;

class AuthController extends Controller
{
    public function login(Request $request)
    {
        // Check if user is already logged in
        if (Auth::guard('anyone')->check()) {
            $user = Auth::guard('anyone')->user();

            // Generate remember token
            $rememberToken = Str::random(60);

            /** @var \App\Models\Anyone $user */
            // Update user's remember token in database
            $user->update([
                'remember_token' => $rememberToken,
            ]);

            // Store token in cache with user info
            $cacheKey = 'user_session_' . $user->id;
            $sessionData = [
                'user_id' => $user->id,
                'remember_token' => $rememberToken,
                'browser_info' => $request->userAgent(),
                'ip_address' => $request->ip(),
                'last_activity' => now()
            ];

            // Check if user has other active sessions and invalidate them
            $existingSession = Cache::get($cacheKey);
            if ($existingSession) {
                // Invalidate other sessions by removing cache
                Cache::forget($cacheKey);
            }

            // Store new session data
            Cache::put($cacheKey, $sessionData, now()->addDays(7));

            return redirect()->route('user.dashboard');
        }

        return view('auth.login');
    }

    public function register(Request $request)
    {
        // Jika user sudah login, redirect ke dashboard
        if (Auth::guard('anyone')->check()) {
            return redirect()->route('user.dashboard');
        }

        return view('auth.register');
    }

    public function store(Request $request)
    {
        $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'string', 'email', 'max:255', 'unique:anyones'],
            'phone' => ['required', 'string', 'max:20'],
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ], [
            'name.required' => 'Nama harus diisi.',
            'email.required' => 'Email harus diisi.',
            'email.email' => 'Email tidak valid.',
            'email.unique' => 'Email sudah terdaftar.',
            'phone.required' => 'No. telepon harus diisi.',
            'phone.string' => 'No. telepon harus berupa angka.',
            'password.confirmed' => 'Kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.mixed' => 'Kata sandi harus mengandung huruf besar dan huruf kecil.',
            'password.numbers' => 'Kata sandi harus mengandung angka.',
            'password.regex' => 'Kata sandi harus mengandung huruf besar, huruf kecil, angka, dan karakter khusus (!@#$%^&*).',
        ]);

        // Generate remember token
        $rememberToken = Str::random(60);

        $user = Anyone::create([
            'name' => $request->name,
            'email' => $request->email,
            'phone' => $request->phone,
            'password' => Hash::make($request->password),
            'role' => 'none',
            'is_active' => true,
            'remember_token' => $rememberToken,
        ]);

        // Authenticate user after registration
        Auth::guard('anyone')->login($user);

        // Store session info in cache with remember token
        $cacheKey = 'user_session_' . $user->id;
        $sessionData = [
            'user_id' => $user->id,
            'email' => $user->email,
            'remember_token' => $rememberToken,
            'browser_info' => $request->userAgent(),
            'ip_address' => $request->ip(),
            'last_activity' => now()
        ];

        // Check if user has other active sessions and invalidate them
        $existingSession = Cache::get($cacheKey);
        if ($existingSession) {
            // Invalidate other sessions by removing cache
            Cache::forget($cacheKey);
        }

        // Store new session data
        Cache::put($cacheKey, $sessionData, now()->addDays(7));

        // Store session info in cache for extension access
        $sessionId = $request->session()->getId();
        Cache::put('extension_session_' . $sessionId, [
            'user_id' => $user->id,
            'email' => $user->email,
            'remember_token' => $rememberToken,
            'created_at' => now()
        ], 60 * 24 * 1); // Cache for 1 day

        return redirect()->route('user.dashboard')
            ->with('success', 'Registrasi berhasil! Silakan verifikasi email Anda.');
    }

    public function authenticate(Request $request)
    {
        $credentials = $request->validate([
            'email' => ['required', 'email'],
            'password' => ['required'],
        ]);

        $remember = $request->boolean('remember');

        // Get user before attempting login
        $user = Anyone::where('email', $credentials['email'])->first();

        if (Auth::guard('anyone')->attempt($credentials, $remember)) {

            $user = Auth::guard('anyone')->user();

            // Handle active session - kick previous session FIRST
            $activeSessionKey = 'active_session_' . $user->id;
            $existingSession = Cache::get($activeSessionKey);

            if ($existingSession) {
                // Revoke previous session by removing cache
                Cache::forget($activeSessionKey);
            }

            // Regenerate session AFTER removing old session
            $request->session()->regenerate();

            // Set remember me expiration if checked
            if ($remember) {
                $request->session()->put('remember_me', true);
                $request->session()->put('last_activity', now());
            }

            // Store active session info in cache (overwrite previous)
            $sessionData = [
                'session_id' => $request->session()->getId(),
                'device_info' => [
                    'ip' => $request->ip(),
                    'user_agent' => $request->userAgent(),
                    'login_at' => now()->format('Y-m-d H:i:s'),
                ],
                'created_at' => now(),
            ];
            Cache::put($activeSessionKey, $sessionData, 60 * 24 * 1); // Cache for 1 day

            // Store session info in cache for extension access
            $sessionId = $request->session()->getId();
            Cache::put('extension_session_' . $sessionId, [
                'user_id' => $user->id,
                'email' => $user->email,
                'created_at' => now()
            ], 60 * 24 * 1); // Cache for 1 day

            return redirect()->intended(route('user.dashboard'));
        }

        throw ValidationException::withMessages([
            'email' => 'Email atau password tidak valid.',
        ]);
    }

    public function logout(Request $request)
    {
        // Get current user before logout
        $user = Auth::guard('anyone')->user();

        // Remove session info from cache before logout
        $sessionId = $request->session()->getId();
        Cache::forget('extension_session_' . $sessionId);

        // Remove active session from cache for one device restriction
        if ($user) {
            // Clear active session from cache
            $activeSessionKey = 'active_session_' . $user->id;
            Cache::forget($activeSessionKey);

            // Clear user session cache
            $cacheKey = 'user_session_' . $user->id;
            Cache::forget($cacheKey);

            // Clear extension session
            $sessionId = $request->session()->getId();
            Cache::forget('extension_session_' . $sessionId);
        }

        // Clear all authentication data
        Auth::guard('anyone')->logout();
        $request->session()->invalidate();
        $request->session()->regenerateToken();

        // Return response with headers to clear client-side storage
        return redirect()
            ->route('login')
            ->withHeaders([
                'Clear-Site-Data' => '"cache", "cookies", "storage", "executionContexts"'
            ])
            ->with('success', 'Anda berhasil logout!')
            ->with('script', '
                // Clear localStorage and sessionStorage
                localStorage.clear();
                sessionStorage.clear();

                // Clear all cookies
                document.cookie.split(";").forEach(function(c) {
                    document.cookie = c.replace(/^ +/, "")
                        .replace(/=.*/, "=;expires=" + new Date().toUTCString() + ";path=/");
                });
            ');
    }

    public function showForgotPasswordForm()
    {
        return view('auth.forgot-password');
    }

    public function sendResetLinkEmail(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = Anyone::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        // Generate token
        $token = Str::random(64);

        // Store token in cache for 60 minutes
        Cache::put('password_reset_token_' . $user->email, $token, 3600);

        // Generate reset link
        $resetLink = route('password.reset-form', ['token' => $token, 'email' => $user->email]);

        // Kirim email reset password menggunakan ResetPasswordMail
        try {
            \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\ResetPasswordMail($resetLink, $user->name));

            // Untuk testing, tampilkan link di log
            \Illuminate\Support\Facades\Log::info('Reset password link for ' . $user->email . ': ' . $resetLink);

            return back()->with('success', 'Link reset password telah dikirim ke email Anda.');
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Gagal mengirim email reset password: ' . $e->getMessage());
            return back()->withErrors(['email' => 'Gagal mengirim email reset password. Silakan coba lagi nanti.']);
        }
    }

    public function showVerifyOtpForm()
    {
        try {
            $user = Auth::guard('anyone')->user();

            if (!$user) {
                return redirect()->route('login')
                    ->with('error', 'Anda harus login terlebih dahulu.');
            }

            if ($user->email_verified_at !== null) {
                return redirect()->route('user.dashboard');
            }

            // Pastikan user adalah objek yang valid dengan properti email
            if (!is_object($user) || !isset($user->email)) {
                \Illuminate\Support\Facades\Log::error('User tidak valid dalam showVerifyOtpForm: ' . gettype($user));
                Auth::guard('anyone')->logout();
                session()->invalidate();
                session()->regenerateToken();
                return redirect()->route('login')
                    ->with('error', 'Sesi tidak valid. Silakan login kembali.');
            }

            // Kirim OTP verifikasi email ke user
            $result = $this->sendEmailVerificationOtp($user);
            if (!$result) {
                // Jangan logout user, beri kesempatan untuk mencoba lagi
                return back()
                    ->with('error', 'Gagal mengirim kode verifikasi. Silakan coba lagi.');
            }

            // Tampilkan halaman verifikasi OTP
            return view('auth.verify-otp', ['email' => $user->email]);
        } catch (\Exception $e) {
            // Log the error
            \Illuminate\Support\Facades\Log::error('Error in showVerifyOtpForm: ' . $e->getMessage());

            // Logout user jika terjadi error
            if (Auth::guard('anyone')->check()) {
                Auth::guard('anyone')->logout();
                session()->invalidate();
                session()->regenerateToken();
            }

            // Redirect back with error message
            return redirect()->route('login')
                ->with('error', 'Terjadi kesalahan: ' . $e->getMessage());
        }
    }

    public function verifyOtp(Request $request)
    {
        $request->validate([
            'email' => 'required|email',
            'otp_1' => 'required|numeric',
            'otp_2' => 'required|numeric',
            'otp_3' => 'required|numeric',
            'otp_4' => 'required|numeric',
            'otp_5' => 'required|numeric',
            'otp_6' => 'required|numeric',
        ]);

        $otp = $request->otp_1 . $request->otp_2 . $request->otp_3 .
            $request->otp_4 . $request->otp_5 . $request->otp_6;

        $cachedOtp = Cache::get('email_verification_otp_' . $request->email);

        if (!$cachedOtp || $cachedOtp !== $otp) {
            return back()->withErrors(['otp' => 'Kode OTP tidak valid atau sudah kedaluwarsa.']);
        }

        // Find and update user email verification status
        $user = Anyone::where('email', $request->email)->first();
        if ($user) {
            $user->email_verified_at = now();
            $user->save();
        }

        // Clear the OTP from cache
        Cache::forget('email_verification_otp_' . $request->email);

        // If user is already logged in, redirect to dashboard
        if (Auth::guard('anyone')->check()) {
            return redirect()->route('user.dashboard')
                ->with('success', 'Email berhasil diverifikasi.');
        }

        // If not logged in, redirect to login
        return redirect()->route('login')
            ->with('success', 'Email berhasil diverifikasi. Silakan login.');
    }

    public function resendOtp(Request $request)
    {
        $request->validate(['email' => 'required|email']);

        $user = Anyone::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'Email tidak ditemukan.']);
        }

        // Kirim OTP verifikasi email ke user
        $result = $this->sendEmailVerificationOtp($user);

        if (!$result) {
            return back()->withErrors(['email' => 'Gagal mengirim kode OTP. Silakan coba lagi nanti.']);
        }

        return back()->with('success', 'Kode OTP baru telah dikirim ke email Anda.');
    }

    public function showResetPasswordForm(Request $request)
    {
        return view('auth.reset-password', [
            'token' => $request->token,
            'email' => $request->email
        ]);
    }

    public function resetPassword(Request $request)
    {
        $request->validate([
            'token' => 'required',
            'email' => 'required|email',
            'password' => ['required', 'confirmed', Password::min(8)->mixedCase()->numbers()],
        ], [
            'password.required' => 'Kata sandi harus diisi.',
            'password.confirmed' => 'Kata sandi tidak cocok.',
            'password.min' => 'Kata sandi minimal 8 karakter.',
            'password.mixed' => 'Kata sandi harus mengandung huruf besar dan huruf kecil.',
            'password.numbers' => 'Kata sandi harus mengandung angka.',
            'password.regex' => 'Kata sandi harus mengandung huruf besar, huruf kecil, angka, dan karakter khusus (!@#$%^&*).',
        ]);

        $cachedToken = Cache::get('password_reset_token_' . $request->email);

        if (!$cachedToken || $cachedToken !== $request->token) {
            return back()->withErrors(['email' => 'Token reset password tidak valid atau sudah kedaluwarsa.']);
        }

        $user = Anyone::where('email', $request->email)->first();

        if (!$user) {
            return back()->withErrors(['email' => 'User tidak ditemukan.']);
        }

        $user->update([
            'password' => Hash::make($request->password)
        ]);

        // Hapus token reset password dari cache
        Cache::forget('password_reset_token_' . $request->email);

        // Log aktivitas reset password
        \Illuminate\Support\Facades\Log::info('Password reset successful for user: ' . $user->email);

        return redirect()->route('login')
            ->with('success', 'Password berhasil direset. Silakan login dengan password baru.');
    }

    /**
     * Kirim OTP verifikasi email ke user
     * @param mixed $user Objek user atau string email
     * @return bool True jika berhasil, false jika gagal
     */
    private function sendEmailVerificationOtp($user)
    {
        try {
            // Periksa apakah $user adalah string (email) atau objek
            if (is_string($user)) {
                // Jika $user adalah string (email), cari data user berdasarkan email
                $email = $user;
                $user = Anyone::where('email', $email)->first();

                if (!$user) {
                    \Illuminate\Support\Facades\Log::error('User dengan email ' . $email . ' tidak ditemukan');
                    return false;
                }
            }

            // Pastikan $user adalah objek dan memiliki properti email
            if (!is_object($user) || !isset($user->email)) {
                \Illuminate\Support\Facades\Log::error('Parameter $user tidak valid: ' . gettype($user));
                return false;
            }

            // Generate OTP
            $otp = str_pad(random_int(0, 999999), 6, '0', STR_PAD_LEFT);

            // Store OTP in cache for 60 minutes
            Cache::put('email_verification_otp_' . $user->email, $otp, 3600);

            // Kirim email OTP menggunakan VerificationCodeMail
            try {
                \Illuminate\Support\Facades\Mail::to($user->email)->send(new \App\Mail\VerificationCodeMail($otp, $user->name));
            } catch (\Exception $e) {
                \Illuminate\Support\Facades\Log::error('Gagal mengirim email verifikasi: ' . $e->getMessage());
                return false;
            }

            // Untuk testing, tampilkan OTP di log
            \Illuminate\Support\Facades\Log::info('Email verification OTP for ' . $user->email . ': ' . $otp);

            return true;
        } catch (\Exception $e) {
            \Illuminate\Support\Facades\Log::error('Error dalam sendEmailVerificationOtp: ' . $e->getMessage());
            return false;
        }
    }

    public function showVerifyOtpSuccess(Request $request)
    {
        return view('auth.verify-otp-success', [
            'token' => $request->token,
            'email' => $request->email
        ]);
    }
}
