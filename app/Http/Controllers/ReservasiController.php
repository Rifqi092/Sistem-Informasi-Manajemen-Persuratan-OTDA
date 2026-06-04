<?php

namespace App\Http\Controllers;
use App\Models\Bagian;
use App\Models\Reservasi;
use Illuminate\Http\Request;

class ReservasiController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
{
    // Mengambil semua data reservasi beserta data bagian
    $reservasis = Reservasi::with('bagian')->get(); // Eager loading untuk relasi bagian
    return view("reservasi.reservasi", [
        'title' => 'Reservasi Aula',
        'reservasis' => $reservasis, // Meneruskan data ke view
    ]);
}

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bagians = Bagian::all(); // Ambil semua bagian dari database
        $reservedDates = Reservasi::all()->map(function($reservasi) {
            return [
                'title' => $reservasi->bagian->nama, // Nama bagian
                'start' => $reservasi->tanggal,
                'description' => $reservasi->perihal_rapat, // Menambahkan perihal rapat
                'color' => 'red', // Warna untuk tanggal yang dipesan
            ];
        });
        
        return view('reservasi.tambah', [
            'title' => 'Tambah Reservasi',
            'bagians' => $bagians,
            'reservedDates' => $reservedDates,
        ]);
    }
    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $validated = $request->validate([
            'bagian_id' => 'required|exists:bagians,id',
            'perihal_rapat' => 'required|string|max:255',
            'tanggal' => 'required|date|unique:reservasis,tanggal,NULL,id,bagian_id,' . $request->bagian_id,
        ], [
            'bagian_id.required' => 'Bagian harus dipilih.',
            'bagian_id.exists' => 'Bagian yang dipilih tidak valid.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.unique' => 'Tanggal sudah ada untuk bagian ini.',
        ]);

        // Simpan data reservasi
        Reservasi::create([
            'bagian_id' => $validated['bagian_id'],
            'perihal_rapat' => $validated['perihal_rapat'],
            'tanggal' => $validated['tanggal'],
        ]);

        return redirect()->route('reservasis.index')->with('success', 'Reservasi berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Reservasi $reservasi)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Reservasi $reservasi)
{
    $bagians = Bagian::all(); // Ambil semua bagian dari database
    $reservedDates = Reservasi::all()->map(function($reservasi) {
        return [
            'title' => $reservasi->bagian->nama, // Nama bagian
            'start' => $reservasi->tanggal,
            'description' => $reservasi->perihal_rapat, // Menambahkan perihal rapat
            'color' => 'red', // Warna untuk tanggal yang dipesan
        ];
    });
    
    return view('reservasi.edit', [
        'title' => 'Edit Reservasi',
        'bagians' => $bagians,
        'reservedDates' => $reservedDates,
        'reservasi' => $reservasi, // Meneruskan data reservasi yang akan diedit
    ]);
}

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Reservasi $reservasi)
    {
        $validated = $request->validate([
            'bagian_id' => 'required|exists:bagians,id',
            'perihal_rapat' => 'required|string|max:255',
            'tanggal' => 'required|date|unique:reservasis,tanggal,' . $reservasi->id . ',id,bagian_id,' . $request->bagian_id,
        ], [
            'bagian_id.required' => 'Bagian harus dipilih.',
            'bagian_id.exists' => 'Bagian yang dipilih tidak valid.',
            'tanggal.required' => 'Tanggal harus diisi.',
            'tanggal.unique' => 'Tanggal sudah ada untuk bagian ini.',
        ]);
    
        // Update data reservasi
        $reservasi->update([
            'bagian_id' => $validated['bagian_id'],
            'perihal_rapat' => $validated['perihal_rapat'],
            'tanggal' => $validated['tanggal'],
        ]);
    
        return redirect()->route('reservasis.index')->with('success', 'Reservasi berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Reservasi $reservasi)
    {
        $reservasi->delete();

    return redirect()->route('reservasis.index')->with('success', 'Reservasi berhasil dihapus!');
    }
}
