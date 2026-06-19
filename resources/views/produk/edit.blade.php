@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Edit Produk</h2>

        <form action="{{ route('produk.update', $produk->id) }}" method="POST" enctype="multipart/form-data">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Produk</label>
                <input type="text" name="nama" id="nama" class="form-control" value="{{ $produk->nama }}" required>
            </div>

            <div class="mb-3">
                <label for="harga" class="form-label">Harga</label>
                <input type="number" name="harga" id="harga" class="form-control" value="{{ $produk->harga }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="stok" class="form-label">Stok</label>
                <input type="number" name="stok" id="stok" class="form-control" value="{{ $produk->stok }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="stok_terjual" class="form-label">Stok Terjual</label>
                <input type="number" name="stok_terjual" id="stok_terjual" class="form-control"
                    value="{{ $produk->stok_terjual }}" required>
            </div>

            <div class="mb-3">
                <label for="created_at" class="form-label">Tanggal Dibuat</label>
                <input type="date" name="created_at" id="created_at" class="form-control"
                    value="{{ $produk->created_at->format('Y-m-d') }}" required>
            </div>

            {{-- <div class="mb-3">
                <label for="keterangan" class="form-label">Keterangan</label>
                <select name="keterangan" id="keterangan" class="form-select">
                    <option value="">-- Pilih Keterangan --</option>
                    @foreach ($keteranganOptions as $option)
                        <option value="{{ $option['type'] . '-' . $option['id'] }}"
                            {{ strpos($produk->keterangan, $option['name']) !== false ? 'selected' : '' }}>
                            {{ $option['name'] }}
                        </option>
                    @endforeach
                    <option value="harian" {{ $produk->keterangan === 'Harian' ? 'selected' : '' }}>Harian</option>
                </select>
            </div> --}}


            <div class="mb-3">
                <label for="gambar" class="form-label">Gambar</label>
                @if ($produk->gambar)
                    <img src="{{ asset('storage/' . $produk->gambar) }}" alt="{{ $produk->nama }}"
                        class="img-thumbnail mb-2" style="max-width: 150px;">
                @endif
                <input type="file" name="gambar" id="gambar" class="form-control">
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
