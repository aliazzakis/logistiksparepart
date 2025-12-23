@extends('layouts.app')

@section('title', 'Sparepart')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-cogs me-2"></i> Daftar Sparepart</h3>
        <a href="{{ route('spareparts.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Sparepart
        </a>
    </div>

    <!-- Filter -->
    <form action="{{ route('spareparts.index') }}" method="GET" class="d-flex gap-2 mb-2" style="padding: 0 0 1rem 0;">
        <input type="text" name="search" class="form-control" placeholder="Cari kode, nama..." value="{{ request('search') }}" style="max-width: 250px;">
        <select name="kategori" class="form-control" style="max-width: 150px;">
            <option value="">Semua Kategori</option>
            @foreach($kategoris as $kat)
                <option value="{{ $kat }}" {{ request('kategori') == $kat ? 'selected' : '' }}>{{ $kat }}</option>
            @endforeach
        </select>
        <button type="submit" class="btn btn-info"><i class="fas fa-search"></i></button>
        <a href="{{ route('spareparts.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i></a>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Nama</th>
                <th>Kategori</th>
                <th>Stok</th>
                <th>Harga</th>
                <th>Supplier</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($spareparts as $sp)
            <tr>
                <td><code>{{ $sp->kode }}</code></td>
                <td><strong>{{ $sp->nama }}</strong></td>
                <td><span class="badge badge-info">{{ $sp->kategori ?? '-' }}</span></td>
                <td>
                    <span class="badge {{ $sp->stok < 10 ? 'badge-danger' : ($sp->stok < 30 ? 'badge-warning' : 'badge-success') }}">
                        {{ $sp->stok }} unit
                    </span>
                </td>
                <td>Rp {{ number_format($sp->harga, 0, ',', '.') }}</td>
                <td>{{ $sp->supplier->nama ?? '-' }}</td>
                <td>
                    <div class="d-flex gap-2">
                        <button type="button" class="btn btn-sm btn-success" onclick="openStockModal({{ $sp->id }}, '{{ $sp->kode }}', '{{ $sp->nama }}', {{ $sp->stok }})" title="Tambah Stok">
                            <i class="fas fa-plus"></i>
                        </button>
                        <a href="{{ route('spareparts.edit', $sp) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('spareparts.destroy', $sp) }}" method="POST" onsubmit="return confirm('Hapus sparepart ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="7" class="text-muted text-center">Tidak ada data sparepart.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $spareparts->links('pagination::simple-bootstrap-5') }}
    </div>
</div>

<!-- Modal Tambah Stok -->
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
@endsection
