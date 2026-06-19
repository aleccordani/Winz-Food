@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Daftar Customer</h2>
        <a href="{{ route('customer.create') }}" class="btn btn-primary mb-3">Tambah Customer</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama</th>
                    <th>Contact</th>
                    <th>Alamat</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($customers as $customer)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $customer->nama }}</td>
                        <td>{{ $customer->contact }}</td>
                        <td>{{ $customer->alamat }}</td>
                        <td>
                            <form action="{{ route('customer.destroy', $customer->id) }}" method="POST"
                                onsubmit="return confirm('Yakin ingin menghapus customer ini?')">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm">
                                    <i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center text-muted">Belum ada customer.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
