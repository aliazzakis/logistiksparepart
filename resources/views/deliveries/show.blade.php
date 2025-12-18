@extends('layouts.app')

@section('title', 'Detail Pengiriman')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-shipping-fast me-2"></i> {{ $delivery->kode }}</h3>
        <div class="d-flex gap-2">
            @if($delivery->status === 'pending' && auth()->user()->hasRole(['admin', 'staff']))
            <a href="{{ route('deliveries.edit', $delivery) }}" class="btn btn-warning">
                <i class="fas fa-edit"></i> Edit
            </a>
            @endif
            <a href="{{ route('deliveries.index') }}" class="btn btn-secondary">
                <i class="fas fa-arrow-left"></i> Kembali
            </a>
        </div>
    </div>

    <div class="row">
        <div class="col-6">
            <table class="table">
                <tr>
                    <th style="width: 150px;">Kode</th>
                    <td><strong>{{ $delivery->kode }}</strong></td>
                </tr>
                <tr>
                    <th>Tanggal</th>
                    <td>{{ $delivery->tanggal->format('d F Y') }}</td>
                </tr>
                <tr>
                    <th>Status</th>
                    <td>
                        <span class="badge badge-{{ $delivery->status_badge }}">
                            {{ ucfirst(str_replace('_', ' ', $delivery->status)) }}
                        </span>
                    </td>
                </tr>
                <tr>
                    <th>Driver</th>
                    <td>{{ $delivery->driver->name ?? '-' }}</td>
                </tr>
            </table>
        </div>
        <div class="col-6">
            <table class="table">
                <tr>
                    <th style="width: 150px;">Lokasi Asal</th>
                    <td>{{ $delivery->origin->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Lokasi Tujuan</th>
                    <td>{{ $delivery->destination->nama ?? '-' }}</td>
                </tr>
                <tr>
                    <th>Total Jarak</th>
                    <td><span class="text-info">{{ $delivery->total_jarak ?? '-' }} km</span></td>
                </tr>
                <tr>
                    <th>Estimasi Waktu</th>
                    <td><span class="text-success">{{ $delivery->estimasi_waktu ? $delivery->estimasi_waktu . ' menit' : '-' }}</span></td>
                </tr>
            </table>
        </div>
    </div>

    @if($delivery->catatan)
    <div class="form-group">
        <label class="form-label">Catatan</label>
        <p style="background: var(--bg-dark); padding: 1rem; border-radius: 0.5rem;">{{ $delivery->catatan }}</p>
    </div>
    @endif
</div>

<!-- Rute Optimal -->
@if($routeResult['success'])
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-route me-2 text-info"></i> Rute Optimal (Algoritma Dijkstra)</h3>
    </div>
    
    <div class="route-path">
        @foreach($routeResult['path_names'] as $index => $name)
            <span class="route-node">{{ $name }}</span>
            @if($index < count($routeResult['path_names']) - 1)
                <i class="fas fa-arrow-right route-arrow"></i>
            @endif
        @endforeach
    </div>

    <div class="d-flex gap-2 mt-2">
        <span class="badge badge-info" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
            <i class="fas fa-road me-2"></i> {{ $routeResult['total_distance'] }} km
        </span>
        <span class="badge badge-success" style="font-size: 0.9rem; padding: 0.5rem 1rem;">
            <i class="fas fa-clock me-2"></i> {{ $routeResult['formatted_time'] }}
        </span>
    </div>
</div>
@endif

<!-- Items -->
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-cogs me-2"></i> Sparepart yang Dikirim</h3>
    </div>
    <table class="table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama Sparepart</th>
                <th>Qty</th>
            </tr>
        </thead>
        <tbody>
            @foreach($delivery->items as $item)
            <tr>
                <td><code>{{ $item->sparepart->kode }}</code></td>
                <td>{{ $item->sparepart->nama }}</td>
                <td><strong>{{ $item->qty }} unit</strong></td>
            </tr>
            @endforeach
        </tbody>
    </table>
</div>

<!-- Update Status -->
@if(auth()->user()->hasRole(['admin', 'staff', 'driver']) && $delivery->status !== 'delivered' && $delivery->status !== 'cancelled')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-exchange-alt me-2"></i> Update Status</h3>
    </div>
    <form action="{{ route('deliveries.status', $delivery) }}" method="POST" class="d-flex gap-2">
        @csrf
        @method('PATCH')
        <select name="status" class="form-control" style="max-width: 200px;">
            <option value="pending" {{ $delivery->status == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ $delivery->status == 'in_progress' ? 'selected' : '' }}>Dalam Perjalanan</option>
            <option value="delivered" {{ $delivery->status == 'delivered' ? 'selected' : '' }}>Terkirim</option>
            <option value="cancelled" {{ $delivery->status == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
        <button type="submit" class="btn btn-primary">
            <i class="fas fa-save"></i> Update Status
        </button>
    </form>
</div>
@endif
@endsection
