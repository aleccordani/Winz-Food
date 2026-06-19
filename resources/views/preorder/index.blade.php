@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Daftar Pre-Order</h2>
        <a href="{{ route('preorder.create') }}" class="btn btn-primary mb-3">Tambah Pre-Order</a>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Nama Customer</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Tanggal Ready</th>
                    <th>Sisa Hari</th>
                    <th>Status</th>
                    <th>Aksi</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($preOrders as $preorder)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $preorder->customer->nama ?? '-' }}</td>
                        <td>{{ $preorder->pesanan->produk->nama ?? '-' }}</td> <!-- Ini yang kamu tanyakan -->
                        <td>{{ $preorder->pesanan->jumlah ?? '-' }}</td> <!-- Ini yang kamu tanyakan -->
                        <td>{{ \Carbon\Carbon::parse($preorder->ready_date)->format('d-m-Y') }}</td>
                        <td>
                            @php
                                $daysLeft = \Carbon\Carbon::now()->diffInDays(
                                    \Carbon\Carbon::parse($preorder->ready_date),
                                    false,
                                );
                            @endphp
                            {{ $daysLeft >= 0 ? $daysLeft . ' hari lagi' : 'Sudah lewat' }}
                        </td>
                        <td>
                            <span
                                class="badge bg-{{ $preorder->status == 'pending' ? 'warning' : ($preorder->status == 'selesai' ? 'success' : 'danger') }}">
                                {{ ucfirst($preorder->status) }}
                            </span>
                        </td>
                        <td>
                            <a href="{{ route('preorder.edit', $preorder->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit</a>
                            <form action="{{ route('preorder.destroy', $preorder->id) }}" method="POST"
                                style="display:inline;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus pre-order ini?')">
                                    <i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="8" class="text-center text-muted">Belum ada pre-order.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
