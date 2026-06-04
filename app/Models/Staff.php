<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Staff extends Model
{
    use HasFactory;
  
    protected $fillable = ['nama', 'email', 'nomor_hp', 'jabatan', 'nip', 'bagian_id'];
    protected $table = 'staffs';
    
    public function suratPerintahTugas()
    {
        return $this->belongsToMany(SuratPerintahTugas::class, 'staffs_surat_perintah_tugass', 'staff_id', 'surat_perintah_tugas_id');
    }
    public function suratPerintahTugasWithN()
{
    return $this->belongsToMany(SuratPerintahTugas::class, 'staffs_surat_perintah_tugass', 'staff_id', 'surat_perintah_tugas_id')
    ->withPivot('nomor_surat');
}
public function bagian()
{
    return $this->belongsTo(Bagian::class);
}
}
