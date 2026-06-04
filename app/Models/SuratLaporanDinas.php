<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratLaporanDinas extends Model
{
    use HasFactory;

    protected $table = 'surat_laporan_dinass';
    protected $fillable = [
        'surat_perjalanan_dinas_id',
        'output',
        'outcome',
        'tanggal_surat',
        'gambar',
        'file_surat',
    ];

    public function suratPerjalananDinas()
    {
        return $this->belongsTo(SuratPerjalananDinas::class);
    }
}
