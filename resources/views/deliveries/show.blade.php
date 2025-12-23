@extends('layouts.app')

@section('title', 'Detail Pengiriman')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-shipping-fast me-2"></i> {{ $delivery->kode }}</h3>
        <a href="{{ route('deliveries.index') }}" class="btn btn-secondary"><i class="fas fa-arrow-left"></i> Kembali</a>
    </div>

    <div class="row">
        <div class="col-6">
            <table class="table">
                <tr><th style="width: 140px;">Kode</th><td><strong>{{ $delivery->kode }}</strong></td></tr>
                <tr><th>Tanggal</th><td>{{ $delivery->tanggal->format('d F Y') }}</td></tr>
                <tr><th>Status</th><td><span class="badge badge-{{ $delivery->status_badge }}">{{ ucfirst(str_replace('_', ' ', $delivery->status)) }}</span></td></tr>
            </table>
        </div>
        <div class="col-6">
            <table class="table">
                <tr><th style="width: 140px;">Depot</th><td><i class="fas fa-warehouse me-1"></i> {{ $delivery->depot->nama }}</td></tr>
                <tr><th>Driver</th><td>{{ $delivery->driver->name ?? '-' }}</td></tr>
                <tr><th>Total Jarak</th><td><span class="text-info"><i class="fas fa-road me-1"></i> {{ $delivery->total_jarak }} km</span></td></tr>
            </table>
        </div>
    </div>
</div>

<!-- Route & Map -->
@if($routeResult && $routeResult['success'])
<div class="card" style="border: 2px solid var(--primary);">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-route me-2 text-info"></i> Rute Optimal</h3>
        <span class="badge badge-info" style="font-size: 1rem; padding: 0.5rem 1rem;"><i class="fas fa-clock me-2"></i> {{ $routeResult['formatted_time'] }}</span>
    </div>
    
    <div class="route-path" style="flex-wrap: wrap;">
        @foreach($routeResult['path_names'] as $index => $name)
            @php $isDepot = ($index === 0 || $index === count($routeResult['path_names']) - 1); @endphp
            <span class="route-node" style="{{ $isDepot ? 'background: linear-gradient(135deg, #06b6d4, #0891b2);' : '' }}">
                @if($index === 0)🏭 @endif{{ $name }}@if($index === count($routeResult['path_names']) - 1) 🏁@endif
            </span>
            @if($index < count($routeResult['path_names']) - 1)
                <i class="fas fa-arrow-right route-arrow"></i>
            @endif
        @endforeach
    </div>

    <div id="map" style="height: 350px; border-radius: 0.5rem; margin-top: 1rem;"></div>
</div>

<link rel="stylesheet" href="https://unpkg.com/leaflet@1.9.4/dist/leaflet.css" />
<script src="https://unpkg.com/leaflet@1.9.4/dist/leaflet.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const coords = @json($routeResult['coordinates']);
    if (coords.length === 0) return;
    const map = L.map('map').setView([coords[0].lat, coords[0].lng], 12);
    L.tileLayer('https://{s}.tile.openstreetmap.org/{z}/{x}/{y}.png', { attribution: '© OpenStreetMap' }).addTo(map);
    const latlngs = [];
    coords.forEach((c, i) => {
        if (!c.lat || !c.lng) return;
        const isDepot = (i === 0 || i === coords.length - 1);
        const icon = L.divIcon({
            className: 'custom-marker',
            html: `<div style="background: ${isDepot ? '#06b6d4' : '#10b981'}; color: white; width: 30px; height: 30px; border-radius: 50%; display: flex; align-items: center; justify-content: center; font-weight: bold; border: 2px solid white; box-shadow: 0 2px 5px rgba(0,0,0,0.3);">${i === 0 ? '🏭' : (i === coords.length - 1 ? '🏁' : i)}</div>`,
            iconSize: [30, 30], iconAnchor: [15, 15],
        });
        L.marker([c.lat, c.lng], {icon}).addTo(map).bindPopup(`<b>${c.name}</b><br>${c.address || ''}`);
        latlngs.push([c.lat, c.lng]);
    });
    L.polyline(latlngs, {color: '#8b5cf6', weight: 4, opacity: 0.8}).addTo(map);
    map.fitBounds(L.polyline(latlngs).getBounds(), {padding: [50, 50]});
});
</script>
@endif

<!-- Items by Customer with Invoice -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-users me-2"></i> Detail per Customer</h3>
    </div>

    @php $itemsByCustomer = $delivery->items->groupBy('customer_id'); @endphp

    @foreach($itemsByCustomer as $customerId => $items)
        @php 
            $customer = $items->first()->customer; 
            $total = $items->sum(fn($i) => $i->subtotal);
        @endphp
        <div style="background: var(--bg-dark); padding: 1rem; border-radius: 0.5rem; margin-bottom: 1rem; border-left: 4px solid var(--primary);">
            <div class="d-flex justify-content-between align-items-start mb-2">
                <div>
                    <h5 style="color: var(--primary); margin: 0;"><i class="fas fa-user me-2"></i> {{ $customer->nama }}</h5>
                    <small style="color: var(--text-secondary);">{{ $customer->alamat }}</small>
                </div>
                <a href="{{ route('deliveries.invoice', [$delivery, $customer]) }}" class="btn btn-sm btn-success" target="_blank">
                    <i class="fas fa-print"></i> Cetak Invoice
                </a>
            </div>
            
            <table class="table" style="margin-bottom: 0.5rem;">
                <thead><tr><th>Kode</th><th>Sparepart</th><th class="text-center">Qty</th><th class="text-end">Harga</th><th class="text-end">Subtotal</th></tr></thead>
                <tbody>
                    @foreach($items as $item)
                    <tr>
                        <td><code>{{ $item->sparepart->kode }}</code></td>
                        <td>{{ $item->sparepart->nama }}</td>
                        <td class="text-center">{{ $item->qty }}</td>
                        <td class="text-end">Rp {{ number_format($item->harga_satuan, 0, ',', '.') }}</td>
                        <td class="text-end"><strong>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</strong></td>
                    </tr>
                    @endforeach
                </tbody>
                <tfoot>
                    <tr style="border-top: 2px solid var(--border-color);">
                        <td colspan="4" class="text-end"><strong>Total:</strong></td>
                        <td class="text-end"><strong class="text-success" style="font-size: 1.1rem;">Rp {{ number_format($total, 0, ',', '.') }}</strong></td>
                    </tr>
                </tfoot>
            </table>
        </div>
    @endforeach
</div>

<!-- Update Status -->
@if(auth()->user()->hasRole(['admin', 'staff', 'driver']) && !in_array($delivery->status, ['delivered', 'cancelled']))
<div class="card">
    <div class="card-header"><h3 class="card-title"><i class="fas fa-exchange-alt me-2"></i> Update Status</h3></div>
    <form action="{{ route('deliveries.status', $delivery) }}" method="POST" class="d-flex gap-2">
        @csrf @method('PATCH')
        <select name="status" class="form-control" style="max-width: 200px;">
            <option value="pending" {{ $delivery->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ $delivery->status == 'in_progress' ? 'selected' : '' }}>Dalam Perjalanan</option>
            <option value="delivered" {{ $delivery->status == 'delivered' ? 'selected' : '' }}>Terkirim</option>
            <option value="cancelled" {{ $delivery->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
        <button type="submit" class="btn btn-primary"><i class="fas fa-save"></i> Update</button>
    </form>
</div>
@endif
@endsection
