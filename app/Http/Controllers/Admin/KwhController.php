<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\KwhMeter;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;

class KwhController extends Controller
{
    public function index(Request $request)
    {
        $query = KwhMeter::with(['kecamatan', 'pjus']);

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->get('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('tempat_kwh', 'LIKE', "%{$search}%")
                    ->orWhere('nama_gardu', 'LIKE', "%{$search}%")
                    ->orWhere('idpel_kwh', 'LIKE', "%{$search}%")
                    ->orWhereHas('kecamatan', function ($kq) use ($search) {
                        $kq->where('nama_kecamatan', 'LIKE', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan status
        if ($request->has('status') && $request->get('status') !== 'all') {
            $query->where('status', $request->get('status'));
        }

        // Filter berdasarkan kecamatan
        if ($request->has('kecamatan_id') && $request->get('kecamatan_id')) {
            $query->where('kode_kecamatan_id', $request->get('kecamatan_id'));
        }

        // Filter berdasarkan koneksi PJU
        if ($request->has('connection') && $request->get('connection') !== 'all') {
            if ($request->get('connection') === 'connected') {
                $query->whereHas('pjus');
            } else {
                $query->whereDoesntHave('pjus');
            }
        }

        // Filter berdasarkan koordinat
        if ($request->has('coordinates') && $request->get('coordinates') !== 'all') {
            if ($request->get('coordinates') === 'with_coordinates') {
                $query->whereNotNull(['latitude', 'longitude'])
                    ->where('latitude', '!=', 0)
                    ->where('longitude', '!=', 0);
            } else {
                $query->where(function ($q) {
                    $q->whereNull('latitude')
                        ->orWhereNull('longitude')
                        ->orWhere('latitude', 0)
                        ->orWhere('longitude', 0);
                });
            }
        }

        // Execute pagination - HANYA SEKALI
        $kwhMeters = $query->orderBy('created_at', 'desc')->paginate(20);

        // Data tambahan untuk filter dan statistik
        $kecamatans = Kecamatan::orderBy('nama_kecamatan')->get();

        // Statistik untuk dashboard mini
        $statistics = [
            'total_kwh' => KwhMeter::count(),
            'active_kwh' => KwhMeter::where('status', 'active')->count(),
            'kwh_with_pju' => KwhMeter::whereHas('pjus')->count(),
            'kwh_with_coordinates' => KwhMeter::whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->count(),
            'kwh_per_kecamatan' => KwhMeter::join('kecamatans', 'kwh_meters.kode_kecamatan_id', '=', 'kecamatans.kode_kecamatan')
                ->groupBy('kecamatans.nama_kecamatan')
                ->selectRaw('kecamatans.nama_kecamatan, COUNT(*) as count')
                ->pluck('count', 'nama_kecamatan')
                ->toArray()
        ];

        return view('admin.kwh.index', compact('kwhMeters', 'kecamatans', 'statistics'));
    }

    public function create()
    {
        $kecamatans = Kecamatan::orderBy('nama_kecamatan')->get();

        return view('admin.kwh.create', compact('kecamatans'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'idpel_kwh' => 'required|string|unique:kwh_meters,idpel_kwh|max:50',
            'tempat_kwh' => 'required|string|max:255',
            'nama_gardu' => 'nullable|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'kode_kecamatan_id' => 'required|exists:kecamatans,kode_kecamatan',
            'status' => 'required|in:active,inactive,maintenance',
            'description' => 'nullable|string|max:1000'
        ]);

        KwhMeter::create($request->all());

        return redirect()->route('admin.kwh.index')
            ->with('success', 'KWh Meter berhasil ditambahkan.');
    }

    public function show(KwhMeter $kwh)
    {
        $kwh->load(['kecamatan', 'pjus']);

        // Hitung statistik untuk KWh ini
        $statistics = [
            'total_pju_connected' => $kwh->pjus->count(),
            'active_pju_connected' => $kwh->pjus->where('status', 'active')->count(),
            'good_condition_pju' => $kwh->pjus->where('kondisi', 'baik')->count(),
        ];

        // Nearby KWh meters (dalam radius 5km)
        $nearbyKwh = null;
        if ($kwh->latitude && $kwh->longitude) {
            $nearbyKwh = KwhMeter::where('idpel_kwh', '!=', $kwh->idpel_kwh)
                ->whereNotNull(['latitude', 'longitude'])
                ->selectRaw('*, (
                    6371 * acos(
                        cos(radians(?)) * cos(radians(latitude)) *
                        cos(radians(longitude) - radians(?)) +
                        sin(radians(?)) * sin(radians(latitude))
                    )
                ) AS distance', [$kwh->latitude, $kwh->longitude, $kwh->latitude])
                ->having('distance', '<', 5) // dalam radius 5km
                ->orderBy('distance')
                ->limit(5)
                ->get();
        }

        return view('admin.kwh.show', compact('kwh', 'statistics', 'nearbyKwh'));
    }

    public function edit(KwhMeter $kwh)
    {
        $kecamatans = Kecamatan::orderBy('nama_kecamatan')->get();

        return view('admin.kwh.edit', compact('kwh', 'kecamatans'));
    }

    public function update(Request $request, KwhMeter $kwh)
    {
        $request->validate([
            'tempat_kwh' => 'required|string|max:255',
            'nama_gardu' => 'nullable|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'kode_kecamatan_id' => 'required|exists:kecamatans,kode_kecamatan',
            'status' => 'required|in:active,inactive,maintenance',
            'description' => 'nullable|string|max:1000'
        ]);

        $kwh->update($request->all());

        return redirect()->route('admin.kwh.index')
            ->with('success', 'KWh Meter berhasil diperbarui.');
    }

    public function destroy($idpel_kwh)
    {
        // Find the KWh meter by idpel_kwh
        $kwh = KwhMeter::where('idpel_kwh', $idpel_kwh)->firstOrFail();

        // Cek apakah masih ada PJU yang terhubung
        if ($kwh->pjus()->count() > 0) {
            return redirect()->route('admin.kwh.index')
                ->with('error', 'KWh Meter tidak dapat dihapus karena masih ada PJU yang terhubung.');
        }

        $kwh->delete();

        return redirect()->route('admin.kwh.index')
            ->with('success', 'KWh Meter berhasil dihapus.');
    }

    /**
     * Toggle status KWh Meter
     */
    public function toggleStatus(KwhMeter $kwh)
    {
        $newStatus = $kwh->status === 'active' ? 'inactive' : 'active';
        $kwh->update(['status' => $newStatus]);

        return response()->json([
            'success' => true,
            'message' => "Status KWh Meter berhasil diubah menjadi {$newStatus}",
            'new_status' => $newStatus
        ]);
    }

    /**
     * Bulk actions untuk multiple KWh Meters
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,maintenance,delete',
            'ids' => 'required|array',
            'ids.*' => 'exists:kwh_meters,idpel_kwh'
        ]);

        $count = 0;
        $action = $request->action;
        $ids = $request->ids;

        try {
            DB::beginTransaction();

            switch ($action) {
                case 'activate':
                    $count = KwhMeter::whereIn('idpel_kwh', $ids)->update(['status' => 'active']);
                    $message = "{$count} KWh Meter berhasil diaktifkan";
                    break;

                case 'deactivate':
                    $count = KwhMeter::whereIn('idpel_kwh', $ids)->update(['status' => 'inactive']);
                    $message = "{$count} KWh Meter berhasil dinonaktifkan";
                    break;

                case 'maintenance':
                    $count = KwhMeter::whereIn('idpel_kwh', $ids)->update(['status' => 'maintenance']);
                    $message = "{$count} KWh Meter berhasil ditandai maintenance";
                    break;

                case 'delete':
                    // Cek apakah ada KWh yang masih terhubung dengan PJU
                    $connectedKwh = KwhMeter::whereIn('idpel_kwh', $ids)
                        ->whereHas('pjus')
                        ->pluck('tempat_kwh')
                        ->toArray();

                    if (!empty($connectedKwh)) {
                        return response()->json([
                            'success' => false,
                            'message' => 'Tidak dapat menghapus KWh Meter yang masih terhubung dengan PJU: ' . implode(', ', $connectedKwh)
                        ], 400);
                    }

                    $count = KwhMeter::whereIn('idpel_kwh', $ids)->delete();
                    $message = "{$count} KWh Meter berhasil dihapus";
                    break;
            }

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => $message,
                'count' => $count
            ]);

        } catch (\Exception $e) {
            DB::rollback();

            return response()->json([
                'success' => false,
                'message' => 'Terjadi kesalahan: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Export data KWh Meter
     */
    public function export(Request $request)
    {
        $query = KwhMeter::with(['kecamatan', 'pjus']);

        // Apply filters
        if ($request->has('search') && $request->get('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('tempat_kwh', 'LIKE', "%{$search}%")
                    ->orWhere('nama_gardu', 'LIKE', "%{$search}%")
                    ->orWhere('idpel_kwh', 'LIKE', "%{$search}%");
            });
        }

        if ($request->has('status') && $request->get('status') !== 'all') {
            $query->where('status', $request->get('status'));
        }

        if ($request->has('kecamatan_id') && $request->get('kecamatan_id')) {
            $query->where('kode_kecamatan_id', $request->get('kecamatan_id'));
        }

        $kwhMeters = $query->orderBy('created_at', 'desc')->get();

        $filename = 'data_kwh_meter_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () use ($kwhMeters) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // BOM for UTF-8

            // CSV Headers
            fputcsv($file, [
                'IDPEL KWh',
                'Tempat KWh',
                'Nama Gardu',
                'Latitude',
                'Longitude',
                'Status',
                'Kecamatan',
                'Jumlah PJU Terhubung',
                'Deskripsi',
                'Tanggal Dibuat',
                'Terakhir Diperbarui'
            ]);

            // CSV Data
            foreach ($kwhMeters as $kwh) {
                fputcsv($file, [
                    $kwh->idpel_kwh,
                    $kwh->tempat_kwh,
                    $kwh->nama_gardu ?? '',
                    $kwh->latitude,
                    $kwh->longitude,
                    ucfirst($kwh->status),
                    $kwh->kecamatan->nama_kecamatan ?? '',
                    $kwh->pjus->count(),
                    $kwh->description ?? '',
                    $kwh->created_at->format('Y-m-d H:i:s'),
                    $kwh->updated_at->format('Y-m-d H:i:s')
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Get statistics for AJAX calls
     */
    public function getStats(Request $request)
    {
        $kecamatanId = $request->get('kecamatan_id');

        $query = KwhMeter::query();
        if ($kecamatanId) {
            $query->where('kode_kecamatan_id', $kecamatanId);
        }

        $stats = [
            'total' => $query->count(),
            'active' => (clone $query)->where('status', 'active')->count(),
            'inactive' => (clone $query)->where('status', 'inactive')->count(),
            'maintenance' => (clone $query)->where('status', 'maintenance')->count(),
            'with_pju' => (clone $query)->whereHas('pjus')->count(),
            'without_pju' => (clone $query)->whereDoesntHave('pjus')->count(),
            'with_coordinates' => (clone $query)->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->count(),
            'avg_pju_per_kwh' => round((clone $query)->withCount('pjus')->avg('pjus_count'), 2),
        ];

        return response()->json($stats);
    }

    /**
     * Search KWh for AJAX autocomplete
     */
    public function search(Request $request)
    {
        $term = $request->get('term', '');

        $kwhMeters = KwhMeter::with('kecamatan')
            ->where(function ($q) use ($term) {
                $q->where('tempat_kwh', 'LIKE', "%{$term}%")
                    ->orWhere('nama_gardu', 'LIKE', "%{$term}%")
                    ->orWhere('idpel_kwh', 'LIKE', "%{$term}%")
                    ->orWhereHas('kecamatan', function ($kq) use ($term) {
                        $kq->where('nama_kecamatan', 'LIKE', "%{$term}%");
                    });
            })
            ->limit(10)
            ->get()
            ->map(function ($kwh) {
                return [
                    'id' => $kwh->idpel_kwh,
                    'label' => $kwh->tempat_kwh . ' - ' . ($kwh->kecamatan->nama_kecamatan ?? 'Tidak ada kecamatan'),
                    'value' => $kwh->tempat_kwh,
                    'idpel' => $kwh->idpel_kwh,
                    'gardu' => $kwh->nama_gardu,
                    'kecamatan' => $kwh->kecamatan->nama_kecamatan ?? '',
                    'status' => $kwh->status,
                    'coordinates' => [
                        'lat' => $kwh->latitude,
                        'lng' => $kwh->longitude
                    ]
                ];
            });

        return response()->json($kwhMeters);
    }

    /**
     * Validate data untuk import
     */
    public function validateData(Request $request)
    {
        $rules = [
            'idpel_kwh' => 'required|string|max:50',
            'tempat_kwh' => 'required|string|max:255',
            'latitude' => 'required|numeric|between:-90,90',
            'longitude' => 'required|numeric|between:-180,180',
            'kode_kecamatan_id' => 'required|exists:kecamatans,kode_kecamatan',
        ];

        $validator = \Validator::make($request->all(), $rules);

        if ($validator->fails()) {
            return response()->json([
                'valid' => false,
                'errors' => $validator->errors()
            ]);
        }

        // Check for duplicate IDPEL
        $existingKwh = KwhMeter::where('idpel_kwh', $request->idpel_kwh)->first();
        if ($existingKwh) {
            return response()->json([
                'valid' => false,
                'errors' => ['idpel_kwh' => ['IDPEL KWh sudah digunakan']]
            ]);
        }

        return response()->json(['valid' => true]);
    }
}
