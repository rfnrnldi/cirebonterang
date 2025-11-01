<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KecamatanBoundary extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_kecamatan_id',
        'boundary_coordinates',
        'color',
        'source',
        'source_query',
        'importance',
        'metadata',
        'downloaded_at'
    ];

    protected $casts = [
        'boundary_coordinates' => 'array',
        'metadata' => 'array',
        'importance' => 'decimal:2',
        'downloaded_at' => 'datetime'
    ];

    // Relationship dengan Kecamatan
    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kode_kecamatan_id', 'kode_kecamatan');
    }

    // Scope untuk filter berdasarkan source
    public function scopeBySource($query, $source)
    {
        return $query->where('source', $source);
    }

    // Scope untuk data yang baru di-download
    public function scopeRecentlyDownloaded($query, $hours = 24)
    {
        return $query->where('downloaded_at', '>=', now()->subHours($hours));
    }

    // Accessor untuk mendapatkan jumlah titik boundary
    public function getPointCountAttribute()
    {
        return $this->boundary_coordinates ? count($this->boundary_coordinates) : 0;
    }

    // Method untuk mengecek apakah boundary valid
    public function isValidBoundary()
    {
        if (!$this->boundary_coordinates || !is_array($this->boundary_coordinates)) {
            return false;
        }

        // Minimal 3 titik untuk membentuk polygon
        if (count($this->boundary_coordinates) < 3) {
            return false;
        }

        // Cek apakah polygon tertutup (titik pertama = titik terakhir)
        $first = $this->boundary_coordinates[0];
        $last = end($this->boundary_coordinates);

        return ($first[0] == $last[0] && $first[1] == $last[1]);
    }

    // Method untuk menghitung area boundary (aproximasi)
    public function calculateArea()
    {
        if (!$this->isValidBoundary()) {
            return 0;
        }

        $coordinates = $this->boundary_coordinates;
        $area = 0;
        $n = count($coordinates) - 1; // -1 karena titik terakhir = titik pertama

        for ($i = 0; $i < $n; $i++) {
            $j = ($i + 1) % $n;
            $area += $coordinates[$i][0] * $coordinates[$j][1];
            $area -= $coordinates[$j][0] * $coordinates[$i][1];
        }

        return abs($area) / 2;
    }

    // Method untuk mendapatkan center point dari boundary
    public function getCenterPoint()
    {
        if (!$this->boundary_coordinates || count($this->boundary_coordinates) < 3) {
            return null;
        }

        $latSum = 0;
        $lngSum = 0;
        $count = count($this->boundary_coordinates) - 1; // -1 karena titik terakhir = titik pertama

        for ($i = 0; $i < $count; $i++) {
            $latSum += $this->boundary_coordinates[$i][0];
            $lngSum += $this->boundary_coordinates[$i][1];
        }

        return [
            'latitude' => $latSum / $count,
            'longitude' => $lngSum / $count
        ];
    }

    // Method untuk mendapatkan bounding box
    public function getBoundingBox()
    {
        if (!$this->boundary_coordinates || count($this->boundary_coordinates) < 3) {
            return null;
        }

        $lats = array_column($this->boundary_coordinates, 0);
        $lngs = array_column($this->boundary_coordinates, 1);

        return [
            'north' => max($lats),
            'south' => min($lats),
            'east' => max($lngs),
            'west' => min($lngs)
        ];
    }

    // Static method untuk membuat boundary dari GeoJSON
    public static function createFromGeoJSON($kecamatanId, $geoJson, $source = 'import')
    {
        if (!isset($geoJson['coordinates'])) {
            return null;
        }

        $coordinates = [];

        if ($geoJson['type'] === 'Polygon') {
            // Single polygon
            foreach ($geoJson['coordinates'][0] as $coord) {
                $coordinates[] = [$coord[1], $coord[0]]; // [lng, lat] -> [lat, lng]
            }
        } elseif ($geoJson['type'] === 'MultiPolygon') {
            // Multi polygon - ambil yang terbesar
            $largestPolygon = null;
            $maxArea = 0;

            foreach ($geoJson['coordinates'] as $polygon) {
                $area = self::calculatePolygonArea($polygon[0]);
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

        if (empty($coordinates)) {
            return null;
        }

        return self::updateOrCreate(
            ['kode_kecamatan_id' => $kecamatanId],
            [
                'boundary_coordinates' => $coordinates,
                'color' => self::generateColor($kecamatanId),
                'source' => $source,
                'downloaded_at' => now()
            ]
        );
    }

    // Helper method untuk menghitung area polygon
    private static function calculatePolygonArea($coordinates)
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

    // Helper method untuk generate warna
    private static function generateColor($kecamatanId)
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
            '#e91e63'
        ];

        $hash = crc32($kecamatanId);
        return $colors[abs($hash) % count($colors)];
    }
}
