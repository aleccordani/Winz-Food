@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Daftar Event</h2>
        <a href="{{ route('event.create') }}" class="btn btn-primary mb-3">Tambah Event</a>

        @if (session('success'))
            <div class="alert alert-success">
                {{ session('success') }}
            </div>
        @endif

        <div class="table-responsive">
            <table class="table table-bordered table-hover text-center align-middle">
                <thead class="table-light">
                    <tr>
                        <th>No</th>
                        <th>Nama Event</th>
                        <th>Deskripsi</th>
                        <th>Tanggal</th>
                        <th>Lokasi</th>
                        <th>Aksi</th>
                    </tr>
                </thead>
                <tbody>
                    @forelse ($events as $event)
                        <tr>
                            <td>{{ $loop->iteration }}</td>
                            <td class="text-start">{{ $event->nama }}</td>
                            <td class="text-start">{{ Str::limit($event->deskripsi, 50, '...') }}</td>
                            <td>{{ \Carbon\Carbon::parse($event->tanggal)->format('d-m-Y') }}</td>
                            <td>{{ $event->lokasi }}</td>
                            <td>
                                <div class="btn-group">
                                    <a href="{{ route('event.show', $event->id) }}" class="btn btn-info btn-sm">
                                        <i class="bi bi-eye"></i> Detail
                                    </a>
                                    <a href="{{ route('event.edit', $event->id) }}" class="btn btn-warning btn-sm">
                                        <i class="bi bi-pencil"></i> Edit
                                    </a>
                                    <form action="{{ route('event.destroy', $event->id) }}" method="POST"
                                        style="display:inline;">
                                        @csrf
                                        @method('DELETE')
                                        <button type="submit" class="btn btn-danger btn-sm"
                                            onclick="return confirm('Yakin ingin menghapus event ini?')">
                                            <i class="bi bi-trash"></i> Hapus
                                        </button>
                                    </form>
                                </div>
                            </td>
                        </tr>
                    @empty
                        <tr>
                            <td colspan="6" class="text-center text-muted">Belum ada event.</td>
                        </tr>
                    @endforelse
                </tbody>
            </table>
        </div>
    </div>
@endsection
