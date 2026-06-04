<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use App\Models\SuratMasuk;
use App\Models\Kota;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Log;
use Illuminate\Support\Facades\Storage;
use Carbon\Carbon;
use Dompdf\Dompdf;

class SuratMasukController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kategoris = Kategori::all();  
        // Mengambil semua data SuratMasuk beserta data kota
         $suratmasuks = SuratMasuk::with(['kota','kategori'])->get(); // Eager loading untuk relasi kota
         return view("suratmasuk.suratmasuk", [
        'title' => 'Surat Masuk',
        'suratMasuks' => $suratmasuks, // Meneruskan data ke view
        'kategoris' => $kategoris,
    ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kategoris = Kategori::all();
        $kotas = Kota::all(); // Ambil semua kota dari database
        return view('suratmasuk.tambah', [
            'title' => 'Tambah Surat Masuk',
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
            'nomor_surat' => 'required|string|max:255|unique:surat_masuks,nomor_surat', // Nomor surat harus unik,
            'tanggal_masuk' => 'required|date',
            'tanggal_surat' => 'required|date',
            'pengirim' => 'required|string|max:255',
            'perihal' => 'required|string',
            'file_surat' => 'required|file|mimes:pdf|max:10240',
            'kota_id' => 'required|exists:kotas,id', // Validasi untuk kota_id
            'kategori_id' => 'required|exists:kategoris,id',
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

        $filePath = $request->file('file_surat')->store('surat_masuks', 'public');
        SuratMasuk::create([
            'tanggal_masuk' => $validated['tanggal_masuk'],
            'nomor_surat' => $validated['nomor_surat'],
            'tanggal_surat' => $validated['tanggal_surat'],
            'pengirim' => $validated['pengirim'],
            'perihal' => $validated['perihal'],
            'file_surat' => $filePath, // Menyimpan path file
            'kota_id' => $validated['kota_id'], // Menyimpan kota_id
            'kategori_id' => $validated['kategori_id'], // Menyimpan kategori_id
        ]);

        return redirect()->route('suratmasuk.index')->with('success', 'Surat Masuk berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(SuratMasuk $suratMasuk)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuratMasuk $suratmasuk)
    {
        $kotas = Kota::all();
        $kategoris = Kategori::all();
        return view('suratmasuk.edit', [
            'title' => 'Edit Surat Masuk',
            'surat' =>  $suratmasuk,
            'kotas' => $kotas, // Kirim data kota ke view
            'kategoris' => $kategoris,
        ]);
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratMasuk $suratmasuk)
{
    // Validasi input
    $validated = $request->validate([
        'tanggal_masuk' => 'required|date',
        'nomor_surat' => 'required|string|max:255|unique:surat_masuks,nomor_surat,' . $suratmasuk->id,
        'tanggal_surat' => 'required|date',
        'pengirim' => 'required|string|max:255',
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
        if ($suratmasuk->file_surat && Storage::exists('public/' . $suratmasuk->file_surat)) {
            Storage::delete('public/' . $suratmasuk->file_surat);
        }

        // Simpan file baru
        $validated['file_surat'] = $request->file('file_surat')->store('surat_masuks', 'public');
    }

    // Update data di database
    $suratmasuk->update($validated);

    return redirect()->route('suratmasuk.index')->with('success', 'Surat masuk berhasil diperbarui!');
}
    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuratMasuk $suratmasuk)
    {
        if ($suratmasuk->file_surat && Storage::exists('public/' . $suratmasuk->file_surat)) {
            Storage::delete('public/' . $suratmasuk->file_surat);
        }
    
        $suratmasuk->delete();
    
        return redirect()->route('suratmasuk.index')->with('success', 'Surat masuk berhasil dihapus!');
    }
    public function print(Request $request,){
        $suratMasuks = SuratMasuk::query()->with('kategori');

        $keterangan = 'Semua';
        $kategori = 'Semua Kategori';

        if($request->kategori != null ){
            $suratMasuks->where('kategori_id',$request->kategori);
            $kategori = 'Kategori '. Kategori::find($request->kategori)->nama_kategori;

        }
        if($request->bulan_surat != null){
            $bulan=substr($request->bulan_surat,5);
            $tahun=substr($request->bulan_surat,0,4);
            $suratMasuks->whereMonth('tanggal_masuk',$bulan)->whereYear('tanggal_masuk',$tahun);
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
        $data=$suratMasuks->get();

        $pathkop = public_path('kop.png');
        $kop = file_get_contents($pathkop);
        $kop64 = 'data:image/png;base64,'.  base64_encode($kop); 
        $formattedDate = 
        $dompdf = new Dompdf();
        $dompdf->setPaper('A4','landscape');
        $dompdf->loadHtml(view('suratmasuk.laporan',[
            'data' => $data,
            'kop' => $kop64,
            'keterangan' =>$keterangan
        ]));
        $dompdf->render();
        $dompdf->stream('documen.pdf',['Attachment'=>false]);



    }
}
