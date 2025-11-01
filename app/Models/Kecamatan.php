<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kecamatan extends Model
{
    use HasFactory;

    protected $fillable = [
        'kode_kecamatan',
        'nama_kecamatan'
    ];

    // Relasi dengan PJU
    public function pjus()
    {
        return $this->hasMany(Pju::class, 'kode_kecamatan_id', 'kode_kecamatan');
    }

    // Relasi dengan KWh Meter
    public function kwhMeters()
    {
        return $this->hasMany(KwhMeter::class, 'kode_kecamatan_id', 'kode_kecamatan');
    }

    // Relasi dengan Boundary Kecamatan
    public function boundary()
    {
        return $this->hasOne(KecamatanBoundary::class, 'kode_kecamatan_id', 'kode_kecamatan');
    }

    // Scope untuk kecamatan yang memiliki data
    public function scopeWithData($query)
    {
        return $query->whereHas('pjus')
            ->orWhereHas('kwhMeters');
    }

    // Scope untuk kecamatan yang memiliki boundary
    public function scopeWithBoundary($query)
    {
        return $query->whereHas('boundary');
    }

    // Accessor untuk total fasilitas
    public function getTotalFasilitasAttribute()
    {
        return $this->pjus_count + $this->kwh_meters_count;
    }

    // Method untuk mendapatkan statistik kecamatan
    public function getStatistik()
    {
        return [
            'kode' => $this->kode_kecamatan,
            'nama' => $this->nama_kecamatan,
            'total_pju' => $this->pjus()->count(),
            'total_kwh' => $this->kwhMeters()->count(),
            'pju_aktif' => $this->pjus()->where('status', 'active')->count(),
            'kwh_aktif' => $this->kwhMeters()->where('status', 'active')->count(),
            'pju_baik' => $this->pjus()->where('kondisi', 'baik')->count(),
            'pju_rusak' => $this->pjus()->where('kondisi', 'rusak')->count(),
            'has_boundary' => $this->boundary ? true : false,
            'boundary_source' => $this->boundary->source ?? null
        ];
    }

    // Method untuk mendapatkan center point dari semua fasilitas
    public function getCenterPoint()
    {
        $allPoints = [];

        // Ambil koordinat dari PJU
        $pjuPoints = $this->pjus()
            ->whereNotNull(['latitude', 'longitude'])
            ->where('latitude', '!=', 0)
            ->where('longitude', '!=', 0)
            ->select('latitude', 'longitude')
            ->get();

        foreach ($pjuPoints as $pju) {
            $allPoints[] = [(float) $pju->latitude, (float) $pju->longitude];
        }

        // Ambil koordinat dari KWh
        $kwhPoints = $this->kwhMeters()
            ->whereNotNull(['latitude', 'longitude'])
            ->where('latitude', '!=', 0)
            ->where('longitude', '!=', 0)
            ->select('latitude', 'longitude')
            ->get();

        foreach ($kwhPoints as $kwh) {
            $allPoints[] = [(float) $kwh->latitude, (float) $kwh->longitude];
        }

        if (empty($allPoints)) {
            return null;
        }

        $latSum = 0;
        $lngSum = 0;
        $count = count($allPoints);

        foreach ($allPoints as $point) {
            $latSum += $point[0];
            $lngSum += $point[1];
        }

        return [
            'latitude' => $latSum / $count,
            'longitude' => $lngSum / $count,
            'total_points' => $count
        ];
    }

    // Method untuk mendapatkan area coverage
    public function getAreaCoverage()
    {
        if ($this->boundary) {
            return [
                'area' => $this->boundary->calculateArea(),
                'center' => $this->boundary->getCenterPoint(),
                'bounding_box' => $this->boundary->getBoundingBox(),
                'source' => 'boundary'
            ];
        }

        // Fallback ke center point dari fasilitas
        $center = $this->getCenterPoint();
        if ($center) {
            return [
                'center' => $center,
                'source' => 'facilities'
            ];
        }

        return null;
    }

    // Method untuk cek apakah kecamatan memiliki data lengkap
    public function hasCompleteData()
    {
        return $this->pjus()->count() > 0 ||
            $this->kwhMeters()->count() > 0;
    }

    // Method untuk export data kecamatan ke array
    public function toMapArray()
    {
        return [
            'kode' => $this->kode_kecamatan,
            'nama' => $this->nama_kecamatan,
            'statistik' => $this->getStatistik(),
            'center' => $this->getCenterPoint(),
            'boundary' => $this->boundary ? [
                'coordinates' => $this->boundary->boundary_coordinates,
                'color' => $this->boundary->color,
                'source' => $this->boundary->source
            ] : null
        ];
    }
}
