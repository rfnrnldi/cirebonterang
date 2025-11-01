<?php

namespace App\Http\Controllers\Admin;

use App\Models\Pju;
use App\Models\KwhMeter;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use App\Models\KecamatanBoundary;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Storage;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\Validator;

class KecamatanController extends Controller
{
    public function index(Request $request)
    {
        $query = Kecamatan::withCount(['kwhMeters', 'pjus']);

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->get('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_kecamatan', 'LIKE', "%{$search}%")
                    ->orWhere('kode_kecamatan', 'LIKE', "%{$search}%");
            });
        }

        // Filter berdasarkan status boundary
        if ($request->has('boundary_status') && $request->get('boundary_status') !== 'all') {
            if ($request->get('boundary_status') === 'with_boundary') {
                $query->has('boundary');
            } else {
                $query->doesntHave('boundary');
            }
        }

        // Filter berdasarkan data availability
        if ($request->has('data_status') && $request->get('data_status') !== 'all') {
            if ($request->get('data_status') === 'with_data') {
                $query->where(function ($q) {
                    $q->has('kwhMeters')->orHas('pjus');
                });
            } else {
                $query->where(function ($q) {
                    $q->doesntHave('kwhMeters')->doesntHave('pjus');
                });
            }
        }

        $kecamatans = $query->orderBy('nama_kecamatan')->paginate(20);

        // Statistik untuk dashboard mini
        $statistics = [
            'total_kecamatan' => Kecamatan::count(),
            'with_boundary' => Kecamatan::has('boundary')->count(),
            'with_data' => Kecamatan::where(function ($q) {
                $q->has('kwhMeters')->orHas('pjus');
            })->count(),
            'total_kwh' => KwhMeter::count(),
            'total_pju' => Pju::count(),
        ];

        return view('admin.kecamatan.index', compact('kecamatans', 'statistics'));
    }

    public function create()
    {
        return view('admin.kecamatan.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'kode_kecamatan' => [
                'required',
                'string',
                'unique:kecamatans,kode_kecamatan',
                'min:4',
                'max:10',
                'regex:/^\d+$/' // Hanya angka
            ],
            'nama_kecamatan' => 'required|string|max:255',
        ], [
            'kode_kecamatan.required' => 'Kode kecamatan wajib diisi.',
            'kode_kecamatan.unique' => 'Kode kecamatan sudah digunakan.',
            'kode_kecamatan.min' => 'Kode kecamatan minimal 4 digit.',
            'kode_kecamatan.max' => 'Kode kecamatan maksimal 10 digit.',
            'kode_kecamatan.regex' => 'Kode kecamatan harus berupa angka saja (tanpa titik, strip, atau spasi).',
            'nama_kecamatan.required' => 'Nama kecamatan wajib diisi.',
            'nama_kecamatan.max' => 'Nama kecamatan maksimal 255 karakter.',
        ]);

        // Double check format kode
        $kode = $request->kode_kecamatan;
        if (!preg_match('/^\d+$/', $kode)) {
            return back()
                ->withInput()
                ->withErrors(['kode_kecamatan' => 'Format kode tidak valid. Gunakan angka saja seperti: 320901, 327403']);
        }

        Kecamatan::create([
            'kode_kecamatan' => $kode,
            'nama_kecamatan' => $request->nama_kecamatan,
        ]);

        return redirect()->route('admin.kecamatan.index')
            ->with('success', 'Kecamatan berhasil ditambahkan.');
    }

    public function show(Kecamatan $kecamatan)
    {
        $kecamatan->load(['kwhMeters', 'pjus', 'boundary']);

        // Statistik untuk kecamatan ini
        $statistics = [
            'total_kwh' => $kecamatan->kwhMeters()->count(),
            'total_pju' => $kecamatan->pjus()->count(),
            'active_kwh' => $kecamatan->kwhMeters()->where('status', 'active')->count(),
            'active_pju' => $kecamatan->pjus()->where('status', 'active')->count(),
            'pju_baik' => $kecamatan->pjus()->where('kondisi', 'baik')->count(),
            'pju_rusak' => $kecamatan->pjus()->where('kondisi', 'rusak')->count(),
            'kwh_with_coords' => $kecamatan->kwhMeters()
                ->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->count(),
            'pju_with_coords' => $kecamatan->pjus()
                ->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->count(),
            'pju_with_kwh_relation' => $kecamatan->pjus()->whereNotNull('idpel_kwh_id')->count(),
        ];

        return view('admin.kecamatan.show', compact('kecamatan', 'statistics'));
    }

    public function edit(Kecamatan $kecamatan)
    {
        return view('admin.kecamatan.edit', compact('kecamatan'));
    }

    public function update(Request $request, Kecamatan $kecamatan)
    {
        $request->validate([
            'nama_kecamatan' => 'required|string|max:255',
        ], [
            'nama_kecamatan.required' => 'Nama kecamatan wajib diisi.',
            'nama_kecamatan.max' => 'Nama kecamatan maksimal 255 karakter.',
        ]);

        $kecamatan->update($request->only(['nama_kecamatan']));

        return redirect()->route('admin.kecamatan.index')
            ->with('success', 'Kecamatan berhasil diperbarui.');
    }

    public function destroy(Kecamatan $kecamatan)
    {
        try {
            DB::beginTransaction();

            // Log untuk debugging dengan ID yang benar
            Log::info('Attempting to delete kecamatan', [
                'id' => $kecamatan->id,
                'kode_kecamatan' => $kecamatan->kode_kecamatan,
                'nama' => $kecamatan->nama_kecamatan
            ]);

            // Cek kembali apakah masih ada data terkait
            $kwhCount = KwhMeter::where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->count();
            $pjuCount = Pju::where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->count();

            if ($kwhCount > 0 || $pjuCount > 0) {
                DB::rollBack();
                return redirect()->route('admin.kecamatan.index')
                    ->with('error', "Kecamatan tidak dapat dihapus karena masih memiliki {$kwhCount} KWh Meter dan {$pjuCount} PJU yang terhubung.");
            }

            // Hapus boundary terlebih dahulu jika ada
            KecamatanBoundary::where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->delete();

            Log::info('Boundary deleted for kecamatan', ['kode' => $kecamatan->kode_kecamatan]);

            // Hapus kecamatan
            $kecamatan->delete();

            Log::info('Kecamatan deleted successfully', [
                'id' => $kecamatan->id,
                'kode' => $kecamatan->kode_kecamatan
            ]);

            DB::commit();

            return redirect()->route('admin.kecamatan.index')
                ->with('success', 'Kecamatan berhasil dihapus.');

        } catch (\Exception $e) {
            DB::rollBack();

            Log::error('Error deleting kecamatan', [
                'id' => $kecamatan->id,
                'kode' => $kecamatan->kode_kecamatan,
                'error' => $e->getMessage(),
                'trace' => $e->getTraceAsString()
            ]);

            return redirect()->route('admin.kecamatan.index')
                ->with('error', 'Terjadi kesalahan saat menghapus kecamatan: ' . $e->getMessage());
        }
    }

    // Update method checkDeletable juga
    public function checkDeletable(Kecamatan $kecamatan)
    {
        $kwhCount = KwhMeter::where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->count();
        $pjuCount = Pju::where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->count();

        $canDelete = ($kwhCount + $pjuCount) === 0;

        return response()->json([
            'can_delete' => $canDelete,
            'kwh_count' => $kwhCount,
            'pju_count' => $pjuCount,
            'total_related' => $kwhCount + $pjuCount,
            'kecamatan_info' => [
                'id' => $kecamatan->id,
                'kode' => $kecamatan->kode_kecamatan,
                'nama' => $kecamatan->nama_kecamatan
            ],
            'message' => $canDelete
                ? 'Kecamatan dapat dihapus'
                : "Kecamatan memiliki {$kwhCount} KWh Meter dan {$pjuCount} PJU yang terhubung"
        ]);
    }

    /**
     * Force delete with cascade (Admin only - dangerous)
     */
    public function forceDestroy(Request $request, Kecamatan $kecamatan)
    {
        // Hanya untuk super admin atau dalam kondisi emergency
        if (!auth()->user()->hasRole('super_admin')) {
            return response()->json([
                'success' => false,
                'message' => 'Tidak memiliki izin untuk force delete'
            ], 403);
        }

        $request->validate([
            'confirm_cascade' => 'required|accepted',
            'admin_password' => 'required' // Optional: require admin password
        ]);

        try {
            DB::beginTransaction();

            $kwhCount = KwhMeter::where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->count();
            $pjuCount = Pju::where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->count();

            // Delete related data first
            KwhMeter::where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->delete();
            Pju::where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->delete();
            KecamatanBoundary::where('kode_kecamatan_id', $kecamatan->kode_kecamatan)->delete();

            // Delete kecamatan
            $kecamatan->delete();

            DB::commit();

            Log::warning('Force delete executed', [
                'kecamatan' => $kecamatan->kode_kecamatan,
                'deleted_kwh' => $kwhCount,
                'deleted_pju' => $pjuCount,
                'admin' => auth()->user()->email
            ]);

            return response()->json([
                'success' => true,
                'message' => "Kecamatan dan {$kwhCount} KWh + {$pjuCount} PJU berhasil dihapus"
            ]);

        } catch (\Exception $e) {
            DB::rollBack();

            return response()->json([
                'success' => false,
                'message' => 'Error during force delete: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export data kecamatan
     */
    public function export(Request $request, $format = 'csv')
    {
        $query = Kecamatan::withCount(['kwhMeters', 'pjus']);

        // Apply filters
        if ($request->has('search') && $request->get('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('nama_kecamatan', 'LIKE', "%{$search}%")
                    ->orWhere('kode_kecamatan', 'LIKE', "%{$search}%");
            });
        }

        $kecamatans = $query->orderBy('nama_kecamatan')->get();

        $filename = 'data_kecamatan_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () use ($kecamatans) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // BOM for UTF-8

            // CSV Headers
            fputcsv($file, [
                'Kode Kecamatan',
                'Nama Kecamatan',
                'Jumlah KWh Meter',
                'Jumlah PJU',
                'Total Asset',
                'Has Boundary',
                'Tanggal Dibuat',
                'Terakhir Diperbarui'
            ]);

            // CSV Data
            foreach ($kecamatans as $kecamatan) {
                fputcsv($file, [
                    $kecamatan->kode_kecamatan,
                    $kecamatan->nama_kecamatan,
                    $kecamatan->kwh_meters_count,
                    $kecamatan->pjus_count,
                    $kecamatan->kwh_meters_count + $kecamatan->pjus_count,
                    $kecamatan->boundary ? 'Ya' : 'Tidak',
                    $kecamatan->created_at->format('Y-m-d H:i:s'),
                    $kecamatan->updated_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Show import form
     */
    public function showImportForm()
    {
        return view('admin.kecamatan.import');
    }

    /**
     * Download template for import
     */
    public function downloadTemplate()
    {
        $filename = 'template_kecamatan.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // BOM for UTF-8

            // Template headers
            fputcsv($file, ['kode_kecamatan', 'nama_kecamatan']);

            // Sample data dengan format angka
            fputcsv($file, ['327401', 'Kejaksan']);
            fputcsv($file, ['327402', 'Lemah Wungkuk']);
            fputcsv($file, ['327403', 'Harjamukti']);
            fputcsv($file, ['327404', 'Pekalipan']);
            fputcsv($file, ['327405', 'Kesambi']);

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Import kecamatan data
     */
    public function import(Request $request)
    {
        $request->validate([
            'file' => 'required|file|mimes:csv,txt|max:2048',
        ]);

        try {
            $file = $request->file('file');
            $csvData = file_get_contents($file);
            $rows = array_map('str_getcsv', explode("\n", $csvData));
            $header = array_shift($rows);

            // Remove empty rows
            $rows = array_filter($rows, function ($row) {
                return !empty(array_filter($row));
            });

            $imported = 0;
            $errors = [];

            DB::beginTransaction();

            foreach ($rows as $index => $row) {
                if (count($row) < 2) {
                    continue;
                }

                $data = [
                    'kode_kecamatan' => trim($row[0]),
                    'nama_kecamatan' => trim($row[1]),
                ];

                $validator = Validator::make($data, [
                    'kode_kecamatan' => [
                        'required',
                        'string',
                        'unique:kecamatans,kode_kecamatan',
                        'min:4',
                        'max:10',
                        'regex:/^\d+$/'
                    ],
                    'nama_kecamatan' => 'required|string|max:255',
                ], [
                    'kode_kecamatan.regex' => 'Kode harus berupa angka saja',
                    'kode_kecamatan.unique' => 'Kode sudah digunakan',
                    'kode_kecamatan.min' => 'Kode minimal 4 digit',
                    'kode_kecamatan.max' => 'Kode maksimal 10 digit',
                ]);

                if ($validator->fails()) {
                    $errors[] = "Baris " . ($index + 2) . ": " . implode(', ', $validator->errors()->all());
                    continue;
                }

                Kecamatan::create($data);
                $imported++;
            }

            if (!empty($errors)) {
                DB::rollback();
                return redirect()->back()
                    ->withErrors($errors)
                    ->with('error', 'Import gagal karena ada data yang tidak valid.');
            }

            DB::commit();

            return redirect()->route('admin.kecamatan.index')
                ->with('success', "Berhasil mengimport {$imported} data kecamatan.");

        } catch (\Exception $e) {
            DB::rollback();
            return redirect()->back()
                ->with('error', 'Terjadi kesalahan saat import: ' . $e->getMessage());
        }
    }

    /**
     * Get statistics for AJAX calls
     */
    public function getStats(Request $request)
    {
        $stats = [
            'total' => Kecamatan::count(),
            'with_boundary' => Kecamatan::has('boundary')->count(),
            'with_data' => Kecamatan::where(function ($q) {
                $q->has('kwhMeters')->orHas('pjus');
            })->count(),
            'without_data' => Kecamatan::where(function ($q) {
                $q->doesntHave('kwhMeters')->doesntHave('pjus');
            })->count(),
            'avg_kwh_per_kecamatan' => round(KwhMeter::count() / max(Kecamatan::count(), 1), 2),
            'avg_pju_per_kecamatan' => round(Pju::count() / max(Kecamatan::count(), 1), 2),
        ];

        return response()->json($stats);
    }

    /**
     * Validate data untuk AJAX requests
     */
    public function validateData(Request $request)
    {
        $rules = [
            'kode_kecamatan' => [
                'required',
                'string',
                'min:4',
                'max:10',
                'regex:/^\d+$/'
            ],
            'nama_kecamatan' => 'required|string|max:255',
        ];

        $messages = [
            'kode_kecamatan.required' => 'Kode kecamatan wajib diisi',
            'kode_kecamatan.min' => 'Kode kecamatan minimal 4 digit',
            'kode_kecamatan.max' => 'Kode kecamatan maksimal 10 digit',
            'kode_kecamatan.regex' => 'Kode harus berupa angka saja (tanpa titik, strip, atau spasi)',
            'nama_kecamatan.required' => 'Nama kecamatan wajib diisi',
            'nama_kecamatan.max' => 'Nama kecamatan maksimal 255 karakter',
        ];

        $validator = Validator::make($request->all(), $rules, $messages);

        if ($validator->fails()) {
            return response()->json([
                'valid' => false,
                'errors' => $validator->errors()
            ]);
        }

        // Check for duplicate kode_kecamatan
        $existingKecamatan = Kecamatan::where('kode_kecamatan', $request->kode_kecamatan)->first();
        if ($existingKecamatan) {
            return response()->json([
                'valid' => false,
                'errors' => ['kode_kecamatan' => ['Kode kecamatan sudah digunakan']]
            ]);
        }

        return response()->json(['valid' => true]);
    }

    /**
     * BOUNDARY MANAGEMENT METHODS
     */

    /**
     * Show boundaries management page
     */
    public function boundariesIndex()
    {
        $kecamatans = Kecamatan::with('boundary')->withCount(['kwhMeters', 'pjus'])->get();

        return view('admin.settings.boundaries.index', compact('kecamatans'));
    }

    /**
     * Upload boundary file
     */
    public function uploadBoundary(Request $request)
    {
        $request->validate([
            'kecamatan_id' => 'required|exists:kecamatans,kode_kecamatan',
            'boundary_file' => 'required|file|mimes:json,geojson|max:5120',
            'color' => 'required|string|max:7',
        ]);

        try {
            $file = $request->file('boundary_file');
            $content = file_get_contents($file->path());
            $geoData = json_decode($content, true);

            if (!$geoData) {
                return response()->json([
                    'success' => false,
                    'message' => 'File GeoJSON tidak valid'
                ], 400);
            }

            // Extract coordinates from GeoJSON
            $coordinates = $this->extractCoordinatesFromGeoJSON($geoData);

            if (empty($coordinates)) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak dapat mengekstrak koordinat dari file'
                ], 400);
            }

            // Save or update boundary
            KecamatanBoundary::updateOrCreate(
                ['kode_kecamatan_id' => $request->kecamatan_id],
                [
                    'boundary_coordinates' => json_encode($coordinates),
                    'color' => $request->color,
                    'source' => 'upload',
                    'downloaded_at' => now(),
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Boundary berhasil diupload'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal mengupload boundary: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Delete boundary
     */
    public function deleteBoundary(KecamatanBoundary $boundary)
    {
        try {
            $boundary->delete();

            return response()->json([
                'success' => true,
                'message' => 'Boundary berhasil dihapus'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal menghapus boundary: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Generate boundary from existing points
     */
    public function generateBoundary(Request $request)
    {
        $request->validate([
            'kecamatan_id' => 'required|exists:kecamatans,kode_kecamatan',
            'color' => 'required|string|max:7',
        ]);

        try {
            $kecamatan = Kecamatan::where('kode_kecamatan', $request->kecamatan_id)->first();

            // Get all coordinates from KWh and PJU in this kecamatan
            $kwhCoords = $kecamatan->kwhMeters()
                ->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->get()
                ->map(function ($kwh) {
                    return [(float) $kwh->latitude, (float) $kwh->longitude];
                })
                ->toArray();

            $pjuCoords = $kecamatan->pjus()
                ->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->get()
                ->map(function ($pju) {
                    return [(float) $pju->latitude, (float) $pju->longitude];
                })
                ->toArray();

            $allCoords = array_merge($kwhCoords, $pjuCoords);

            if (count($allCoords) < 3) {
                return response()->json([
                    'success' => false,
                    'message' => 'Tidak cukup titik koordinat untuk membuat boundary (minimal 3 titik). Ditemukan ' . count($allCoords) . ' titik.'
                ], 400);
            }

            // Generate convex hull boundary
            $boundary = $this->generateConvexHull($allCoords);

            // Save boundary
            KecamatanBoundary::updateOrCreate(
                ['kode_kecamatan_id' => $request->kecamatan_id],
                [
                    'boundary_coordinates' => json_encode($boundary),
                    'color' => $request->color,
                    'source' => 'generated',
                    'downloaded_at' => now(),
                ]
            );

            return response()->json([
                'success' => true,
                'message' => 'Boundary berhasil digenerate dari ' . count($allCoords) . ' titik koordinat'
            ]);

        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal generate boundary: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Extract coordinates from GeoJSON
     */
    private function extractCoordinatesFromGeoJSON($geoData)
    {
        $coordinates = [];

        if (isset($geoData['type'])) {
            switch ($geoData['type']) {
                case 'FeatureCollection':
                    if (isset($geoData['features'][0]['geometry']['coordinates'][0])) {
                        $coords = $geoData['features'][0]['geometry']['coordinates'][0];
                        foreach ($coords as $coord) {
                            $coordinates[] = [$coord[1], $coord[0]]; // [lat, lng]
                        }
                    }
                    break;

                case 'Feature':
                    if (isset($geoData['geometry']['coordinates'][0])) {
                        $coords = $geoData['geometry']['coordinates'][0];
                        foreach ($coords as $coord) {
                            $coordinates[] = [$coord[1], $coord[0]]; // [lat, lng]
                        }
                    }
                    break;

                case 'Polygon':
                    if (isset($geoData['coordinates'][0])) {
                        $coords = $geoData['coordinates'][0];
                        foreach ($coords as $coord) {
                            $coordinates[] = [$coord[1], $coord[0]]; // [lat, lng]
                        }
                    }
                    break;
            }
        }

        return $coordinates;
    }

    /**
     * Generate convex hull from points
     */
    private function generateConvexHull($points)
    {
        if (count($points) < 3) {
            return $points;
        }

        // Simple convex hull algorithm (Graham scan)
        usort($points, function ($a, $b) {
            return $a[0] == $b[0] ? $a[1] <=> $b[1] : $a[0] <=> $b[0];
        });

        $hull = [];

        // Build lower hull
        for ($i = 0; $i < count($points); $i++) {
            while (count($hull) >= 2 && $this->crossProduct($hull[count($hull) - 2], $hull[count($hull) - 1], $points[$i]) <= 0) {
                array_pop($hull);
            }
            $hull[] = $points[$i];
        }

        // Build upper hull
        $t = count($hull) + 1;
        for ($i = count($points) - 2; $i >= 0; $i--) {
            while (count($hull) >= $t && $this->crossProduct($hull[count($hull) - 2], $hull[count($hull) - 1], $points[$i]) <= 0) {
                array_pop($hull);
            }
            $hull[] = $points[$i];
        }

        array_pop($hull); // Remove last duplicate point

        return $hull;
    }

    /**
     * Calculate cross product for convex hull
     */
    private function crossProduct($O, $A, $B)
    {
        return ($A[0] - $O[0]) * ($B[1] - $O[1]) - ($A[1] - $O[1]) * ($B[0] - $O[0]);
    }
}
