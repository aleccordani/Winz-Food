@extends('layouts.app')

@section('content')
    <div class="container">
        <h2 class="mb-3">Tambah Pesanan</h2>
        <form action="{{ route('pesanan.store') }}" method="POST">
            @csrf

            <div class="mb-3">
                <label for="tanggal_pesanan" class="form-label">Tanggal Pesanan</label>
                <input type="date" class="form-control" id="tanggal_pesanan" name="tanggal_pesanan" required>
            </div>

            <div class="mb-3">
                <label for="produk_id" class="form-label">Pilih Produk</label>
                <select class="form-select" id="produk_id" name="produk_id" required>
                    <option value="">-- Pilih Produk --</option>
                    <!-- Produk akan diisi via AJAX -->
                </select>
            </div>

            <div class="mb-3">
                <label for="jumlah" class="form-label">Jumlah</label>
                <input type="number" class="form-control" id="jumlah" name="jumlah" required min="1">
            </div>

            <input type="number" class="form-control" id="total_harga" disabled>

            <div class="mb-3">
                <label for="status" class="form-label">Status</label>
                <select class="form-select" id="status" name="status" required>
                    <option value="pending" selected>Pending</option>
                    <option value="diproses">Diproses</option>
                    <option value="selesai">Selesai</option>
                </select>
            </div>

            <div class="mb-3">
                <label for="tujuan" class="form-label">Tujuan</label>
                <select class="form-select" id="tujuan" name="tujuan" required>
                    <option value="" disabled selected>-- Pilih Tujuan --</option>
                    <option value="kantin">Kantin</option>
                    <option value="event">Event</option>
                    <option value="pre_order">Pre-Order</option>
                </select>
            </div>

            <!-- Bagian Kantin -->
            <div class="mb-3 d-none tujuan-section" id="kantin_section">
                <label for="kantin_id" class="form-label">Pilih Kantin</label>
                <select class="form-select" id="kantin_id" name="kantin_id">
                    <option value="">-- Pilih Kantin --</option>
                    @foreach ($kantins as $kantin)
                        <option value="{{ $kantin->id }}">{{ $kantin->nama_kantin }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Bagian Event -->
            <div class="mb-3 d-none tujuan-section" id="event_section">
                <label for="event_id" class="form-label">Pilih Event</label>
                <select class="form-select" id="event_id" name="event_id">
                    <option value="">-- Pilih Event --</option>
                    @foreach ($events as $event)
                        <option value="{{ $event->id }}">{{ $event->nama }}</option>
                    @endforeach
                </select>
            </div>

            <!-- Bagian Pre-Order -->
            <div class="mb-3 d-none" id="pre_order_section">
                <label for="pre_order_id" class="form-label">Pilih Pre-Order (Customer)</label>
                <select class="form-select" id="pre_order_id" name="pre_order_id">
                    <option value="">-- Pilih Pre-Order --</option>
                    @foreach ($preOrders as $preOrder)
                        <option value="{{ $preOrder->id }}">
                            {{ optional($preOrder->customer)->nama ?? 'Customer Tidak Ditemukan' }} -
                            {{ $preOrder->jumlah }}
                        </option>
                    @endforeach
                </select>
            </div>

            <button type="submit" class="btn btn-primary">Simpan</button>
            <a href="{{ route('pesanan.index') }}" class="btn btn-secondary">Batal</a>
        </form>
    </div>

    <script>
        const tanggalPesananInput = document.getElementById('tanggal_pesanan');
        const produkSelect = document.getElementById('produk_id');
        const jumlahInput = document.getElementById('jumlah');
        const totalHargaInput = document.getElementById('total_harga');
        const tujuanSelect = document.getElementById('tujuan');

        const kantinSection = document.getElementById('kantin_section');
        const eventSection = document.getElementById('event_section');
        const preOrderSection = document.getElementById('pre_order_section');

        // Fetch Produk Berdasarkan Tanggal
        tanggalPesananInput.addEventListener('change', function() {
            const tanggal = this.value;

            produkSelect.innerHTML = '<option value="">-- Pilih Produk --</option>';

            if (tanggal) {
                fetch(`/produk-by-tanggal?tanggal=${tanggal}`)
                    .then(response => response.json())
                    .then(data => {
                        if (data.length > 0) {
                            data.forEach(product => {
                                const option = document.createElement('option');
                                option.value = product.id;
                                option.textContent = `${product.nama} (Stok: ${product.stok})`;
                                option.setAttribute('data-harga', product.harga);
                                produkSelect.appendChild(option);
                            });
                        } else {
                            const option = document.createElement('option');
                            option.textContent = 'Produk tidak tersedia pada tanggal ini';
                            option.disabled = true;
                            produkSelect.appendChild(option);
                        }
                    })
                    .catch(error => console.error('Gagal memuat data produk:', error));
            }
        });

        produkSelect.addEventListener('change', updateTotalHarga);
        jumlahInput.addEventListener('input', updateTotalHarga);

        function updateTotalHarga() {
            const harga = produkSelect.options[produkSelect.selectedIndex]?.getAttribute('data-harga');
            const jumlah = jumlahInput.value;
            if (harga) {
                totalHargaInput.value = harga * jumlah;
            } else {
                totalHargaInput.value = '';
            }
        }

        function toggleTujuanFields() {
            kantinSection.classList.add('d-none');
            eventSection.classList.add('d-none');
            preOrderSection.classList.add('d-none');

            const tujuan = tujuanSelect.value;
            if (tujuan === 'kantin') kantinSection.classList.remove('d-none');
            if (tujuan === 'event') eventSection.classList.remove('d-none');
            if (tujuan === 'pre_order') preOrderSection.classList.remove('d-none');
        }

        tujuanSelect.addEventListener('change', toggleTujuanFields);

        document.querySelector('form').addEventListener('submit', function(e) {
            if (tujuanSelect.value !== 'kantin') document.getElementById('kantin_id').value = '';
            if (tujuanSelect.value !== 'event') document.getElementById('event_id').value = '';
            if (tujuanSelect.value !== 'pre_order') document.getElementById('pre_order_id').value = '';
        });
    </script>
@endsection
