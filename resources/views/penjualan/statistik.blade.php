@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-4">Statistik Penjualan</h2>

        <!-- Form Filter -->
        <form action="{{ route('penjualan.statistik') }}" method="GET" class="mb-4">
            <div class="row g-3">
                <div class="col-md-4">
                    <label for="start_date" class="form-label">Tanggal Mulai</label>
                    <input type="date" name="start_date" id="start_date" class="form-control"
                        value="{{ request('start_date') }}">
                </div>
                <div class="col-md-4">
                    <label for="end_date" class="form-label">Tanggal Akhir</label>
                    <input type="date" name="end_date" id="end_date" class="form-control"
                        value="{{ request('end_date') }}">
                </div>
                <div class="col-md-4">
                    <label for="tujuan" class="form-label">Tujuan</label>
                    <select name="tujuan" id="tujuan" class="form-select">
                        <option value="">Semua Tujuan</option>
                        <option value="kantin" {{ request('tujuan') == 'kantin' ? 'selected' : '' }}>Kantin</option>
                        <option value="event" {{ request('tujuan') == 'event' ? 'selected' : '' }}>Event</option>
                        <option value="pre_order" {{ request('tujuan') == 'pre_order' ? 'selected' : '' }}>Pre-Order
                        </option>
                    </select>
                </div>
                <div class="col-md-4">
                    <label for="produk_id" class="form-label">Produk</label>
                    <select name="produk_id" id="produk_id" class="form-select">
                        <option value="">Semua Produk</option>
                        @foreach ($produks as $produk)
                            <option value="{{ $produk->id }}" {{ request('produk_id') == $produk->id ? 'selected' : '' }}>
                                {{ $produk->nama }}</option>
                        @endforeach
                    </select>
                </div>
                <div class="col-md-4 d-flex align-items-end">
                    <button type="submit" class="btn btn-primary w-100">Filter</button>
                </div>
            </div><br>

            <a href="{{ route('penjualan.chart') }}" class="btn btn-info mb-3">Lihat Statistik Chart</a>
        </form>

        <!-- Tabel Statistik -->
        <table class="table table-bordered table-striped">
            <thead class="table-light">
                <tr>
                    <th>No</th>
                    <th>Tanggal</th>
                    <th>Produk</th>
                    <th>Jumlah</th>
                    <th>Total Harga</th>
                    <th>Tujuan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($pesanans as $pesanan)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $pesanan->tanggal_pesanan }}</td>
                        <td>{{ $pesanan->produk->nama }}</td>
                        <td>{{ $pesanan->jumlah }}</td>
                        <td>{{ 'Rp ' . number_format($pesanan->total_harga, 0, ',', '.') }}</td>
                        <td>
                            @if ($pesanan->kantin)
                                Kantin: {{ $pesanan->kantin->nama_kantin }}
                            @elseif ($pesanan->event)
                                Event: {{ $pesanan->event->nama }}
                            @elseif ($pesanan->preOrder)
                                Pre-Order: {{ $pesanan->preOrder->customer->nama }}
                            @else
                                -
                            @endif
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="6" class="text-center">Tidak ada data penjualan ditemukan.</td>
                    </tr>
                @endforelse
            </tbody>
        </table>
    </div>
@endsection
