<?php

namespace App\Http\Controllers;

use App\Models\Buku;
use App\Models\KategoriBuku;
use Illuminate\Http\Request;

class BukuController extends Controller
{
    // 1. TAMPILKAN SEMUA DATA BUKU
    public function index()
    {
        $bukus = Buku::with('kategori')->get();
        return view('buku.index', compact('bukus'));
    }

    // 2. TAMPILKAN FORM TAMBAH BUKU
    public function create()
    {
        $kategoris = KategoriBuku::all();
        return view('buku.create', compact('kategoris'));
    }

    // 3. SIMPAN DATA BUKU BARU KE DATABASE
    public function store(Request $request)
    {
        $request->validate([
            'judul_buku' => 'required',
            'kategori_id' => 'required',
            'penulis' => 'required',
            'stok' => 'required|numeric',
            'harga' => 'required|numeric',
        ]);

        Buku::create($request->all());

        return redirect()->route('buku.index')->with('sukses', 'Buku berhasil ditambahkan!');
    }

    // 4. TAMPILKAN FORM EDIT BUKU
    public function edit($id)
    {
        $buku = Buku::findOrFail($id);
        $kategoris = KategoriBuku::all();
        return view('buku.edit', compact('buku', 'kategoris'));
    }

    // 5. UPDATE DATA BUKU DI DATABASE
    public function update(Request $request, $id)
    {
        $request->validate([
            'judul_buku' => 'required',
            'kategori_id' => 'required',
            'penulis' => 'required',
            'stok' => 'required|numeric',
            'harga' => 'required|numeric',
        ]);

        $buku = Buku::findOrFail($id);
        $buku->update($request->all());

        return redirect()->route('buku.index')->with('sukses', 'Data buku berhasil diubah!');
    }

    // 6. HAPUS DATA BUKU
    public function destroy($id)
    {
        $buku = Buku::findOrFail($id);
        $buku->delete();

        return redirect()->route('buku.index')->with('sukses', 'Buku berhasil dihapus!');
    }
}