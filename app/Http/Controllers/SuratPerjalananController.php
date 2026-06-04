<?php

namespace App\Http\Controllers;

use App\Models\SuratPerjalanan;
use Illuminate\Http\Request;
use App\Models\Kota;
use App\Models\Staff;
use App\Models\User;
class SuratPerjalananController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data SuratMasuk beserta data kota
        $suratperjalanans = SuratPerjalanan::with(['kota','staff'])->get(); // Eager loading untuk relasi kota
        return view("suratperjalanan.suratperjalanan", [
       'title' => 'Surat Perjalanan Dinas',
       'suratPerjalanan' => $suratperjalanans, // Meneruskan data ke view
      
    ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $kotas = Kota::all();
        $staffs = Staff::all(); // Ambil semua kota dari database
        return view('suratperjalanan.tambah', [
            'title' => 'Tambah Surat Perjalanan',
            'kotas' => $kotas, // Kirim data kota ke view
            'staffs' => $staffs
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // dd($request->all());
        $validated = $request->validate([
            'nomor_surat' => 'required|string|max:255',
            'tanggal_berangkat' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'anggaran' => 'required|digits_between:4,8',
            'perihal' => 'required|string',
            'tujuan_id' => 'required|exists:kotas,id'// Validasi untuk kota_id
        ]);
        $sp = SuratPerjalanan::create([
            
            'tanggal_surat' => date('Y-m-d'),
            'nomor_surat' => $validated['nomor_surat'],
            'tanggal_kembali' => $validated['tanggal_kembali'],
            'tanggal_berangkat' => $validated['tanggal_berangkat'],
            'perihal' => $validated['perihal'],
            'anggaran' => $validated['anggaran'],
            'tujuan_id' => $validated['tujuan_id'], // Menyimpan kota_id
        ]);
        $spbaru = SuratPerjalanan::find($sp->id);

        foreach($request->staff_id as $s ){
            $spbaru->staff()->attach($s);
        };
        return redirect()->route('suratperjalanan.index')->with('success', 'Surat Perjalanan berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(SuratPerjalanan $suratPerjalanan)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit($id)
{
    $suratPerjalanan = SuratPerjalanan::with(['kota', 'staff'])->findOrFail($id);
    $kotas = Kota::all(); // Ambil semua kota
    $staffs = Staff::all(); // Ambil semua staff
    $selectedStaff = $suratPerjalanan->staff()->pluck('staffs.id')->toArray(); // Staff yang terhubung

    return view('suratperjalanan.edit', [
        'title' => 'Edit Surat Perjalanan',
        'suratPerjalanan' => $suratPerjalanan,
        'kotas' => $kotas,
        'staffs' => $staffs,
        'selectedStaff' => $selectedStaff // Staff yang terhubung (ID saja)
    ]);
}

/**
 * Update the specified resource in storage.
 */
public function update(Request $request, SuratPerjalanan $suratperjalanan)
{
   
    // Validasi data
    // dd($request->all());
    if (auth()->user()->level == User::ADMIN) {
    $validated = $request->validate([
      'nomor_surat' => 'required|string|max:255',
            'tanggal_berangkat' => 'required|date',
            'tanggal_kembali' => 'required|date',
            'anggaran' => 'required|digits_between:4,8',
            'perihal' => 'required|string',
            'tujuan_id' => 'required|exists:kotas,id',
        'staff_id' => 'required|array',
        'staff_id.*' => 'exists:staffs,id',
    ]);

    // Update data surat perjalanan
    $suratperjalanan->update([
        'nomor_surat' => $validated['nomor_surat'],
        'tanggal_berangkat' => $validated['tanggal_berangkat'],
        'tanggal_kembali' => $validated['tanggal_kembali'],
        'anggaran' => $validated['anggaran'],
        'perihal' => $validated['perihal'],
        'tujuan_id' => $validated['tujuan_id'],
        'status_izin' => 'pending',

    ]);

//    $suratperjalanan->nomor_surat=$validated['nomor_surat'];
//    $suratperjalanan->tanggal_berangkat=$validated['tanggal_berangkat'];
//    $suratperjalanan->tanggal_kembali=$validated['tanggal_kembali'];
//    $suratperjalanan->anggaran=$validated['anggaran'];
//    $suratperjalanan->perihal=$validated['perihal'];
//    $suratperjalanan->tujuan_id=$validated['tujuan_id'];
//    $suratperjalanan->status_izin='pending';
//    $suratperjalanan->tanggal_surat=date('Y-m-d');
//    $suratperjalanan->save();
    // Pastikan model memiliki ID sebelum sinkronisasi

    if ($suratperjalanan->exists) {
        // Sinkronisasi staff
        $suratperjalanan->staff()->sync($validated['staff_id']);
    }

    // pimpinan
    
}
if (auth()->user()->level == User::PIMPINAN) {
$validated = $request->validate([
    'status_izin' => 'required|string|max:255',
  ]);
  $suratperjalanan->update([
    'status_izin' => $validated['status_izin']
]);
}
    // Redirect dengan pesan sukses
    return redirect()->route('suratperjalanan.index')->with('success', 'Surat Perjalanan berhasil diperbarui!');
}


    /**
     * Remove the specified resource from storage.
     */
    public function destroy($id)
    {
        try {
            // Cari SuratPerjalanan beserta relasinya
            $suratPerjalanan = SuratPerjalanan::with('staff')->findOrFail($id);
    
            // Hapus relasi dengan staff di tabel pivot
            $suratPerjalanan->staff()->detach();
    
            // Hapus data surat perjalanan
            $suratPerjalanan->delete();
    
            return redirect()->route('suratperjalanan.index')->with('success', 'Surat Perjalanan berhasil dihapus!');
        } catch (\Exception $e) {
            return redirect()->route('suratperjalanan.index')->with('error', 'Terjadi kesalahan saat menghapus data: ' . $e->getMessage());
        }
    }
    
}
