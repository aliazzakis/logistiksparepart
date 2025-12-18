@extends('layouts.app')

@section('title', 'Rute')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-route me-2"></i> Daftar Rute (Graph Edges)</h3>
        <a href="{{ route('routes.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Rute
        </a>
    </div>

    <p class="text-muted mb-2">Rute ini digunakan sebagai data graf untuk Algoritma Dijkstra dalam mencari jalur tercepat.</p>

    <table class="table">
        <thead>
            <tr>
                <th>Dari</th>
                <th></th>
                <th>Ke</th>
                <th>Jarak</th>
                <th>Waktu Tempuh</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($routes as $route)
            <tr>
                <td>
                    <span class="badge {{ $route->origin->tipe === 'depot' ? 'badge-info' : 'badge-success' }}">
                        {{ $route->origin->nama }}
                    </span>
                </td>
                <td><i class="fas fa-arrow-right text-muted"></i></td>
                <td>
                    <span class="badge {{ $route->destination->tipe === 'depot' ? 'badge-info' : 'badge-success' }}">
                        {{ $route->destination->nama }}
                    </span>
                </td>
                <td><strong>{{ $route->jarak_km }} km</strong></td>
                <td>{{ $route->waktu_tempuh_menit }} menit</td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('routes.edit', $route) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('routes.destroy', $route) }}" method="POST" onsubmit="return confirm('Hapus rute ini?')">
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
                <td colspan="6" class="text-muted text-center">Tidak ada data rute.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $routes->links('pagination::simple-bootstrap-5') }}
    </div>
</div>
@endsection
