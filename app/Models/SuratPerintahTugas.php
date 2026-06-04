<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class SuratPerintahTugas extends Model
{
    use HasFactory;
    protected $table = 'surat_perintah_tugass';

    protected $fillable = [
        'dasar_surat',
        'nomor_surat',
        'tanggal_surat',
        'perihal',
        'tujuan_id',
        'deskripsi',
        'file_surat',
    ];
    public function kota()
    {
        return $this->belongsTo(Kota::class, 'tujuan_id');
    }

    public function staff()
    {
        return $this->belongsToMany(Staff::class, 'staffs_surat_perintah_tugass', 'surat_perintah_tugas_id', 'staff_id');
    }
    public function staffWithNomorSurat()
    {
        return $this->belongsToMany(Staff::class, 'staffs_surat_perintah_tugass', 'surat_perintah_tugas_id', 'staff_id')
                    ->withPivot('nomor_surat');
    }
    public function tujuan()
{
    return $this->belongsTo(Kota::class); // Relasi ke tabel tujuan
}
public function suratPerjalananDinas()
{
    return $this->hasMany(SuratPerjalananDinas::class, 'surat_perintah_tugas_id', 'id');
}


}
