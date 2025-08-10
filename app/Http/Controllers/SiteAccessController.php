<?php

namespace App\Http\Controllers;

use App\Models\Site;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\Log;

class SiteAccessController extends Controller
{
    public function show(Site $site)
    {
        try {
            /** @var \App\Models\Anyone $user */
            $user = Auth::guard('anyone')->user();

            if (!$user) {
                return redirect()->route('login');
            }

            // Check if user has access to this site
            $hasAccess = false;
            switch ($user->role) {
                case 'elite':
                    // Elite users can only access elite and both visibility sites
                    $hasAccess = in_array($site->visibility, ['elite', 'both']);
                    break;
                case 'premium':
                    // Premium users can access all types of sites (premium, elite, and both)
                    $hasAccess = in_array($site->visibility, ['premium', 'elite', 'both']);
                    break;
                default:
                    $hasAccess = $site->visibility === 'both';
            }

            if (!$hasAccess) {
                return redirect()->route('user.dashboard')->with('error', 'Anda tidak memiliki akses ke situs ini');
            }

            return view('dashboard.sites.show', [
                'user' => $user,
                'site' => $site,
            ]);
        } catch (\Illuminate\Database\Eloquent\ModelNotFoundException $e) {
            // Log the 404 error
            Log::error('Site not found: ' . $e->getMessage());
            return redirect()->route('user.dashboard')->with('error', 'Halaman tidak ditemukan');
        } catch (\Exception $e) {
            // Log any other unexpected errors
            Log::error('Error accessing site: ' . $e->getMessage());
            return redirect()->route('user.dashboard')->with('error', 'Terjadi kesalahan sistem');
        }
    }
}
