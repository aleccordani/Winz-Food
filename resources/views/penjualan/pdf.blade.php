<!DOCTYPE html>
<html lang="id">

<head>
    <meta charset="UTF-8">
    <title>Laporan Penjualan</title>
    <style>
        body {
            font-family: sans-serif;
        }

        table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 10px;
        }

        table,
        th,
        td {
            border: 1px solid black;
        }

        th,
        td {
            padding: 8px;
            text-align: center;
        }

        th {
            background-color: #f2f2f2;
        }
    </style>
</head>

<body>
    <h3>Laporan Penjualan</h3>

    <table>
        <thead>
            <tr>
                <th>Tanggal</th>
                <th>Tujuan</th>
                <th>Nama Produk</th>
                <th>Total Stok Dikirim</th>
                <th>Total Pendapatan</th>
            </tr>
        </thead>
        <tbody>
            @forelse ($penjualan as $item)
                <tr>
                    <td>{{ \Carbon\Carbon::parse($item->tanggal_pesanan)->format('d-m-Y') }}</td>
                    <td>
                        @if ($item->kantin)
                            Kantin: {{ $item->kantin->nama_kantin }}
                        @elseif ($item->event)
                            Event: {{ $item->event->nama }}
                        @elseif ($item->preOrder)
                            Pre-Order: {{ $item->preOrder->customer->nama }}
                        @else
                            -
                        @endif
                    </td>
                    <td>{{ $item->produk->nama }}</td>
                    <td>{{ $item->jumlah }}</td>
                    <td>Rp {{ number_format($item->jumlah * $item->produk->harga, 0, ',', '.') }}</td>
                </tr>
            @empty
                <tr>
                    <td colspan="5">Tidak ada data penjualan.</td>
                </tr>
            @endforelse
        </tbody>
    </table>
</body>

</html>
