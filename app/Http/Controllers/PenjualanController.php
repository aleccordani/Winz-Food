<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use App\Models\Kantin;
use App\Models\Event;
use App\Models\Pesanan;
use Illuminate\Support\Facades\DB;
use Carbon\Carbon;

use Barryvdh\DomPDF\Facade\Pdf;


class PenjualanController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with('produk', 'kantin', 'event', 'preOrder.customer');

        // Filter Tanggal
        if ($request->filled('filter_date')) {
            $query->whereDate('tanggal_pesanan', $request->filter_date);
        }

        // Filter Tujuan (Kantin, Event, Pre-Order)
        if ($request->filled('filter_tujuan')) {
            if ($request->filter_tujuan === 'kantin') {
                $query->whereNotNull('kantin_id');
            } elseif ($request->filter_tujuan === 'event') {
                $query->whereNotNull('event_id');
            } elseif ($request->filter_tujuan === 'pre_order') {
                $query->whereNotNull('pre_order_id');
            }
        }

        $penjualan = $query->orderBy('tanggal_pesanan', 'asc')->get();
        $grandTotal = $penjualan->sum('total_harga');

        return view('penjualan.index', compact('penjualan', 'grandTotal'));
    }

    public function statistik(Request $request)
    {
        $query = Pesanan::with('produk', 'kantin', 'event', 'preOrder.customer');

        // Filter Berdasarkan Tanggal
        if ($request->filled('start_date') && $request->filled('end_date')) {
            $query->whereBetween('tanggal_pesanan', [$request->start_date, $request->end_date]);
        }

        // Filter Berdasarkan Tujuan
        if ($request->filled('tujuan')) {
            if ($request->tujuan == 'kantin') {
                $query->whereNotNull('kantin_id');
            } elseif ($request->tujuan == 'event') {
                $query->whereNotNull('event_id');
            } elseif ($request->tujuan == 'pre_order') {
                $query->whereNotNull('pre_order_id');
            }
        }

        // Filter Berdasarkan Produk
        if ($request->filled('produk_id')) {
            $query->where('produk_id', $request->produk_id);
        }

        $pesanans = $query->orderBy('tanggal_pesanan', 'asc')->get();


        // Ambil produk buat dropdown
        $produks = Produk::all();

        return view('penjualan.statistik', compact('pesanans', 'produks'));
    }

    public function chart(Request $request)
    {
        $query = Pesanan::with('produk', 'kantin', 'event', 'preOrder.customer');

        // Filter bulan dan tahun
        if ($request->filled('month') && $request->filled('year')) {
            $query->whereMonth('tanggal_pesanan', $request->month)
                ->whereYear('tanggal_pesanan', $request->year);
        }

        $pesanans = $query->get();

        // Bar Chart (Jumlah Stok Terjual per Produk)
        $productNames = [];
        $stokTerjual = [];

        foreach ($pesanans->groupBy('produk.nama') as $productName => $orders) {
            $productNames[] = $productName;
            $stokTerjual[] = $orders->sum('jumlah');
        }

        // Line Chart (Pendapatan Bulanan)
        $bulanLabels = [
            'Januari',
            'Februari',
            'Maret',
            'April',
            'Mei',
            'Juni',
            'Juli',
            'Agustus',
            'September',
            'Oktober',
            'November',
            'Desember'
        ];
        $pendapatanBulanan = array_fill(1, 12, 0);

        foreach ($pesanans as $pesanan) {
            $bulan = (int) \Carbon\Carbon::parse($pesanan->tanggal_pesanan)->format('m');
            $pendapatanBulanan[$bulan] += $pesanan->total_harga;
        }

        // Data kosong untuk Pie Chart biar aman
        $tujuanLabels = [];
        $tujuanData = [];

        return view('penjualan.chart', compact(
            'productNames',
            'stokTerjual',
            'bulanLabels',
            'pendapatanBulanan',
            'tujuanLabels',
            'tujuanData',
            'request'
        ));
    }



    public function downloadPdf(Request $request)
    {
        $query = Pesanan::with('produk', 'kantin', 'event', 'preOrder.customer');

        if ($request->filled('filter_date')) {
            $query->whereDate('tanggal_pesanan', $request->filter_date);
        }

        if ($request->filled('filter_tujuan')) {
            if ($request->filter_tujuan === 'kantin') {
                $query->whereNotNull('kantin_id');
            } elseif ($request->filter_tujuan === 'event') {
                $query->whereNotNull('event_id');
            } elseif ($request->filter_tujuan === 'pre_order') {
                $query->whereNotNull('pre_order_id');
            }
        }

        $penjualan = $query->orderBy('tanggal_pesanan', 'asc')->get();

        $pdf = PDF::loadView('penjualan.pdf', compact('penjualan'));
        return $pdf->download('laporan_penjualan.pdf');
    }


}
