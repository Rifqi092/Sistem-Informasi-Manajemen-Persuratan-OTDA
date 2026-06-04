<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratKeluar extends Model
{
    use HasFactory;
    protected $fillable = [
        'tanggal_keluar',
        'nomor_surat',
        'tanggal_surat',
        'kepada',
        'perihal',
        'kota_id', 
        'file_surat',
        'kategori_id',
    ];
   
    public function kota()
{
    return $this->belongsTo(Kota::class);
}
public function kategori()
    {
        return $this->belongsTo(Kategori::class);
    }
}
