<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StatistikController extends Controller
{
    public function statistik()
    {
        // Total Penjualan Bulanan
        $penjualanBulanan = DB::table('products')
            ->select(DB::raw('MONTHNAME(created_at) as bulan, SUM(stok_terjual * harga) as total_pendapatan'))
            ->groupBy('bulan')
            ->orderBy(DB::raw('MONTH(created_at)')) // Urutkan berdasarkan bulan
            ->get();

        // Produk Terlaris
        $produkTerlaris = DB::table('products')
            ->select('nama', DB::raw('SUM(stok_terjual) as total_terjual'))
            ->groupBy('nama')
            ->orderBy('total_terjual', 'desc')
            ->limit(5)
            ->get();

        // Statistik Transaksi
        $totalTransaksi = DB::table('products')->sum('stok_terjual');

        return view('statistik.index', compact('penjualanBulanan', 'produkTerlaris', 'totalTransaksi'));
    }
}
