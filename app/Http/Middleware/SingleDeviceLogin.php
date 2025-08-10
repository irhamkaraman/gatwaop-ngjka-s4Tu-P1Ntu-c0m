<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Cache;

class SingleDeviceLogin
{
    /**
     * Handle an incoming request.
     *
     * @param  \Illuminate\Http\Request  $request
     * @param  \Closure  $next
     * @return mixed
     */
    public function handle($request, Closure $next)
    {
        if (Auth::guard('anyone')->check()) {
            $user = Auth::guard('anyone')->user();
            $activeSessionKey = 'active_session_' . $user->id;
            $activeSession = Cache::get($activeSessionKey);

            if ($activeSession) {
                $currentSessionId = $request->session()->getId();
                $storedSessionId = $activeSession['session_id'] ?? null;

                // If current session doesn't match the active session, logout
                if ($storedSessionId && $currentSessionId !== $storedSessionId) {
                    Auth::guard('anyone')->logout();
                    $request->session()->invalidate();
                    $request->session()->regenerateToken();
                    
                    return redirect()->route('login')->with('error', 'Akun Anda telah digunakan di perangkat lain. Silakan login kembali.');
                }
            }
        }

        return $next($request);
    }
}