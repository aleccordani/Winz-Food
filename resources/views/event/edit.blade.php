@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Edit Event</h2>
        <form action="{{ route('event.update', $event->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="nama" class="form-label">Nama Event</label>
                <input type="text" class="form-control" id="nama" name="nama" value="{{ $event->nama }}" required>
            </div>

            <div class="mb-3">
                <label for="deskripsi" class="form-label">Deskripsi</label>
                <textarea class="form-control" id="deskripsi" name="deskripsi" rows="3">{{ $event->deskripsi }}</textarea>
            </div>

            <div class="mb-3">
                <label for="tanggal" class="form-label">Tanggal Mulai</label>
                <input type="date" class="form-control" id="tanggal" name="tanggal" value="{{ $event->tanggal }}"
                    required>
            </div>

            <div class="mb-3">
                <label for="tanggal_berakhir" class="form-label">Tanggal Berakhir</label>
                <input type="date" class="form-control" id="tanggal_berakhir" name="tanggal_berakhir"
                    value="{{ $event->tanggal_berakhir }}" required>
            </div>

            <div class="mb-3">
                <label for="lokasi" class="form-label">Lokasi</label>
                <input type="text" class="form-control" id="lokasi" name="lokasi" value="{{ $event->lokasi }}"
                    required>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('event.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
