@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Statistik Penjualan</h2>

        <div class="row">
            <!-- Grafik Penjualan Bulanan -->
            <div class="col-md-6">
                <canvas id="penjualanBulanan"></canvas>
            </div>

            <!-- Produk Terlaris -->
            <div class="col-md-6">
                <canvas id="produkTerlaris"></canvas>
            </div>
        </div>

        <!-- Total Transaksi -->
        <div class="mt-4">
            <h4>Total Transaksi: {{ $totalTransaksi }}</h4>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <script>
        // Data Penjualan Bulanan
        const penjualanBulanan = {
            labels: @json($penjualanBulanan->pluck('bulan')),
            datasets: [{
                label: 'Pendapatan Bulanan',
                data: @json($penjualanBulanan->pluck('total_pendapatan')),
                backgroundColor: 'rgba(75, 192, 192, 0.2)',
                borderColor: 'rgba(75, 192, 192, 1)',
                borderWidth: 1
            }]
        };

        // Data Produk Terlaris
        const produkTerlaris = {
            labels: @json($produkTerlaris->pluck('nama')),
            datasets: [{
                label: 'Produk Terlaris',
                data: @json($produkTerlaris->pluck('total_terjual')),
                backgroundColor: [
                    'rgba(255, 99, 132, 0.2)',
                    'rgba(54, 162, 235, 0.2)',
                    'rgba(255, 206, 86, 0.2)',
                    'rgba(75, 192, 192, 0.2)',
                    'rgba(153, 102, 255, 0.2)'
                ],
                borderColor: [
                    'rgba(255, 99, 132, 1)',
                    'rgba(54, 162, 235, 1)',
                    'rgba(255, 206, 86, 1)',
                    'rgba(75, 192, 192, 1)',
                    'rgba(153, 102, 255, 1)'
                ],
                borderWidth: 1
            }]
        };

        // Render Chart Penjualan Bulanan
        const ctx1 = document.getElementById('penjualanBulanan').getContext('2d');
        new Chart(ctx1, {
            type: 'bar',
            data: penjualanBulanan,
            options: {
                scales: {
                    y: {
                        beginAtZero: true
                    }
                }
            }
        });

        // Render Chart Produk Terlaris
        const ctx2 = document.getElementById('produkTerlaris').getContext('2d');
        new Chart(ctx2, {
            type: 'pie',
            data: produkTerlaris
        });
    </script>
    <a href="{{ route('penjualan.index') }}" class="btn btn-secondary mt-4">Kembali</a>
@endsection
