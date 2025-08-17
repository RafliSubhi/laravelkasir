@extends('layout')

@section('content')
    <div class="container mt-4">
        <h3 class="text-center mb-4">Laporan Transaksi</h3>
        <!-- Menampilkan Transaksi Berdasarkan Tanggal -->
        @foreach ($laporan->groupBy(function ($date) {
            return $date->created_at->format('d-m-Y');
        }) as $tanggal => $transaksis)
            <div class="mt-4">
                <h4 class="text">Tanggal: {{ $tanggal }}</h4>
                <!-- Form untuk Menghapus Per Hari -->
                <!-- Tombol untuk menghapus semua transaksi pada tanggal hari ini -->
                <form action="{{ route('laporan.hapus.perhari') }}" method="POST">
                    @csrf
                    <input type="hidden" name="tanggal" value="{{ $tanggal }}">
                </form>
                <table class="table table-striped table-bordered">
                    <thead class="table-dark">
                        <tr>
                            <th scope="col">Nama Pembeli</th>
                            <th scope="col">Alamat</th>
                            <th scope="col">Email</th>
                            <th scope="col">No HP</th>
                            <th scope="col">Total Transaksi</th>
                            <th scope="col">Aksi</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach ($transaksis as $transaksi)
                            <tr>
                                <td>{{ $transaksi->nama_pembeli }}</td>
                                <td>{{ $transaksi->alamat }}</td>
                                <td>{{ $transaksi->email }}</td>
                                <td>{{ $transaksi->no_hp }}</td>
                                <td>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</td>
                                <td>
                                    <!-- Tombol Hapus Transaksi -->
                                    <form action="{{ route('laporan.hapus.transaksi', $transaksi->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus transaksi ini?')">Hapus</button>
                                    </form>

                                    <!-- Tombol Print Nota -->
                                    <a href="{{ route('laporan.print', $transaksi->id) }} " target="_blank"
                                        class="btn btn-info btn-sm">Print Nota</a>
                                </td>
                            </tr>
                        @endforeach
                    </tbody>
                </table>
            </div>
        @endforeach
    </div>
    @if (!Auth::check())
        <script>
            window.location.href = "../login";
        </script>
    @endif
@endsection 