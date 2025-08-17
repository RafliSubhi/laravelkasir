<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Print Nota Transaksi</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            margin: 20px;
            padding: 0;
            color: #333;
        }

        .container {
            width: 100%;
            max-width: 600px;
            margin: 0 auto;
            padding: 20px;
            border: 1px solid #ddd;
            border-radius: 5px;
        }

        .header {
            text-align: center;
            margin-bottom: 20px;
        }

        .header h1 {
            margin: 0;
            font-size: 24px;
        }

        .header p {
            margin: 5px 0;
            font-size: 16px;
        }

        .nota-details {
            margin-top: 20px;
        }

        .nota-details table {
            width: 100%;
            border-collapse: collapse;
        }

        .nota-details th, .nota-details td {
            padding: 8px;
            text-align: left;
            border: 1px solid #ddd;
        }

        .nota-details th {
            background-color: #f4f4f4;
        }

        .footer {
            margin-top: 20px;
            text-align: center;
        }

        /* Print Styles */
        @media print {
            body {
                margin: 0;
                padding: 0;
            }

            .container {
                border: none;
                box-shadow: none;
                width: 100%;
                max-width: none;
            }

            .footer {
                display: none;
            }
        }
    </style>
</head>
<body>

<div class="container">
    <div class="header">
        <h1>Nota Transaksi</h1>
        <p>Nomor Transaksi: {{ $transaksi->id }}</p>
        <p>Tanggal: {{ $transaksi->created_at->format('d-m-Y H:i') }}</p>
    </div>

    <div class="nota-details">
        <h3>Detail Pembelian</h3>
        <table>
            <thead>
                <tr>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah</th>
                    <th>Total</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($transaksi->details as $detail)
    <tr>
        <td>{{ $detail->produk->nama }}</td>
        <td>Rp {{ number_format($detail->produk->harga, 0, ',', '.') }}</td>
        <td>{{ $detail->jumlah }}</td>
        <td>Rp {{ number_format($detail->produk->harga * $detail->jumlah, 0, ',', '.') }}</td>
    </tr>
@endforeach

            </tbody>
        </table>

        <hr>

        <p><strong>Total Pembelian: </strong>Rp {{ number_format($transaksi->total, 0, ',', '.') }}</p>

        <p><strong>Nama Pembeli: </strong>{{ $transaksi->nama_pembeli }}</p>
        <p><strong>Alamat: </strong>{{ $transaksi->alamat }}</p>
        <p><strong>Email: </strong>{{ $transaksi->email }}</p>
        <p><strong>No. HP: </strong>{{ $transaksi->no_hp }}</p>
    </div>

    <div class="footer">
        <p>Terima kasih atas pembelian Anda!</p>
    </div>
</div>

<script>
    window.print();
</script>

</body>
</html>
