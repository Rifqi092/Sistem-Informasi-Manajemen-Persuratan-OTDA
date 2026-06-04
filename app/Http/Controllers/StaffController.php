<?php

namespace App\Http\Controllers;

use App\Models\Staff;
use Illuminate\Http\Request;
use App\Models\Bagian;

class StaffController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        // Mengambil semua data Staff
        $staffs = Staff::with('bagian')->get(); 
        return view('staff.staff', [
            'title' => 'Daftar Staff',
            'staffs' => $staffs, // Meneruskan data ke view
        ]);
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        $bagians = Bagian::all(); // Mengambil semua data bagian
    return view('staff.tambah', [
        'title' => 'Tambah Staff',
        'bagians' => $bagians, // Kirim data bagian ke view
    ]);
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:staffs',
            'nomor_hp' => 'required|string|max:15|unique:staffs',
            'nip' => 'required|string|max:20|unique:staffs,nip',
            'bagian_id' => 'nullable|exists:bagians,id', // Validasi ID bagian jika diisi
        ], [
            'nama.required' => 'Nama staff wajib diisi.',
            'email.required' => 'Email staff wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'nomor_hp.required' => 'Nomor HP staff wajib diisi.',
            'nomor_hp.unique' => 'Nomor HP sudah terdaftar.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'nip.max' => 'NIP maksimal 20 karakter.',
            'bagian_id.exists' => 'Bagian yang dipilih tidak valid.',
        ]);
    
        // Simpan data staff ke database
        Staff::create($validated);
    
        return redirect()->route('staffs.index')->with('success', 'Staff berhasil ditambahkan!');
    }

    /**
     * Display the specified resource.
     */
    public function show(Staff $staff)
    {
        return view('staff.show', [
            'title' => 'Detail Staff',
            'staff' => $staff,
        ]);
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(Staff $staff)
    {
        $bagians = Bagian::all(); // Mengambil semua data bagian untuk dropdown
        return view('staff.edit', [
            'title' => 'Edit Staff',
            'staff' => $staff,
            'bagians' => $bagians,
        ]);
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, Staff $staff)
    {
        $validated = $request->validate([
            'nama' => 'required|string|max:255',
            'email' => 'required|string|email|max:255|unique:staffs,email,' . $staff->id,
            'nomor_hp' => 'required|string|max:15|unique:staffs,nomor_hp,' . $staff->id,
            'nip' => 'required|string|max:20|unique:staffs,nip,' . $staff->id, // NIP opsional dan unik
            'bagian_id' => 'nullable|exists:bagians,id', // Validasi ID bagian jika diisi
        ], [
            'nama.required' => 'Nama staff wajib diisi.',
            'email.required' => 'Email staff wajib diisi.',
            'email.unique' => 'Email sudah terdaftar.',
            'nomor_hp.required' => 'Nomor HP staff wajib diisi.',
            'nomor_hp.unique' => 'Nomor HP sudah terdaftar.',
            'nip.unique' => 'NIP sudah terdaftar.',
            'nip.max' => 'NIP maksimal 20 karakter.',
            'bagian_id.exists' => 'Bagian yang dipilih tidak valid.',
        ]);
    
        $staff->update($validated);
    
        return redirect()->route('staffs.index')->with('success', 'Staff berhasil diperbarui!');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(Staff $staff)
    {
        $staff->delete();

        return redirect()->route('staffs.index')->with('success', 'Staff berhasil dihapus!');
    }
}
