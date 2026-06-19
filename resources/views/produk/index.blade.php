@extends('layouts.app')

<style>
    .table th,
    .table td {
        vertical-align: middle;
        white-space: nowrap;
    }

    .table td.text-truncate {
        max-width: 150px;
        overflow: hidden;
        text-overflow: ellipsis;
    }
</style>

@section('content')
    <div class="container">
        <h2 class="mb-3">Daftar Produk</h2>
        <div class="d-flex justify-content-between mb-4">
            <a href="{{ route('produk.create') }}" class="btn btn-primary">Tambah Produk</a>
            {{-- <a href="{{ route('produk.report') }}" class="btn btn-info">Report Produk</a> --}}
        </div>

        <!-- Form Filter -->
        <form action="{{ route('produk.index') }}" method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <input type="date" name="filter_date" class="form-control" value="{{ request('filter_date') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>

        <!-- Tabel Produk -->
        <table class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th>No</th>
                    <th>Nama</th>
                    <th>Harga</th>
                    <th>Stok</th>
                    <th>Stok Terjual</th>
                    <th>Tanggal Produksi</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($produk as $item)
                    <tr>
                        <td class="text-center">{{ $loop->iteration }}</td>
                        <td class="text-nowrap">{{ $item->nama }}</td>
                        <td class="text-center">{{ 'Rp ' . number_format($item->harga, 0, ',', '.') }}</td>
                        <td class="text-center">{{ $item->stok }}</td>
                        <td class="text-center">{{ $item->stok_terjual }}</td>
                        <td class="text-center">{{ $item->created_at->translatedFormat('d F Y') }}</td>
                        {{-- <td class="text-truncate" style="max-width: 150px;">{{ ucfirst($item->keterangan) ?? '-' }}</td> --}}
                        <td class="text-center">
                            <a href="{{ route('produk.show', $item->id) }}" class="btn btn-info btn-sm">
                                <i class="bi bi-eye"></i> Detail
                            </a>
                            <a href="{{ route('produk.edit', $item->id) }}" class="btn btn-warning btn-sm">Edit
                                <i class="bi bi-pencil"></i>
                            </a>
                            <form action="{{ route('produk.destroy', $item->id) }}" method="POST" style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus produk ini?')">
                                    <i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="9" class="text-center">Tidak ada produk ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>

    </div>
@endsection
