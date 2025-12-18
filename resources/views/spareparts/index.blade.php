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
@endsection
