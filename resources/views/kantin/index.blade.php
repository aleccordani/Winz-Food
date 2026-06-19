@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Daftar Kantin</h2>

        <!-- Tombol Tambah -->
        <div class="d-flex justify-content-between mb-4">
            <a href="{{ route('kantin.create') }}" class="btn btn-primary">Tambah Kantin</a>
        </div>

        <form action="{{ route('kantin.index') }}" method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <input type="date" name="filter_date" class="form-control" value="{{ request('filter_date') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>


        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Kantin</th>
                    <th>Tanggal</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($kantins as $kantin)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $kantin->nama_kantin }}</td>
                        <td>{{ \Carbon\Carbon::parse($kantin->tanggal)->format('d-m-Y') }}</td>
                        <td>
                            <a href="{{ route('kantin.show', $kantin->id) }}" class="btn btn-info btn-sm">
                                <i class="bi bi-eye"></i> Detail</a>
                            <a href="{{ route('kantin.edit', $kantin->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit</a>
                            <form action="{{ route('kantin.destroy', $kantin->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus kantin ini?')">
                                    <i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada kantin ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
        <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>

    </div>
@endsection
