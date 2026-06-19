@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3 text-center">Report Produk</h2>

        <!-- Form Filter -->
        <form action="{{ route('produk.report') }}" method="GET" class="mb-4">
            <div class="row">
                <div class="col-md-3">
                    <select name="month" class="form-select">
                        <option value="">-- Pilih Bulan --</option>
                        @for ($m = 1; $m <= 12; $m++)
                            <option value="{{ $m }}" {{ request('month') == $m ? 'selected' : '' }}>
                                {{ \Carbon\Carbon::create()->month($m)->translatedFormat('F') }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-3">
                    <select name="year" class="form-select">
                        <option value="">-- Pilih Tahun --</option>
                        @for ($y = date('Y'); $y >= 2020; $y--)
                            <option value="{{ $y }}" {{ request('year') == $y ? 'selected' : '' }}>
                                {{ $y }}
                            </option>
                        @endfor
                    </select>
                </div>
                <div class="col-md-2">
                    <button type="submit" class="btn btn-primary">Filter</button>
                </div>
            </div>
        </form>

        <!-- Tabel Report Produk -->
        <table class="table table-bordered table-striped">
            <thead>
                <tr>
                    <th>No</th>
                    <th>Nama Produk</th>
                    <th>Stok Terjual</th>
                    <th>Total Harga</th>
                </tr>
            </thead>
            <tbody>
                @forelse ($reportData as $item)
                    <tr>
                        <td>{{ $loop->iteration }}</td>
                        <td>{{ $item['nama'] }}</td>
                        <td>{{ $item['stokTerjual'] }}</td>
                        <td>{{ 'Rp ' . number_format($item['totalHarga'], 0, ',', '.') }}</td>
                    </tr>
                @empty
                    <tr>
                        <td colspan="4" class="text-center">Tidak ada data tersedia.</td>
                    </tr>
                @endforelse
                <tr>
                    <td colspan="2" class="text-end"><strong>Grand Total</strong></td>
                    <td><strong>{{ $grandTotalStok }}</strong></td>
                    <td><strong>{{ 'Rp ' . number_format($grandTotalHarga, 0, ',', '.') }}</strong></td>
                </tr>
            </tbody>
        </table>
    </div>
@endsection
