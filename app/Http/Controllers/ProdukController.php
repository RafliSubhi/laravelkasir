<?php

namespace App\Http\Controllers;

use App\Models\Produk;
use Illuminate\Http\Request;

class ProdukController extends Controller
{
    public function index()
    {
        // Tampilkan produk dengan urutan nama dan paginasi 10 per halaman (opsional)
        $dataproduk = Produk::orderBy('nama')->paginate(10);
        return view('produk.tampil', compact('dataproduk'));
    }

    public function create()
    {
        return view('produk.tambah');
    }

    public function store(Request $request)
    {
        // Validasi input sebelum simpan
        $request->validate([
    'nama' => 'required|string|max:100',
    'harga' => 'required|numeric|min:1',
    'stok' => 'required|integer|min:1',
], [
    'harga.min' => 'Harga harus di atas 0.',
    'stok.min' => 'Stok harus di atas 0.',
]);


        Produk::create($request->all());
        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, $id)
    {
        // Validasi input sebelum update
        $request->validate([
            'nama' => 'required|string|max:100',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
        ]);

        $produk = Produk::findOrFail($id);
        $produk->update($request->all());
        return redirect()->route('produk.index')->with('success', 'Produk berhasil diupdate.');
    }

    public function destroy($id)
    {
        $produk = Produk::findOrFail($id);
        $produk->delete();
        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }

      public function cari(Request $request)
  {
      $keyword = $request->query('q');
      $produk = Produk::where('nama', 'like', '%' . $keyword . '%')->get();

      return response()->json($produk);
  }

}
