@extends('layouts.app')

@section('content')
    <div class="container">
        <h4 class="mt-4">Daftar Produk di Kantin Ini</h4>
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>stok </th>
                </tr>
            </thead>
            <tbody>
                @foreach ($pesanans as $pesanan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pesanan->produk->nama }}</td>
                        <td>{{ $pesanan->jumlah }}</td>
                    </tr>
                @endforeach
            </tbody>
        </table>
        <a href="{{ route('kantin.index') }}" class="btn btn-secondary">Kembali</a>
    </div>
@endsection
