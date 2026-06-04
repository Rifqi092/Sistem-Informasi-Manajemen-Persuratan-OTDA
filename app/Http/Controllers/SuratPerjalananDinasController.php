<?php

namespace App\Http\Controllers;

use App\Models\SuratPerjalananDinas;
use Illuminate\Http\Request;
use App\Models\SuratPerintahTugas;
use App\Models\Kota;
use Carbon\Carbon;
use Illuminate\Support\Facades\Storage;
use Dompdf\Dompdf;


class SuratPerjalananDinasController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $suratPerjalanan = SuratPerjalananDinas::with(['suratPerintahTugas','kota'])->get();
        
        // Kirim data ke view beserta title
        return view('suratperjalanandinas.suratperjalanan', [
            'title' => 'Surat Perjalanan Dinas',
            'suratPerjalanan' => $suratPerjalanan,
        ]);
    }
    

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
            // Ambil semua data Surat Perintah Tugas
    $suratPerintahTugas = SuratPerintahTugas::whereDoesntHave('suratPerjalananDinas')->get();
    $kotas = Kota::all();
    // Kirim data ke view
    return view('suratperjalanandinas.tambah', [
        'title' => 'Tambah Surat Perjalanan Dinas',
        'suratPerintahTugas' => $suratPerintahTugas,
        'kotas' => $kotas,
    ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi data input
        $validated = $request->validate([
            'surat_perintah_tugas_id' =>  [
                'required',
                function ($attribute, $value, $fail) {
                    // Cek apakah Surat Perintah Tugas sudah memiliki Surat Perjalanan Dinas
                    $exists = SuratPerintahTugas::where('id', $value)->has('suratPerjalananDinas')->exists();
                    if ($exists) {
                        $fail('Surat Perintah Tugas ini sudah memiliki Surat Perjalanan Dinas.');
                    }
                },
            ],
            'nomor_surat' => 'required|string|max:255|unique:surat_perjalanan_dinass,nomor_surat', // Nomor surat harus unik
            'tanggal_pergi' => 'required|date',
            'tanggal_pulang' => 'required|date|after_or_equal:tanggal_pergi',
            'tanggal_surat' => 'required|date',
            'tempat_berangkat_id' => 'required|exists:kotas,id',// Validasi foreign key tempat_berangkat_id
            'pembebanan_anggaran' => 'required|string|max:255',
            'anggaran' => 'required|numeric|min:0',
            'file_kwitansi' => 'nullable|file|mimes:pdf|max:10240', // Validasi file kwitansi
            'file_surat' => 'nullable|file|mimes:pdf|max:10240',    // Validasi file surat
        ], [
            // Custom error messages
            'file_kwitansi.mimes' => 'File kwitansi harus dalam format PDF.',
            'file_kwitansi.max' => 'Ukuran file kwitansi tidak boleh lebih dari 10 MB.',
            'file_surat.mimes' => 'File surat harus dalam format PDF.',
            'file_surat.max' => 'Ukuran file surat tidak boleh lebih dari 10 MB.',
            'tempat_berangkat_id.required' => 'Tempat berangkat harus dipilih.',
            'tempat_berangkat_id.exists' => 'Tempat berangkat yang dipilih tidak valid.',
            'nomor_surat.unique' => 'Nomor surat ini sudah digunakan. Gunakan nomor surat yang lain.',
        ]);
    
        // Proses upload file kwitansi jika ada
        $fileKwitansiPath = null;
        if ($request->hasFile('file_kwitansi')) {
            $fileKwitansiPath = $request->file('file_kwitansi')->store('kwitansi', 'public'); // Simpan ke folder storage/app/public/kwitansi
        }
    
        // Proses upload file surat jika ada
        $fileSuratPath = null;
        if ($request->hasFile('file_surat')) {
            $fileSuratPath = $request->file('file_surat')->store('surat_perjalanan_dinas', 'public'); // Simpan ke folder storage/app/public/surat_perjalanan_dinas
        }
    
        // Hitung lama berangkat
        $lamaBerangkat = (new \DateTime($validated['tanggal_pulang']))->diff(new \DateTime($validated['tanggal_pergi']))->days + 1;
    
        // Simpan data surat perjalanan dinas ke database
        SuratPerjalananDinas::create([
            'surat_perintah_tugas_id' => $validated['surat_perintah_tugas_id'],
            'nomor_surat' => $validated['nomor_surat'],
            'tanggal_pergi' => $validated['tanggal_pergi'],
            'tanggal_pulang' => $validated['tanggal_pulang'],
            'lama_berangkat' => $lamaBerangkat,
           'tempat_berangkat_id' => $validated['tempat_berangkat_id'], // Simpan foreign key tempat berangkat
            'pembebanan_anggaran' => $validated['pembebanan_anggaran'],
            'tanggal_surat' => $validated['tanggal_surat'],
            'anggaran' => $validated['anggaran'],
            'file_kwitansi' => $fileKwitansiPath, // Simpan path file kwitansi
            'file_surat' => $fileSuratPath,       // Simpan path file surat
        ]);
    
        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('suratperjalanan.index')->with('success', 'Surat Perjalanan Dinas berhasil ditambahkan.');
    }
    
    /**
     * Display the specified resource.
     */
    public function show(SuratPerjalananDinas $suratperjalanan)
{

   // Ambil semua data terkait untuk ditampilkan
// Eager load semua relasi yang diperlukan
$suratperjalanan->load('suratPerintahTugas.staff', 'suratPerintahTugas.tujuan', 'kota');

return view('suratperjalanandinas.detail', [
    'title' => 'Detail Surat Perjalanan Dinas',
    'suratPerjalanan' => $suratperjalanan,
]);
}


    /**
     * Show the form for editing the specified resource.
     */
    public function edit(SuratPerjalananDinas $suratperjalanan)
    {// Debug data yang dikirim ke view
    
        $suratPerintahTugas = SuratPerintahTugas::all();
        $kotas = Kota::all();
    
        return view('suratperjalanandinas.edit', [
            'title' => 'Edit Surat Perjalanan Dinas',
            'suratPerjalanan' => $suratperjalanan,
            'suratPerintahTugas' => $suratPerintahTugas,
            'kotas' => $kotas,
        ]);
    }
    

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, SuratPerjalananDinas $suratperjalanan)
    {
        // Validasi data input
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255|unique:surat_perjalanan_dinass,nomor_surat,' . $suratperjalanan->id, // Nomor surat harus unik kecuali untuk record ini
            'tanggal_pergi' => 'required|date',
            'tanggal_pulang' => 'required|date|after_or_equal:tanggal_pergi',
            'tanggal_surat' => 'required|date',
            'tempat_berangkat_id' => 'required|exists:kotas,id', // Validasi foreign key tempat_berangkat_id
            'pembebanan_anggaran' => 'required|string|max:255',
            'anggaran' => 'required|numeric|min:0',
            'file_kwitansi' => 'nullable|file|mimes:pdf|max:10240', // Validasi file kwitansi
            'file_surat' => 'nullable|file|mimes:pdf|max:10240',    // Validasi file surat
        ], [
            'nomor_surat.unique' => 'Nomor surat ini sudah digunakan. Gunakan nomor surat yang lain.',
            'tempat_berangkat_id.required' => 'Tempat berangkat harus dipilih.',
            'tempat_berangkat_id.exists' => 'Tempat berangkat yang dipilih tidak valid.',
        ]);
    
        // Proses upload file kwitansi jika ada
        if ($request->hasFile('file_kwitansi')) {
            // Hapus file lama jika ada
            if ($suratperjalanan->file_kwitansi) {
                Storage::disk('public')->delete($suratperjalanan->file_kwitansi);
            }
            $fileKwitansiPath = $request->file('file_kwitansi')->store('kwitansi', 'public');
        } else {
            $fileKwitansiPath = $suratperjalanan->file_kwitansi;
        }
    
        // Proses upload file surat jika ada
        if ($request->hasFile('file_surat')) {
            // Hapus file lama jika ada
            if ($suratperjalanan->file_surat) {
                Storage::disk('public')->delete($suratperjalanan->file_surat);
            }
            $fileSuratPath = $request->file('file_surat')->store('surat_perjalanan_dinas', 'public');
        } else {
            $fileSuratPath = $suratperjalanan->file_surat;
        }
    
        // Hitung lama berangkat
        $lamaBerangkat = (new \DateTime($validated['tanggal_pulang']))->diff(new \DateTime($validated['tanggal_pergi']))->days + 1;
    
        // Update data surat perjalanan dinas
        $suratperjalanan->update([
            'nomor_surat' => $validated['nomor_surat'],
            'tanggal_pergi' => $validated['tanggal_pergi'],
            'tanggal_pulang' => $validated['tanggal_pulang'],
            'lama_berangkat' => $lamaBerangkat,
            'tempat_berangkat_id' => $validated['tempat_berangkat_id'], // Update foreign key tempat berangkat
            'pembebanan_anggaran' => $validated['pembebanan_anggaran'],
            'tanggal_surat' => $validated['tanggal_surat'],
            'anggaran' => $validated['anggaran'],
            'file_kwitansi' => $fileKwitansiPath, // Update path file kwitansi
            'file_surat' => $fileSuratPath,       // Update path file surat
        ]);
    
        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('suratperjalanan.index')->with('success', 'Surat Perjalanan Dinas berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(SuratPerjalananDinas $suratperjalanan)
    {
        try {
            
            if ($suratperjalanan->file_kwitansi) {
                Storage::disk('public')->delete($suratperjalanan->file_kwitansi);
            }
    
            // Hapus file surat jika ada
            if ($suratperjalanan->file_surat) {
                Storage::disk('public')->delete($suratperjalanan->file_surat);
            }
    
            // Hapus data dari database
            $suratperjalanan->delete();
    
            // Redirect ke halaman index dengan pesan sukses
            return redirect()->route('suratperjalanan.index')->with('success', 'Surat Perjalanan Dinas berhasil dihapus.');
        } catch (\Exception $e) {
            // Jika terjadi kesalahan, redirect kembali dengan pesan error
            return redirect()->route('suratperjalanan.index')->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }
    public function print(Request $request,){
        
        $suratPerjalanan = SuratPerjalananDinas::query()->with(['kota','staff','suratPerintahTugas']);
        $keterangan = "Semua";
        if($request->bulan_surat != null){
            $bulan=substr($request->bulan_surat,5);
            $tahun=substr($request->bulan_surat,0,4);
            $suratPerjalanan->whereMonth('tanggal_surat',$bulan)->whereYear('tanggal_surat',$tahun);
            $keterangan = Carbon::createFromFormat('Y-m', $request->bulan_surat)->translatedFormat('F Y');
        } 
        $data=$suratPerjalanan->get();

        $pathkop = public_path('kop.png');
        $kop = file_get_contents($pathkop);
        $kop64 = 'data:image/png;base64,'.  base64_encode($kop); 
        $dompdf = new Dompdf();
        $dompdf->setPaper('A4','landscape');
        
        $dompdf->loadHtml(view('suratperjalanandinas.laporan',[
            'data' => $data,
            'kop' => $kop64,
            'bulan'=>$keterangan
            
        ]));
        $dompdf->render();
        $dompdf->stream('documen.pdf',['Attachment'=>false]);
    }
    public function getSuratPerjalananDinas($id)
{
    $suratPerjalananDinas = SuratPerjalananDinas::with([
        'suratPerintahTugas.tujuan', // Relasi ke Surat Perintah Tugas dan Tujuan
        'kota'           // Relasi ke Tempat Berangkat
    ])->findOrFail($id);

    // Kembalikan response dalam format JSON
    return response()->json([
        'nomor_surat' => $suratPerjalananDinas->nomor_surat,
        'tanggal_pergi' => $suratPerjalananDinas->tanggal_pergi,
        'tanggal_pulang' => $suratPerjalananDinas->tanggal_pulang,
        'anggaran' => $suratPerjalananDinas->anggaran,
        'tempat_berangkat' => $suratPerjalananDinas->kota,
        'surat_perintah_tugas' => [
            'nomor_surat' => $suratPerjalananDinas->suratPerintahTugas->nomor_surat,
            'perihal' => $suratPerjalananDinas->suratPerintahTugas->perihal,
            'tujuan' => $suratPerjalananDinas->suratPerintahTugas->tujuan,
        ],
    ]);
}
    
}
