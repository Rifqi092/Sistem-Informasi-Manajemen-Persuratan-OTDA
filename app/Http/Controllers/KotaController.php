<?php

namespace App\Http\Controllers;

use App\Models\Kota;
use Illuminate\Http\Request;

class KotaController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data kota dari database
        $kotas = Kota::all();
        
        // Mengembalikan view dengan data kota
        return view("kota.kota", [
            'title' => 'Kota',
            'kotas' => $kotas,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Mengembalikan view untuk form tambah kota
        return view('kota.tambah', [
            'title' => 'Tambah Kota',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|unique:kotas,nama',
        ], [
            'nama.unique' => 'Kota sudah ada.',
        ]);

        // Menyimpan data kota baru ke database
        Kota::create($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('kotas.index')->with('success', 'Kota berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kota $kota)
    {
        // 
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kota $kota)
    {
        // Mengembalikan view untuk form edit kota
        return view('kota.edit', [
            'kota' => $kota,
            'title' => 'Edit Kota',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kota $kota)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|unique:kotas,nama,' . $kota->id,
        ], [
            'nama.unique' => 'Kota sudah ada.',
        ]);

        // Memperbarui data kota
        $kota->update($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('kotas.index')->with('success', 'Kota berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kota $kota)
    {
        // Menghapus data kota
        $kota->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('kotas.index')->with('success', 'Kota berhasil dihapus.');
    }
}
