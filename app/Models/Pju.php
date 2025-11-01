<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Pju extends Model
{
    use HasFactory;

    protected $fillable = [
        'lokasi_pju',
        'latitude',
        'longitude',
        'kode_kecamatan_id',
        'idpel_kwh_id',
        'status',
        'kondisi',
        'description',
        'last_maintenance',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
        'last_maintenance' => 'date',
    ];

    // Relasi ke Kecamatan
    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kode_kecamatan_id', 'kode_kecamatan');
    }

    // Relasi ke KWh Meter
    public function kwhMeter()
    {
        return $this->belongsTo(KwhMeter::class, 'idpel_kwh_id', 'idpel_kwh');
    }

    // Scope untuk status aktif
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope untuk kondisi baik
    public function scopeBaik($query)
    {
        return $query->where('kondisi', 'baik');
    }

    // Scope untuk area tertentu
    public function scopeInKecamatan($query, $kodeKecamatan)
    {
        return $query->where('kode_kecamatan_id', $kodeKecamatan);
    }

    // Scope untuk filter berdasarkan kelurahan melalui KWh meter
    public function scopeInKelurahan($query, $kodeKelurahan)
    {
        return $query->whereHas('kwhMeter', function ($q) use ($kodeKelurahan) {
            $q->where('kode_kelurahan_id', $kodeKelurahan);
        });
    }

    // Accessor untuk nama lokasi yang lebih readable
    public function getLocationAttribute()
    {
        return $this->lokasi_pju;
    }

    // Accessor untuk mendapatkan nama kecamatan
    public function getKecamatanNameAttribute()
    {
        return $this->kecamatan ? $this->kecamatan->nama_kecamatan : 'N/A';
    }

    // Accessor untuk mendapatkan nama kelurahan melalui KWh meter
    public function getKelurahanNameAttribute()
    {
        return $this->kwhMeter && $this->kwhMeter->kelurahan
            ? $this->kwhMeter->kelurahan->nama_kelurahan
            : 'N/A';
    }

    // Accessor untuk cek apakah PJU terhubung ke KWh meter
    public function getHasKwhConnectionAttribute()
    {
        return !is_null($this->idpel_kwh_id) && $this->kwhMeter !== null;
    }
}
