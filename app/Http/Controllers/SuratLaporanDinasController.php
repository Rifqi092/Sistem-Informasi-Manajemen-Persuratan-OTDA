<?php

namespace App\Http\Controllers;

use App\Models\SuratLaporanDinas;
use App\Models\SuratPerjalananDinas;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratLaporanDinasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Ambil data laporan surat perjalanan dinas beserta relasi ke surat perjalanan dinas dan surat perintah tugas
        $laporanSurat = SuratLaporanDinas::with([
            'suratPerjalananDinas.suratPerintahTugas.tujuan', // Relasi berjenjang
        ])->get();
    
        // Kirim data ke view beserta title
        return view('laporanperjalanandinas.laporanperjalanan', [
            'title' => 'Surat Laporan Perjalanan Dinas',
            'laporanSurat' => $laporanSurat,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Ambil semua data Surat Perjalanan Dinas yang belum memiliki laporan
        $suratPerjalananDinas = SuratPerjalananDinas::whereDoesntHave('laporanDinas')->get();
    
        // Kirim data ke view
        return view('laporanperjalanandinas.tambah', [
            'title' => 'Tambah Laporan Surat Perjalanan Dinas',
            'suratPerjalananDinas' => $suratPerjalananDinas,
        ]);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
{
    // Validasi input
    $request->validate([
        'surat_perjalanan_dinas_id' => 'required|exists:surat_perjalanan_dinass,id',
        'output' => 'required|string',
        'outcome' => 'required|string',
        'tanggal_surat' => 'required|date', // Validasi tanggal surat
        'gambar.*' => 'required|image|mimes:jpeg,png,jpg|max:3072', // Validasi untuk tiap gambar (3MB)
        'file_surat' => 'required|mimes:pdf|max:10240', // Validasi file surat (10MB, hanya PDF)
    ]);

    // Upload gambar
    $gambarPaths = [];
    if ($request->hasFile('gambar')) {
        foreach ($request->file('gambar') as $gambar) {
            $path = $gambar->store('laporan/gambar', 'public'); // Simpan gambar di storage
            $gambarPaths[] = $path;
        }
    }

    // Upload file surat
    $fileSuratPath = $request->file('file_surat')->store('laporan/file_surat', 'public');

    // Simpan laporan ke database
    SuratLaporanDinas::create([
        'surat_perjalanan_dinas_id' => $request->surat_perjalanan_dinas_id,
        'output' => $request->output,
        'outcome' => $request->outcome,
        'tanggal_surat' => $request->tanggal_surat, // Simpan tanggal surat
        'gambar' => json_encode($gambarPaths), // Simpan sebagai JSON
        'file_surat' => $fileSuratPath,
    ]);

    return redirect()->route('laporansurat.index')->with('success', 'Laporan berhasil ditambahkan!');
}

    

    /**
     * Display the specified resource.
     */
    public function show(SuratLaporanDinas $laporansurat)
    {
        // Eager load semua relasi yang diperlukan
        $laporansurat->load(
            'suratPerjalananDinas.suratPerintahTugas.staff', // Relasi ke staff dari surat perintah tugas
            'suratPerjalananDinas.suratPerintahTugas.tujuan', // Relasi ke tujuan dari surat perintah tugas
            'suratPerjalananDinas.kota' // Relasi ke tempat berangkat
        );
    
        // Tampilkan view detail laporan
        return view('laporanperjalanandinas.detail', [
            'title' => 'Detail Laporan Surat Perjalanan Dinas',
            'laporan' => $laporansurat,
        ]);
    }
    

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuratLaporanDinas $laporansurat)
    {
        // Load relasi yang diperlukan
        $laporansurat->load('suratPerjalananDinas.suratPerintahTugas', 'suratPerjalananDinas.kota');
    
        return view('laporanperjalanandinas.edit', [
            'title' => 'Edit Laporan Surat Perjalanan Dinas',
            'laporan' => $laporansurat,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratLaporanDinas $laporansurat)
    {
        // Validasi input
        $request->validate([
            'output' => 'required|string',
            'outcome' => 'required|string',
            'tanggal_surat' => 'required|date',
            'gambar.*' => 'nullable|image|mimes:jpeg,png,jpg|max:3072', // Gambar opsional, max 3MB
            'file_surat' => 'nullable|mimes:pdf|max:10240', // File surat opsional, max 10MB
        ]);
    
        // Cek apakah ada gambar baru diupload
        if ($request->hasFile('gambar')) {
            // Hapus semua gambar lama jika ada gambar baru
            if ($laporansurat->gambar) {
                $gambarLama = json_decode($laporansurat->gambar, true);
                if ($gambarLama) {
                    foreach ($gambarLama as $gambar) {
                        Storage::disk('public')->delete($gambar);
                    }
                }
            }
    
            // Simpan gambar baru
            $gambarPaths = [];
            foreach ($request->file('gambar') as $gambar) {
                $path = $gambar->store('laporan/gambar', 'public');
                $gambarPaths[] = $path;
            }
    
            // Update gambar baru ke database
            $laporansurat->gambar = json_encode($gambarPaths);
        }
    
        // Proses file surat
        if ($request->hasFile('file_surat')) {
            // Hapus file surat lama jika ada
            if ($laporansurat->file_surat) {
                Storage::disk('public')->delete($laporansurat->file_surat);
            }
    
            // Simpan file surat baru
            $fileSuratPath = $request->file('file_surat')->store('laporan/file_surat', 'public');
            $laporansurat->file_surat = $fileSuratPath;
        }
    
        // Update data lainnya
        $laporansurat->output = $request->output;
        $laporansurat->outcome = $request->outcome;
        $laporansurat->tanggal_surat = $request->tanggal_surat;
        $laporansurat->save();
    
        return redirect()->route('laporansurat.index')->with('success', 'Laporan berhasil diperbarui!');
    }
    

    
    
    

    

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuratLaporanDinas $laporansurat)
{
    // Hapus semua gambar terkait
    $gambarLama = $laporansurat->gambar ? json_decode($laporansurat->gambar, true) : [];
    if (!empty($gambarLama)) {
        foreach ($gambarLama as $gambar) {
            if (Storage::disk('public')->exists($gambar)) {
                Storage::disk('public')->delete($gambar);
            }
        }
    }

    // Hapus file surat terkait
    if ($laporansurat->file_surat && Storage::disk('public')->exists($laporansurat->file_surat)) {
        Storage::disk('public')->delete($laporansurat->file_surat);
    }

    // Hapus data laporan dari database
    $laporansurat->delete();

    // Redirect dengan pesan sukses
    return redirect()->route('laporansurat.index')->with('success', 'Laporan berhasil dihapus!');
}

public function print(Request $request)
{
    // Query untuk data Surat Laporan Perjalanan Dinas
    $laporanSurat = SuratLaporanDinas::query()->with(['suratPerjalananDinas.suratPerintahTugas', 'suratPerjalananDinas.kota']);
    
    $keterangan = "Semua";
    
    // Filter berdasarkan bulan jika ada
    if ($request->bulan_surat != null) {
        $bulan = substr($request->bulan_surat, 5);
        $tahun = substr($request->bulan_surat, 0, 4);
        $laporanSurat->whereMonth('tanggal_surat', $bulan)->whereYear('tanggal_surat', $tahun);
        $keterangan = Carbon::createFromFormat('Y-m', $request->bulan_surat)->translatedFormat('F Y');
    }

    $data = $laporanSurat->get();

    // Load kop surat
    $pathkop = public_path('kop.png');
    $kop = file_get_contents($pathkop);
    $kop64 = 'data:image/png;base64,' . base64_encode($kop);

    // Dompdf setup
    $dompdf = new Dompdf();
    $dompdf->setPaper('A4', 'landscape');

    // Load view untuk laporan
    $dompdf->loadHtml(view('laporanperjalanandinas.laporan', [
        'data' => $data,
        'kop' => $kop64,
        'bulan' => $keterangan
    ]));

    $dompdf->render();

    // Stream PDF
    $dompdf->stream('laporan-surat-perjalanan-dinas.pdf', ['Attachment' => false]);
}


}
