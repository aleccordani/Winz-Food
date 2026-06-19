<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Kantin;
use App\Models\Pesanan;
use App\Models\Produk;

class KantinController extends Controller
{
    public function index(Request $request)
    {
        $query = Pesanan::with('produk', 'kantin', 'event', 'preOrder.customer');
        $kantins = Kantin::all();

        if ($request->filled('filter_date')) {
            $query->whereDate('tanggal_pesanan', $request->filter_date);
        }

        if ($request->filled('tujuan')) {
            if ($request->tujuan == 'kantin') {
                $query->whereNotNull('kantin_id');
            } elseif ($request->tujuan == 'event') {
                $query->whereNotNull('event_id');
            } elseif ($request->tujuan == 'pre_order') {
                $query->whereNotNull('pre_order_id');
            }
        }

        $pesanans = $query->orderBy('tanggal_pesanan', 'asc')->get();

        return view('kantin.index', compact('kantins'));
    }

    public function create()
    {
        return view('kantin.create'); // Tidak perlu memuat produk karena hanya nama kantin & tanggal
    }

    public function store(Request $request)
    {
        // Validasi input
        $request->validate([
            'nama_kantin' => 'required|string|max:255',
            'tanggal' => 'required|date',
        ]);

        // Simpan data kantin
        Kantin::create([
            'nama_kantin' => $request->nama_kantin,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('kantin.index')->with('success', 'Kantin berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $kantin = Kantin::findOrFail($id); // Ambil data kantin berdasarkan ID
        return view('kantin.edit', compact('kantin'));
    }

    public function update(Request $request, $id)
    {
        // Validasi input
        $request->validate([
            'nama_kantin' => 'required|string|max:255',
            'tanggal' => 'required|date',
        ]);

        // Ambil data kantin berdasarkan ID
        $kantin = Kantin::findOrFail($id);

        // Update data kantin
        $kantin->update([
            'nama_kantin' => $request->nama_kantin,
            'tanggal' => $request->tanggal,
        ]);

        return redirect()->route('kantin.index')->with('success', 'Kantin berhasil diperbarui.');
    }

    public function show($id)
    {
        $kantin = Kantin::findOrFail($id);

        // Ambil data pesanan yang tujuannya ke kantin ini
        $pesanans = $kantin->pesanan()->with('produk')->get();

        return view('kantin.show', compact('kantin', 'pesanans'));
    }

    public function destroy($id)
    {
        $kantin = Kantin::findOrFail($id); // Ambil data kantin berdasarkan ID
        $kantin->delete(); // Hapus data kantin

        return redirect()->route('kantin.index')->with('success', 'Kantin berhasil dihapus.');
    }
}
