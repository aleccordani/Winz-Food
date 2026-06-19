@extends('layouts.app')

@section('content')
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="card shadow-sm">
                    <div class="card-header bg-primary text-white">
                        <h5 class="mb-0">Tambah Produk</h5>
                    </div>
                    <div class="card-body">
                        <form action="{{ route('produk.store') }}" method="POST" enctype="multipart/form-data">
                            @csrf
                            <div class="mb-3">
                                <label for="nama" class="form-label">Nama Produk</label>
                                <input type="text" class="form-control @error('nama') is-invalid @enderror"
                                    id="nama" name="nama" value="{{ old('nama') }}" required>
                                @error('nama')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="harga" class="form-label">Harga</label>
                                <input type="number" class="form-control @error('harga') is-invalid @enderror"
                                    id="harga" name="harga" value="{{ old('harga') }}" required>
                                @error('harga')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="stok" class="form-label">Stok</label>
                                <input type="number" class="form-control @error('stok') is-invalid @enderror"
                                    id="stok" name="stok" value="{{ old('stok') }}" required>
                                @error('stok')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            <div class="mb-3">
                                <label for="created_at" class="form-label">Tanggal Produksi</label>
                                <input type="date" name="created_at" id="created_at" class="form-control" required>
                            </div>

                            <div class="mb-3">
                                <label for="gambar" class="form-label">Gambar Produk</label>
                                <input type="file" class="form-control @error('gambar') is-invalid @enderror"
                                    id="gambar" name="gambar" accept="image/*">
                                @error('gambar')
                                    <div class="invalid-feedback">{{ $message }}</div>
                                @enderror
                            </div>

                            {{-- <div class="mb-3">
                                <label for="keterangan" class="form-label">Keterangan</label>
                                <select name="keterangan" id="keterangan" class="form-select">
                                    <option value="">-- Pilih Keterangan --</option>
                                    @foreach ($keteranganOptions as $option)
                                        <option value="{{ $option['type'] . '-' . $option['id'] }}">{{ $option['name'] }}
                                        </option>
                                    @endforeach
                                </select>
                            </div> --}}

                            <div class="text-center">
                                <button type="submit" class="btn btn-primary">Simpan</button>
                                <a href="{{ route('produk.index') }}" class="btn btn-secondary">Batal</a>
                            </div>
                        </form>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection

@section('scripts')
    <script>
        document.addEventListener('DOMContentLoaded', function() {
            const keterangan = document.getElementById('keterangan');
            const eventContainer = document.getElementById('eventContainer');
            const kantinContainer = document.getElementById('kantinContainer');

            // Fungsi untuk menampilkan atau menyembunyikan dropdown
            function toggleDropdown() {
                if (keterangan.value === 'Event') {
                    eventContainer.style.display = 'block';
                    kantinContainer.style.display = 'none';
                } else if (keterangan.value === 'Kantin') {
                    eventContainer.style.display = 'none';
                    kantinContainer.style.display = 'block';
                } else {
                    eventContainer.style.display = 'none';
                    kantinContainer.style.display = 'none';
                }
            }

            // Jalankan fungsi pertama kali saat halaman dimuat
            toggleDropdown();

            // Tambahkan event listener saat ada perubahan di dropdown keterangan
            keterangan.addEventListener('change', toggleDropdown);
        });
    </script>
@endsection
