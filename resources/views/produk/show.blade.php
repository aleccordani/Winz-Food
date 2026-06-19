@extends('layouts.app')

@section('content')
    <div class="container mt-5">
        <div class="row justify-content-center">
            <div class="col-md-6">
                <div class="card">
                    <div class="card-body text-center">
                        <h4 class="card-title">{{ $product->nama }}</h4>
                        @if ($product->gambar)
                            <img src="{{ asset('storage/' . $product->gambar) }}" alt="{{ $product->nama }}"
                                class="img-thumbnail mb-4" style="max-width: 200px;">
                        @else
                            <p class="text-muted">Tidak ada gambar</p>
                        @endif

                        <p><strong>Harga:</strong> Rp {{ number_format($product->harga, 0, ',', '.') }}</p>
                        <p><strong>Stok:</strong> {{ $product->stok }}</p>
                        <p><strong>Stok Terjual:</strong> {{ $product->stok_terjual }}</p>
                        <p><strong>Sisa Stok:</strong> {{ $sisaStok }}</p>
                        <p><strong>Total Pendapatan:</strong> Rp {{ number_format($totalHarga, 0, ',', '.') }}</p>

                        <a href="{{ route('produk.index') }}" class="btn btn-secondary">Kembali</a>
                    </div>
                </div>
            </div>
        </div>
    </div>
@endsection
