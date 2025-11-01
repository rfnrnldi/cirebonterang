<?php
// routes/web.php - FIXED VERSION

use Illuminate\Support\Facades\Route;
use App\Http\Controllers\PublicController;
use App\Http\Controllers\ProfileController;
use App\Http\Controllers\Admin\KwhController;
use App\Http\Controllers\Admin\PjuController;
use App\Http\Controllers\Admin\DashboardController;
use App\Http\Controllers\Admin\KecamatanController;
use App\Http\Controllers\Admin\PerbaikanController;

/*
|--------------------------------------------------------------------------
| Public Routes (Tidak perlu login)
|--------------------------------------------------------------------------
*/

// Home redirect ke peta publik
Route::get('/', function () {
    return redirect()->route('public.map');
});

// Public Map untuk masyarakat umum (tanpa login)
Route::prefix('map')->name('public.')->group(function () {
    Route::get('/', [PublicController::class, 'map'])->name('map');
    Route::get('/data', [PublicController::class, 'getMapData'])->name('data');
    Route::get('/search', [PublicController::class, 'search'])->name('search');
    Route::get('/statistics', [PublicController::class, 'getStatistics'])->name('statistics');

    // Boundary endpoint untuk kecamatan
    Route::get('/boundary', [PublicController::class, 'getKecamatanBoundary'])->name('boundary');
    Route::get('/kecamatan-list', [PublicController::class, 'getKecamatanList'])->name('kecamatan.list');

    // Detail endpoints
    Route::get('/pju/{id}', [PublicController::class, 'getPjuDetail'])->name('pju.detail');
    Route::get('/kwh/{id}', [PublicController::class, 'getKwhDetail'])->name('kwh.detail');
});

/*
|--------------------------------------------------------------------------
| Auth Routes (Laravel Breeze)
|--------------------------------------------------------------------------
*/
require __DIR__ . '/auth.php';

/*
|--------------------------------------------------------------------------
| Admin Routes - Full CRUD Management
|--------------------------------------------------------------------------
*/

Route::middleware(['auth', 'admin'])->prefix('admin')->name('admin.')->group(function () {

    // Dashboard Admin
    Route::get('/', [DashboardController::class, 'index'])->name('dashboard');
    Route::get('/dashboard', [DashboardController::class, 'index'])->name('dashboard.index');

    // Map Admin
    Route::prefix('map')->name('map.')->group(function () {
        Route::get('/', [DashboardController::class, 'map'])->name('index');
        Route::get('/data', [DashboardController::class, 'getAdminMapData'])->name('data');
        Route::get('/boundary', [DashboardController::class, 'getKecamatanBoundary'])->name('boundary');
        Route::get('/kecamatan-list', [DashboardController::class, 'getKecamatanList'])->name('kecamatan.list');
    });

    /*
    |--------------------------------------------------------------------------
    | KECAMATAN CRUD ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('kecamatan')->name('kecamatan.')->group(function () {
        Route::get('/', [KecamatanController::class, 'index'])->name('index');
        Route::get('/create', [KecamatanController::class, 'create'])->name('create');
        Route::post('/', [KecamatanController::class, 'store'])->name('store');
        Route::get('/{kecamatan}', [KecamatanController::class, 'show'])->name('show');
        Route::get('/{kecamatan}/edit', [KecamatanController::class, 'edit'])->name('edit');
        Route::put('/{kecamatan}', [KecamatanController::class, 'update'])->name('update');

        // DELETE ROUTES - UPDATED
        Route::delete('/{kecamatan}', [KecamatanController::class, 'destroy'])->name('destroy');
        Route::get('/{kecamatan}/check-deletable', [KecamatanController::class, 'checkDeletable'])->name('check-deletable');
        Route::delete('/{kecamatan}/force', [KecamatanController::class, 'forceDestroy'])->name('force-destroy');

        // Additional kecamatan routes
        Route::get('/export/{format}', [KecamatanController::class, 'export'])
            ->name('export')
            ->where('format', 'csv|excel|pdf');
        Route::post('/import', [KecamatanController::class, 'import'])->name('import');
        Route::get('/import/template', [KecamatanController::class, 'downloadTemplate'])->name('import.template');
    });

    /*
    |--------------------------------------------------------------------------
    | KWH METER CRUD ROUTES - FIXED
    |--------------------------------------------------------------------------
    */
    Route::prefix('kwh')->name('kwh.')->group(function () {
        Route::get('/', [KwhController::class, 'index'])->name('index');
        Route::get('/create', [KwhController::class, 'create'])->name('create');
        Route::post('/', [KwhController::class, 'store'])->name('store');
        Route::get('/{kwh}', [KwhController::class, 'show'])->name('show');
        Route::get('/{kwh}/edit', [KwhController::class, 'edit'])->name('edit');
        Route::put('/{kwh}', [KwhController::class, 'update'])->name('update');

        // FIX: Route destroy yang benar - hapus prefix kwh yang duplikasi
        Route::delete('/{kwh}', [KwhController::class, 'destroy'])->name('destroy');

        // Additional routes for KWh management
        Route::post('/{kwh}/toggle-status', [KwhController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('/bulk-action', [KwhController::class, 'bulkAction'])->name('bulk-action');
        Route::get('/export/{format}', [KwhController::class, 'export'])
            ->name('export')
            ->where('format', 'csv|excel|pdf');
        Route::post('/import', [KwhController::class, 'import'])->name('import');
        Route::get('/import/template', [KwhController::class, 'downloadTemplate'])->name('import.template');
    });

    /*
    |--------------------------------------------------------------------------
    | PJU CRUD ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('pju')->name('pju.')->group(function () {
        Route::get('/', [PjuController::class, 'index'])->name('index');
        Route::get('/create', [PjuController::class, 'create'])->name('create');
        Route::post('/', [PjuController::class, 'store'])->name('store');
        Route::get('/{pju}', [PjuController::class, 'show'])->name('show');
        Route::get('/{pju}/edit', [PjuController::class, 'edit'])->name('edit');
        Route::put('/{pju}', [PjuController::class, 'update'])->name('update');
        Route::delete('/{pju}', [PjuController::class, 'destroy'])->name('destroy');

        // Additional routes for PJU management
        Route::post('/{pju}/toggle-status', [PjuController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('/{pju}/toggle-kondisi', [PjuController::class, 'toggleKondisi'])->name('toggle-kondisi');
        Route::post('/bulk-action', [PjuController::class, 'bulkAction'])->name('bulk-action');
        Route::get('/export/{format}', [PjuController::class, 'export'])
            ->name('export')
            ->where('format', 'csv|excel|pdf');
        Route::post('/import', [PjuController::class, 'import'])->name('import');
        Route::get('/import/template', [PjuController::class, 'downloadTemplate'])->name('import.template');
    });

    /*
    |--------------------------------------------------------------------------
    | AJAX Routes untuk admin
    |--------------------------------------------------------------------------
    */
    Route::prefix('ajax')->name('ajax.')->group(function () {
        // API untuk dashboard stats
        Route::get('/dashboard-stats', [DashboardController::class, 'getDashboardStats'])->name('dashboard-stats');
        Route::get('/realtime-stats', [DashboardController::class, 'getRealTimeStats'])->name('realtime-stats');

        // API untuk statistik real-time
        Route::get('/stats/kecamatan', [KecamatanController::class, 'getStats'])->name('stats.kecamatan');
        Route::get('/stats/kwh', [KwhController::class, 'getStats'])->name('stats.kwh');
        Route::get('/stats/pju', [PjuController::class, 'getStats'])->name('stats.pju');

        // API untuk pencarian real-time
        Route::get('/search/kwh', [KwhController::class, 'search'])->name('search.kwh');
        Route::get('/search/pju', [PjuController::class, 'search'])->name('search.pju');

        // API untuk validasi data
        Route::post('/validate/kecamatan', [KecamatanController::class, 'validateData'])->name('validate.kecamatan');
        Route::post('/validate/kwh', [KwhController::class, 'validateData'])->name('validate.kwh');
        Route::post('/validate/pju', [PjuController::class, 'validateData'])->name('validate.pju');

        // API untuk coordinate validation
        Route::post('/validate-coordinates', function (Request $request) {
            $lat = $request->get('latitude');
            $lng = $request->get('longitude');

            if (!$lat || !$lng) {
                return response()->json(['valid' => false, 'message' => 'Koordinat tidak lengkap']);
            }

            if ($lat < -90 || $lat > 90 || $lng < -180 || $lng > 180) {
                return response()->json(['valid' => false, 'message' => 'Koordinat tidak valid']);
            }

            return response()->json(['valid' => true]);
        })->name('validate.coordinates');
    });

    // Tambahkan ini ke dalam routes/web.php di bagian Admin Routes

    /*
    |--------------------------------------------------------------------------
    | PERBAIKAN CRUD ROUTES
    |--------------------------------------------------------------------------
    */
    Route::prefix('perbaikan')->name('perbaikan.')->group(function () {
        Route::get('/', [PerbaikanController::class, 'index'])->name('index');
        Route::get('/create', [PerbaikanController::class, 'create'])->name('create');
        Route::post('/', [PerbaikanController::class, 'store'])->name('store');
        Route::get('/{perbaikan}', [PerbaikanController::class, 'show'])->name('show');
        Route::get('/{perbaikan}/edit', [PerbaikanController::class, 'edit'])->name('edit');
        Route::put('/{perbaikan}', [PerbaikanController::class, 'update'])->name('update');
        Route::delete('/{perbaikan}', [PerbaikanController::class, 'destroy'])->name('destroy');

        // Additional routes for Perbaikan management
        Route::post('/{perbaikan}/toggle-status', [PerbaikanController::class, 'toggleStatus'])->name('toggle-status');
        Route::post('/bulk-action', [PerbaikanController::class, 'bulkAction'])->name('bulk-action');
        Route::get('/export/{format}', [PerbaikanController::class, 'export'])
            ->name('export')
            ->where('format', 'csv|excel|pdf');
    });

    // Jangan lupa tambahkan import di bagian atas file

    /*
    |--------------------------------------------------------------------------
    | IMPORT/EXPORT Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('import')->name('import.')->group(function () {
        Route::get('/kecamatan', [KecamatanController::class, 'showImportForm'])->name('kecamatan.form');
        Route::post('/kecamatan', [KecamatanController::class, 'import'])->name('kecamatan');

        Route::get('/kwh', [KwhController::class, 'showImportForm'])->name('kwh.form');
        Route::post('/kwh', [KwhController::class, 'import'])->name('kwh');

        Route::get('/pju', [PjuController::class, 'showImportForm'])->name('pju.form');
        Route::post('/pju', [PjuController::class, 'import'])->name('pju');
    });

    Route::prefix('export')->name('export.')->group(function () {
        Route::get('/kecamatan/{format}', [KecamatanController::class, 'export'])->name('kecamatan');
        Route::get('/kwh/{format}', [KwhController::class, 'export'])->name('kwh');
        Route::get('/pju/{format}', [PjuController::class, 'export'])->name('pju');
        Route::get('/all/{format}', [DashboardController::class, 'exportAll'])->name('all');
    });

    /*
    |--------------------------------------------------------------------------
    | REPORTS Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('reports')->name('reports.')->group(function () {
        Route::get('/', [DashboardController::class, 'reports'])->name('index');
        Route::get('/summary', [DashboardController::class, 'summaryReport'])->name('summary');
        Route::get('/pju-status', [PjuController::class, 'statusReport'])->name('pju-status');
        Route::get('/kwh-usage', [KwhController::class, 'usageReport'])->name('kwh-usage');
        Route::get('/maintenance', [PjuController::class, 'maintenanceReport'])->name('maintenance');
        Route::get('/coverage', [DashboardController::class, 'coverageReport'])->name('coverage');

        // New reports specific to SIG
        Route::get('/coordinate-coverage', [DashboardController::class, 'coordinateCoverageReport'])->name('coordinate-coverage');
        Route::get('/relation-analysis', [DashboardController::class, 'relationAnalysisReport'])->name('relation-analysis');
        Route::get('/kecamatan-performance', [DashboardController::class, 'kecamatanPerformanceReport'])->name('kecamatan-performance');
    });

    /*
    |--------------------------------------------------------------------------
    | SETTINGS Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('settings')->name('settings.')->group(function () {
        Route::get('/', [DashboardController::class, 'settings'])->name('index');
        Route::post('/update', [DashboardController::class, 'updateSettings'])->name('update');
        Route::post('/backup', [DashboardController::class, 'backup'])->name('backup');
        Route::get('/logs', [DashboardController::class, 'logs'])->name('logs');

        // Map settings
        Route::get('/map', function () {
            return view('admin.settings.map');
        })->name('map');

        // Boundary management
        Route::prefix('boundaries')->name('boundaries.')->group(function () {
            Route::get('/', [KecamatanController::class, 'boundariesIndex'])->name('index');
            Route::post('/upload', [KecamatanController::class, 'uploadBoundary'])->name('upload');
            Route::delete('/{boundary}', [KecamatanController::class, 'deleteBoundary'])->name('delete');
            Route::post('/generate', [KecamatanController::class, 'generateBoundary'])->name('generate');
        });
    });

    /*
    |--------------------------------------------------------------------------
    | MAINTENANCE Routes
    |--------------------------------------------------------------------------
    */
    Route::prefix('maintenance')->name('maintenance.')->group(function () {
        Route::get('/', function () {
            return view('admin.maintenance.index');
        })->name('index');

        Route::get('/pju-schedule', [PjuController::class, 'maintenanceSchedule'])->name('pju-schedule');
        Route::post('/pju/{pju}/maintenance', [PjuController::class, 'recordMaintenance'])->name('pju.record');
        Route::get('/kwh-monitor', [KwhController::class, 'monitorStatus'])->name('kwh-monitor');

        // Data cleanup and validation
        Route::post('/cleanup/coordinates', [DashboardController::class, 'cleanupCoordinates'])->name('cleanup.coordinates');
        Route::post('/validate/all-data', [DashboardController::class, 'validateAllData'])->name('validate.all');
        Route::post('/fix/missing-relations', [DashboardController::class, 'fixMissingRelations'])->name('fix.relations');
    });
});

/*
|--------------------------------------------------------------------------
| Authenticated Routes (redirect berdasarkan role)
|--------------------------------------------------------------------------
*/

Route::middleware(['auth'])->group(function () {

    // Dashboard redirect berdasarkan role
    Route::get('/dashboard', function () {
        if (auth()->user()->isAdmin()) {
            return redirect()->route('admin.dashboard');
        }
        // Jika bukan admin, redirect ke peta publik
        return redirect()->route('public.map');
    })->name('dashboard');

    // Profile routes
    Route::get('/profile', [ProfileController::class, 'edit'])->name('profile.edit');
    Route::patch('/profile', [ProfileController::class, 'update'])->name('profile.update');
    Route::delete('/profile', [ProfileController::class, 'destroy'])->name('profile.destroy');
});

/*
|--------------------------------------------------------------------------
| API Routes untuk AJAX (v1)
|--------------------------------------------------------------------------
*/

Route::prefix('api/v1')->name('api.v1.')->group(function () {

    // Public API (tidak perlu auth)
    Route::prefix('public')->name('public.')->group(function () {
        Route::get('map-data', [PublicController::class, 'getMapData'])->name('map-data');
        Route::get('search', [PublicController::class, 'search'])->name('search');
        Route::get('statistics', [PublicController::class, 'getStatistics'])->name('statistics');
        Route::get('boundary', [PublicController::class, 'getKecamatanBoundary'])->name('boundary');
        Route::get('kecamatan-list', [PublicController::class, 'getKecamatanList'])->name('kecamatan-list');
    });

    // Admin API (perlu auth + admin role)
    Route::middleware(['auth:sanctum', 'admin'])->prefix('admin')->name('admin.')->group(function () {
        Route::get('dashboard-stats', [DashboardController::class, 'getDashboardStats']);
        Route::apiResource('kecamatan', KecamatanController::class);
        Route::apiResource('pju', PjuController::class);
        Route::apiResource('kwh', KwhController::class);

        // Additional API endpoints
        Route::post('pju/bulk-update', [PjuController::class, 'bulkUpdate']);
        Route::post('kwh/bulk-update', [KwhController::class, 'bulkUpdate']);
        Route::get('map/admin-data', [DashboardController::class, 'getAdminMapData']);
    });
});

/*
|--------------------------------------------------------------------------
| Route untuk testing (hanya development)
|--------------------------------------------------------------------------
*/

if (config('app.debug')) {
    Route::prefix('test')->name('test.')->group(function () {
        // Test route untuk cek kecamatan
        Route::get('/kecamatan', function () {
            $kecamatans = \App\Models\Kecamatan::withCount(['kwhMeters', 'pjus'])->get();
            return response()->json([
                'success' => true,
                'count' => $kecamatans->count(),
                'data' => $kecamatans
            ]);
        })->name('kecamatan');

        // Test route untuk cek relasi PJU-KWh
        Route::get('/relations', function () {
            $pjusWithKwh = \App\Models\Pju::with('kwhMeter')->whereNotNull('idpel_kwh_id')->get();
            return response()->json([
                'success' => true,
                'count' => $pjusWithKwh->count(),
                'data' => $pjusWithKwh->map(function ($pju) {
                    return [
                        'pju_id' => $pju->id,
                        'pju_location' => $pju->data_source === 'legacy' ? $pju->lokasi_pju : $pju->uraian,
                        'kwh_id' => $pju->idpel_kwh_id,
                        'kwh_location' => $pju->kwhMeter?->tempat_kwh,
                        'has_coordinates' => $pju->latitude && $pju->longitude && $pju->kwhMeter?->latitude && $pju->kwhMeter?->longitude
                    ];
                })
            ]);
        })->name('relations');

        // Test route untuk cek koordinat
        Route::get('/coordinates', function () {
            $withCoords = [
                'kwh' => \App\Models\KwhMeter::whereNotNull(['latitude', 'longitude'])
                    ->where('latitude', '!=', 0)
                    ->where('longitude', '!=', 0)
                    ->count(),
                'pju' => \App\Models\Pju::whereNotNull(['latitude', 'longitude'])
                    ->where('latitude', '!=', 0)
                    ->where('longitude', '!=', 0)
                    ->count(),
                'kwh_total' => \App\Models\KwhMeter::count(),
                'pju_total' => \App\Models\Pju::count(),
            ];

            $withCoords['kwh_percentage'] = $withCoords['kwh_total'] > 0 ?
                round(($withCoords['kwh'] / $withCoords['kwh_total']) * 100, 2) : 0;
            $withCoords['pju_percentage'] = $withCoords['pju_total'] > 0 ?
                round(($withCoords['pju'] / $withCoords['pju_total']) * 100, 2) : 0;

            return response()->json([
                'success' => true,
                'data' => $withCoords
            ]);
        })->name('coordinates');

        // Test route untuk validasi data
        Route::get('/validate', function () {
            $issues = [
                'missing_coordinates' => [
                    'kwh' => \App\Models\KwhMeter::whereNull('latitude')->orWhereNull('longitude')->count(),
                    'pju' => \App\Models\Pju::whereNull('latitude')->orWhereNull('longitude')->count(),
                ],
                'invalid_coordinates' => [
                    'kwh' => \App\Models\KwhMeter::where('latitude', 0)->orWhere('longitude', 0)->count(),
                    'pju' => \App\Models\Pju::where('latitude', 0)->orWhere('longitude', 0)->count(),
                ],
                'missing_kecamatan' => [
                    'kwh' => \App\Models\KwhMeter::whereNull('kode_kecamatan_id')->count(),
                    'pju' => \App\Models\Pju::whereNull('kode_kecamatan_id')->count(),
                ],
                'orphaned_pju' => \App\Models\Pju::whereNotNull('idpel_kwh_id')
                    ->whereDoesntHave('kwhMeter')
                    ->count(),
            ];

            return response()->json([
                'success' => true,
                'issues' => $issues
            ]);
        })->name('validate');
    });
}
