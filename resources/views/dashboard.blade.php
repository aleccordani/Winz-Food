@extends('layouts.app')

@section('content')
    <div class="container my-5">
        <div class="text-center mt-4 p-4 rounded shadow-sm"
            style="background: linear-gradient(135deg, #f3f3f3, #e7e9fc); border-radius: 15px; box-shadow: 0 5px 15px rgba(0, 0, 0, 0.1);">
            <div class="d-flex justify-content-center">
                <img src="{{ asset('storage/' . $profilToko->logo) }}" alt="Logo Toko"
                    class="rounded-circle border border-dark" width="150" height="150">
            </div>
            <h3 class="mt-3 text-dark">{{ $profilToko->nama_toko }}</h3>

            <div class="mt-3">
                @if ($profilToko->instagram)
                    <a href="{{ $profilToko->instagram }}" target="_blank" class="btn btn-danger btn-sm me-2">
                        <i class="bi bi-instagram"></i> Instagram
                    </a>
                @endif
                @if ($profilToko->whatsapp)
                    <a href="{{ $profilToko->whatsapp }}" target="_blank" class="btn btn-success btn-sm">
                        <i class="bi bi-whatsapp"></i> WhatsApp
                    </a>
                @endif

            </div>

            <div class="mt-4 text-dark">
                <p class="fst-italic">{{ $profilToko->deskripsi }}</p>
                <p class="mb-0"><strong>Alamat:</strong> {{ $profilToko->alamat }}</p>
                {{-- <p class="mb-0"><strong>Kontak:</strong> {{ $profilToko->kontak }}</p> --}}
            </div>
        </div>

        {{-- <h2 class="text-center mb-4">Dashboard Admin</h2> --}}

        {{-- <div class="row"> --}}
        {{-- <!-- Menu Kelola Produk -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Kelola Produk</h5>
                        <p class="card-text">Tambahkan, edit, atau hapus produk makanan.</p>
                        <a href="{{ route('produk.index') }}" class="btn btn-primary">Lihat Produk</a>
                    </div>
                </div>
            </div>

            <!-- Menu Kelola Pesanan -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Kelola Pesanan</h5>
                        <p class="card-text">Lihat dan atur status pesanan pelanggan.</p>
                        <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Lihat Pesanan</a>
                    </div>
                </div>
            </div> --}}

        {{-- <!-- Menu Kelola Pre-Order -->
            <div class="col-md-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Kelola Pre-Order</h5>
                        <p class="card-text">Manajemen pre-order produk makanan.</p>
                        <a href="{{ route('preorder.index') }}" class="btn btn-success">Lihat Pre-Order</a>
                    </div>
                </div>
            </div>

            <!-- Menu Kelola Event -->
            <div class="col-md-4 mt-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Kelola Event</h5>
                        <p class="card-text">Daftar event yang diikuti atau akan datang.</p>
                        <a href="{{ route('event.index') }}" class="btn btn-info">Lihat Event</a>
                    </div>
                </div>
            </div> --}}

        {{-- <!-- Menu Kelola Kantin -->
            <div class="col-md-4 mt-4">
                <div class="card shadow-sm">
                    <div class="card-body text-center">
                        <h5 class="card-title">Kelola Kantin</h5>
                        <p class="card-text">Titip produk makanan di kantin.</p>
                        <a href="{{ route('kantin.index') }}" class="btn btn-warning">Lihat Kantin</a>
                    </div>
                </div>
            </div> --}}

        {{-- </div> --}}
    </div>
@endsection
