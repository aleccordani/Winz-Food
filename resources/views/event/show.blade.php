@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Detail Event</h2>
        <table class="table table-bordered">
            <tr>
                <th>Nama Event</th>
                <td>{{ $event->nama }}</td>
            </tr>
            <tr>
                <th>Deskripsi</th>
                <td>{{ $event->deskripsi }}</td>
            </tr>
            <tr>
                <th>Tanggal Mulai</th>
                <td>{{ \Carbon\Carbon::parse($event->tanggal_mulai)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th>Tanggal Berakhir</th>
                <td>{{ \Carbon\Carbon::parse($event->tanggal_berakhir)->format('d-m-Y') }}</td>
            </tr>
            <tr>
                <th>Range Hari</th>
                <td>{{ $event->range_hari }} hari</td>
            </tr>
            <tr>
                <th>Lokasi</th>
                <td>{{ $event->lokasi }}</td>
            </tr>
        </table>

        <h4 class="mt-4">Daftar Produk di Event Ini</h4>
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Harga</th>
                    <th>Jumlah (Dikirim)</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $pesanan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pesanan->produk->nama }}</td>
                        <td>{{ 'Rp ' . number_format($pesanan->produk->harga, 0, ',', '.') }}</td>
                        <td>{{ $pesanan->jumlah }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada produk di event ini.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

        <a href="{{ route('event.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
@endsection
