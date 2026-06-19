@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Edit Pre-Order</h2>
        <form action="{{ route('preorder.update', $preorder) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="customer_id" class="form-label">Pilih Customer</label>
                <select class="form-select" id="customer_id" name="customer_id" required>
                    <option value="">-- Pilih Customer --</option>
                    @foreach ($customers as $customer)
                        <option value="{{ $customer->id }}" {{ $preorder->customer_id == $customer->id ? 'selected' : '' }}>
                            {{ $customer->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="ready_date" class="form-label">Tanggal Ready</label>
                <input type="date" class="form-control" id="ready_date" name="ready_date"
                    value="{{ $preorder->ready_date }}" required>
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="pending" {{ $preorder->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="diproses" {{ $preorder->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ $preorder->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ $preorder->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('preorder.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>
@endsection
