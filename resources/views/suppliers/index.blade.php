@extends('layouts.app')

@section('title', 'Supplier')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-building me-2"></i> Daftar Supplier</h3>
        <a href="{{ route('suppliers.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Supplier
        </a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Nama Supplier</th>
                <th>Alamat</th>
                <th>Telepon</th>
                <th>Email</th>
                <th>Spareparts</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($suppliers as $supplier)
            <tr>
                <td><strong>{{ $supplier->nama }}</strong></td>
                <td>{{ $supplier->alamat ?? '-' }}</td>
                <td>{{ $supplier->telepon ?? '-' }}</td>
                <td>{{ $supplier->email ?? '-' }}</td>
                <td><span class="badge badge-info">{{ $supplier->spareparts_count }} item</span></td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('suppliers.show', $supplier) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="{{ route('suppliers.edit', $supplier) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('suppliers.destroy', $supplier) }}" method="POST" onsubmit="return confirm('Hapus supplier ini?')">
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
                <td colspan="6" class="text-muted text-center">Tidak ada data supplier.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $suppliers->links('pagination::simple-bootstrap-5') }}
    </div>
</div>
@endsection
