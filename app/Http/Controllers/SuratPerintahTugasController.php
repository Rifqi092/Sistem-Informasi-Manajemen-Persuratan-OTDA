<?php

namespace App\Http\Controllers;

use App\Models\SuratPerintahTugas;

use App\Models\Kota;
use App\Models\Staff;
use Carbon\Carbon;
use Dompdf\Dompdf;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\Storage;

class SuratPerintahTugasController extends Controller
{
    public function index()
    {
        $suratperintahtugas = SuratPerintahTugas::with(['kota', 'staff'])->get();
        return view('suratperintah.suratperintah', [
            'title' => 'Surat Perintah Tugas',
            'suratPerintahTugas' => $suratperintahtugas,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kotas = Kota::all();
        $staffs = Staff::all();
        return view('suratperintah.tambah', [
            'title' => 'Tambah Surat Perintah Tugas',
            'kotas' => $kotas,
            'staffs' => $staffs,
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'dasar_surat' => 'required|string',
            'nomor_surat' => 'required|string|max:255|unique:surat_perintah_tugass,nomor_surat',
            'tanggal_surat' => 'required|date',
            'perihal' => 'required|string|max:255',
            'tujuan_id' => 'required|exists:kotas,id',
            'deskripsi' => 'required|string',
            'file_surat' => 'required|file|mimes:pdf|max:10240',
            'staff_id' => 'required|array',
            'staff_id.*' => 'exists:staffs,id',
        ], [
            'file_surat.required' => 'File surat wajib diunggah.',
            'file_surat.mimes' => 'File surat harus dalam format PDF.',
            'file_surat.max' => 'Ukuran file surat tidak boleh lebih dari 10 MB.',
            'nomor_surat.unique' => 'Nomor surat ini sudah digunakan. Gunakan nomor surat yang lain.',
        ]);
    
        // Simpan file surat
        $filePath = $request->file('file_surat')->store('surat_perintah_tugas', 'public');
    
        // Simpan data ke database
        $suratperintahtugas = SuratPerintahTugas::create([
            'dasar_surat' => $validated['dasar_surat'],
            'nomor_surat' => $validated['nomor_surat'],
            'tanggal_surat' => $validated['tanggal_surat'],
            'perihal' => $validated['perihal'],
            'tujuan_id' => $validated['tujuan_id'],
            'deskripsi' => $validated['deskripsi'],
            'file_surat' => $filePath,
        ]);
    
        $suratperintahtugas->staff()->attach($validated['staff_id']);
    
        return redirect()->route('suratperintah.index')->with('success', 'Surat Perintah Tugas berhasil ditambahkan!');
    }
    public function show($id)
{
    $suratPerintahTugas = SuratPerintahTugas::with(['kota', 'staff'])->findOrFail($id);

    return view('suratperintah.detail', [
        'title' => 'Detail Surat Perintah Tugas',
        'suratPerintahTugas' => $suratPerintahTugas,
    ]);
}

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
    {
        $suratperintahtugas = SuratPerintahTugas::with(['kota', 'staff'])->findOrFail($id);
        $kotas = Kota::all();
        $staffs = Staff::all();
        $selectedStaff = $suratperintahtugas->staff()->pluck('staffs.id')->toArray();

        return view('suratperintah.edit', [
            'title' => 'Edit Surat Perintah Tugas',
            'suratPerintahTugas' => $suratperintahtugas,
            'kotas' => $kotas,
            'staffs' => $staffs,
            'selectedStaff' => $selectedStaff,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    /**
 * Update the specified resource in storage.
 */
public function update(Request $request, SuratPerintahTugas $suratperintah)
{
    // Validasi input
    $validated = $request->validate([
        'dasar_surat' => 'required|string',
        'nomor_surat' => 'required|string|max:255|unique:surat_perintah_tugass,nomor_surat,' . $suratperintah->id, 
        'tanggal_surat' => 'required|date',
        'perihal' => 'required|string|max:255',
        'tujuan_id' => 'required|exists:kotas,id',
        'deskripsi' => 'required|string',
        'file_surat' => 'nullable|file|mimes:pdf|max:10240',
        'staff_id' => 'required|array',
        'staff_id.*' => 'exists:staffs,id',
    ], [
        'file_surat.mimes' => 'File surat harus dalam format PDF.',
        'file_surat.max' => 'Ukuran file surat tidak boleh lebih dari 10 MB.',
        'nomor_surat.unique' => 'Nomor surat ini sudah digunakan. Gunakan nomor surat yang lain.',
    ]);

    // Jika ada file baru yang diunggah
    if ($request->hasFile('file_surat')) {
        // Hapus file lama jika ada
        if ($suratperintah->file_surat && Storage::exists('public/' . $suratperintah->file_surat)) {
            Storage::delete('public/' . $suratperintah->file_surat);
        }

        // Simpan file baru
        $filePath = $request->file('file_surat')->store('surat_perintah_tugas', 'public');
        $validated['file_surat'] = $filePath;
    } else {
        // Jika tidak ada file baru, gunakan file lama
        $validated['file_surat'] = $suratperintah->file_surat;
    }

    // Update data di database
    $suratperintah->update([
        'dasar_surat' => $validated['dasar_surat'],
        'nomor_surat' => $validated['nomor_surat'],
        'tanggal_surat' => $validated['tanggal_surat'],
        'perihal' => $validated['perihal'],
        'tujuan_id' => $validated['tujuan_id'],
        'deskripsi' => $validated['deskripsi'],
        'file_surat' => $validated['file_surat'],
    ]);

    // Sinkronisasi staff
    if ($suratperintah->id) {
        $suratperintah->staff()->sync($validated['staff_id']);
    }

    return redirect()->route('suratperintah.index')->with('success', 'Surat Perintah Tugas berhasil diperbarui!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
{
    // Temukan data Surat Perintah Tugas
    $suratperintahtugas = SuratPerintahTugas::with('staff')->findOrFail($id);

    // Hapus file surat jika ada
    if ($suratperintahtugas->file_surat && Storage::exists('public/' . $suratperintahtugas->file_surat)) {
        Storage::delete('public/' . $suratperintahtugas->file_surat);
    }

    // Hapus relasi staff di tabel pivot
    $suratperintahtugas->staff()->detach();

    // Hapus data dari database
    $suratperintahtugas->delete();

    return redirect()->route('suratperintah.index')->with('success', 'Surat Perintah Tugas dan file terkait berhasil dihapus!');
}

    public function getSuratPerintahTugas($id)
{
    $suratPerintahTugas = SuratPerintahTugas::with(['tujuan', 'staff.bagian'])
        ->findOrFail($id);

    return response()->json($suratPerintahTugas);
}

public function print(Request $request)
{
    // Query Surat Perintah Tugas dengan relasi
    $suratPerintahTugas = SuratPerintahTugas::query()->with(['kota', 'staff.bagian']);
    $keterangan = "Semua";

    // Filter berdasarkan bulan dan tahun
    if ($request->bulan_surat != null) {
        $bulan = substr($request->bulan_surat, 5);
        $tahun = substr($request->bulan_surat, 0, 4);
        $suratPerintahTugas->whereMonth('tanggal_surat', $bulan)->whereYear('tanggal_surat', $tahun);

        // Format keterangan bulan
        $keterangan = Carbon::createFromFormat('Y-m', $request->bulan_surat)->translatedFormat('F Y');
    }

    // Ambil data berdasarkan filter
    $data = $suratPerintahTugas->get();

    // Load kop surat
    $pathkop = public_path('kop.png');
    $kop = file_get_contents($pathkop);
    $kop64 = 'data:image/png;base64,' . base64_encode($kop);

    // Inisialisasi DOMPDF
    $dompdf = new Dompdf();
    $dompdf->setPaper('A4', 'landscape');

    // Load view laporan untuk Surat Perintah Tugas
    $dompdf->loadHtml(view('suratperintah.laporan', [
        'data' => $data,
        'kop' => $kop64,
        'bulan' => $keterangan,
    ]));

    // Render dan stream file PDF
    $dompdf->render();
    $dompdf->stream('laporan-surat-perintah-tugas.pdf', ['Attachment' => false]);
}

}
