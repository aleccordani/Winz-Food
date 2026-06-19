@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Laporan Penjualan Event</h2>

        <div class="d-flex justify-content-start mb-4">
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

        <table class="table table-bordered table-striped">
            <thead class="table-dark">
                <tr>
                    <th>No</th>
                    <th>Nama Event</th>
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
                        <td rowspan="{{ $data['produk']->count() + 1 }}">{{ $index + 1 }}</td>
                        <td rowspan="{{ $data['produk']->count() + 1 }}">{{ $data['nama_event'] }}</td>
                        @if ($data['produk']->count() > 0)
                            @foreach ($data['produk'] as $product)
                    <tr>
                        <td>{{ $product->nama }}</td>
                        <td>{{ $product->stok }}</td>
                        <td>{{ $product->stok_terjual }}</td>
                        <td>{{ $product->stok - $product->stok_terjual }}</td>
                        <td>{{ 'Rp ' . number_format($product->stok_terjual * $product->harga, 0, ',', '.') }}</td>
                    </tr>
                @endforeach
            @else
                <tr>
                    <td colspan="5" class="text-center">Tidak ada produk untuk event ini.</td>
                </tr>
                @endif
                </tr>
                @endforeach
            </tbody>
            <tfoot class="table-dark">
                <tr>
                    <th colspan="3" class="text-center">Grand Total</th>
                    <th>{{ $totalStok }}</th>
                    <th>{{ $totalStokTerjual }}</th>
                    <th>{{ $totalSisaStok }}</th>
                    <th>{{ 'Rp ' . number_format($totalPendapatan, 0, ',', '.') }}</th>
                </tr>
            </tfoot>
        </table>

        <a href="{{ route('penjualan.index') }}" class="btn btn-secondary mt-4">Kembali</a>

    </div>
@endsection
