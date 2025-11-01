<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class KwhMeter extends Model
{
    use HasFactory;

    protected $fillable = [
        'idpel_kwh',
        'tempat_kwh',
        'nama_gardu',
        'latitude',
        'longitude',
        'kode_kecamatan_id',
        'kode_kelurahan_id', // Pastikan ini masih ada di KWh table
        'status',
        'description',
    ];

    protected $casts = [
        'latitude' => 'decimal:8',
        'longitude' => 'decimal:8',
    ];

    // Relasi ke Kecamatan
    public function kecamatan()
    {
        return $this->belongsTo(Kecamatan::class, 'kode_kecamatan_id', 'kode_kecamatan');
    }

    // Relasi ke Kelurahan - PENTING: Pastikan ini benar
    public function kelurahan()
    {
        return $this->belongsTo(Kelurahan::class, 'kode_kelurahan_id', 'kode_kelurahan');
    }

    // Relasi ke PJU (one-to-many)
    public function pjus()
    {
        return $this->hasMany(Pju::class, 'idpel_kwh_id', 'idpel_kwh');
    }

    // Scope untuk status aktif
    public function scopeActive($query)
    {
        return $query->where('status', 'active');
    }

    // Scope untuk area tertentu
    public function scopeInKecamatan($query, $kodeKecamatan)
    {
        return $query->where('kode_kecamatan_id', $kodeKecamatan);
    }

    public function scopeInKelurahan($query, $kodeKelurahan)
    {
        return $query->where('kode_kelurahan_id', $kodeKelurahan);
    }

    // Accessor untuk nama yang lebih readable
    public function getNameAttribute()
    {
        return $this->tempat_kwh;
    }
}
