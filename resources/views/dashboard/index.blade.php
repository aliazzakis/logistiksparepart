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
            <i class="fas fa-users" style="color: white;"></i>
        </div>
        <div class="stat-value">{{ number_format($stats['total_customers']) }}</div>
        <div class="stat-label">Total Customer</div>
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
                            <th>Customer</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        @foreach($recentDeliveries as $delivery)
                        <tr>
                            <td><strong>{{ $delivery->kode }}</strong></td>
                            <td>{{ $delivery->customer->nama ?? '-' }}</td>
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
                            @if(auth()->user()->hasRole(['admin', 'staff']))
                            <th>Aksi</th>
                            @endif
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
                            @if(auth()->user()->hasRole(['admin', 'staff']))
                            <td>
                                <button type="button" class="btn btn-sm btn-success" onclick="openStockModal({{ $item->id }}, '{{ $item->kode }}', '{{ $item->nama }}', {{ $item->stok }})" title="Tambah Stok">
                                    <i class="fas fa-plus"></i>
                                </button>
                            </td>
                            @endif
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

<!-- Modal Tambah Stok -->
@if(auth()->user()->hasRole(['admin', 'staff']))
<div id="stockModal" class="modal-overlay" style="display: none;">
    <div class="modal-content">
        <div class="modal-header">
            <h4><i class="fas fa-boxes me-2"></i>Tambah Stok</h4>
            <button type="button" class="modal-close" onclick="closeStockModal()">&times;</button>
        </div>
        <form id="stockForm" method="POST">
            @csrf
            @method('PATCH')
            <input type="hidden" name="type" value="add">
            <div class="modal-body">
                <div class="form-group">
                    <label>Sparepart</label>
                    <div id="modalSparepartInfo" class="alert alert-info"></div>
                </div>
                <div class="form-group">
                    <label>Stok Saat Ini</label>
                    <input type="text" id="modalCurrentStock" class="form-control" readonly>
                </div>
                <div class="form-group">
                    <label class="form-label">Jumlah yang Ditambahkan *</label>
                    <input type="number" name="adjustment" class="form-control" min="1" value="1" required>
                </div>
            </div>
            <div class="modal-footer">
                <button type="button" class="btn btn-secondary" onclick="closeStockModal()">Batal</button>
                <button type="submit" class="btn btn-success"><i class="fas fa-plus me-1"></i>Tambah Stok</button>
            </div>
        </form>
    </div>
</div>

<style>
.modal-overlay {
    position: fixed;
    top: 0;
    left: 0;
    width: 100%;
    height: 100%;
    background: rgba(0, 0, 0, 0.6);
    backdrop-filter: blur(4px);
    display: flex;
    justify-content: center;
    align-items: center;
    z-index: 9999;
}
.modal-content {
    background: var(--bg-card);
    border: 1px solid var(--border-color);
    border-radius: 1rem;
    width: 100%;
    max-width: 450px;
    box-shadow: 0 20px 40px rgba(0, 0, 0, 0.3);
}
.modal-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 1rem 1.5rem;
    border-bottom: 1px solid var(--border-color);
}
.modal-header h4 {
    margin: 0;
    color: var(--primary);
}
.modal-close {
    background: none;
    border: none;
    font-size: 1.5rem;
    color: var(--text-secondary);
    cursor: pointer;
}
.modal-close:hover { color: var(--danger); }
.modal-body { padding: 1.5rem; }
.modal-footer {
    padding: 1rem 1.5rem;
    border-top: 1px solid var(--border-color);
    display: flex;
    gap: 0.5rem;
    justify-content: flex-end;
}
</style>

<script>
function openStockModal(id, kode, nama, stok) {
    document.getElementById('stockForm').action = '/spareparts/' + id + '/stock';
    document.getElementById('modalSparepartInfo').innerHTML = '<code>' + kode + '</code> - <strong>' + nama + '</strong>';
    document.getElementById('modalCurrentStock').value = stok + ' unit';
    document.getElementById('stockModal').style.display = 'flex';
}

function closeStockModal() {
    document.getElementById('stockModal').style.display = 'none';
}

// Close modal when clicking outside
document.getElementById('stockModal').addEventListener('click', function(e) {
    if (e.target === this) closeStockModal();
});
</script>
@endif
@endsection
