<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Kota extends Model
{
    use HasFactory;
    protected $fillable = [
        'nama'
      
    ];
    public function suratPerjalanan()
    {
        return $this->hasMany(SuratPerjalanan::class, 'kota_id');
    }
    public function suratKeluar()
{
    return $this->hasMany(SuratKeluar::class);
}
    
}
