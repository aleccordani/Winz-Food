<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;
use App\Models\ProfilToko;

class ProfilTokoController extends Controller
{
    public function index()
    {
        $profilToko = ProfilToko::first(); // Ambil data profil toko pertama
        return view('profil_toko.index', compact('profilToko'));
    }

    public function create()
    {
        return view('profil_toko.create');
    }

    public function store(Request $request)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:15',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'whatsapp' => 'nullable|url',
        ]);

        $data = $request->all();

        // Handle upload logo
        if ($request->hasFile('logo')) {
            $logoPath = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $logoPath;
        }

        ProfilToko::create($data);

        return redirect()->route('dashboard')->with('success', 'Profil Toko berhasil ditambahkan.');
    }

    public function edit($id)
    {
        $profilToko = ProfilToko::findOrFail($id);
        return view('profil_toko.edit', compact('profilToko'));
    }

    public function update(Request $request, ProfilToko $profilToko)
    {
        $request->validate([
            'nama_toko' => 'required|string|max:255',
            'deskripsi' => 'required|string',
            'alamat' => 'required|string',
            'kontak' => 'required|string|max:15',
            'logo' => 'nullable|image|mimes:jpeg,png,jpg|max:2048',
            'facebook' => 'nullable|url',
            'instagram' => 'nullable|url',
            'twitter' => 'nullable|url',
            'whatsapp' => 'nullable|url',
        ]);

        $data = $request->all();

        // Handle upload logo
        if ($request->hasFile('logo')) {
            // Hapus logo lama jika ada
            if ($profilToko->logo && \Storage::exists('public/' . $profilToko->logo)) {
                \Storage::delete('public/' . $profilToko->logo);
            }
            $logoPath = $request->file('logo')->store('logos', 'public');
            $data['logo'] = $logoPath;
        }

        $profilToko->update($data);

        return redirect()->route('dashboard')->with('success', 'Profil Toko berhasil diperbarui.');
    }

}
