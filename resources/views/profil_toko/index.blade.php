@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Profil Toko</h2>
        <div class="card mb-4">
            <div class="card-header">
                <h5>Detail Profil Toko</h5>
            </div>
            <div class="card-body">
                @if ($profilToko->logo)
                    <div class="mb-3 text-center">
                        <img src="{{ asset('storage/' . $profilToko->logo) }}" alt="Logo Toko" class="img-fluid"
                            style="max-height: 200px;">
                    </div>
                @endif
                <p><strong>Nama Toko:</strong> {{ $profilToko->nama_toko }}</p>
                <p><strong>Deskripsi:</strong> {{ $profilToko->deskripsi }}</p>
                <p><strong>Alamat:</strong> {{ $profilToko->alamat }}</p>
                <p><strong>Kontak:</strong> {{ $profilToko->kontak }}</p>
                @if ($profilToko->facebook)
                    <p><strong>Facebook:</strong> <a href="{{ $profilToko->facebook }}"
                            target="_blank">{{ $profilToko->facebook }}</a></p>
                @endif
                @if ($profilToko->instagram)
                    <p><strong>Instagram:</strong> <a href="{{ $profilToko->instagram }}"
                            target="_blank">{{ $profilToko->instagram }}</a></p>
                @endif
                @if ($profilToko->twitter)
                    <p><strong>Twitter:</strong> <a href="{{ $profilToko->twitter }}"
                            target="_blank">{{ $profilToko->twitter }}</a></p>
                @endif
                <a href="{{ route('profil_toko.edit', $profilToko->id) }}" class="btn btn-warning">Edit Profil</a>
            </div>
        </div>
    </div>
@endsection
