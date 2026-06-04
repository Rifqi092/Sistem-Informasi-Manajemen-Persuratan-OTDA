<?php

namespace App\Http\Controllers;

use App\Models\SuratKeluar;
use App\Models\Kota;
use App\Models\Kategori;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;
use PhpOffice\PhpWord\TemplateProcessor;
use Illuminate\Support\Facades\Log;


class SuratKeluarController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index(Request $request)
    {
      
        $kategoris = Kategori::all();      
        // Mengambil semua data SuratKeluar beserta data kota dan kategori
               $suratKeluars = SuratKeluar::with(['kota', 'kategori'])->get(); // Eager loading untuk relasi kota dan kategori
               return view("suratkeluar.suratkeluar", [
                   'title' => 'Surat Keluar',
                   'suratKeluars' => $suratKeluars,
                   'kategoris' => $kategoris,
                    // Meneruskan data ke view
               ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kotas = Kota::all(); // Ambil semua kota dari database
        $kategoris = Kategori::all(); // Ambil semua kategori dari database
        return view('suratkeluar.tambah', [
            'title' => 'Tambah Surat Keluar',
            'kotas' => $kotas, // Kirim data kota ke view
            'kategoris' => $kategoris, // Kirim data kategori ke view
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255|unique:surat_keluars',
            'tanggal_keluar' => 'required|date',
            'tanggal_surat' => 'required|date',
            'kepada' => 'required|string|max:255',
            'perihal' => 'required|string',
            'file_surat' => 'required|file|mimes:pdf|max:10240',
            'kota_id' => 'required|exists:kotas,id', // Validasi untuk kota_id
            'kategori_id' => 'required|exists:kategoris,id', // Validasi untuk kategori_id
        ], [
            'file_surat.required' => 'File surat wajib diunggah.',
            'file_surat.mimes' => 'File surat harus dalam format PDF.',
            'file_surat.max' => 'Ukuran file surat tidak boleh lebih dari 10 MB.',
            'kota_id.required' => 'Kota harus dipilih.',
            'kota_id.exists' => 'Kota yang dipilih tidak valid.',
            'kategori_id.required' => 'Kategori harus dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'nomor_surat.unique' => 'Nomor surat ini sudah digunakan. Gunakan nomor surat yang lain.',
        ]);

        $filePath = $request->file('file_surat')->store('surat_keluars', 'public');
        SuratKeluar::create([
            'tanggal_keluar' => $validated['tanggal_keluar'],
            'nomor_surat' => $validated['nomor_surat'],
            'tanggal_surat' => $validated['tanggal_surat'],
            'kepada' => $validated['kepada'],
            'perihal' => $validated['perihal'],
            'file_surat' => $filePath, // Menyimpan path file
            'kota_id' => $validated['kota_id'], // Menyimpan kota_id
            'kategori_id' => $validated['kategori_id'], // Menyimpan kategori_id
        ]);

        return redirect()->route('suratkeluar.index')->with('success', 'Surat Keluar berhasil ditambahkan!');
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuratKeluar $suratkeluar)
    {
        $kotas = Kota::all();
        $kategoris = Kategori::all();
        return view('suratkeluar.edit', [
            'title' => 'Edit Surat Keluar',
            'surat' => $suratkeluar,
            'kotas' => $kotas, // Kirim data kota ke view
            'kategoris' => $kategoris, // Kirim data kategori ke view
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratKeluar $suratkeluar)
    {
        // Validasi input
        $validated = $request->validate([
            'tanggal_keluar' => 'required|date',
            'nomor_surat' => 'required|string|max:255|unique:surat_keluars,nomor_surat,' . $suratkeluar->id,
            'tanggal_surat' => 'required|date',
            'kepada' => 'required|string|max:255',
            'perihal' => 'required|string',
            'file_surat' => 'nullable|file|mimes:pdf|max:10240',
            'kota_id' => 'required|exists:kotas,id', // Validasi untuk kota_id
            'kategori_id' => 'required|exists:kategoris,id', // Validasi untuk kategori_id
        ], [
            'file_surat.required' => 'File surat wajib diunggah.',
            'file_surat.mimes' => 'File surat harus dalam format PDF.',
            'file_surat.max' => 'Ukuran file surat tidak boleh lebih dari 10 MB.',
            'kota_id.required' => 'Kota harus dipilih.',
            'kota_id.exists' => 'Kota yang dipilih tidak valid.',
            'kategori_id.required' => 'Kategori harus dipilih.',
            'kategori_id.exists' => 'Kategori yang dipilih tidak valid.',
            'nomor_surat.unique' => 'Nomor surat ini sudah digunakan. Gunakan nomor surat yang lain.',
        ]);

        // Jika ada file yang diupload
        if ($request->hasFile('file_surat') && $request->file('file_surat')->isValid()) {
            // Hapus file lama jika ada
            if ($suratkeluar->file_surat && Storage::exists('public/' . $suratkeluar->file_surat)) {
                Storage::delete('public/' . $suratkeluar->file_surat);
            }

            // Simpan file baru
            $validated['file_surat'] = $request->file('file_surat')->store('surat_keluars', 'public');
        }

        // Update data di database
        $suratkeluar->update($validated);

        return redirect()->route('suratkeluar.index')->with('success', 'Surat Keluar berhasil diperbarui!');
    }

    /**
     * Cetak amplop berdasarkan ID surat keluar.
     */
    public function cetakAmplop($id)
    {
        // Ambil data surat keluar berdasarkan ID
        $suratKeluar = SuratKeluar::with(['kota', 'kategori'])->findOrFail($id);

        // Ambil data yang diperlukan
        $tanggalKeluar = Carbon::parse($suratKeluar->tanggal_keluar);
        $kota = $suratKeluar->kota->nama;
        $kategori = $suratKeluar->kategori ? $suratKeluar->kategori->nama_kategori : 'Tidak Diketahui';
        $nomorSurat = $suratKeluar->nomor_surat;
        $kepada = $suratKeluar->kepada;

        // Path ke template
        $templatePath = public_path('storage/template.docx');

        // Cek apakah file ada
        if (!file_exists($templatePath)) {
            return response()->json(['error' => 'File template tidak ditemukan: ' . $templatePath], 404);
        }

        // Buat instance TemplateProcessor dari template
        $templateProcessor = new TemplateProcessor($templatePath);

        // Ganti placeholder dengan data
        $templateProcessor->setValue('nomor_surat', $nomorSurat);
        $templateProcessor->setValue('kota', $kota);
        $templateProcessor->setValue('kategori', $kategori);
        $templateProcessor->setValue('tanggal_keluar', $tanggalKeluar->format('d-m-Y'));
        $templateProcessor->setValue('kepada', $kepada);

        // Simpan file DOCX
        $fileName = 'amplop_' . time() . '.docx';
        $filePath = public_path($fileName);
        $templateProcessor->saveAs($filePath);

        // Kembalikan file untuk diunduh
        return response()->download($filePath)->deleteFileAfterSend(true);
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuratKeluar $suratkeluar)
    {
        if ($suratkeluar->file_surat && Storage::exists('public/' . $suratkeluar->file_surat)) {
            Storage::delete('public/' . $suratkeluar->file_surat);
        }

        $suratkeluar->delete();

        return redirect()->route('suratkeluar.index')->with('success', 'Surat Keluar berhasil dihapus!');
    }
    public function print(Request $request,){
        $suratKeluars = SuratKeluar::query()->with('kategori');

        $keterangan = 'Semua';
        $kategori = 'Semua Kategori';

        if($request->kategori != null ){
            $suratKeluars->where('kategori_id',$request->kategori);
            $kategori = 'Kategori '. Kategori::find($request->kategori)->nama_kategori;

        }
        if($request->bulan_surat != null){
            $bulan=substr($request->bulan_surat,5);
            $tahun=substr($request->bulan_surat,0,4);
            $suratKeluars->whereMonth('tanggal_keluar',$bulan)->whereYear('tanggal_keluar',$tahun);
        }
        if($request->kategori != null || $request->bulan_surat != null ){
            if($request->kategori != null && $request->bulan_surat == null){
                $keterangan = $kategori;
            }elseif($request->kategori == null && $request->bulan_surat != null){
                $keterangan = 'Bulan '.Carbon::createFromFormat('Y-m', $request->bulan_surat)->translatedFormat('F Y');
            }else{
                $keterangan = 'Bulan '.Carbon::createFromFormat('Y-m', $request->bulan_surat)->translatedFormat('F Y').' '.$kategori;          
              }
            
        }
        $data=$suratKeluars->get();

        $pathkop = public_path('kop.png');
        $kop = file_get_contents($pathkop);
        $kop64 = 'data:image/png;base64,'.  base64_encode($kop); 
        $formattedDate = 
        $dompdf = new Dompdf();
        $dompdf->setPaper('A4','landscape');
        $dompdf->loadHtml(view('suratkeluar.laporan',[
            'data' => $data,
            'kop' => $kop64,
            'keterangan' =>$keterangan
        ]));
        $dompdf->render();
        $dompdf->stream('documen.pdf',['Attachment'=>false]);



    }
    
}
