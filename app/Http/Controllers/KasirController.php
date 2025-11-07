<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kasir;

class KasirController extends Controller
{
    /**
     * Display a listing of the resource.
     */
    public function index()
    {
        $kasir = Kasir::all();  // Mengambil semua data kasir
        return view('kasir.index', compact('kasir'));  // Menampilkan halaman index
    }

    /**
     * Show the form for creating a new resource.
     */
    public function create()
    {
        return view('kasir.create');  // Menampilkan halaman form tambah kasir
    }

    /**
     * Store a newly created resource in storage.
     */
    public function store(Request $request)
    {
        // Validasi inputan
        $request->validate([
            'nama_kasir' => 'required|max:45',
            'username' => 'required',
            'password' => 'required',
        ]);

        // Menyimpan data kasir baru ke database
        Kasir::create([
            'nama_kasir' => $request->nama_kasir,  // Menyimpan nama kasir
            'username' => $request->username,      // Menyimpan username
            'password' => bcrypt($request->password), // Menyimpan password yang sudah di-hash
        ]);

        // Redirect ke halaman kasir dengan pesan sukses
        return redirect()->route('kasir.index')->with('success', 'Data Berhasil Ditambah');
    }

    /**
     * Display the specified resource.
     */
    public function show(string $id)
    {
        // Menampilkan detail kasir (kosong untuk saat ini)
    }

    /**
     * Show the form for editing the specified resource.
     */
    public function edit(string $id)
    {
        $kasir = Kasir::find($id);  // Menemukan data kasir berdasarkan ID
        return view('kasir.edit', compact('kasir'));  // Menampilkan halaman edit kasir
    }

    /**
     * Update the specified resource in storage.
     */
    public function update(Request $request, string $id)
    {
        // Validasi inputan
        $request->validate([
            'nama_kasir' => 'required|max:45',
            'username' => 'required',
            'password' => 'required',
        ]);

        $kasir = Kasir::find($id);  // Menemukan kasir berdasarkan ID
        $kasir->update([
            'nama_kasir' => $request->nama_kasir,  // Update nama kasir
            'username' => $request->username,      // Update username
            'password' => bcrypt($request->password), // Update password
        ]);

        // Redirect ke halaman kasir dengan pesan sukses
        return redirect()->route('kasir.index')->with('success', 'Data Berhasil Diperbarui');
    }

    /**
     * Remove the specified resource from storage.
     */
    public function destroy(string $id)
    {
        $kasir = Kasir::find($id);  // Menemukan kasir berdasarkan ID
        $kasir->delete();  // Menghapus data kasir

        // Redirect ke halaman kasir dengan pesan sukses
        return redirect()->route('kasir.index')->with('success', 'Data Berhasil Dihapus');
    }
}
