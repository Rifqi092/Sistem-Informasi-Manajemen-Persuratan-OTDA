<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPerjalananDinas extends Model
{
    use HasFactory;
    
    protected $table = 'surat_perjalanan_dinass';
    protected $fillable = [
        'surat_perintah_tugas_id',
        'nomor_surat',
        'lama_berangkat',
        'tanggal_pergi',
        'tanggal_pulang',
        'tempat_berangkat_id',
        'pembebanan_anggaran',
        'tanggal_surat',
        'anggaran',
        'file_kwitansi',
        'file_surat',
    ];

    // Relasi ke SuratPerintahTugas
    public function suratPerintahTugas()
    {
        return $this->belongsTo(SuratPerintahTugas::class);
    }

    // Relasi ke Staff
    public function staff()
    {
        return $this->belongsTo(Staff::class);
    }

    // Relasi ke Kota
    public function tujuan()
    {
        return $this->belongsTo(Kota::class);
    }
    public function suratPerjalananDinas()
{
    return $this->hasMany(SuratPerjalananDinas::class);
}
public function kota()
{
    return $this->belongsTo(Kota::class, 'tempat_berangkat_id');
}
public function laporanDinas()
{
    return $this->hasOne(SuratLaporanDinas::class);
}
}
