<?php

namespace App\Http\Controllers;

use App\Models\Kategori;
use Illuminate\Http\Request;

class KategoriController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data kategori dari database
        $kategoris = Kategori::all();
        
        // Mengembalikan view dengan data kategori
        return view("kategori.kategori", [
            'title' => 'Kategori',
            'kategoris' => $kategoris,
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        // Mengembalikan view untuk form tambah kategori
        return view('kategori.tambah', [
            'title' => 'Tambah Kategori',
        ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori',
        ], [
            'nama_kategori.unique' => 'Kategori sudah ada.',
        ]);

        // Menyimpan data kategori baru ke database
        Kategori::create($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('kategoris.index')->with('success', 'Kategori berhasil ditambahkan.');
    }

    /**
     * Display the specified resource.
     */
    public function show(Kategori $kategori)
    {
        //
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Kategori $kategori)
    {
        // Mengembalikan view untuk form edit kategori
        return view('kategori.edit', [
            'kategori' => $kategori,
            'title' => 'Edit Kategori',
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Kategori $kategori)
    {
        // Validasi input
        $request->validate([
            'nama_kategori' => 'required|unique:kategoris,nama_kategori,' . $kategori->id,
        ], [
            'nama_kategori.unique' => 'Kategori sudah ada.',
        ]);

        // Memperbarui data kategori
        $kategori->update($request->all());

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('kategoris.index')->with('success', 'Kategori berhasil diperbarui.');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Kategori $kategori)
    {
        // Menghapus data kategori
        $kategori->delete();

        // Redirect ke halaman index dengan pesan sukses
        return redirect()->route('kategoris.index')->with('success', 'Kategori berhasil dihapus.');
    }
}
