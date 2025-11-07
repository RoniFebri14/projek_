<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        $produk = Produk::all();
        return view('produk.index', compact('produk'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'Nama_produk' => 'required|max:255',
            'ukuran' => 'required',
            'warna' => 'required',
            'stok' => 'required|integer',
            'diskon' => 'required|integer',
        ]);

        Produk::create([
            'Nama_produk' => $request->Nama_produk,
            'ukuran' => $request->ukuran,
            'warna' => $request->warna,
            'stok' => $request->stok,
            'diskon' => $request->diskon,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk Berhasil Ditambah');
    }

    public function edit($id)
{
    $produk = Produk::findOrFail($id);  // Pastikan ini menggunakan 'id_produk'
    return view('produk.edit', compact('produk'));
}

    public function update(Request $request, $id)
    {
        $request->validate([
            'Nama_produk' => 'required|max:255',
            'ukuran' => 'required',
            'warna' => 'required',
            'stok' => 'required|integer',
            'diskon' => 'required|integer',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update([
            'Nama_produk' => $request->Nama_produk,
            'ukuran' => $request->ukuran,
            'warna' => $request->warna,
            'stok' => $request->stok,
            'diskon' => $request->diskon,
        ]);

        return redirect()->route('produk.index')->with('success', 'Produk Berhasil Diperbarui');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk Berhasil Dihapus');
    }
}
