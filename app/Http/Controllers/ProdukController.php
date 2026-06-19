<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\Produk;
use Carbon\Carbon;

class ProdukController extends Controller
{
    public function index(Request $request)
    {
        $query = Produk::query();

        // Filter berdasarkan tanggal produksi
        if ($request->filled('filter_date')) {
            $query->whereDate('created_at', $request->filter_date);
        }

        $produk = $query->orderBy('created_at', 'asc')->get();

        // Hitung Sisa Stok
        foreach ($produk as $item) {
            $item->sisa_stok = $item->stok - $item->stok_terjual;
        }

        return view('produk.index', compact('produk'));
    }

    public function create()
    {
        return view('produk.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'created_at' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $data = $request->all();

        if ($request->hasFile('gambar')) {
            $data['gambar'] = $request->file('gambar')->store('produk-gambar', 'public');
        }

        Produk::create($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil ditambahkan.');
    }

    public function show(string $id)
    {
        $product = Produk::findOrFail($id);
        $totalHarga = $product->stok_terjual * $product->harga;
        $sisaStok = $product->stok - $product->stok_terjual;

        return view('produk.show', compact('product', 'totalHarga', 'sisaStok'));
    }

    public function edit(string $id)
    {
        $produk = Produk::findOrFail($id);
        return view('produk.edit', compact('produk'));
    }

    public function update(Request $request, string $id)
    {
        $request->validate([
            'nama' => 'required|string|max:255',
            'harga' => 'required|numeric|min:0',
            'stok' => 'required|integer|min:0',
            'created_at' => 'required|date',
            'gambar' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
        ]);

        $produk = Produk::findOrFail($id);
        $data = $request->all();

        if ($request->hasFile('gambar')) {
            if ($produk->gambar && file_exists(storage_path('app/public/' . $produk->gambar))) {
                unlink(storage_path('app/public/' . $produk->gambar));
            }
            $data['gambar'] = $request->file('gambar')->store('produk-gambar', 'public');
        }

        $produk->update($data);

        return redirect()->route('produk.index')->with('success', 'Produk berhasil diperbarui.');
    }

    public function destroy(string $id)
    {
        $produk = Produk::findOrFail($id);

        if ($produk->gambar && file_exists(storage_path('app/public/' . $produk->gambar))) {
            unlink(storage_path('app/public/' . $produk->gambar));
        }

        $produk->delete();

        return redirect()->route('produk.index')->with('success', 'Produk berhasil dihapus.');
    }

    public function report(Request $request)
    {
        $query = Produk::query();

        if ($request->has('month') && $request->has('year')) {
            $month = $request->input('month');
            $year = $request->input('year');
            $query->whereMonth('created_at', $month)
                ->whereYear('created_at', $year);
        }

        $produk = $query->get();

        $reportData = $produk->map(function ($item) {
            return [
                'nama' => $item->nama,
                'stokTerjual' => $item->stok_terjual,
                'totalHarga' => $item->stok_terjual * $item->harga,
            ];
        });

        $grandTotalStok = $reportData->sum('stokTerjual');
        $grandTotalHarga = $reportData->sum('totalHarga');

        return view('produk.report', compact('reportData', 'grandTotalStok', 'grandTotalHarga'));
    }
}
