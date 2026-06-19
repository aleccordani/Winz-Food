@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Tambah Pre-Order</h2>
        <form action="{{ route('preorder.store') }}" method="POST">
            @csrf
            <div class="mb-3">
                <label for="customer_id" class="form-label">Pilih Customer</label>
                <select class="form-select" id="customer_id" name="customer_id" required>
                    <option value="">-- Pilih Customer --</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}">{{ $customer->nama }}</option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="ready_date" class="form-label">Tanggal Ready</label>
                <input type="date" class="form-control" id="ready_date" name="ready_date" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="pending" selected>Pending</option>
                    <option value="diproses">Diproses</option>
                    <option value="selesai">Selesai</option>
                    <option value="dibatalkan">Dibatalkan</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('preorder.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
