<?php

namespace App\Http\Controllers\Admin;

use Carbon\Carbon;
use App\Models\Pju;
use App\Models\KwhMeter;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use App\Models\KecamatanBoundary;
use Illuminate\Support\Facades\DB;
use App\Http\Controllers\Controller;
use Illuminate\Support\Facades\Response;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = $this->getDashboardStatsData();

        return view('admin.dashboard', compact('stats'));
    }

    public function getDashboardStats()
    {
        return response()->json($this->getDashboardStatsData());
    }

    private function getDashboardStatsData()
    {
        // Basic overview statistics
        $totalKecamatan = Kecamatan::count();
        $totalKwh = KwhMeter::count();
        $totalPju = Pju::count();
        $totalActive = KwhMeter::where('status', 'active')->count() +
            Pju::where('status', 'active')->count();

        // Status breakdown
        $kwhStatusBreakdown = [
            'active' => KwhMeter::where('status', 'active')->count(),
            'inactive' => KwhMeter::where('status', 'inactive')->count(),
            'maintenance' => KwhMeter::where('status', 'maintenance')->count(),
        ];

        $pjuStatusBreakdown = [
            'active' => Pju::where('status', 'active')->count(),
            'inactive' => Pju::where('status', 'inactive')->count(),
            'maintenance' => Pju::where('status', 'maintenance')->count(),
        ];

        // PJU condition breakdown
        $pjuKondisiBreakdown = [
            'baik' => Pju::where('kondisi', 'baik')->count(),
            'rusak' => Pju::where('kondisi', 'rusak')->count(),
            'perbaikan' => Pju::where('kondisi', 'perbaikan')->count(),
        ];

        // Coordinate statistics
        $coordinateStats = [
            'kwh_with_coords' => KwhMeter::whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->count(),
            'pju_with_coords' => Pju::whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->count(),
            'pju_with_kwh_relation' => Pju::whereNotNull('idpel_kwh_id')->count(),
        ];

        // Statistics by kecamatan
        $kecamatanStats = Kecamatan::withCount(['kwhMeters', 'pjus'])
            ->get()
            ->map(function ($kecamatan) {
                return [
                    'nama' => $kecamatan->nama_kecamatan,
                    'kwh_count' => $kecamatan->kwh_meters_count,
                    'pju_count' => $kecamatan->pjus_count,
                    'total' => $kecamatan->kwh_meters_count + $kecamatan->pjus_count
                ];
            })
            ->sortByDesc('total')
            ->take(10);

        // Data source statistics (for PJU)
        $dataSourceStats = [
            'legacy' => Pju::where('data_source', 'legacy')->count(),
            'new' => Pju::where('data_source', 'new')->count(),
        ];

        // Recent activity (last 30 days)
        $recentActivity = [
            'new_kwh' => KwhMeter::where('created_at', '>=', Carbon::now()->subDays(30))->count(),
            'new_pju' => Pju::where('created_at', '>=', Carbon::now()->subDays(30))->count(),
            'updated_kwh' => KwhMeter::where('updated_at', '>=', Carbon::now()->subDays(30))
                ->where('updated_at', '!=', 'created_at')
                ->count(),
            'updated_pju' => Pju::where('updated_at', '>=', Carbon::now()->subDays(30))
                ->where('updated_at', '!=', 'created_at')
                ->count(),
        ];

        // Maintenance statistics
        $maintenanceStats = [
            'pju_need_maintenance' => Pju::where('kondisi', 'rusak')->count(),
            'kwh_maintenance' => KwhMeter::where('status', 'maintenance')->count(),
            'last_maintenance' => Pju::whereNotNull('last_maintenance')
                ->orderBy('last_maintenance', 'desc')
                ->take(5)
                ->get()
                ->map(function ($pju) {
                    return [
                        'id' => $pju->id,
                        'location' => $pju->data_source === 'legacy' ? $pju->lokasi_pju : $pju->uraian,
                        'date' => $pju->last_maintenance->format('Y-m-d'),
                        'kecamatan' => $pju->kecamatan->nama_kecamatan ?? 'Tidak ada kecamatan'
                    ];
                })
        ];

        return [
            'overview' => [
                'total_kecamatan' => $totalKecamatan,
                'total_kwh' => $totalKwh,
                'total_pju' => $totalPju,
                'total_active' => $totalActive,
            ],
            'status_breakdown' => [
                'kwh' => $kwhStatusBreakdown,
                'pju' => $pjuStatusBreakdown,
            ],
            'kondisi_pju' => $pjuKondisiBreakdown,
            'coordinates' => $coordinateStats,
            'kecamatan_stats' => $kecamatanStats,
            'data_source' => $dataSourceStats,
            'recent_activity' => $recentActivity,
            'maintenance' => $maintenanceStats,
        ];
    }

    public function map()
    {
        $kecamatans = Kecamatan::orderBy('nama_kecamatan')->get();
        $statistics = $this->getDashboardStatsData();

        return view('admin.map', compact('kecamatans', 'statistics'));
    }

    public function getAdminMapData(Request $request)
    {
        $kecamatanFilter = $request->get('kecamatan');
        $typeFilter = $request->get('type', 'all');
        $statusFilter = $request->get('status', 'all');

        // Admin dapat melihat semua data (termasuk yang inactive)
        $kwhQuery = KwhMeter::with(['kecamatan']);
        $pjuQuery = Pju::with(['kecamatan', 'kwhMeter']);

        // Apply filters
        if ($kecamatanFilter && $kecamatanFilter !== 'all') {
            $kwhQuery->where('kode_kecamatan_id', $kecamatanFilter);
            $pjuQuery->where('kode_kecamatan_id', $kecamatanFilter);
        }

        if ($statusFilter && $statusFilter !== 'all') {
            $kwhQuery->where('status', $statusFilter);
            $pjuQuery->where('status', $statusFilter);
        }

        $response = [];

        // Get KWh data if requested
        if ($typeFilter === 'all' || $typeFilter === 'kwh') {
            $kwhMeters = $kwhQuery->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->get();

            $response['kwh_meters'] = $kwhMeters->map(function ($kwh) {
                return [
                    'id' => $kwh->idpel_kwh,
                    'name' => $kwh->tempat_kwh,
                    'gardu' => $kwh->nama_gardu,
                    'latitude' => (float) $kwh->latitude,
                    'longitude' => (float) $kwh->longitude,
                    'kecamatan' => $kwh->kecamatan->nama_kecamatan ?? '',
                    'status' => $kwh->status,
                    'type' => 'kwh',
                    'pju_count' => $kwh->pjus()->count(),
                    'description' => $kwh->description ?? ''
                ];
            });
        }

        // Get PJU data if requested
        if ($typeFilter === 'all' || $typeFilter === 'pju') {
            $pjus = $pjuQuery->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->get();

            $response['pjus'] = $pjus->map(function ($pju) {
                return [
                    'id' => $pju->id,
                    'location' => $pju->data_source === 'legacy' ? $pju->lokasi_pju : $pju->uraian,
                    'latitude' => (float) $pju->latitude,
                    'longitude' => (float) $pju->longitude,
                    'kecamatan' => $pju->kecamatan->nama_kecamatan ?? '',
                    'status' => $pju->status,
                    'kondisi' => $pju->kondisi,
                    'kwh_id' => $pju->idpel_kwh_id,
                    'kwh_name' => $pju->kwhMeter->tempat_kwh ?? null,
                    'type' => 'pju',
                    'data_source' => $pju->data_source,
                    'tahun_pengadaan' => $pju->tahun_pengadaan,
                    'nomor_inv' => $pju->nomor_inv,
                    'jenis_lampu' => $pju->f10,
                    'tinggi_tiang' => $pju->ukuran,
                    'last_maintenance' => $pju->last_maintenance ? $pju->last_maintenance->format('Y-m-d') : null
                ];
            });
        }

        // Get relations if both types are requested
        if ($typeFilter === 'all') {
            $relations = Pju::whereNotNull(['latitude', 'longitude', 'idpel_kwh_id'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->with('kwhMeter')
                ->when($kecamatanFilter && $kecamatanFilter !== 'all', function ($query) use ($kecamatanFilter) {
                    return $query->where('kode_kecamatan_id', $kecamatanFilter);
                })
                ->when($statusFilter && $statusFilter !== 'all', function ($query) use ($statusFilter) {
                    return $query->where('status', $statusFilter);
                })
                ->get();

            $response['relations'] = $relations->map(function ($pju) {
                if ($pju->kwhMeter && $pju->kwhMeter->latitude && $pju->kwhMeter->longitude) {
                    return [
                        'pju_id' => $pju->id,
                        'pju_coords' => [(float) $pju->latitude, (float) $pju->longitude],
                        'kwh_id' => $pju->idpel_kwh_id,
                        'kwh_coords' => [(float) $pju->kwhMeter->latitude, (float) $pju->kwhMeter->longitude],
                        'pju_status' => $pju->status,
                        'pju_kondisi' => $pju->kondisi,
                        'kwh_status' => $pju->kwhMeter->status ?? 'unknown'
                    ];
                }
                return null;
            })->filter();
        }

        return response()->json($response);
    }

    /**
     * Get boundary data for kecamatan
     */
    public function getKecamatanBoundary(Request $request)
    {
        $kecamatanId = $request->get('kecamatan_id');

        if (!$kecamatanId || $kecamatanId === 'all') {
            return response()->json([
                'success' => false,
                'message' => 'Kecamatan ID is required'
            ]);
        }

        $boundary = KecamatanBoundary::where('kode_kecamatan_id', $kecamatanId)->first();

        if (!$boundary) {
            return response()->json([
                'success' => false,
                'message' => 'Boundary not found for this kecamatan'
            ]);
        }

        return response()->json([
            'success' => true,
            'boundary' => json_decode($boundary->boundary_coordinates),
            'color' => $boundary->color,
            'kecamatan_id' => $kecamatanId,
            'source' => $boundary->source
        ]);
    }

    /**
     * Get list of kecamatan with boundary status
     */
    public function getKecamatanList()
    {
        $kecamatans = Kecamatan::with('boundary')
            ->withCount(['kwhMeters', 'pjus'])
            ->get()
            ->map(function ($kecamatan) {
                return [
                    'kode_kecamatan' => $kecamatan->kode_kecamatan,
                    'nama_kecamatan' => $kecamatan->nama_kecamatan,
                    'kwh_count' => $kecamatan->kwh_meters_count,
                    'pju_count' => $kecamatan->pjus_count,
                    'has_boundary' => $kecamatan->boundary !== null,
                    'boundary_color' => $kecamatan->boundary->color ?? '#007bff'
                ];
            });

        return response()->json($kecamatans);
    }

    /**
     * Bulk export functionality
     */
    public function exportAll(Request $request, $format = 'csv')
    {
        $type = $request->get('type', 'all'); // all, kwh, pju, kecamatan

        switch ($type) {
            case 'kwh':
                return app(KwhController::class)->export($request);
            case 'pju':
                return app(PjuController::class)->export($request);
            case 'kecamatan':
                return app(KecamatanController::class)->export($request);
            default:
                return $this->exportAllData($request, $format);
        }
    }

    /**
     * Export all data in single file
     */
    private function exportAllData(Request $request, $format)
    {
        $kecamatans = Kecamatan::withCount(['kwhMeters', 'pjus'])->get();
        $kwhMeters = KwhMeter::with('kecamatan')->get();
        $pjus = Pju::with(['kecamatan', 'kwhMeter'])->get();

        $filename = 'data_sig_lengkap_' . date('Y-m-d_H-i-s') . '.csv';

        $headers = [
            'Content-type' => 'text/csv',
            'Content-Disposition' => "attachment; filename={$filename}",
            'Pragma' => 'no-cache',
            'Cache-Control' => 'must-revalidate, post-check=0, pre-check=0',
            'Expires' => '0'
        ];

        $callback = function () use ($kecamatans, $kwhMeters, $pjus) {
            $file = fopen('php://output', 'w');
            fwrite($file, "\xEF\xBB\xBF"); // BOM for UTF-8

            // Summary header
            fputcsv($file, ['RINGKASAN DATA SIG PJU DAN KWH METER']);
            fputcsv($file, ['Tanggal Export', date('Y-m-d H:i:s')]);
            fputcsv($file, ['Total Kecamatan', $kecamatans->count()]);
            fputcsv($file, ['Total KWh Meter', $kwhMeters->count()]);
            fputcsv($file, ['Total PJU', $pjus->count()]);
            fputcsv($file, []);

            // Kecamatan data
            fputcsv($file, ['DATA KECAMATAN']);
            fputcsv($file, ['Kode Kecamatan', 'Nama Kecamatan', 'Jumlah KWh', 'Jumlah PJU']);
            foreach ($kecamatans as $kecamatan) {
                fputcsv($file, [
                    $kecamatan->kode_kecamatan,
                    $kecamatan->nama_kecamatan,
                    $kecamatan->kwh_meters_count,
                    $kecamatan->pjus_count
                ]);
            }
            fputcsv($file, []);

            // KWh data
            fputcsv($file, ['DATA KWH METER']);
            fputcsv($file, ['IDPEL', 'Tempat KWh', 'Gardu', 'Latitude', 'Longitude', 'Status', 'Kecamatan']);
            foreach ($kwhMeters as $kwh) {
                fputcsv($file, [
                    $kwh->idpel_kwh,
                    $kwh->tempat_kwh,
                    $kwh->nama_gardu ?? '',
                    $kwh->latitude,
                    $kwh->longitude,
                    $kwh->status,
                    $kwh->kecamatan->nama_kecamatan ?? ''
                ]);
            }
            fputcsv($file, []);

            // PJU data
            fputcsv($file, ['DATA PJU']);
            fputcsv($file, ['ID', 'Lokasi/Uraian', 'Latitude', 'Longitude', 'Status', 'Kondisi', 'Kecamatan', 'Data Source', 'IDPEL KWh']);
            foreach ($pjus as $pju) {
                fputcsv($file, [
                    $pju->id,
                    $pju->data_source === 'legacy' ? $pju->lokasi_pju : $pju->uraian,
                    $pju->latitude ?? '',
                    $pju->longitude ?? '',
                    $pju->status,
                    $pju->kondisi,
                    $pju->kecamatan->nama_kecamatan ?? '',
                    $pju->data_source,
                    $pju->idpel_kwh_id ?? ''
                ]);
            }

            fclose($file);
        };

        return Response::stream($callback, 200, $headers);
    }

    /**
     * Generate reports
     */
    public function reports()
    {
        $stats = $this->getDashboardStatsData();
        return view('admin.reports.index', compact('stats'));
    }

    /**
     * Summary report
     */
    public function summaryReport(Request $request)
    {
        $dateFrom = $request->get('date_from', Carbon::now()->subMonth()->format('Y-m-d'));
        $dateTo = $request->get('date_to', Carbon::now()->format('Y-m-d'));

        $report = [
            'period' => [
                'from' => $dateFrom,
                'to' => $dateTo
            ],
            'summary' => $this->getDashboardStatsData(),
            'trends' => [
                'new_kwh' => KwhMeter::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
                'new_pju' => Pju::whereBetween('created_at', [$dateFrom, $dateTo])->count(),
                'maintenance_pju' => Pju::where('kondisi', 'rusak')->count(),
            ],
            'kecamatan_performance' => Kecamatan::withCount([
                'kwhMeters' => function ($query) {
                    $query->where('status', 'active');
                },
                'pjus' => function ($query) {
                    $query->where('status', 'active')->where('kondisi', 'baik');
                }
            ])->get()
        ];

        return response()->json($report);
    }

    /**
     * Coverage report - menampilkan sebaran geografis
     */
    public function coverageReport()
    {
        $coverage = Kecamatan::with(['kwhMeters', 'pjus'])
            ->get()
            ->map(function ($kecamatan) {
                $kwhWithCoords = $kecamatan->kwhMeters()
                    ->whereNotNull(['latitude', 'longitude'])
                    ->where('latitude', '!=', 0)
                    ->where('longitude', '!=', 0)
                    ->count();

                $pjuWithCoords = $kecamatan->pjus()
                    ->whereNotNull(['latitude', 'longitude'])
                    ->where('latitude', '!=', 0)
                    ->where('longitude', '!=', 0)
                    ->count();

                $totalKwh = $kecamatan->kwhMeters()->count();
                $totalPju = $kecamatan->pjus()->count();

                return [
                    'kecamatan' => $kecamatan->nama_kecamatan,
                    'total_kwh' => $totalKwh,
                    'total_pju' => $totalPju,
                    'kwh_with_coords' => $kwhWithCoords,
                    'pju_with_coords' => $pjuWithCoords,
                    'kwh_coverage_percentage' => $totalKwh > 0 ? round(($kwhWithCoords / $totalKwh) * 100, 2) : 0,
                    'pju_coverage_percentage' => $totalPju > 0 ? round(($pjuWithCoords / $totalPju) * 100, 2) : 0,
                    'pju_with_kwh_relation' => $kecamatan->pjus()->whereNotNull('idpel_kwh_id')->count()
                ];
            });

        return response()->json($coverage);
    }

    /**
     * Coordinate coverage report
     */
    public function coordinateCoverageReport()
    {
        $coordinateStats = Kecamatan::with(['kwhMeters', 'pjus'])
            ->get()
            ->map(function ($kecamatan) {
                $totalKwh = $kecamatan->kwhMeters()->count();
                $totalPju = $kecamatan->pjus()->count();

                $kwhWithCoords = $kecamatan->kwhMeters()
                    ->whereNotNull(['latitude', 'longitude'])
                    ->where('latitude', '!=', 0)
                    ->where('longitude', '!=', 0)
                    ->count();

                $pjuWithCoords = $kecamatan->pjus()
                    ->whereNotNull(['latitude', 'longitude'])
                    ->where('latitude', '!=', 0)
                    ->where('longitude', '!=', 0)
                    ->count();

                return [
                    'kecamatan' => $kecamatan->nama_kecamatan,
                    'kwh_total' => $totalKwh,
                    'kwh_with_coords' => $kwhWithCoords,
                    'kwh_without_coords' => $totalKwh - $kwhWithCoords,
                    'kwh_coverage_percentage' => $totalKwh > 0 ? round(($kwhWithCoords / $totalKwh) * 100, 2) : 0,
                    'pju_total' => $totalPju,
                    'pju_with_coords' => $pjuWithCoords,
                    'pju_without_coords' => $totalPju - $pjuWithCoords,
                    'pju_coverage_percentage' => $totalPju > 0 ? round(($pjuWithCoords / $totalPju) * 100, 2) : 0,
                ];
            });

        return response()->json($coordinateStats);
    }

    /**
     * Relation analysis report
     */
    public function relationAnalysisReport()
    {
        $relationStats = Kecamatan::with(['kwhMeters', 'pjus'])
            ->get()
            ->map(function ($kecamatan) {
                $totalKwh = $kecamatan->kwhMeters()->count();
                $totalPju = $kecamatan->pjus()->count();
                $pjuWithKwh = $kecamatan->pjus()->whereNotNull('idpel_kwh_id')->count();
                $kwhWithPju = $kecamatan->kwhMeters()->has('pjus')->count();

                return [
                    'kecamatan' => $kecamatan->nama_kecamatan,
                    'total_kwh' => $totalKwh,
                    'total_pju' => $totalPju,
                    'pju_with_kwh' => $pjuWithKwh,
                    'pju_without_kwh' => $totalPju - $pjuWithKwh,
                    'kwh_with_pju' => $kwhWithPju,
                    'kwh_without_pju' => $totalKwh - $kwhWithPju,
                    'relation_percentage' => $totalPju > 0 ? round(($pjuWithKwh / $totalPju) * 100, 2) : 0,
                ];
            });

        return response()->json($relationStats);
    }

    /**
     * Kecamatan performance report
     */
    public function kecamatanPerformanceReport()
    {
        $performance = Kecamatan::with(['kwhMeters', 'pjus'])
            ->get()
            ->map(function ($kecamatan) {
                $totalKwh = $kecamatan->kwhMeters()->count();
                $activeKwh = $kecamatan->kwhMeters()->where('status', 'active')->count();
                $totalPju = $kecamatan->pjus()->count();
                $activePju = $kecamatan->pjus()->where('status', 'active')->count();
                $pjuBaik = $kecamatan->pjus()->where('kondisi', 'baik')->count();

                return [
                    'kecamatan' => $kecamatan->nama_kecamatan,
                    'total_assets' => $totalKwh + $totalPju,
                    'kwh_performance' => $totalKwh > 0 ? round(($activeKwh / $totalKwh) * 100, 2) : 0,
                    'pju_performance' => $totalPju > 0 ? round(($activePju / $totalPju) * 100, 2) : 0,
                    'pju_condition_score' => $totalPju > 0 ? round(($pjuBaik / $totalPju) * 100, 2) : 0,
                    'overall_score' => $totalKwh + $totalPju > 0 ?
                        round((($activeKwh + $activePju) / ($totalKwh + $totalPju)) * 100, 2) : 0,
                ];
            })
            ->sortByDesc('overall_score');

        return response()->json($performance);
    }

    /**
     * Settings management
     */
    public function settings()
    {
        return view('admin.settings.index');
    }

    /**
     * Update settings
     */
    public function updateSettings(Request $request)
    {
        $request->validate([
            'map_center_lat' => 'nullable|numeric|between:-90,90',
            'map_center_lng' => 'nullable|numeric|between:-180,180',
            'default_zoom' => 'nullable|integer|between:1,20',
            'marker_colors' => 'nullable|array',
        ]);

        // Implementation for updating system settings
        // This could include map default coordinates, colors, etc.

        return response()->json([
            'success' => true,
            'message' => 'Settings berhasil diperbarui'
        ]);
    }

    /**
     * Backup data
     */
    public function backup()
    {
        try {
            $timestamp = Carbon::now()->format('Y-m-d_H-i-s');
            $filename = "backup_sig_{$timestamp}.sql";

            // Implementation for database backup
            // This would typically use mysqldump or similar

            return response()->json([
                'success' => true,
                'message' => 'Backup berhasil dibuat',
                'filename' => $filename
            ]);
        } catch (\Exception $e) {
            return response()->json([
                'success' => false,
                'message' => 'Gagal membuat backup: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * View logs
     */
    public function logs()
    {
        // Implementation for viewing system logs
        return view('admin.settings.logs');
    }

    /**
     * Get real-time statistics for dashboard widgets
     */
    public function getRealTimeStats()
    {
        $stats = [
            'current_time' => Carbon::now()->format('Y-m-d H:i:s'),
            'online_devices' => [
                'kwh_active' => KwhMeter::where('status', 'active')->count(),
                'pju_active' => Pju::where('status', 'active')->where('kondisi', 'baik')->count(),
            ],
            'alerts' => [
                'pju_rusak' => Pju::where('kondisi', 'rusak')->count(),
                'kwh_maintenance' => KwhMeter::where('status', 'maintenance')->count(),
                'missing_coordinates' => [
                    'kwh' => KwhMeter::whereNull('latitude')->orWhereNull('longitude')->count(),
                    'pju' => Pju::whereNull('latitude')->orWhereNull('longitude')->count(),
                ],
                'missing_relations' => Pju::whereNull('idpel_kwh_id')->count(),
            ],
            'recent_updates' => [
                'last_kwh_update' => KwhMeter::latest('updated_at')->first()?->updated_at?->diffForHumans(),
                'last_pju_update' => Pju::latest('updated_at')->first()?->updated_at?->diffForHumans(),
            ]
        ];

        return response()->json($stats);
    }

    /**
     * Clean up coordinate data
     */
    public function cleanupCoordinates()
    {
        try {
            DB::beginTransaction();

            // Reset invalid coordinates to null
            $kwhUpdated = KwhMeter::where('latitude', 0)->orWhere('longitude', 0)->update([
                'latitude' => null,
                'longitude' => null
            ]);

            $pjuUpdated = Pju::where('latitude', 0)->orWhere('longitude', 0)->update([
                'latitude' => null,
                'longitude' => null
            ]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil membersihkan {$kwhUpdated} KWh dan {$pjuUpdated} PJU dengan koordinat invalid"
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Gagal membersihkan koordinat: ' . $e->getMessage()
            ], 500);
        }
    }

    /**
     * Validate all data in system
     */
    public function validateAllData()
    {
        $validationResults = [
            'missing_coordinates' => [
                'kwh' => KwhMeter::whereNull('latitude')->orWhereNull('longitude')->count(),
                'pju' => Pju::whereNull('latitude')->orWhereNull('longitude')->count(),
            ],
            'invalid_coordinates' => [
                'kwh' => KwhMeter::where('latitude', 0)->orWhere('longitude', 0)->count(),
                'pju' => Pju::where('latitude', 0)->orWhere('longitude', 0)->count(),
            ],
            'missing_kecamatan' => [
                'kwh' => KwhMeter::whereNull('kode_kecamatan_id')->count(),
                'pju' => Pju::whereNull('kode_kecamatan_id')->count(),
            ],
            'orphaned_relations' => [
                'pju_without_kwh' => Pju::whereNotNull('idpel_kwh_id')
                    ->whereDoesntHave('kwhMeter')
                    ->count(),
            ],
            'status_issues' => [
                'inactive_kwh' => KwhMeter::where('status', 'inactive')->count(),
                'inactive_pju' => Pju::where('status', 'inactive')->count(),
                'rusak_pju' => Pju::where('kondisi', 'rusak')->count(),
            ]
        ];

        return response()->json([
            'success' => true,
            'validation_results' => $validationResults
        ]);
    }

    /**
     * Fix missing relations
     */
    public function fixMissingRelations()
    {
        try {
            DB::beginTransaction();

            // Remove orphaned PJU relations
            $orphanedFixed = Pju::whereNotNull('idpel_kwh_id')
                ->whereDoesntHave('kwhMeter')
                ->update(['idpel_kwh_id' => null]);

            DB::commit();

            return response()->json([
                'success' => true,
                'message' => "Berhasil memperbaiki {$orphanedFixed} relasi PJU yang orphaned"
            ]);

        } catch (\Exception $e) {
            DB::rollback();
            return response()->json([
                'success' => false,
                'message' => 'Gagal memperbaiki relasi: ' . $e->getMessage()
            ], 500);
        }
    }
}
