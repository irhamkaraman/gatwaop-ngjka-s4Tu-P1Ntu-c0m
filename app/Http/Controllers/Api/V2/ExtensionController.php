<?php

namespace App\Http\Controllers\Api\V2;

use App\Http\Controllers\Controller;
use App\Models\Extension;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use Illuminate\Http\JsonResponse;
use Illuminate\Validation\ValidationException;

class ExtensionController extends Controller
{
    /**
     * Get all extensions
     */
    public function index(): JsonResponse
    {
        try {
            $extensions = Extension::orderBy('created_at', 'desc')->get()->map(function ($extension) {
                return [
                    'id' => $extension->id,
                    'name' => $extension->name,
                    'version' => $extension->version,
                    'description' => $extension->description,
                    'download_url' => $extension->file_path ? Storage::url($extension->file_path) : null,
                    'guide_url' => $extension->file_guide ? Storage::url($extension->file_guide) : null,
                    'created_at' => $extension->created_at,
                    'updated_at' => $extension->updated_at,
                ];
            });

            return response()->json([
                'status' => 'success',
                'message' => 'Extensions retrieved successfully',
                'data' => $extensions
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve extensions',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get latest extension
     */
    public function latest(): JsonResponse
    {
        try {
            $latestExtension = Extension::orderBy('version', 'desc')->first();

            if (!$latestExtension) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'No extensions found'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Latest extension retrieved successfully',
                'data' => [
                    'id' => $latestExtension->id,
                    'name' => $latestExtension->name,
                    'version' => $latestExtension->version,
                    'description' => $latestExtension->description,
                    'download_url' => $latestExtension->file_path ? Storage::url($latestExtension->file_path) : null,
                    'guide_url' => $latestExtension->file_guide ? Storage::url($latestExtension->file_guide) : null,
                    'created_at' => $latestExtension->created_at,
                    'updated_at' => $latestExtension->updated_at,
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to retrieve latest extension',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Check if extension needs update
     */
    public function checkVersion(Request $request, $version = null): JsonResponse
    {
        try {
            $currentVersion = $version ?? $request->input('version');

            if (!$currentVersion) {
                return response()->json([
                    'needs_update' => false,
                    'current_version' => null,
                    'latest_version' => null,
                    'message' => 'Version parameter is required'
                ], 400);
            }

            // ✅ Validasi: minimal format x.y (dua angka) atau x.y.z (tiga angka), boleh ada tambahan seperti -beta, v1.0.0
            if (!preg_match('/^\d+\.\d+(\.\d+)?/', $currentVersion)) {
                return response()->json([
                    'needs_update' => false,
                    'current_version' => $currentVersion,
                    'latest_version' => null,
                    'message' => 'Invalid version format. Use semantic versioning (e.g., 1.0.0 or 1.2)'
                ], 400);
            }

            $latestExtension = Extension::orderBy('version', 'desc')->first();

            if (!$latestExtension) {
                return response()->json([
                    'needs_update' => false,
                    'current_version' => $currentVersion,
                    'latest_version' => null,
                    'message' => 'No extension versions found'
                ], 404);
            }

            // ✅ Normalisasi versi: ubah 3.7 → 3.7.0 agar bisa dibandingkan
            $normalizeVersion = function ($ver) {
                // Hapus prefix v, ^, ~, dll
                $ver = preg_replace('/^[v^~]+/', '', $ver);
                // Pisah bagian utama dan tambahan (seperti -beta)
                $parts = explode('-', $ver, 2);
                $main = $parts[0];
                $suffix = $parts[1] ?? '';

                // Jika format x.y, ubah jadi x.y.0
                if (substr_count($main, '.') === 1) {
                    $main .= '.0';
                } elseif (substr_count($main, '.') === 2) {
                    // Sudah x.y.z
                } else {
                    return $ver; // Tidak bisa diproses
                }

                return $main . ($suffix ? "-$suffix" : '');
            };

            $normalizedCurrent = $normalizeVersion($currentVersion);
            $normalizedLatest = $normalizeVersion($latestExtension->version);

            $needsUpdate = version_compare($normalizedCurrent, $normalizedLatest, '<');

            $response = [
                'needs_update' => $needsUpdate,
                'current_version' => $currentVersion,
                'latest_version' => $latestExtension->version,
                'message' => $needsUpdate
                    ? 'Pembaruan Ekstensi Tersedia!'
                    : 'Extension is up to date.'
            ];

            if ($needsUpdate) {
                $response['update_info'] = [
                    'name' => $latestExtension->name,
                    'description' => $latestExtension->description,
                    'download_url' => $latestExtension->file_path ? Storage::url($latestExtension->file_path) : null,
                    'guide_url' => $latestExtension->file_guide ? Storage::url($latestExtension->file_guide) : null,
                ];
            }

            return response()->json($response);
        } catch (\Exception $e) {
            return response()->json([
                'needs_update' => false,
                'current_version' => $currentVersion ?? null,
                'latest_version' => null,
                'message' => 'Failed to check version: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Download extension file
     */
    public function download(Request $request, $id = null): JsonResponse
    {
        try {
            $extension = $id ? Extension::findOrFail($id) : Extension::orderBy('version', 'desc')->first();

            if (!$extension) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Extension not found'
                ], 404);
            }

            if (!$extension->file_path || !Storage::exists($extension->file_path)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Extension file not found'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Extension download URL generated',
                'data' => [
                    'download_url' => Storage::url($extension->file_path),
                    'filename' => basename($extension->file_path),
                    'version' => $extension->version,
                    'name' => $extension->name
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to generate download URL',
                'error' => $e->getMessage()
            ], 500);
        }
    }

    /**
     * Get installation guide
     */
    public function guide(Request $request, $id = null): JsonResponse
    {
        try {
            $extension = $id ? Extension::findOrFail($id) : Extension::orderBy('version', 'desc')->first();

            if (!$extension) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Extension not found'
                ], 404);
            }

            if (!$extension->file_guide || !Storage::exists($extension->file_guide)) {
                return response()->json([
                    'status' => 'error',
                    'message' => 'Installation guide not found'
                ], 404);
            }

            return response()->json([
                'status' => 'success',
                'message' => 'Installation guide URL generated',
                'data' => [
                    'guide_url' => Storage::url($extension->file_guide),
                    'filename' => basename($extension->file_guide),
                    'version' => $extension->version,
                    'name' => $extension->name
                ]
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'status' => 'error',
                'message' => 'Failed to generate guide URL',
                'error' => $e->getMessage()
            ], 500);
        }
    }
}
