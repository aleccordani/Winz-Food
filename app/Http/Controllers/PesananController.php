<?php

namespace App\Http\Controllers;
use Illuminate\Support\Facades\DB;

use Illuminate\Http\Request;
use App\Models\Pesanan;
use App\Models\Produk;
use App\Models\Kantin;
use App\Models\Event;
use App\Models\PreOrder;

class PesananController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with('produk', 'kantin', 'event', 'preOrder.customer');

        if ($request->filled('filter_date')) {
            $query->whereDate('tanggal_pesanan', $request->filter_date);
        }

        $pesanans = $query->orderBy('tanggal_pesanan', 'asc')->get();

        return view('pesanan.index', compact('pesanans'));
    }

    public function create()
    {
        $products = Produk::all();
        $kantins = Kantin::all();
        $events = Event::all();
        $preOrders = PreOrder::with('customer')->get(); // Memuat customer

        return view('pesanan.create', compact('products', 'kantins', 'events', 'preOrders'));
    }

    public function store(Request $request)
    {
        $customerName = '-';
        $contact = '-';

        if ($request->pre_order_id) {
            $preOrder = PreOrder::with('customer')->find($request->pre_order_id);
            $customerName = $preOrder->customer->nama ?? '-';
            $contact = $preOrder->customer->contact ?? '-';
        }

        $request->validate([
            'tanggal_pesanan' => 'required|date',
            'produk_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'status' => 'required|in:pending,diproses,selesai',
            'kantin_id' => 'nullable|exists:kantin,id',
            'event_id' => 'nullable|exists:event,id',
            'pre_order_id' => 'nullable|exists:pre_order,id',
        ]);

        $produk = Produk::findOrFail($request->produk_id);

        if ($request->jumlah > $produk->stok) {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
        }

        // Kurangi stok produk
        $produk->stok -= $request->jumlah;
        $produk->save();

        Pesanan::create([
            'produk_id' => $request->produk_id,
            'customer_name' => $customerName,
            'contact' => $contact,
            'tanggal_pesanan' => $request->tanggal_pesanan,
            'jumlah' => $request->jumlah,
            'total_harga' => $produk->harga * $request->jumlah,
            'status' => $request->status,
            'kantin_id' => $request->kantin_id ?? null,
            'event_id' => $request->event_id ?? null,
            'pre_order_id' => $request->pre_order_id ?? null,
        ]);

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil ditambahkan.');
    }

    public function edit(Pesanan $pesanan)
    {
        $products = Produk::all();
        $kantins = Kantin::all();
        $events = Event::all();
        $preOrders = PreOrder::with('customer')->get();

        return view('pesanan.edit', compact('pesanan', 'products', 'kantins', 'events', 'preOrders'));
    }

    public function update(Request $request, Pesanan $pesanan)
    {
        $request->validate([
            'tanggal_pesanan' => 'required|date',
            'produk_id' => 'required|exists:products,id',
            'jumlah' => 'required|integer|min:1',
            'status' => 'required|in:pending,diproses,selesai',
            'kantin_id' => 'nullable|exists:kantin,id',
            'event_id' => 'nullable|exists:event,id',
            'pre_order_id' => 'nullable|exists:pre_order,id',
        ]);

        $produkBaru = Produk::findOrFail($request->produk_id);
        $produkLama = Produk::findOrFail($pesanan->produk_id);

        // Kembalikan stok lama
        $produkLama->stok += $pesanan->jumlah;
        $produkLama->save();

        // Cek stok baru
        if ($request->jumlah > $produkBaru->stok) {
            return redirect()->back()->with('error', 'Stok produk tidak mencukupi.');
        }

        // Kurangi stok baru
        $produkBaru->stok -= $request->jumlah;
        $produkBaru->save();

        $pesanan->update([
            'tanggal_pesanan' => $request->tanggal_pesanan,
            'produk_id' => $request->produk_id,
            'jumlah' => $request->jumlah,
            'total_harga' => $produkBaru->harga * $request->jumlah,
            'status' => $request->status,
            'kantin_id' => $request->kantin_id,
            'event_id' => $request->event_id,
            'pre_order_id' => $request->pre_order_id,
        ]);

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil diperbarui.');
    }

    public function destroy(Pesanan $pesanan)
    {
        $produk = Produk::findOrFail($pesanan->produk_id);
        $produk->stok += $pesanan->jumlah;
        $produk->save();

        $pesanan->delete();

        return redirect()->route('pesanan.index')->with('success', 'Pesanan berhasil dihapus.');
    }

    public function getProdukByTanggal(Request $request)
    {
        $tanggal = $request->tanggal;

        $products = Produk::whereDate('created_at', $tanggal)->get();

        return response()->json($products);
    }

}
