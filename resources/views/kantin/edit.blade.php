@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Edit Kantin</h2>
        <form action="{{ route('kantin.update', $kantin->id) }}" method="POST">
            @csrf
            @method('PUT')
            <div class="mb-3">
                <label for="nama_kantin" class="form-label">Nama Kantin</label>
                <input type="text" name="nama_kantin" id="nama_kantin" class="form-control"
                    value="{{ $kantin->nama_kantin }}" required>
            </div>
            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal</label>
                <input type="date" name="tanggal" id="tanggal" class="form-control" value="{{ $kantin->tanggal }}"
                    required>
            </div>
            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('kantin.index') }}" class="btn btn-secondary">Batal</a>
        </form>

    </div>
@endsection
