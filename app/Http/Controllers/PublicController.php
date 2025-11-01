<?php

namespace App\Http\Controllers;

use App\Models\Pju;
use App\Models\KwhMeter;
use App\Models\Kecamatan;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Http;
use Illuminate\Support\Facades\Schema;

class PublicController extends Controller
{
    public function map()
    {
        // REDIRECT ADMIN KE DASHBOARD
        if (auth()->check() && auth()->user()->isAdmin()) {
            return redirect('/admin/dashboard');
        }

        // FIX: Pastikan tidak ada duplikasi dalam query kecamatan
        // Gunakan subquery yang lebih robust untuk mencegah duplikasi
        $kecamatans = Kecamatan::select('kode_kecamatan', 'nama_kecamatan')
            ->distinct() // Pastikan distinct untuk menghindari duplikasi
            ->where(function ($query) {
                // Hanya kecamatan yang memiliki data aktif dengan koordinat valid
                $query->whereExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('kwh_meters')
                        ->whereColumn('kwh_meters.kode_kecamatan_id', 'kecamatans.kode_kecamatan')
                        ->where('kwh_meters.status', 'active')
                        ->whereNotNull('kwh_meters.latitude')
                        ->whereNotNull('kwh_meters.longitude')
                        ->where('kwh_meters.latitude', '!=', 0)
                        ->where('kwh_meters.longitude', '!=', 0);
                })
                    ->orWhereExists(function ($subQuery) {
                    $subQuery->select(DB::raw(1))
                        ->from('pjus')
                        ->whereColumn('pjus.kode_kecamatan_id', 'kecamatans.kode_kecamatan')
                        ->where('pjus.status', 'active')
                        ->whereNotNull('pjus.latitude')
                        ->whereNotNull('pjus.longitude')
                        ->where('pjus.latitude', '!=', 0)
                        ->where('pjus.longitude', '!=', 0);
                });
            })
            ->withCount([
                'kwhMeters as kwh_meters_count' => function ($query) {
                    $query->where('status', 'active')
                        ->whereNotNull(['latitude', 'longitude'])
                        ->where('latitude', '!=', 0)
                        ->where('longitude', '!=', 0);
                },
                'pjus as pjus_count' => function ($query) {
                    $query->where('status', 'active')
                        ->whereNotNull(['latitude', 'longitude'])
                        ->where('latitude', '!=', 0)
                        ->where('longitude', '!=', 0);
                }
            ])
            ->orderBy('nama_kecamatan')
            ->get();

        // Debugging untuk memastikan tidak ada duplikasi
        Log::info('Kecamatan data loaded (FIXED):', [
            'total_count' => $kecamatans->count(),
            'unique_codes' => $kecamatans->pluck('kode_kecamatan')->unique()->count(),
            'data' => $kecamatans->map(function ($k) {
                return [
                    'kode' => $k->kode_kecamatan,
                    'nama' => $k->nama_kecamatan,
                    'kwh_count' => $k->kwh_meters_count,
                    'pju_count' => $k->pjus_count
                ];
            })->toArray()
        ]);

        // Validasi tambahan: pastikan tidak ada duplikasi kode kecamatan
        $uniqueKecamatans = $kecamatans->unique('kode_kecamatan');

        if ($kecamatans->count() !== $uniqueKecamatans->count()) {
            Log::warning('Duplikasi kecamatan terdeteksi, menggunakan data yang sudah dideduplicasi');
            $kecamatans = $uniqueKecamatans->values();
        }

        $statistics = $this->getStatisticsData();

        return view('public.map', compact('kecamatans', 'statistics'));
    }

    public function getMapData(Request $request)
    {
        $kecamatanFilter = $request->get('kecamatan');
        $typeFilter = $request->get('type', 'all');

        Log::info('Filter request received:', [
            'kecamatan' => $kecamatanFilter,
            'type' => $typeFilter
        ]);

        // Base query untuk KWh Meter
        $kwhQuery = KwhMeter::where('status', 'active')
            ->whereNotNull(['latitude', 'longitude'])
            ->where('latitude', '!=', 0)
            ->where('longitude', '!=', 0)
            ->with(['kecamatan']);

        // Base query untuk PJU - support data lama dan baru
        $pjuQuery = Pju::where('status', 'active')
            ->whereNotNull(['latitude', 'longitude'])
            ->where('latitude', '!=', 0)
            ->where('longitude', '!=', 0)
            ->with(['kecamatan', 'kwhMeter']);

        // Apply filters untuk kecamatan
        if ($kecamatanFilter && $kecamatanFilter !== 'all') {
            $kwhQuery->where('kode_kecamatan_id', $kecamatanFilter);
            $pjuQuery->where('kode_kecamatan_id', $kecamatanFilter);
        }

        $response = [];

        // Get KWh data if requested
        if ($typeFilter === 'all' || $typeFilter === 'kwh') {
            $kwhMeters = $kwhQuery->get();
            $response['kwh_meters'] = $kwhMeters->map(function ($kwh) {
                return [
                    'id' => $kwh->idpel_kwh,
                    'name' => $kwh->tempat_kwh,
                    'gardu' => $kwh->nama_gardu,
                    'latitude' => (float) $kwh->latitude,
                    'longitude' => (float) $kwh->longitude,
                    'kecamatan' => $kwh->kecamatan->nama_kecamatan ?? '',
                    'status' => $kwh->status,
                    'type' => 'kwh'
                ];
            });
        }

        // Get PJU data if requested
        if ($typeFilter === 'all' || $typeFilter === 'pju') {
            $pjus = $pjuQuery->get();
            $response['pjus'] = $pjus->map(function ($pju) {
                // Support untuk data lama dan baru
                $location = $pju->lokasi_pju ?? $pju->uraian ?? 'Lokasi tidak diketahui';

                return [
                    'id' => $pju->id,
                    'location' => $location,
                    'latitude' => (float) $pju->latitude,
                    'longitude' => (float) $pju->longitude,
                    'kecamatan' => $pju->kecamatan->nama_kecamatan ?? '',
                    'status' => $pju->status,
                    'kondisi' => $pju->kondisi,
                    'kwh_id' => $pju->idpel_kwh_id,
                    'kwh_name' => $pju->kwhMeter->tempat_kwh ?? null,
                    'data_source' => $pju->data_source,
                    'type' => 'pju',
                    // Data tambahan untuk PJU baru
                    'jenis_sarana' => $pju->jenis_sarana,
                    'f1' => $pju->f1, // jenis tiang
                    'f10' => $pju->f10, // jenis lampu
                    'ukuran' => $pju->ukuran,
                    'tahun_pengadaan' => $pju->tahun_pengadaan,
                    'sumber_dana' => $pju->sumber_dana,
                    'url_foto' => $pju->url_foto
                ];
            });
        }

        // Get relations if both types are requested (hanya untuk data legacy yang punya relasi KWh)
        if ($typeFilter === 'all') {
            $relationsQuery = Pju::where('status', 'active')
                ->whereNotNull(['latitude', 'longitude', 'idpel_kwh_id'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->with([
                    'kwhMeter' => function ($query) {
                        $query->where('status', 'active')
                            ->whereNotNull(['latitude', 'longitude'])
                            ->where('latitude', '!=', 0)
                            ->where('longitude', '!=', 0);
                    }
                ]);

            // Apply kecamatan filter
            if ($kecamatanFilter && $kecamatanFilter !== 'all') {
                $relationsQuery->where('kode_kecamatan_id', $kecamatanFilter);
            }

            $relations = $relationsQuery->get();

            $response['relations'] = $relations->map(function ($pju) {
                if ($pju->kwhMeter && $pju->kwhMeter->latitude && $pju->kwhMeter->longitude) {
                    return [
                        'pju_id' => $pju->id,
                        'pju_coords' => [(float) $pju->latitude, (float) $pju->longitude],
                        'kwh_id' => $pju->idpel_kwh_id,
                        'kwh_coords' => [(float) $pju->kwhMeter->latitude, (float) $pju->kwhMeter->longitude]
                    ];
                }
                return null;
            })->filter()->values();
        }

        Log::info('Response data count:', [
            'kwh_count' => isset($response['kwh_meters']) ? count($response['kwh_meters']) : 0,
            'pju_count' => isset($response['pjus']) ? count($response['pjus']) : 0,
            'relations_count' => isset($response['relations']) ? count($response['relations']) : 0
        ]);

        return response()->json($response);
    }

    // Method untuk mendapatkan daftar kecamatan yang unik (untuk debugging)
    public function getKecamatanList()
    {
        try {
            // Query yang lebih robust untuk mencegah duplikasi
            $kecamatans = Kecamatan::select('kode_kecamatan', 'nama_kecamatan')
                ->distinct()
                ->withCount([
                    'pjus' => function ($query) {
                        $query->where('status', 'active')
                            ->whereNotNull(['latitude', 'longitude'])
                            ->where('latitude', '!=', 0)
                            ->where('longitude', '!=', 0);
                    },
                    'kwhMeters' => function ($query) {
                        $query->where('status', 'active')
                            ->whereNotNull(['latitude', 'longitude'])
                            ->where('latitude', '!=', 0)
                            ->where('longitude', '!=', 0);
                    }
                ])
                ->orderBy('nama_kecamatan')
                ->get();

            // Filter hanya yang memiliki data
            $kecamatansWithData = $kecamatans->filter(function ($kecamatan) {
                return ($kecamatan->pjus_count + $kecamatan->kwh_meters_count) > 0;
            });

            return response()->json($kecamatansWithData->map(function ($kecamatan) {
                return [
                    'kode' => $kecamatan->kode_kecamatan,
                    'nama' => $kecamatan->nama_kecamatan,
                    'total_fasilitas' => $kecamatan->pjus_count + $kecamatan->kwh_meters_count,
                    'pju_count' => $kecamatan->pjus_count,
                    'kwh_count' => $kecamatan->kwh_meters_count
                ];
            })->values()); // values() untuk reset index array

        } catch (\Exception $e) {
            Log::error("Error fetching kecamatan list: " . $e->getMessage());
            return response()->json(['error' => 'Failed to load kecamatan data'], 500);
        }
    }

    // Rest of the methods remain the same...
    public function search(Request $request)
    {
        $query = $request->get('q');
        $type = $request->get('type', 'all');
        $limit = $request->get('limit', 10);

        $results = [];

        if ($type === 'all' || $type === 'kwh') {
            $kwhResults = KwhMeter::where('status', 'active')
                ->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->where(function ($q) use ($query) {
                    $q->where('tempat_kwh', 'LIKE', "%{$query}%")
                        ->orWhere('nama_gardu', 'LIKE', "%{$query}%")
                        ->orWhere('idpel_kwh', 'LIKE', "%{$query}%");
                })
                ->with('kecamatan')
                ->limit($limit)
                ->get();

            foreach ($kwhResults as $kwh) {
                $results[] = [
                    'id' => $kwh->idpel_kwh,
                    'name' => $kwh->tempat_kwh,
                    'type' => 'KWh Meter',
                    'latitude' => (float) $kwh->latitude,
                    'longitude' => (float) $kwh->longitude,
                    'status' => $kwh->status,
                    'kecamatan' => $kwh->kecamatan->nama_kecamatan ?? '',
                ];
            }
        }

        if ($type === 'all' || $type === 'pju') {
            $pjuResults = Pju::where('status', 'active')
                ->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->where(function ($q) use ($query) {
                    $q->where('lokasi_pju', 'LIKE', "%{$query}%")
                        ->orWhere('uraian', 'LIKE', "%{$query}%");
                })
                ->with('kecamatan')
                ->limit($limit)
                ->get();

            foreach ($pjuResults as $pju) {
                $location = $pju->lokasi_pju ?? $pju->uraian ?? 'Lokasi tidak diketahui';

                $results[] = [
                    'id' => $pju->id,
                    'name' => $location,
                    'type' => 'PJU',
                    'latitude' => (float) $pju->latitude,
                    'longitude' => (float) $pju->longitude,
                    'status' => $pju->status,
                    'kondisi' => $pju->kondisi,
                    'kecamatan' => $pju->kecamatan->nama_kecamatan ?? '',
                    'data_source' => $pju->data_source,
                ];
            }
        }

        return response()->json($results);
    }

    public function getStatistics()
    {
        return response()->json($this->getStatisticsData());
    }


    private function getStatisticsData()
    {
        // FIX: Hitung hanya kecamatan yang memiliki data aktif dengan koordinat valid
        $kecamatanWithData = Kecamatan::select('kode_kecamatan')
            ->distinct()
            ->where(function ($query) {
                // Kecamatan yang memiliki KWh Meter aktif dengan koordinat valid
                $query->whereHas('kwhMeters', function ($kwh) {
                    $kwh->where('status', 'active')
                        ->whereNotNull(['latitude', 'longitude'])
                        ->where('latitude', '!=', 0)
                        ->where('longitude', '!=', 0);
                })
                    // ATAU kecamatan yang memiliki PJU aktif dengan koordinat valid
                    ->orWhereHas('pjus', function ($pju) {
                    $pju->where('status', 'active')
                        ->whereNotNull(['latitude', 'longitude'])
                        ->where('latitude', '!=', 0)
                        ->where('longitude', '!=', 0);
                });
            })
            ->count();

        // Statistik KWh Meter
        $totalKwh = KwhMeter::count();
        $kwhActive = KwhMeter::where('status', 'active')->count();
        $kwhWithCoords = KwhMeter::where('status', 'active')
            ->whereNotNull(['latitude', 'longitude'])
            ->where('latitude', '!=', 0)
            ->where('longitude', '!=', 0)
            ->count();

        // Statistik PJU
        $totalPju = Pju::count();
        $pjuActive = Pju::where('status', 'active')->count();
        $pjuWithCoords = Pju::where('status', 'active')
            ->whereNotNull(['latitude', 'longitude'])
            ->where('latitude', '!=', 0)
            ->where('longitude', '!=', 0)
            ->count();

        // Relasi PJU-KWh
        $pjuWithKwhRelation = Pju::where('status', 'active')
            ->whereNotNull('idpel_kwh_id')
            ->whereHas('kwhMeter', function ($query) {
                $query->where('status', 'active')
                    ->whereNotNull(['latitude', 'longitude'])
                    ->where('latitude', '!=', 0)
                    ->where('longitude', '!=', 0);
            })
            ->count();

        // Kondisi PJU
        $pjuKondisi = [
            'baik' => Pju::where('status', 'active')
                ->where('kondisi', 'baik')
                ->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->count(),
            'rusak' => Pju::where('status', 'active')
                ->where('kondisi', 'rusak')
                ->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->count(),
            'perbaikan' => Pju::where('status', 'active')
                ->where('kondisi', 'perbaikan')
                ->whereNotNull(['latitude', 'longitude'])
                ->where('latitude', '!=', 0)
                ->where('longitude', '!=', 0)
                ->count(),
        ];

        return [
            // FIX: Gunakan jumlah kecamatan yang benar-benar memiliki data
            'total_kecamatan' => $kecamatanWithData, // Ini yang diperbaiki
            'total_kwh' => $totalKwh,
            'total_pju' => $totalPju,
            'kwh_active' => $kwhActive,
            'pju_active' => $pjuActive,
            'kwh_with_coords' => $kwhWithCoords,
            'pju_with_coords' => $pjuWithCoords,
            'pju_with_kwh_relation' => $pjuWithKwhRelation,
            'pju_legacy_data' => Pju::where('data_source', 'legacy')->count(),
            'pju_new_data' => Pju::where('data_source', 'new')->count(),
            'pju_kondisi' => $pjuKondisi
        ];
    }

    // Method untuk mendapatkan boundary kecamatan - IMPROVED VERSION
    public function getKecamatanBoundary(Request $request)
    {
        $kecamatanId = $request->get('kecamatan');

        if (!$kecamatanId || $kecamatanId === 'all') {
            return response()->json([]);
        }

        try {
            $kecamatan = Kecamatan::where('kode_kecamatan', $kecamatanId)->first();

            if (!$kecamatan) {
                return response()->json(['error' => 'Kecamatan not found'], 404);
            }

            // 1. Prioritas pertama: Cek boundary tersimpan di database
            if ($this->hasBoundaryTable() && method_exists($kecamatan, 'boundary')) {
                $kecamatan->load('boundary');
                if ($kecamatan->boundary && $kecamatan->boundary->boundary_coordinates) {
                    return response()->json([
                        'kecamatan' => $kecamatan->nama_kecamatan,
                        'boundary' => $kecamatan->boundary->boundary_coordinates,
                        'color' => $kecamatan->boundary->color ?? $this->getKecamatanColor($kecamatanId),
                        'type' => 'database',
                        'source' => $kecamatan->boundary->source ?? 'manual'
                    ]);
                }
            }

            // 2. Prioritas kedua: Download dari OpenStreetMap API
            $boundaryFromAPI = $this->fetchBoundaryFromAPI($kecamatan->nama_kecamatan, $kecamatanId);
            if ($boundaryFromAPI) {
                return response()->json($boundaryFromAPI);
            }

            // 3. Prioritas ketiga: Cek file GeoJSON lokal
            $localBoundary = $this->getLocalBoundaryData($kecamatanId, $kecamatan->nama_kecamatan);
            if ($localBoundary) {
                return response()->json($localBoundary);
            }

            // 4. Last resort: Generate dari titik-titik yang ada dengan algoritma yang diperbaiki
            $generatedBoundary = $this->generateSmartBoundary($kecamatanId, $kecamatan->nama_kecamatan);
            if ($generatedBoundary) {
                return response()->json($generatedBoundary);
            }

            return response()->json([]);

        } catch (\Exception $e) {
            Log::error("Error fetching boundary for kecamatan {$kecamatanId}: " . $e->getMessage());
            return response()->json(['error' => 'Failed to load boundary data'], 500);
        }
    }

    // Helper methods remain the same...
    private function hasBoundaryTable()
    {
        try {
            return Schema::hasTable('kecamatan_boundaries');
        } catch (\Exception $e) {
            return false;
        }
    }

    private function fetchBoundaryFromAPI($namaKecamatan, $kecamatanId)
    {
        try {
            $queries = [
                "Kecamatan {$namaKecamatan}, Kota Cirebon, Jawa Barat, Indonesia",
                "{$namaKecamatan}, Cirebon, Jawa Barat, Indonesia",
                "{$namaKecamatan}, Cirebon, Indonesia"
            ];

            foreach ($queries as $query) {
                $response = Http::timeout(10)
                    ->withHeaders([
                        'User-Agent' => 'SIG-PJU-Cirebon/1.0 (sig@cirebon.go.id)'
                    ])
                    ->get('https://nominatim.openstreetmap.org/search', [
                        'q' => $query,
                        'format' => 'json',
                        'polygon_geojson' => 1,
                        'limit' => 1,
                        'addressdetails' => 1
                    ]);

                if ($response->successful()) {
                    $data = $response->json();

                    if (!empty($data) && isset($data[0]['geojson'])) {
                        $geojson = $data[0]['geojson'];

                        if (in_array($geojson['type'], ['Polygon', 'MultiPolygon'])) {
                            $coordinates = $this->convertGeoJSONToLeaflet($geojson);

                            if (!empty($coordinates)) {
                                $this->saveBoundaryToDatabase($kecamatanId, $coordinates, 'openstreetmap');

                                return [
                                    'kecamatan' => $namaKecamatan,
                                    'boundary' => $coordinates,
                                    'color' => $this->getKecamatanColor($kecamatanId),
                                    'type' => 'api',
                                    'source' => 'OpenStreetMap',
                                    'query' => $query
                                ];
                            }
                        }
                    }
                }

                sleep(1);
            }

        } catch (\Exception $e) {
            Log::warning("Failed to fetch boundary from API for {$namaKecamatan}: " . $e->getMessage());
        }

        return null;
    }

    private function convertGeoJSONToLeaflet($geojson)
    {
        $coordinates = [];

        if ($geojson['type'] === 'Polygon') {
            $coords = $geojson['coordinates'][0];
            foreach ($coords as $coord) {
                $coordinates[] = [$coord[1], $coord[0]]; // [lng, lat] -> [lat, lng]
            }
        } elseif ($geojson['type'] === 'MultiPolygon') {
            $largestPolygon = null;
            $maxArea = 0;

            foreach ($geojson['coordinates'] as $polygon) {
                $area = $this->calculatePolygonArea($polygon[0]);
                if ($area > $maxArea) {
                    $maxArea = $area;
                    $largestPolygon = $polygon[0];
                }
            }

            if ($largestPolygon) {
                foreach ($largestPolygon as $coord) {
                    $coordinates[] = [$coord[1], $coord[0]]; // [lng, lat] -> [lat, lng]
                }
            }
        }

        return $coordinates;
    }

    private function calculatePolygonArea($coordinates)
    {
        $area = 0;
        $n = count($coordinates);

        for ($i = 0; $i < $n; $i++) {
            $j = ($i + 1) % $n;
            $area += $coordinates[$i][0] * $coordinates[$j][1];
            $area -= $coordinates[$j][0] * $coordinates[$i][1];
        }

        return abs($area) / 2;
    }

    private function getLocalBoundaryData($kecamatanId, $namaKecamatan)
    {
        $geojsonPath = storage_path("app/boundaries/{$kecamatanId}.geojson");

        if (file_exists($geojsonPath)) {
            try {
                $geojsonContent = file_get_contents($geojsonPath);
                $geojson = json_decode($geojsonContent, true);

                if (isset($geojson['features'][0]['geometry']['coordinates'])) {
                    $coordinates = [];
                    $geometry = $geojson['features'][0]['geometry'];

                    if ($geometry['type'] === 'Polygon') {
                        foreach ($geometry['coordinates'][0] as $coord) {
                            $coordinates[] = [$coord[1], $coord[0]]; // [lng, lat] -> [lat, lng]
                        }

                        return [
                            'kecamatan' => $namaKecamatan,
                            'boundary' => $coordinates,
                            'color' => $this->getKecamatanColor($kecamatanId),
                            'type' => 'local_file'
                        ];
                    }
                }

            } catch (\Exception $e) {
                Log::warning("Failed to read local boundary file for {$kecamatanId}: " . $e->getMessage());
            }
        }

        return null;
    }

    private function generateSmartBoundary($kecamatanId, $namaKecamatan)
    {
        $points = $this->collectPointsForKecamatan($kecamatanId);

        if (count($points) < 3) {
            return null;
        }

        $boundary = $this->createConvexHull($points);

        if (!empty($boundary)) {
            $smoothedBoundary = $this->smoothBoundary($boundary);

            return [
                'kecamatan' => $namaKecamatan,
                'boundary' => $smoothedBoundary,
                'color' => $this->getKecamatanColor($kecamatanId),
                'type' => 'generated_smart',
                'points_used' => count($points)
            ];
        }

        return null;
    }

    private function collectPointsForKecamatan($kecamatanId)
    {
        $points = [];

        $kwhPoints = KwhMeter::where('kode_kecamatan_id', $kecamatanId)
            ->where('status', 'active')
            ->whereNotNull(['latitude', 'longitude'])
            ->where('latitude', '!=', 0)
            ->where('longitude', '!=', 0)
            ->select('latitude', 'longitude')
            ->get();

        foreach ($kwhPoints as $kwh) {
            $points[] = [(float) $kwh->latitude, (float) $kwh->longitude];
        }

        $pjuPoints = Pju::where('kode_kecamatan_id', $kecamatanId)
            ->where('status', 'active')
            ->whereNotNull(['latitude', 'longitude'])
            ->where('latitude', '!=', 0)
            ->where('longitude', '!=', 0)
            ->select('latitude', 'longitude')
            ->get();

        foreach ($pjuPoints as $pju) {
            $points[] = [(float) $pju->latitude, (float) $pju->longitude];
        }

        return $points;
    }

    private function createConvexHull($points)
    {
        $n = count($points);
        if ($n < 3)
            return $points;

        $bottom = 0;
        for ($i = 1; $i < $n; $i++) {
            if (
                $points[$i][0] < $points[$bottom][0] ||
                ($points[$i][0] == $points[$bottom][0] && $points[$i][1] < $points[$bottom][1])
            ) {
                $bottom = $i;
            }
        }

        $temp = $points[0];
        $points[0] = $points[$bottom];
        $points[$bottom] = $temp;

        $p0 = $points[0];
        $sortedPoints = array_slice($points, 1);

        usort($sortedPoints, function ($a, $b) use ($p0) {
            $orientation = $this->orientation($p0, $a, $b);
            if ($orientation == 0) {
                return $this->distSquared($p0, $a) - $this->distSquared($p0, $b);
            }
            return ($orientation == 2) ? -1 : 1;
        });

        array_unshift($sortedPoints, $p0);
        $points = $sortedPoints;

        $hull = [$points[0], $points[1]];

        for ($i = 2; $i < $n; $i++) {
            while (
                count($hull) > 1 &&
                $this->orientation($hull[count($hull) - 2], $hull[count($hull) - 1], $points[$i]) != 2
            ) {
                array_pop($hull);
            }
            $hull[] = $points[$i];
        }

        if (count($hull) > 0) {
            $hull[] = $hull[0];
        }

        return $hull;
    }

    private function orientation($p, $q, $r)
    {
        $val = ($q[1] - $p[1]) * ($r[0] - $q[0]) - ($q[0] - $p[0]) * ($r[1] - $q[1]);
        if ($val == 0)
            return 0; // collinear
        return ($val > 0) ? 1 : 2; // clock or counterclock wise
    }

    private function distSquared($p1, $p2)
    {
        return ($p1[0] - $p2[0]) * ($p1[0] - $p2[0]) + ($p1[1] - $p2[1]) * ($p1[1] - $p2[1]);
    }

    private function smoothBoundary($points)
    {
        if (count($points) < 4)
            return $points;

        $smoothed = [];
        $smoothingFactor = 0.2;

        for ($i = 0; $i < count($points) - 1; $i++) { // -1 karena titik terakhir = titik pertama
            $prev = $points[($i - 1 + count($points) - 1) % (count($points) - 1)];
            $curr = $points[$i];
            $next = $points[($i + 1) % (count($points) - 1)];

            $smoothLat = $curr[0] + $smoothingFactor * (($prev[0] + $next[0]) / 2 - $curr[0]);
            $smoothLng = $curr[1] + $smoothingFactor * (($prev[1] + $next[1]) / 2 - $curr[1]);

            $smoothed[] = [$smoothLat, $smoothLng];
        }

        if (count($smoothed) > 0) {
            $smoothed[] = $smoothed[0];
        }

        return $smoothed;
    }

    private function saveBoundaryToDatabase($kecamatanId, $coordinates, $source)
    {
        try {
            if ($this->hasBoundaryTable() && class_exists('App\Models\KecamatanBoundary')) {
                $boundaryClass = 'App\Models\KecamatanBoundary';
                $boundaryClass::updateOrCreate(
                    ['kode_kecamatan_id' => $kecamatanId],
                    [
                        'boundary_coordinates' => $coordinates,
                        'color' => $this->getKecamatanColor($kecamatanId),
                        'source' => $source,
                        'downloaded_at' => now()
                    ]
                );
            }
        } catch (\Exception $e) {
            Log::warning("Failed to save boundary to database: " . $e->getMessage());
        }
    }

    private function getKecamatanColor($kecamatanId)
    {
        $colors = [
            '#e74c3c',
            '#3498db',
            '#2ecc71',
            '#f39c12',
            '#9b59b6',
            '#e67e22',
            '#1abc9c',
            '#34495e',
            '#f1c40f',
            '#e91e63',
            '#fd79a8',
            '#00b894',
            '#0984e3',
            '#a29bfe',
            '#6c5ce7'
        ];

        $hash = crc32($kecamatanId);
        return $colors[abs($hash) % count($colors)];
    }

    public function getPjuDetail($id)
    {
        try {
            $pju = Pju::with(['kecamatan', 'kwhMeter'])
                ->findOrFail($id);

            $location = $pju->lokasi_pju ?? $pju->uraian ?? 'Lokasi tidak diketahui';

            $detail = [
                'id' => $pju->id,
                'location' => $location,
                'latitude' => (float) $pju->latitude,
                'longitude' => (float) $pju->longitude,
                'kecamatan' => $pju->kecamatan->nama_kecamatan ?? '',
                'status' => $pju->status,
                'kondisi' => $pju->kondisi,
                'data_source' => $pju->data_source,
                'description' => $pju->description,
                'last_maintenance' => $pju->last_maintenance,
            ];

            if ($pju->data_source === 'legacy' && $pju->kwhMeter) {
                $detail['kwh_meter'] = [
                    'id' => $pju->kwhMeter->idpel_kwh,
                    'name' => $pju->kwhMeter->tempat_kwh,
                    'gardu' => $pju->kwhMeter->nama_gardu,
                ];
            }

            if ($pju->data_source === 'new') {
                $detail = array_merge($detail, [
                    'jenis_sarana' => $pju->jenis_sarana,
                    'tahun_pengadaan' => $pju->tahun_pengadaan,
                    'sumber_dana' => $pju->sumber_dana,
                    'nomor_inv' => $pju->nomor_inv,
                    'jenis_tiang' => $pju->f1,
                    'jenis_lampu' => $pju->f10,
                    'ukuran' => $pju->ukuran,
                    'url_foto' => $pju->url_foto,
                ]);
            }

            return response()->json($detail);

        } catch (\Exception $e) {
            Log::error("Error fetching PJU detail {$id}: " . $e->getMessage());
            return response()->json(['error' => 'PJU not found'], 404);
        }
    }

    public function getKwhDetail($id)
    {
        try {
            $kwh = KwhMeter::with(['kecamatan', 'pjus'])
                ->where('idpel_kwh', $id)
                ->firstOrFail();

            $detail = [
                'id' => $kwh->idpel_kwh,
                'name' => $kwh->tempat_kwh,
                'gardu' => $kwh->nama_gardu,
                'latitude' => (float) $kwh->latitude,
                'longitude' => (float) $kwh->longitude,
                'kecamatan' => $kwh->kecamatan->nama_kecamatan ?? '',
                'status' => $kwh->status,
                'description' => $kwh->description,
                'connected_pjus' => $kwh->pjus->map(function ($pju) {
                    return [
                        'id' => $pju->id,
                        'location' => $pju->lokasi_pju ?? $pju->uraian,
                        'status' => $pju->status,
                        'kondisi' => $pju->kondisi,
                    ];
                })
            ];

            return response()->json($detail);

        } catch (\Exception $e) {
            Log::error("Error fetching KWh detail {$id}: " . $e->getMessage());
            return response()->json(['error' => 'KWh Meter not found'], 404);
        }
    }
}
