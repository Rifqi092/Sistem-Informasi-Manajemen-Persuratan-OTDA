<?php

namespace App\Http\Controllers;

use App\Models\Bagian;
use Illuminate\Http\Request;

class BagianController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data bagian dari database
        $bagians = Bagian::all();
        
        // Mengembalikan view dengan data bagian
        return view("bagian.bagian", [
            'title' => 'Bagian',
            'bagians' => $bagians,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Mengembalikan view untuk form tambah bagian
        return view('bagian.tambah', [
            'title' => 'Tambah Bagian',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|unique:bagians,nama',
            'deskripsi' => 'nullable|string',
        ], [
            'nama.unique' => 'Bagian sudah ada.',
        ]);

        // Menyimpan data bagian baru ke database
        Bagian::create($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('bagians.index')->with('success', 'Bagian berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Bagian $bagian)
    {
        // Mengembalikan view untuk menampilkan detail bagian
        return view('bagians.show', [
            'bagian' => $bagian,
            'title' => 'Detail Bagian',
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Bagian $bagian)
    {
        // Mengembalikan view untuk form edit bagian
        return view('bagian.edit', [
            'bagian' => $bagian,
            'title' => 'Edit Bagian',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Bagian $bagian)
    {
        // Validasi input
        $request->validate([
            'nama' => 'required|unique:bagians,nama,' . $bagian->id,
            'deskripsi' => 'nullable|string',
        ], [
            'nama.unique' => 'Bagian sudah ada.',
        ]);

        // Memperbarui data bagian
        $bagian->update($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('bagians.index')->with('success', 'Bagian berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Bagian $bagian)
    {
        // Menghapus data bagian
        $bagian->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('bagians.index')->with('success', 'Bagian berhasil dihapus.');
    }
}
