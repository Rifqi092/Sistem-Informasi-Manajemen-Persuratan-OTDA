<?php

namespace App\Models;

use Illuminate\Database\Eloquent\Factories\HasFactory;
use Illuminate\Database\Eloquent\Model;

class Reservasi extends Model
{
    use HasFactory;
    protected $fillable = ['bagian_id', 'perihal_rapat', 'tanggal'];
    public function bagian()
    {
        return $this->belongsTo(Bagian::class);
    }
}
