<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\SuratKeluar;
use App\Models\SuratLaporanDinas;
use App\Models\SuratMasuk;
use App\Models\SuratPerintahTugas;
use App\Models\SuratPerjalananDinas;
use Illuminate\Http\Request;

class PimpinanController extends Controller
{
    public function index()
    {
        $kategoris = Kategori::all();  
        // Mengambil semua data SuratMasuk beserta data kota
        $suratPerjalanan = SuratPerjalananDinas::with(['suratPerintahTugas','kota'])->get();
        $suratKeluars = SuratKeluar::with(['kota', 'kategori'])->get();
        $suratperintahtugas = SuratPerintahTugas::with(['kota', 'staff'])->get();
         $suratmasuks = SuratMasuk::with(['kota','kategori'])->get(); // Eager loading untuk relasi kota
         $laporanSurat = SuratLaporanDinas::with([
            'suratPerjalananDinas.suratPerintahTugas.tujuan', // Relasi berjenjang
        ])->get();
         return view("pimpinan.pimpinan", [
        'title' => 'Pimpinan',
        'suratMasuks' => $suratmasuks, // Meneruskan data ke view
        'kategoris' => $kategoris,
        'suratKeluars' => $suratKeluars,
        'suratPerintahTugas' => $suratperintahtugas,
        'suratPerjalanan' => $suratPerjalanan,
        'laporanSurat' => $laporanSurat,

    ]);
    }
}

