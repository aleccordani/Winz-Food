<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\PreOrder;
use App\Models\Produk;
use App\Models\Customer;
//use Carbon\Carbon;


class PreOrderController extends Controller
{
    public function index()
    {
        $preOrders = PreOrder::with('pesanan.produk', 'customer')->get();
        return view('preorder.index', compact('preOrders'));
    }

    public function create()
    {
        //$products = Produk::all(); // Ambil semua produk untuk dropdown
        $customers = Customer::all();
        return view('preorder.create', compact('customers'));
    }

    public function store(Request $request)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'ready_date' => 'required|date',
            'status' => 'required|in:pending,diproses,selesai,dibatalkan',
        ]);

        PreOrder::create([
            'customer_id' => $request->customer_id,
            'ready_date' => $request->ready_date,
            'status' => $request->status,
        ]);

        return redirect()->route('preorder.index')->with('success', 'Pre-Order berhasil ditambahkan.');
    }

    public function edit(PreOrder $preorder)
    {
        $customers = Customer::all();
        return view('preorder.edit', compact('preorder', 'customers'));
    }


    public function update(Request $request, PreOrder $preorder)
    {
        $request->validate([
            'customer_id' => 'required|exists:customers,id',
            'ready_date' => 'required|date',
            'status' => 'required|in:pending,diproses,selesai,dibatalkan',
        ]);

        $preorder->update([
            'customer_id' => $request->customer_id,
            'ready_date' => $request->ready_date,
            'status' => $request->status,
        ]);

        return redirect()->route('preorder.index')->with('success', 'Pre-Order berhasil diperbarui.');
    }


    public function destroy(PreOrder $preorder)
    {
        $preorder->delete();

        return redirect()->route('preorder.index')->with('success', 'Pre-Order berhasil dihapus.');
    }
}
