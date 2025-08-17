@extends('layout')

@section('content')
<form action="{{ route('laporan.update', $transaksi->id) }}" method="POST">
    @csrf
    @method('PUT')

    <div class="mb-3">
        <label for="nama_pembeli">Nama Pembeli</label>
        <input type="text" name="nama_pembeli" class="form-control" value="{{ old('nama_pembeli', $transaksi->nama_pembeli) }}" required>
    </div>

    <div class="mb-3">
        <label for="produk_id">Produk</label>
        <select name="produk_id" class="form-control" required>
            @foreach ($produks as $produk)
                <option value="{{ $produk->id }}" {{ $produk->id == $transaksi->produk_id ? 'selected' : '' }}>
                    {{ $produk->nama }} - Rp {{ number_format($produk->harga, 0, ',', '.') }}
                </option>
            @endforeach
        </select>
    </div>

    <div class="mb-3">
        <label for="jumlah">Jumlah</label>
        <input type="number" name="jumlah" class="form-control" value="{{ old('jumlah', $transaksi->jumlah) }}" required>
    </div>

    <div class="mb-3">
        <label for="total">Total</label>
        <input type="number" name="total" class="form-control" value="{{ old('total', $transaksi->total) }}" required>
    </div>

    <button type="submit" class="btn btn-primary">Update Transaksi</button>
</form>
@if(!Auth::check())
    <script>window.location.href = "../login";</script>
@endif
