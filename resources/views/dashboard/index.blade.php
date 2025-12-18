@extends('layouts.app')

@section('title', 'Dashboard')

@section('content')
<!-- Stats Grid -->
<div class="stats-grid">
    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #6366f1, #8b5cf6);">
            <i class="fas fa-cogs" style="color: white;"></i>
        </div>
        <div class="stat-value">{{ number_format($stats['total_spareparts']) }}</div>
        <div class="stat-label">Total Sparepart</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #06b6d4, #0891b2);">
            <i class="fas fa-boxes" style="color: white;"></i>
        </div>
        <div class="stat-value">{{ number_format($stats['total_stok']) }}</div>
        <div class="stat-label">Total Stok</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #f59e0b, #d97706);">
            <i class="fas fa-clock" style="color: white;"></i>
        </div>
        <div class="stat-value">{{ number_format($stats['pending_deliveries']) }}</div>
        <div class="stat-label">Pengiriman Pending</div>
    </div>

    <div class="stat-card">
        <div class="stat-icon" style="background: linear-gradient(135deg, #10b981, #059669);">
            <i class="fas fa-check-circle" style="color: white;"></i>
        </div>
        <div class="stat-value">{{ number_format($stats['completed_deliveries']) }}</div>
        <div class="stat-label">Selesai Dikirim</div>
    </div>
</div>

<div class="row">
    <!-- Recent Deliveries -->
    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-shipping-fast me-2"></i> Pengiriman Terbaru</h3>
                <a href="{{ route('deliveries.index') }}" class="btn btn-sm btn-primary">Lihat Semua</a>
            </div>
            @if($recentDeliveries->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Tujuan</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentDeliveries as $delivery)
                        <tr>
                            <td><strong>{{ $delivery->kode }}</strong></td>
                            <td>{{ $delivery->destination->nama ?? '-' }}</td>
                            <td>
                                <span class="badge badge-{{ $delivery->status_badge }}">
                                    {{ ucfirst(str_replace('_', ' ', $delivery->status)) }}
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted" style="padding: 1rem;">Belum ada pengiriman.</p>
            @endif
        </div>
    </div>

    <!-- Low Stock Items -->
    <div class="col-6">
        <div class="card">
            <div class="card-header">
                <h3 class="card-title"><i class="fas fa-exclamation-triangle me-2 text-warning"></i> Stok Menipis</h3>
                @if(auth()->user()->hasRole(['admin', 'staff']))
                <a href="{{ route('spareparts.index') }}" class="btn btn-sm btn-warning">Kelola Stok</a>
                @endif
            </div>
            @if($lowStockItems->count() > 0)
                <table class="table">
                    <thead>
                        <tr>
                            <th>Kode</th>
                            <th>Nama</th>
                            <th>Stok</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($lowStockItems as $item)
                        <tr>
                            <td><code>{{ $item->kode }}</code></td>
                            <td>{{ $item->nama }}</td>
                            <td>
                                <span class="badge {{ $item->stok < 10 ? 'badge-danger' : 'badge-warning' }}">
                                    {{ $item->stok }} unit
                                </span>
                            </td>
                        </tr>
                        @endforeach
                    </tbody>
                </table>
            @else
                <p class="text-muted" style="padding: 1rem;">Semua stok aman.</p>
            @endif
        </div>
    </div>
</div>

<!-- Quick Info for Driver -->
@if(auth()->user()->isDriver())
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-info-circle me-2"></i> Informasi</h3>
    </div>
    <p>Selamat datang, <strong>{{ auth()->user()->name }}</strong>! Anda dapat melihat daftar pengiriman yang ditugaskan kepada Anda di menu <a href="{{ route('deliveries.index') }}">Pengiriman</a>.</p>
</div>
@endif
@endsection
