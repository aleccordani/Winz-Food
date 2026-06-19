@extends('layouts.app')

@section('content')
    <div class="container mt-4">
        <h2>Statistik Penjualan (Chart)</h2>

        <form method="GET" action="{{ route('penjualan.chart') }}" class="row mb-3">
            <div class="col-md-3">
                <select name="month" class="form-control">
                    <option value="">Pilih Bulan</option>
                    @for ($i = 1; $i <= 12; $i++)
                        <option value="{{ $i }}" {{ request('month') == $i ? 'selected' : '' }}>
                            {{ \Carbon\Carbon::create()->month($i)->translatedFormat('F') }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <select name="year" class="form-control">
                    <option value="">Pilih Tahun</option>
                    @for ($i = date('Y'); $i >= 2020; $i--)
                        <option value="{{ $i }}" {{ request('year') == $i ? 'selected' : '' }}>
                            {{ $i }}
                        </option>
                    @endfor
                </select>
            </div>
            <div class="col-md-3">
                <button type="submit" class="btn btn-primary">Filter</button>
            </div>
        </form>

        <div class="form-group mb-3">
            <label for="chartType">Pilih Jenis Chart:</label>
            <select id="chartType" class="form-control" onchange="toggleChart()">
                <option value="bar">Bar Chart - Stok Terjual per Produk</option>
                <option value="line">Line Chart - Pendapatan Bulanan</option>
                <option value="pie">Pie Chart - Kontribusi Tujuan Pesanan</option>
            </select>
        </div>

        <div class="chart-container">
            <div id="barChartContainer" class="chart-box">
                <canvas id="barChart"></canvas>
            </div>

            <div id="lineChartContainer" class="chart-box" style="display: none;">
                <canvas id="lineChart"></canvas>
            </div>

            <div id="pieChartContainer" class="chart-box" style="display: none;">
                <canvas id="pieChart"></canvas>
            </div>
        </div>
    </div>

    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>

    <script>
        const barChartCtx = document.getElementById('barChart').getContext('2d');
        const lineChartCtx = document.getElementById('lineChart').getContext('2d');
        const pieChartCtx = document.getElementById('pieChart').getContext('2d');

        const barChart = new Chart(barChartCtx, {
            type: 'bar',
            data: {
                labels: @json($productNames),
                datasets: [{
                    label: 'Jumlah Stok Terjual',
                    data: @json($stokTerjual),
                    backgroundColor: 'rgba(54, 162, 235, 0.5)',
                    borderColor: 'rgba(54, 162, 235, 1)',
                    borderWidth: 1
                }]
            }
        });

        const lineChart = new Chart(lineChartCtx, {
            type: 'line',
            data: {
                labels: @json($bulanLabels),
                datasets: [{
                    label: 'Pendapatan Bulanan',
                    data: @json(array_values($pendapatanBulanan)),
                    backgroundColor: 'rgba(75, 192, 192, 0.5)',
                    borderColor: 'rgba(75, 192, 192, 1)',
                    borderWidth: 1,
                    fill: true,
                }]
            }
        });

        const pieChart = new Chart(pieChartCtx, {
            type: 'pie',
            data: {
                labels: @json($tujuanLabels),
                datasets: [{
                    data: @json($tujuanData),
                    backgroundColor: ['#FF6384', '#36A2EB', '#FFCE56']
                }]
            }
        });

        function toggleChart() {
            const chartType = document.getElementById('chartType').value;
            document.getElementById('barChartContainer').style.display = chartType === 'bar' ? 'block' : 'none';
            document.getElementById('lineChartContainer').style.display = chartType === 'line' ? 'block' : 'none';
            document.getElementById('pieChartContainer').style.display = chartType === 'pie' ? 'block' : 'none';
        }
    </script>
@endsection
