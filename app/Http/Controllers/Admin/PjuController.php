<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Pju;
use App\Models\Kecamatan;
use App\Models\KwhMeter;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Response;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

class PjuController extends Controller
{
    public function index(Request $request)
    {
        $query = Pju::with(['kecamatan', 'kwhMeter']);

        // Filter berdasarkan pencarian
        if ($request->has('search') && $request->get('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('lokasi_pju', 'LIKE', "%{$search}%")
                    ->orWhere('uraian', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%")
                    ->orWhere('nomor_inv', 'LIKE', "%{$search}%")
                    ->orWhereHas('kecamatan', function ($kq) use ($search) {
                        $kq->where('nama_kecamatan', 'LIKE', "%{$search}%");
                    });
            });
        }

        // Filter berdasarkan status
        if ($request->has('status') && $request->get('status') !== 'all') {
            $query->where('status', $request->get('status'));
        }

        // Filter berdasarkan kondisi
        if ($request->has('kondisi') && $request->get('kondisi') !== 'all') {
            $query->where('kondisi', $request->get('kondisi'));
        }

        // Filter berdasarkan data source
        if ($request->has('data_source') && $request->get('data_source') !== 'all') {
            $query->where('data_source', $request->get('data_source'));
        }

        // Filter berdasarkan koneksi KWh
        if ($request->has('connection') && $request->get('connection') !== 'all') {
            if ($request->get('connection') === 'connected') {
                $query->whereNotNull('idpel_kwh_id');
            } else {
                $query->whereNull('idpel_kwh_id');
            }
        }

        // Filter berdasarkan kecamatan
        if ($request->has('kecamatan_id') && $request->get('kecamatan_id')) {
            $query->where('kode_kecamatan_id', $request->get('kecamatan_id'));
        }

        // Filter berdasarkan tahun pengadaan
        if ($request->has('tahun_pengadaan') && $request->get('tahun_pengadaan')) {
            $query->where('tahun_pengadaan', $request->get('tahun_pengadaan'));
        }

        // Filter berdasarkan view_type untuk SIG
        if ($request->has('view_type') && $request->get('view_type') !== 'all') {
            if ($request->get('view_type') === 'kwh') {
                return redirect()->route('admin.kwh.index', $request->all());
            }
        }

        $pjus = $query->orderBy('created_at', 'desc')->paginate(20);

        // Data tambahan untuk filter dan statistik
        $kecamatans = Kecamatan::orderBy('nama_kecamatan')->get();
        $totalKwhMeters = KwhMeter::count();

        // Statistik untuk dashboard mini
        $statistics = [
            'total_pju' => Pju::count(),
            'active_pju' => Pju::where('status', 'active')->count(),
            'pju_baik' => Pju::where('kondisi', 'baik')->count(),
            'pju_with_kwh' => Pju::whereNotNull('idpel_kwh_id')->count(),
            'pju_with_coordinates' => Pju::whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->count(),
            'tahun_pengadaan' => Pju::selectRaw('tahun_pengadaan, COUNT(*) as count')
                ->whereNotNull('tahun_pengadaan')
                ->groupBy('tahun_pengadaan')
                ->orderBy('tahun_pengadaan', 'desc')
                ->pluck('count', 'tahun_pengadaan')
                ->toArray()
        ];

        // Debug jika perlu
        if (config('app.debug')) {
            \Log::info('Pagination Debug', [
                'total' => $pjus->total(),
                'per_page' => $pjus->perPage(),
                'current_page' => $pjus->currentPage(),
                'has_pages' => $pjus->hasPages()
            ]);
        }

        return view('admin.pju.index', compact('pjus', 'kecamatans', 'totalKwhMeters', 'statistics'));
    }

    public function create()
    {
        $kecamatans = Kecamatan::orderBy('nama_kecamatan')->get();
        $kwhMeters = KwhMeter::where('status', 'active')->orderBy('tempat_kwh')->get();

        return view('admin.pju.create', compact('kecamatans', 'kwhMeters'));
    }

    public function store(Request $request)
    {
        $rules = [
            'kode_kecamatan_id' => 'required|exists:kecamatans,kode_kecamatan',
            'idpel_kwh_id' => 'nullable|exists:kwh_meters,idpel_kwh',
            'status' => 'required|in:active,inactive,maintenance',
            'kondisi' => 'required|in:baik,rusak,perbaikan',
            'data_source' => 'required|in:legacy,new',
            'description' => 'nullable|string|max:1000'
        ];

        // Validasi berdasarkan data source
        if ($request->data_source === 'legacy') {
            $rules['lokasi_pju'] = 'required|string|max:255';
            $rules['latitude'] = 'nullable|numeric|between:-90,90';
            $rules['longitude'] = 'nullable|numeric|between:-180,180';
        } else {
            $rules['uraian'] = 'required|string|max:255';
            $rules['latitude'] = 'required|numeric|between:-90,90';
            $rules['longitude'] = 'required|numeric|between:-180,180';
            $rules['jenis_sarana'] = 'required|string|max:100';
            $rules['tahun_pengadaan'] = 'nullable|integer|min:1900|max:' . date('Y');
            $rules['sumber_dana'] = 'nullable|string|max:100';
            $rules['nomor_inv'] = 'nullable|string|max:50';
            $rules['f1'] = 'nullable|string|max:100'; // jenis tiang
            $rules['f10'] = 'nullable|string|max:100'; // jenis lampu/watt
            $rules['ukuran'] = 'nullable|string|max:50'; // tinggi tiang
            $rules['url_foto'] = 'nullable|url|max:255';
        }

        $request->validate($rules);

        $data = $request->all();

        // Set default values berdasarkan data source
        if ($request->data_source === 'new') {
            $data['jenis_sarana'] = $data['jenis_sarana'] ?? 'PJU';
        }

        Pju::create($data);

        return redirect()->route('admin.pju.index')
            ->with('success', 'PJU berhasil ditambahkan.');
    }

    public function show(Pju $pju)
    {
        $pju->load(['kecamatan', 'kwhMeter']);

        // Hitung statistik untuk PJU ini
        $nearbyPjus = null;
        if ($pju->latitude && $pju->longitude) {
            $nearbyPjus = Pju::where('id', '!=', $pju->id)
                ->whereNotNull(['latitude', 'longitude'])
                ->selectRaw('*, (
                    6371 * acos(
                        cos(radians(?)) * cos(radians(latitude)) *
                        cos(radians(longitude) - radians(?)) +
                        sin(radians(?)) * sin(radians(latitude))
                    )
                ) AS distance', [$pju->latitude, $pju->longitude, $pju->latitude])
                ->having('distance', '<', 1) // dalam radius 1km
                ->orderBy('distance')
                ->limit(5)
                ->get();
        }

        return view('admin.pju.show', compact('pju', 'nearbyPjus'));
    }

    public function edit(Pju $pju)
    {
        $kecamatans = Kecamatan::orderBy('nama_kecamatan')->get();
        $kwhMeters = KwhMeter::where('status', 'active')->orderBy('tempat_kwh')->get();

        return view('admin.pju.edit', compact('pju', 'kecamatans', 'kwhMeters'));
    }

    public function update(Request $request, Pju $pju)
    {
        $rules = [
            'kode_kecamatan_id' => 'required|exists:kecamatans,kode_kecamatan',
            'idpel_kwh_id' => 'nullable|exists:kwh_meters,idpel_kwh',
            'status' => 'required|in:active,inactive,maintenance',
            'kondisi' => 'required|in:baik,rusak,perbaikan',
            'description' => 'nullable|string|max:1000'
        ];

        // Validasi berdasarkan data source existing
        if ($pju->data_source === 'legacy') {
            $rules['lokasi_pju'] = 'required|string|max:255';
            $rules['latitude'] = 'nullable|numeric|between:-90,90';
            $rules['longitude'] = 'nullable|numeric|between:-180,180';
        } else {
            $rules['uraian'] = 'required|string|max:255';
            $rules['latitude'] = 'required|numeric|between:-90,90';
            $rules['longitude'] = 'required|numeric|between:-180,180';
            $rules['jenis_sarana'] = 'required|string|max:100';
            $rules['tahun_pengadaan'] = 'nullable|integer|min:1900|max:' . date('Y');
            $rules['sumber_dana'] = 'nullable|string|max:100';
            $rules['nomor_inv'] = 'nullable|string|max:50';
            $rules['f1'] = 'nullable|string|max:100';
            $rules['f10'] = 'nullable|string|max:100';
            $rules['ukuran'] = 'nullable|string|max:50';
            $rules['url_foto'] = 'nullable|url|max:255';
        }

        $request->validate($rules);

        $pju->update($request->all());

        return redirect()->route('admin.pju.index')
            ->with('success', 'PJU berhasil diperbarui.');
    }

    public function destroy(Pju $pju)
    {
        $pju->delete();

        return redirect()->route('admin.pju.index')
            ->with('success', 'PJU berhasil dihapus.');
    }

    /**
     * Toggle status PJU (active/inactive)
     */
    public function toggleStatus(Pju $pju)
    {
        $newStatus = $pju->status === 'active' ? 'inactive' : 'active';
        $pju->update(['status' => $newStatus]);

        return response()->json([
            'success' => true,
            'message' => "Status PJU berhasil diubah menjadi {$newStatus}",
            'new_status' => $newStatus
        ]);
    }

    /**
     * Toggle kondisi PJU (baik/rusak)
     */
    public function toggleKondisi(Pju $pju)
    {
        $newKondisi = $pju->kondisi === 'baik' ? 'rusak' : 'baik';
        $pju->update([
            'kondisi' => $newKondisi,
            'last_maintenance' => $newKondisi === 'baik' ? now() : $pju->last_maintenance
        ]);

        return response()->json([
            'success' => true,
            'message' => "Kondisi PJU berhasil diubah menjadi {$newKondisi}",
            'new_kondisi' => $newKondisi
        ]);
    }

    /**
     * Bulk actions untuk multiple PJU
     */
    public function bulkAction(Request $request)
    {
        $request->validate([
            'action' => 'required|in:activate,deactivate,mark_good,mark_broken,delete',
            'ids' => 'required|array',
            'ids.*' => 'exists:pjus,id'
        ]);

        $count = 0;
        $action = $request->action;
        $ids = $request->ids;

        try {
            DB::beginTransaction();

            switch ($action) {
                case 'activate':
                    $count = Pju::whereIn('id', $ids)->update(['status' => 'active']);
                    $message = "{$count} PJU berhasil diaktifkan";
                    break;

                case 'deactivate':
                    $count = Pju::whereIn('id', $ids)->update(['status' => 'inactive']);
                    $message = "{$count} PJU berhasil dinonaktifkan";
                    break;

                case 'mark_good':
                    $count = Pju::whereIn('id', $ids)->update([
                        'kondisi' => 'baik',
                        'last_maintenance' => now()
                    ]);
                    $message = "{$count} PJU berhasil ditandai dalam kondisi baik";
                    break;

                case 'mark_broken':
                    $count = Pju::whereIn('id', $ids)->update(['kondisi' => 'rusak']);
                    $message = "{$count} PJU berhasil ditandai rusak";
                    break;

                case 'delete':
                    $count = Pju::whereIn('id', $ids)->delete();
                    $message = "{$count} PJU berhasil dihapus";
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
     * Export data PJU
     */
    public function export(Request $request)
    {
        $query = Pju::with(['kecamatan', 'kwhMeter']);

        // Terapkan filter yang sama seperti di index
        if ($request->has('search') && $request->get('search')) {
            $search = $request->get('search');
            $query->where(function ($q) use ($search) {
                $q->where('lokasi_pju', 'LIKE', "%{$search}%")
                    ->orWhere('uraian', 'LIKE', "%{$search}%")
                    ->orWhere('description', 'LIKE', "%{$search}%");
            });
        }

        // Apply other filters...
        if ($request->has('status') && $request->get('status') !== 'all') {
            $query->where('status', $request->get('status'));
        }

        if ($request->has('kondisi') && $request->get('kondisi') !== 'all') {
            $query->where('kondisi', $request->get('kondisi'));
        }

        if ($request->has('kecamatan_id') && $request->get('kecamatan_id')) {
            $query->where('kode_kecamatan_id', $request->get('kecamatan_id'));
        }

        $pjus = $query->orderBy('created_at', 'desc')->get();

        $filename = 'data_pju_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () use ($pjus) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // BOM for UTF-8

            // CSV Headers
            fputcsv($file, [
                'ID',
                'Lokasi/Uraian',
                'Deskripsi',
                'Latitude',
                'Longitude',
                'Status',
                'Kondisi',
                'Kecamatan',
                'Data Source',
                'Tahun Pengadaan',
                'Sumber Dana',
                'Nomor Inventaris',
                'Jenis Tiang',
                'Jenis Lampu/Watt',
                'Tinggi Tiang',
                'IDPEL KWh',
                'Lokasi KWh',
                'Last Maintenance',
                'Tanggal Dibuat',
                'Terakhir Diperbarui'
            ]);

            // CSV Data
            foreach ($pjus as $pju) {
                fputcsv($file, [
                    $pju->id,
                    $pju->data_source === 'legacy' ? $pju->lokasi_pju : $pju->uraian,
                    $pju->description ?? '',
                    $pju->latitude ?? '',
                    $pju->longitude ?? '',
                    ucfirst($pju->status),
                    ucfirst($pju->kondisi),
                    $pju->kecamatan->nama_kecamatan ?? '',
                    ucfirst($pju->data_source),
                    $pju->tahun_pengadaan ?? '',
                    $pju->sumber_dana ?? '',
                    $pju->nomor_inv ?? '',
                    $pju->f1 ?? '',
                    $pju->f10 ?? '',
                    $pju->ukuran ?? '',
                    $pju->kwhMeter->idpel_kwh ?? '',
                    $pju->kwhMeter->tempat_kwh ?? '',
                    $pju->last_maintenance ? $pju->last_maintenance->format('Y-m-d') : '',
                    $pju->created_at->format('Y-m-d H:i:s'),
                    $pju->updated_at->format('Y-m-d H:i:s')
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

        $query = Pju::query();
        if ($kecamatanId) {
            $query->where('kode_kecamatan_id', $kecamatanId);
        }

        $stats = [
            'total' => $query->count(),
            'active' => (clone $query)->where('status', 'active')->count(),
            'inactive' => (clone $query)->where('status', 'inactive')->count(),
            'maintenance' => (clone $query)->where('status', 'maintenance')->count(),
            'baik' => (clone $query)->where('kondisi', 'baik')->count(),
            'rusak' => (clone $query)->where('kondisi', 'rusak')->count(),
            'perbaikan' => (clone $query)->where('kondisi', 'perbaikan')->count(),
            'with_kwh' => (clone $query)->whereNotNull('idpel_kwh_id')->count(),
            'with_coordinates' => (clone $query)->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->count(),
            'legacy_data' => (clone $query)->where('data_source', 'legacy')->count(),
            'new_data' => (clone $query)->where('data_source', 'new')->count(),
        ];

        return response()->json($stats);
    }

    /**
     * Search PJU for AJAX autocomplete
     */
    public function search(Request $request)
    {
        $term = $request->get('term', '');

        $pjus = Pju::with('kecamatan')
            ->where(function ($q) use ($term) {
                $q->where('lokasi_pju', 'LIKE', "%{$term}%")
                    ->orWhere('uraian', 'LIKE', "%{$term}%")
                    ->orWhere('nomor_inv', 'LIKE', "%{$term}%")
                    ->orWhereHas('kecamatan', function ($kq) use ($term) {
                        $kq->where('nama_kecamatan', 'LIKE', "%{$term}%");
                    });
            })
            ->limit(10)
            ->get()
            ->map(function ($pju) {
                return [
                    'id' => $pju->id,
                    'label' => ($pju->data_source === 'legacy' ? $pju->lokasi_pju : $pju->uraian) .
                        ' - ' . ($pju->kecamatan->nama_kecamatan ?? 'Tidak ada kecamatan'),
                    'value' => $pju->data_source === 'legacy' ? $pju->lokasi_pju : $pju->uraian,
                    'kecamatan' => $pju->kecamatan->nama_kecamatan ?? '',
                    'status' => $pju->status,
                    'kondisi' => $pju->kondisi
                ];
            });

        return response()->json($pjus);
    }
}
