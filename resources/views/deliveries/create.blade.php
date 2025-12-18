@extends('layouts.app')

@section('title', 'Buat Pengiriman')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-plus me-2"></i> Buat Pengiriman Baru</h3>
        <a href="{{ route('deliveries.index') }}" class="btn btn-secondary">
            <i class="fas fa-arrow-left"></i> Kembali
        </a>
    </div>

    <form action="{{ route('deliveries.store') }}" method="POST" id="deliveryForm">
        @csrf
        
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Tanggal *</label>
                    <input type="date" name="tanggal" class="form-control @error('tanggal') is-invalid @enderror" 
                           value="{{ old('tanggal', date('Y-m-d')) }}" required>
                    @error('tanggal')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Driver</label>
                    <select name="driver_id" class="form-control">
                        <option value="">-- Pilih Driver --</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}" {{ old('driver_id') == $driver->id ? 'selected' : '' }}>
                                {{ $driver->name }}
                            </option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Lokasi Asal (Depot) *</label>
                    <select name="origin_id" id="origin_id" class="form-control @error('origin_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Depot --</option>
                        @foreach($depots as $depot)
                            <option value="{{ $depot->id }}" {{ old('origin_id') == $depot->id ? 'selected' : '' }}>
                                {{ $depot->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('origin_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Lokasi Tujuan (Customer) *</label>
                    <select name="destination_id" id="destination_id" class="form-control @error('destination_id') is-invalid @enderror" required>
                        <option value="">-- Pilih Customer --</option>
                        @foreach($customers as $customer)
                            <option value="{{ $customer->id }}" {{ old('destination_id') == $customer->id ? 'selected' : '' }}>
                                {{ $customer->nama }}
                            </option>
                        @endforeach
                    </select>
                    @error('destination_id')
                        <div class="invalid-feedback">{{ $message }}</div>
                    @enderror
                </div>
            </div>
        </div>

        <!-- Route Preview -->
        <div class="card" style="background: var(--bg-dark); margin-bottom: 1.5rem;">
            <div class="card-header" style="border-bottom: 1px solid var(--border-color);">
                <h4 class="card-title"><i class="fas fa-route me-2"></i> Kalkulasi Rute (Algoritma Dijkstra)</h4>
                <button type="button" class="btn btn-sm btn-info" id="calculateRoute">
                    <i class="fas fa-calculator"></i> Hitung Rute
                </button>
            </div>
            <div id="routeResult" style="padding: 1rem;">
                <p class="text-muted">Pilih lokasi asal dan tujuan, lalu klik "Hitung Rute" untuk melihat rute tercepat.</p>
            </div>
        </div>

        <!-- Items -->
        <div class="form-group">
            <label class="form-label">Sparepart yang Dikirim *</label>
            <div id="itemsContainer">
                <div class="item-row d-flex gap-2 mb-2">
                    <select name="items[0][sparepart_id]" class="form-control" style="flex: 2;" required>
                        <option value="">-- Pilih Sparepart --</option>
                        @foreach($spareparts as $sp)
                            <option value="{{ $sp->id }}">{{ $sp->kode }} - {{ $sp->nama }} (Stok: {{ $sp->stok }})</option>
                        @endforeach
                    </select>
                    <input type="number" name="items[0][qty]" class="form-control" style="flex: 1;" placeholder="Qty" min="1" value="1" required>
                    <button type="button" class="btn btn-danger remove-item" style="display: none;"><i class="fas fa-times"></i></button>
                </div>
            </div>
            <button type="button" class="btn btn-sm btn-success" id="addItem">
                <i class="fas fa-plus"></i> Tambah Item
            </button>
        </div>

        <div class="form-group">
            <label class="form-label">Catatan</label>
            <textarea name="catatan" class="form-control" rows="2" placeholder="Catatan pengiriman...">{{ old('catatan') }}</textarea>
        </div>

        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Simpan Pengiriman
        </button>
    </form>
</div>

@push('scripts')
<script>
    let itemIndex = 1;
    
    // Add item row
    document.getElementById('addItem').addEventListener('click', function() {
        const container = document.getElementById('itemsContainer');
        const html = `
            <div class="item-row d-flex gap-2 mb-2">
                <select name="items[${itemIndex}][sparepart_id]" class="form-control" style="flex: 2;" required>
                    <option value="">-- Pilih Sparepart --</option>
                    @foreach($spareparts as $sp)
                        <option value="{{ $sp->id }}">{{ $sp->kode }} - {{ $sp->nama }} (Stok: {{ $sp->stok }})</option>
                    @endforeach
                </select>
                <input type="number" name="items[${itemIndex}][qty]" class="form-control" style="flex: 1;" placeholder="Qty" min="1" value="1" required>
                <button type="button" class="btn btn-danger remove-item"><i class="fas fa-times"></i></button>
            </div>
        `;
        container.insertAdjacentHTML('beforeend', html);
        itemIndex++;
    });

    // Remove item row
    document.addEventListener('click', function(e) {
        if (e.target.closest('.remove-item')) {
            e.target.closest('.item-row').remove();
        }
    });

    // Calculate route using Dijkstra
    document.getElementById('calculateRoute').addEventListener('click', function() {
        const originId = document.getElementById('origin_id').value;
        const destinationId = document.getElementById('destination_id').value;
        const resultDiv = document.getElementById('routeResult');

        if (!originId || !destinationId) {
            resultDiv.innerHTML = '<p class="text-warning"><i class="fas fa-exclamation-triangle me-2"></i> Pilih lokasi asal dan tujuan terlebih dahulu.</p>';
            return;
        }

        resultDiv.innerHTML = '<p class="text-info"><i class="fas fa-spinner fa-spin me-2"></i> Menghitung rute...</p>';

        fetch('{{ route("deliveries.calculate-route") }}', {
            method: 'POST',
            headers: {
                'Content-Type': 'application/json',
                'X-CSRF-TOKEN': '{{ csrf_token() }}'
            },
            body: JSON.stringify({
                origin_id: originId,
                destination_id: destinationId,
                weight_type: 'jarak'
            })
        })
        .then(response => response.json())
        .then(data => {
            if (data.success) {
                let pathHtml = '<div class="route-path">';
                data.path_names.forEach((name, index) => {
                    pathHtml += `<span class="route-node">${name}</span>`;
                    if (index < data.path_names.length - 1) {
                        pathHtml += '<i class="fas fa-arrow-right route-arrow"></i>';
                    }
                });
                pathHtml += '</div>';

                resultDiv.innerHTML = `
                    <div class="mb-2">
                        <strong class="text-success"><i class="fas fa-check-circle me-2"></i> Rute ditemukan!</strong>
                    </div>
                    ${pathHtml}
                    <div class="mt-2 d-flex gap-2">
                        <span class="badge badge-info" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                            <i class="fas fa-road me-2"></i> ${data.total_distance} km
                        </span>
                        <span class="badge badge-success" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
                            <i class="fas fa-clock me-2"></i> ${data.formatted_time}
                        </span>
                    </div>
                `;
            } else {
                resultDiv.innerHTML = `<p class="text-danger"><i class="fas fa-times-circle me-2"></i> ${data.message}</p>`;
            }
        })
        .catch(error => {
            resultDiv.innerHTML = '<p class="text-danger"><i class="fas fa-times-circle me-2"></i> Terjadi kesalahan saat menghitung rute.</p>';
        });
    });
</script>
@endpush
@endsection
