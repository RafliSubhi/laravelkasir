<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use App\Models\TransaksiDetail;
use App\Models\Produk;

class TransaksiController extends Controller
{
    // Menampilkan form transaksi baru dengan data produk
    public function create()
    {
        $produks = Produk::all();
        return view('transaksi.transaksi', compact('produks'));
    }

    // Menyimpan data transaksi dan detail produk yang dibeli
    public function store(Request $request)
    {
        $request->validate([
            'nama_pembeli' => 'required|string|max:255',
            'alamat' => 'required|string|max:255',
            'email' => 'required|email|max:255',
            'no_hp' => 'required|string|max:15',
            'produk' => 'required|array',
            'produk.*.id' => 'required|exists:produks,id',
            'produk.*.jumlah' => 'required|integer|min:1',
        ]);

        // Hitung total dan cek stok
        $total = 0;
        foreach ($request->produk as $produkData) {
            $produk = Produk::findOrFail($produkData['id']);
            if ($produkData['jumlah'] > $produk->stok) {
                return back()->with('error', "Stok tidak cukup untuk produk {$produk->nama}");
            }
            $total += $produk->harga * $produkData['jumlah'];
        }

        // Simpan transaksi
        $transaksi = Transaksi::create([
            'nama_pembeli' => $request->nama_pembeli,
            'alamat' => $request->alamat,
            'email' => $request->email,
            'no_hp' => $request->no_hp,
            'total' => $total,
        ]);

        // Simpan detail transaksi dan update stok produk
        foreach ($request->produk as $produkData) {
            $produk = Produk::findOrFail($produkData['id']);

            TransaksiDetail::create([
    'transaksi_id' => $transaksi->id,
    'produk_id' => $produk->id,
    'nama_produk' => $produk->nama, // Simpan nama produk saat ini
    'jumlah' => $produkData['jumlah'],
    'harga_satuan' => $produk->harga,
    'subtotal' => $produk->harga * $produkData['jumlah'],
]);

            $produk->decrement('stok', $produkData['jumlah']);
        }

        return redirect()->route('transaksi.create')->with('success', 'Transaksi berhasil disimpan.');
    }

    // Menampilkan laporan transaksi (opsional, bisa untuk halaman laporan)
    public function laporan()
    {
        $transaksis = Transaksi::with('transaksiDetails.produk')->latest()->get();
        return view('laporan.index', compact('transaksis'));
    }
}
