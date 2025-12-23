@extends('layouts.app')

@section('title', 'Buat Pengiriman')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-plus me-2"></i> Buat Pengiriman Baru</h3>
        <a href="{{ route('deliveries.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <form action="{{ route('deliveries.store') }}" method="POST" id="deliveryForm">
        @csrf
        
        <div class="row">
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Tanggal Pengiriman *</label>
                    <input type="date" name="tanggal" class="form-control" value="{{ date('Y-m-d') }}" required>
                </div>
            </div>
            <div class="col-6">
                <div class="form-group">
                    <label class="form-label">Driver</label>
                    <select name="driver_id" class="form-control">
                        <option value="">-- Pilih Driver --</option>
                        @foreach($drivers as $driver)
                            <option value="{{ $driver->id }}">{{ $driver->name }}</option>
                        @endforeach
                    </select>
                </div>
            </div>
        </div>

        <div class="form-group">
            <label class="form-label"><i class="fas fa-warehouse me-2"></i> Depot Asal *</label>
            <select name="depot_id" id="depot_id" class="form-control" required>
                <option value="">-- Pilih Depot --</option>
                @foreach($depots as $depot)
                    <option value="{{ $depot->id }}">{{ $depot->nama }} - {{ $depot->alamat }}</option>
                @endforeach
            </select>
        </div>

        <!-- Customer Selection -->
        <div class="form-group">
            <label class="form-label"><i class="fas fa-users me-2"></i> Pilih Customer</label>
            <div id="customerList" style="display: grid; grid-template-columns: repeat(auto-fill, minmax(280px, 1fr)); gap: 0.5rem; max-height: 250px; overflow-y: auto; padding: 0.5rem; background: var(--bg-dark); border-radius: 0.5rem;">
                @foreach($customers as $customer)
                <label class="customer-checkbox-item" data-id="{{ $customer->id }}" data-nama="{{ $customer->nama }}" data-alamat="{{ $customer->alamat }}">
                    <input type="checkbox" class="customer-checkbox" value="{{ $customer->id }}">
                    <div>
                        <strong>{{ $customer->nama }}</strong>
                        <div style="font-size: 0.75rem; color: var(--text-secondary);">{{ Str::limit($customer->alamat, 40) }}</div>
                    </div>
                </label>
                @endforeach
            </div>
        </div>

        <!-- Items Section -->
        <div id="itemsSection" style="display: none;">
            <label class="form-label"><i class="fas fa-boxes me-2"></i> Pesanan per Customer</label>
            <div id="customerItemsContainer"></div>
        </div>

        <!-- Route Preview -->
        <div class="card" style="background: var(--bg-dark); margin: 1.5rem 0; border: 2px solid var(--primary);">
            <div class="card-header" style="border-bottom: 1px solid var(--border-color);">
                <h4 class="card-title"><i class="fas fa-route me-2 text-info"></i> Rute Optimal</h4>
                <button type="button" class="btn btn-sm btn-info" id="calculateRoute"><i class="fas fa-calculator"></i> Hitung Rute</button>
            </div>
            <div id="routeResult" style="padding: 1rem;">
                <p class="text-muted"><i class="fas fa-info-circle me-2"></i> Pilih depot dan customer, lalu klik "Hitung Rute".</p>
            </div>
            <div id="mapContainer" style="height: 350px; display: none; border-radius: 0 0 0.75rem 0.75rem;"></div>
        </div>

        <div class="form-group">
            <label class="form-label">Catatan</label>
            <textarea name="catatan" class="form-control" rows="2"></textarea>
        </div>

        <button type="submit" class="btn btn-primary" id="submitBtn" disabled><i class="fas fa-save"></i> Simpan Pengiriman</button>
    </form>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>

<style>
.customer-checkbox-item { display: flex; align-items: flex-start; gap: 0.5rem; padding: 0.5rem 0.75rem; background: var(--bg-card); border: 1px solid var(--border-color); border-radius: 0.5rem; cursor: pointer; transition: all 0.2s ease; }
.customer-checkbox-item:hover { border-color: var(--primary); }
.customer-checkbox-item.selected { border-color: var(--success); background: rgba(16, 185, 129, 0.15); }
.customer-box { background: var(--bg-dark); border: 2px solid var(--primary); border-radius: 0.75rem; padding: 1rem; margin-bottom: 1rem; }
.customer-box-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 0.75rem; padding-bottom: 0.5rem; border-bottom: 1px solid var(--border-color); }
.customer-box-title { color: var(--primary); font-weight: 600; }
.item-row { display: flex; gap: 0.5rem; margin-bottom: 0.5rem; align-items: center; }
.item-row select { flex: 2; }
.item-row .qty-input { max-width: 80px; }
</style>

@php
    $sparepartsJson = $spareparts->map(fn($s) => ['id' => $s->id, 'kode' => $s->kode, 'nama' => $s->nama, 'stok' => $s->stok, 'harga' => $s->harga]);
@endphp

@push('scripts')
<script>
const spareparts = @json($sparepartsJson);
let map = null, markers = [], routeLine = null;
let globalItemIndex = 0; // Global sequential index for all items

document.querySelectorAll('.customer-checkbox').forEach(cb => {
    cb.addEventListener('change', function() {
        this.closest('.customer-checkbox-item').classList.toggle('selected', this.checked);
        updateCustomerBoxes();
    });
});

function updateCustomerBoxes() {
    const container = document.getElementById('customerItemsContainer');
    const section = document.getElementById('itemsSection');
    const selected = [...document.querySelectorAll('.customer-checkbox:checked')];
    
    if (selected.length === 0) {
        section.style.display = 'none';
        document.getElementById('submitBtn').disabled = true;
        return;
    }
    
    section.style.display = 'block';
    globalItemIndex = 0; // Reset
    
    let html = '';
    selected.forEach(cb => {
        const customerId = cb.value;
        const item = cb.closest('.customer-checkbox-item');
        const nama = item.dataset.nama;
        const alamat = item.dataset.alamat;
        
        html += `
            <div class="customer-box" data-customer-id="${customerId}">
                <div class="customer-box-header">
                    <div class="customer-box-title"><i class="fas fa-user me-2"></i>${nama}</div>
                    <button type="button" class="btn btn-sm btn-success add-item-btn" data-customer="${customerId}"><i class="fas fa-plus"></i> Tambah Item</button>
                </div>
                <small style="color: var(--text-secondary); display: block; margin-bottom: 0.75rem;"><i class="fas fa-map-marker-alt me-1"></i>${alamat}</small>
                <div class="items-list" data-customer="${customerId}">
                    ${createItemRow(customerId)}
                </div>
            </div>
        `;
    });
    
    container.innerHTML = html;
    document.getElementById('submitBtn').disabled = false;
    
    document.querySelectorAll('.add-item-btn').forEach(btn => {
        btn.addEventListener('click', function() {
            const customerId = this.dataset.customer;
            const list = document.querySelector(`.items-list[data-customer="${customerId}"]`);
            list.insertAdjacentHTML('beforeend', createItemRow(customerId));
        });
    });
}

function createItemRow(customerId) {
    const idx = globalItemIndex++;
    const options = spareparts.map(s => `<option value="${s.id}">${s.kode} - ${s.nama} (Stok: ${s.stok})</option>`).join('');
    return `
        <div class="item-row">
            <input type="hidden" name="items[${idx}][customer_id]" value="${customerId}">
            <select name="items[${idx}][sparepart_id]" class="form-control" required>
                <option value="">-- Pilih Sparepart --</option>
                ${options}
            </select>
            <input type="number" name="items[${idx}][qty]" class="form-control qty-input" min="1" value="1" placeholder="Qty" required>
            <button type="button" class="btn btn-sm btn-danger remove-item-btn"><i class="fas fa-times"></i></button>
        </div>
    `;
}

document.addEventListener('click', e => {
    if (e.target.closest('.remove-item-btn')) {
        const row = e.target.closest('.item-row');
        const list = row.parentElement;
        if (list.querySelectorAll('.item-row').length > 1) {
            row.remove();
        } else {
            alert('Minimal 1 item per customer');
        }
    }
});

document.getElementById('calculateRoute').addEventListener('click', function() {
    const depotId = document.getElementById('depot_id').value;
    const customerIds = [...document.querySelectorAll('.customer-checkbox:checked')].map(cb => parseInt(cb.value));
    const resultDiv = document.getElementById('routeResult');
    const mapContainer = document.getElementById('mapContainer');

    if (!depotId || customerIds.length === 0) {
        resultDiv.innerHTML = '<p class="text-warning"><i class="fas fa-exclamation-triangle me-2"></i> Pilih depot dan minimal 1 customer.</p>';
        return;
    }

    resultDiv.innerHTML = '<p class="text-info"><i class="fas fa-spinner fa-spin me-2"></i> Menghitung rute optimal...</p>';

    fetch('{{ route("deliveries.calculate-route") }}', {
        method: 'POST',
        headers: { 'Content-Type': 'application/json', 'X-CSRF-TOKEN': '{{ csrf_token() }}' },
        body: JSON.stringify({ depot_id: parseInt(depotId), customer_ids: customerIds })
    })
    .then(res => res.json())
    .then(data => {
        if (data.success) {
            let pathHtml = '<div class="route-path" style="flex-wrap: wrap;">';
            data.path_names.forEach((name, i) => {
                const isDepot = (i === 0 || i === data.path_names.length - 1);
                pathHtml += `<span class="route-node" style="${isDepot ? 'background: linear-gradient(135deg, #06b6d4, #0891b2);' : ''}">${i === 0 ? '🏭 ' : ''}${name}${i === data.path_names.length - 1 ? ' 🏁' : ''}</span>`;
                if (i < data.path_names.length - 1) pathHtml += '<i class="fas fa-arrow-right route-arrow"></i>';
            });
            pathHtml += '</div>';

            resultDiv.innerHTML = `
                <div class="mb-2"><strong class="text-success"><i class="fas fa-check-circle me-2"></i> Rute optimal ditemukan!</strong></div>
                ${pathHtml}
                <div class="mt-2 d-flex gap-2">
                    <span class="badge badge-info" style="font-size: 0.9rem; padding: 0.5rem 1rem;"><i class="fas fa-road me-2"></i> ${data.total_distance} km</span>
                    <span class="badge badge-success" style="font-size: 0.9rem; padding: 0.5rem 1rem;"><i class="fas fa-clock me-2"></i> ${data.formatted_time}</span>
                </div>
            `;

            mapContainer.style.display = 'block';
            if (!map) {
                map = L.map('mapContainer').setView([-6.9147, 107.6098], 12);
                L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
            }
            markers.forEach(m => map.removeLayer(m)); markers = [];
            if (routeLine) map.removeLayer(routeLine);

            const latlngs = [];
            data.coordinates.forEach((c, i) => {
                if (!c.lat || !c.lng) return;
                const isDepot = (i === 0 || i === data.coordinates.length - 1);
                const icon = L.divIcon({
                    className: 'custom-marker',
                    html: `<div style="background: ${isDepot ? '#06b6d4' : '#10b981'}; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);">${i === 0 ? '🏭' : (i === data.coordinates.length - 1 ? '🏁' : i)}</div>`,
                    iconSize: [30, 30], iconAnchor: [15, 15],
                });
                markers.push(L.marker([c.lat, c.lng], {icon}).addTo(map).bindPopup(`<b>${c.name}</b><br>${c.address || ''}`));
                latlngs.push([c.lat, c.lng]);
            });
            routeLine = L.polyline(latlngs, {color: '#8b5cf6', weight: 4, opacity: 0.8}).addTo(map);
            map.fitBounds(routeLine.getBounds(), {padding: [50, 50]});
        } else {
            resultDiv.innerHTML = `<p class="text-danger"><i class="fas fa-times-circle me-2"></i> ${data.message}</p>`;
        }
    }).catch(err => {
        console.error(err);
        resultDiv.innerHTML = '<p class="text-danger"><i class="fas fa-times-circle me-2"></i> Terjadi kesalahan.</p>';
    });
});
</script>
@endpush
@endsection
