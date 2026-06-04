<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPerjalanan extends Model
{
    use HasFactory;
    protected $fillable = [
        'tanggal_surat',
        'nomor_surat',
        'tujuan_id',
        'tanggal_berangkat',
        'tanggal_kembali',
        'perihal',
        'anggaran',
        'status_izin',
    ];

    public function kota()
    {
        return $this->belongsTo(Kota::class, 'tujuan_id');
    }

    public function staff()
    {
        return $this->belongsToMany(Staff::class, 'surat_perjalanan_staff', 'surat_perjalanan_id', 'staff_id');
    }
}
