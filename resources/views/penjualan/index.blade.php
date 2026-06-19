@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Laporan Penjualan</h2>
        <!-- Filter -->
        <form action="{{ route('penjualan.index') }}" method="GET" class="mb-4">
            <div class="row g-3 align-items-center">
                <div class="col-auto">
                    <input type="date" name="filter_date" class="form-control" value="{{ request('filter_date') }}">
                </div>
                <div class="col-auto">
                    <select name="filter_tujuan" class="form-select">
                        <option value="">-- Semua Tujuan --</option>
                        <option value="kantin" {{ request('filter_tujuan') == 'kantin' ? 'selected' : '' }}>Kantin</option>
                        <option value="event" {{ request('filter_tujuan') == 'event' ? 'selected' : '' }}>Event</option>
                        <option value="pre_order" {{ request('filter_tujuan') == 'pre_order' ? 'selected' : '' }}>Pre-Order
                        </option>
                    </select>
                </div>

                <div class="col-auto">
                    <button type="submit" class="btn btn-primary">Filter</button>
                    <a href="{{ route('penjualan.pdf', ['filter_date' => request('filter_date'), 'filter_tujuan' => request('filter_tujuan')]) }}"
                        class="btn btn-success">Download PDF</a>
                </div>

                <div class="d-flex justify-content-between mb-3">
                    <a href="{{ route('penjualan.chart') }}" class="btn btn-info">Lihat Statistik</a>
                </div>

            </div>
        </form>
        <!-- Tabel Penjualan -->
        <table class="table table-bordered table-striped">
            <thead>
                <tr class="text-center">
                    <th>Tanggal</th>
                    <th>Tujuan</th>
                    <th>Nama Produk</th>
                    <th>Total Stok Dikirim</th>
                    <th>Total Pendapatan</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($penjualan as $item)
                    <tr>
                        <td class="text-center">{{ \Carbon\Carbon::parse($item->tanggal_pesanan)->format('d-m-Y') }}</td>
                        <td>
                            @if ($item->kantin)
                                Kantin: {{ $item->kantin->nama_kantin }}
                            @elseif ($item->event)
                                Event: {{ $item->event->nama }}
                            @elseif ($item->preOrder)
                                Pre-Order: {{ $item->preOrder->customer->nama }}
                            @else
                                -
                            @endif
                        </td>
                        <td>{{ $item->produk->nama }}</td>
                        <td class="text-center">{{ $item->jumlah }}</td>
                        <td class="text-center">Rp {{ number_format($item->jumlah * $item->produk->harga, 0, ',', '.') }}
                        </td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="5" class="text-center">Tidak ada data penjualan.</td>
                    </tr>
                @endforelse
            </tbody>
            <tfoot>
                <tr>
                    <td colspan="4" class="text-end"><strong>Grand Total Pendapatan:</strong></td>
                    <td><strong>{{ 'Rp ' . number_format($grandTotal, 0, ',', '.') }}</strong></td>
                </tr>
            </tfoot>
        </table>
    </div>
@endsection
