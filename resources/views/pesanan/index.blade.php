@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Daftar Pesanan</h2>
        <a href="{{ route('pesanan.create') }}" class="btn btn-primary mb-3">Tambah Pesanan</a>

        @if (session('success'))
            <div class="alert alert-success">{{ session('success') }}</div>
        @endif

        <!-- Form Filter Tanggal -->
        <form action="{{ route('pesanan.index') }}" method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-4">
                    <label for="filter_date" class="form-label">Filter Tanggal Pesanan</label>
                    <input type="date" name="filter_date" id="filter_date" class="form-control"
                        value="{{ request('filter_date') }}">
                </div>
                <div class="col-md-2 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </div>
        </form>

        {{-- <!-- Menampilkan Tujuan Unik -->
        @php
            $tujuanUnik = collect($pesanans)
                ->map(function ($pesanan) {
                    if ($pesanan->kantin) {
                        return 'Kantin: ' . $pesanan->kantin->nama_kantin;
                    } elseif ($pesanan->event) {
                        return 'Event: ' . $pesanan->event->nama_event;
                    } elseif ($pesanan->preOrder) {
                        return 'Pre-Order: ' . ($pesanan->preOrder->customer->nama ?? '-');
                    }
                    return null;
                })
                ->filter()
                ->unique();
        @endphp --}}

        <table class="table table-bordered">
            <thead>
                <tr>
                    <th>Tanggal</th>
                    <th>Tujuan</th>
                    <th>Nama Produk</th>
                    <th>Total Stok Dikirim</th>
                    <th>Aksi</th> <!-- Tambah kolom aksi -->
                </tr>
            </thead>
            <tbody>
                @foreach ($pesanans as $pesanan)
                    <tr>
                        <td>{{ \Carbon\Carbon::parse($pesanan->tanggal_pesanan)->format('d-m-Y') }}</td>
                        <td>
                            @if ($pesanan->kantin)
                                Kantin: {{ $pesanan->kantin->nama_kantin }}
                            @elseif($pesanan->event)
                                Event: {{ $pesanan->event->nama ?? 'Tidak Diketahui' }}
                            @elseif($pesanan->preOrder)
                                Pre-Order: {{ $pesanan->preOrder->customer->nama ?? '-' }}
                            @endif
                        </td>
                        <td>{{ $pesanan->produk->nama }}</td>
                        <td>{{ $pesanan->jumlah }}</td>
                        <td>
                            <a href="{{ route('pesanan.edit', $pesanan->id) }}" class="btn btn-warning btn-sm">
                                <i class="bi bi-pencil"></i> Edit</a>
                            <form action="{{ route('pesanan.destroy', $pesanan->id) }}" method="POST"
                                style="display:inline-block;">
                                @csrf
                                @method('DELETE')
                                <button type="submit" class="btn btn-danger btn-sm"
                                    onclick="return confirm('Yakin ingin menghapus pesanan ini?')">
                                    <i class="bi bi-trash"></i> Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
            </tbody>
        </table>

    </div>
@endsection
