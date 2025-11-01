<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;
use Illuminate\Database\Eloquent\SoftDeletes;

class Perbaikan extends Model
{
    use HasFactory, SoftDeletes;

    protected $table = 'perbaikan';

    protected $fillable = [
        'tanggal',
        'nama_teknisi',
        'km_awal',
        'km_akhir',
        'lokasi',
        'deskripsi'
    ];

    protected $casts = [
        'tanggal' => 'date',
        'km_awal' => 'decimal:2',
        'km_akhir' => 'decimal:2',
        'created_at' => 'datetime',
        'updated_at' => 'datetime',
    ];

    protected $dates = [
        'tanggal',
        'deleted_at'
    ];

    // Accessor untuk total kilometer
    public function getTotalKmAttribute()
    {
        if ($this->km_awal && $this->km_akhir) {
            return $this->km_akhir - $this->km_awal;
        }
        return 0;
    }

    // Scope untuk filter berdasarkan tanggal
    public function scopeByDateRange($query, $startDate, $endDate)
    {
        return $query->whereBetween('tanggal', [$startDate, $endDate]);
    }

    // Scope untuk filter berdasarkan teknisi
    public function scopeByTeknisi($query, $teknisi)
    {
        return $query->where('nama_teknisi', 'like', '%' . $teknisi . '%');
    }
}
