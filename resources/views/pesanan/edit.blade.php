@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Edit Pesanan</h2>
        <form action="{{ route('pesanan.update', $pesanan->id) }}" method="POST">
            @csrf
            @method('PUT')

            <div class="mb-3">
                <label for="produk_id" class="form-label">Pilih Produk</label>
                <select class="form-select" id="produk_id" name="produk_id" required>
                    @foreach ($products as $product)
                        <option value="{{ $product->id }}" data-harga="{{ $product->harga }}"
                            {{ $pesanan->produk_id == $product->id ? 'selected' : '' }}>
                            {{ $product->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3">
                <label for="tanggal_pesanan" class="form-label">Tanggal Pesanan</label>
                <input type="date" class="form-control" id="tanggal_pesanan" name="tanggal_pesanan"
                    value="{{ $pesanan->tanggal_pesanan }}" required>
            </div>


            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" class="form-control" id="jumlah" name="jumlah" required min="1"
                    value="{{ $pesanan->jumlah }}">
            </div>

            <div class="mb-3">
                <label for="total_harga" class="form-label">Total Harga</label>
                <input type="number" class="form-control" id="total_harga" name="total_harga" readonly
                    value="{{ $pesanan->total_harga }}">
            </div>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="pending" {{ $pesanan->status == 'pending' ? 'selected' : '' }}>Pending</option>
                    <option value="diproses" {{ $pesanan->status == 'diproses' ? 'selected' : '' }}>Diproses</option>
                    <option value="selesai" {{ $pesanan->status == 'selesai' ? 'selected' : '' }}>Selesai</option>
                    <option value="dibatalkan" {{ $pesanan->status == 'dibatalkan' ? 'selected' : '' }}>Dibatalkan</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="tujuan" class="form-label">Tujuan</label>
                <select class="form-select" id="tujuan" name="tujuan" required>
                    <option value="" disabled>Pilih Tujuan</option>
                    <option value="kantin" {{ $pesanan->kantin_id ? 'selected' : '' }}>Kantin</option>
                    <option value="event" {{ $pesanan->event_id ? 'selected' : '' }}>Event</option>
                    <option value="pre_order" {{ $pesanan->pre_order_id ? 'selected' : '' }}>Pre-Order</option>
                </select>
            </div>

            <div class="mb-3" id="kantin_section">
                <label for="kantin_id" class="form-label">Tujuan Kantin (Opsional)</label>
                <select class="form-select" id="kantin_id" name="kantin_id">
                    <option value="">-- Pilih Kantin --</option>
                    @foreach ($kantins as $kantin)
                        <option value="{{ $kantin->id }}" {{ $pesanan->kantin_id == $kantin->id ? 'selected' : '' }}>
                            {{ $kantin->nama_kantin }}
                        </option>
                    @endforeach
                </select>
            </div>


            <div class="mb-3 {{ $pesanan->event_id ? '' : 'd-none' }}" id="event_section">
                <label for="event_id" class="form-label">Pilih Event</label>
                <select class="form-select" id="event_id" name="event_id">
                    <option value="">-- Pilih Event --</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}" {{ $pesanan->event_id == $event->id ? 'selected' : '' }}>
                            {{ $event->nama }}
                        </option>
                    @endforeach
                </select>
            </div>

            <div class="mb-3 {{ $pesanan->pre_order_id ? '' : 'd-none' }}" id="pre_order_section">
                <label for="pre_order_id" class="form-label">Pilih Pre-Order</label>
                <select class="form-select" id="pre_order_id" name="pre_order_id">
                    <option value="">-- Pilih Pre-Order --</option>
                    @foreach ($preOrders as $preOrder)
                        <option value="{{ $preOrder->id }}"
                            {{ $pesanan->pre_order_id == $preOrder->id ? 'selected' : '' }}>
                            {{ $preOrder->customer ? $preOrder->customer->nama : 'Customer Tidak Ditemukan' }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan Perubahan</button>
            <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>

    <script>
        const produkSelect = document.getElementById('produk_id');
        const jumlahInput = document.getElementById('jumlah');
        const totalHargaInput = document.getElementById('total_harga');
        const tujuanSelect = document.getElementById('tujuan');
        const kantinSection = document.getElementById('kantin_section');
        const eventSection = document.getElementById('event_section');
        const preOrderSection = document.getElementById('pre_order_section');

        function updateTotalHarga() {
            const harga = produkSelect.options[produkSelect.selectedIndex].getAttribute('data-harga');
            const jumlah = jumlahInput.value || 0;
            totalHargaInput.value = harga * jumlah;
        }

        function toggleTujuanFields() {
            kantinSection.classList.add('d-none');
            eventSection.classList.add('d-none');
            preOrderSection.classList.add('d-none');

            if (tujuanSelect.value === 'kantin') kantinSection.classList.remove('d-none');
            else if (tujuanSelect.value === 'event') eventSection.classList.remove('d-none');
            else if (tujuanSelect.value === 'pre_order') preOrderSection.classList.remove('d-none');
        }

        produkSelect.addEventListener('change', updateTotalHarga);
        jumlahInput.addEventListener('input', updateTotalHarga);
        tujuanSelect.addEventListener('change', toggleTujuanFields);

        // Hitung ulang harga saat halaman load
        updateTotalHarga();
    </script>
@endsection
