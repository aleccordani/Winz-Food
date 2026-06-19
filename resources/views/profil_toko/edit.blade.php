@extends('layouts.app')

@section('content')
    <div class="container">
        <h2>Edit Profil Toko</h2>
        <form action="{{ route('profil_toko.update', $profilToko->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama_toko" class="form-label">Nama Toko</label>
                <input type="text" name="nama_toko" id="nama_toko" class="form-control" value="{{ $profilToko->nama_toko }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea name="deskripsi" id="deskripsi" class="form-control" rows="3" required>{{ $profilToko->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label for="alamat" class="form-label">Alamat</label>
                <input type="text" name="alamat" id="alamat" class="form-control" value="{{ $profilToko->alamat }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="kontak" class="form-label">Kontak</label>
                <input type="text" name="kontak" id="kontak" class="form-control" value="{{ $profilToko->kontak }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="logo" class="form-label">Logo Toko</label>
                <input type="file" name="logo" id="logo" class="form-control">
                <p class="mt-2">Logo saat ini:</p>
                <img src="{{ asset('storage/' . $profilToko->logo) }}" alt="Logo Toko" width="100">
            </div>

            {{-- <div class="mb-3">
                <label for="facebook" class="form-label">Facebook</label>
                <input type="url" name="facebook" id="facebook" class="form-control"
                    value="{{ $profilToko->facebook }}" placeholder="https://facebook.com/your-page">
            </div> --}}

            <div class="mb-3">
                <label for="instagram" class="form-label">Instagram</label>
                <input type="url" name="instagram" id="instagram" class="form-control"
                    value="{{ $profilToko->instagram }}" placeholder="https://instagram.com/your-page">
            </div>

            {{-- <div class="mb-3">
                <label for="twitter" class="form-label">Twitter</label>
                <input type="url" name="twitter" id="twitter" class="form-control" value="{{ $profilToko->twitter }}"
                    placeholder="https://twitter.com/your-page">
            </div> --}}

            <div class="form-group">
                <label for="whatsapp">Link WhatsApp</label>
                <input type="url" class="form-control" name="whatsapp" id="whatsapp" value="{{ old('whatsapp', $profilToko->whatsapp ?? '') }}" placeholder="https://wa.me/62xxxxxxxxxx">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('dashboard') }}" class="btn btn-secondary">Kembali</a>
        </form>
    </div>
@endsection
