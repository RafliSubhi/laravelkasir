<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Transaksi;
use Carbon\Carbon;

class LaporanController extends Controller
{
    // Fungsi untuk menampilkan laporan
    public function index(Request $request)
    {
        $laporan = Transaksi::orderBy('created_at', 'desc')->get();
        return view('laporan.index', compact('laporan'));
    }

    // Fungsi untuk menghapus transaksi per hari
    public function hapusPerHari(Request $request)
    {
        $tanggal = $request->input('tanggal');

        if (!$tanggal) {
            return redirect()->route('laporan.index')->with('error', 'Tanggal tidak ditemukan.');
        }

        try {
            $tanggalCarbon = Carbon::createFromFormat('d-m-Y', $tanggal);
        } catch (\Exception $e) {
            return redirect()->route('laporan.index')->with('error', 'Format tanggal tidak valid.');
        }

        // Ambil semua transaksi berdasarkan tanggal, termasuk detail dan produk
        $transaksis = Transaksi::whereDate('created_at', $tanggalCarbon)->with('details.produk')->get();

        foreach ($transaksis as $transaksi) {
            foreach ($transaksi->details as $detail) {
                // Cek jika produk masih ada
                if ($detail->produk) {
                    $detail->produk->increment('stok', $detail->jumlah);
                }
            }

            // Hapus detail transaksi
            $transaksi->details()->delete();

            // Hapus transaksi utama
            $transaksi->delete();
        }

        return redirect()->route('laporan.index')->with('success', 'Semua transaksi tanggal ' . $tanggal . ' berhasil dihapus dan stok produk dikembalikan.');
    }

    // Fungsi untuk menghapus transaksi per transaksi
    public function hapusTransaksi($id)
    {
        $transaksi = Transaksi::with('details.produk')->findOrFail($id);

        foreach ($transaksi->details as $detail) {
            if ($detail->produk) {
                $detail->produk->increment('stok', $detail->jumlah);
            }
        }

        $transaksi->details()->delete();
        $transaksi->delete();

        return redirect()->route('laporan.index')->with('success', 'Transaksi berhasil dihapus dan stok dikembalikan.');
    }

    // Fungsi untuk print nota transaksi
    public function printNota($id)
    {
        $transaksi = Transaksi::with(['details.produk'])->findOrFail($id);
        return view('laporan.print_nota', compact('transaksi'));
    }
}
