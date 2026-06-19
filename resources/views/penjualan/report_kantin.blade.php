@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Laporan Penjualan Kantin</h2>

        <!-- Tambahkan Tombol Kembali -->
        <div class="d-flex justify-content-between mb-3">

            <div class="dropdown">
                <button class="btn btn-primary dropdown-toggle" type="button" id="dropdownMenuButton" data-bs-toggle="dropdown"
                    aria-expanded="false">
                    Pilih Laporan
                </button>
                <ul class="dropdown-menu" aria-labelledby="dropdownMenuButton">
                    <li><a class="dropdown-item" href="{{ route('penjualan.index') }}">Laporan Penjualan Produk</a></li>
                    <li><a class="dropdown-item" href="{{ route('penjualan.report_kantin') }}">Laporan Penjualan Kantin</a>
                    </li>
                    <li><a class="dropdown-item" href="{{ route('penjualan.report_event') }}">Laporan Penjualan Event</a>
                    </li>
                    <li><a class="dropdown-item" href="{{ route('statistik.index') }}">Statistik</a>
                    </li>
                </ul>
            </div>
        </div>

        <!-- Tabel Laporan Penjualan Kantin -->
        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Kantin</th>
                    <th>Nama Produk</th>
                    <th>Total Stok</th>
                    <th>Stok Terjual</th>
                    <th>Sisa Stok</th>
                    <th>Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @foreach ($reportData as $index => $data)
                    <tr>
                        <td>{{ $index + 1 }}</td>
                        <td>{{ $data['nama_kantin'] }}</td>
                        <td>{{ $data['nama_produk'] }}</td>
                        <td>{{ $data['total_stok'] }}</td>
                        <td>{{ $data['stok_terjual'] }}</td>
                        <td>{{ $data['sisa_stok'] }}</td>
                        <td>{{ 'Rp ' . number_format($data['total_pendapatan'], 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            </tbody>
            <tfoot>
                <tr class="table-dark">
                    <td colspan="3" class="text-center">Grand Total</td>
                    <td>{{ $grandTotal['total_stok'] }}</td>
                    <td>{{ $grandTotal['stok_terjual'] }}</td>
                    <td>{{ $grandTotal['sisa_stok'] }}</td>
                    <td>{{ 'Rp ' . number_format($grandTotal['total_pendapatan'], 0, ',', '.') }}</td>
                </tr>
            </tfoot>
        </table>

        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary">Kembali</a>

    </div>
@endsection
