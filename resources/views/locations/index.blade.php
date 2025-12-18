@extends('layouts.app')

@section('title', 'Lokasi')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-map-marker-alt me-2"></i> Daftar Lokasi</h3>
        <a href="{{ route('locations.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Tambah Lokasi
        </a>
    </div>

    <table class="table">
        <thead>
            <tr>
                <th>Nama</th>
                <th>Alamat</th>
                <th>Tipe</th>
                <th>Koordinat</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($locations as $location)
            <tr>
                <td><strong>{{ $location->nama }}</strong></td>
                <td>{{ $location->alamat ?? '-' }}</td>
                <td>
                    @if($location->tipe === 'depot')
                        <span class="badge badge-info"><i class="fas fa-warehouse me-1"></i> Depot</span>
                    @else
                        <span class="badge badge-success"><i class="fas fa-user me-1"></i> Customer</span>
                    @endif
                </td>
                <td>
                    @if($location->latitude && $location->longitude)
                        <code>{{ $location->latitude }}, {{ $location->longitude }}</code>
                    @else
                        -
                    @endif
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('locations.edit', $location) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('locations.destroy', $location) }}" method="POST" onsubmit="return confirm('Hapus lokasi ini?')">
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
                <td colspan="5" class="text-muted text-center">Tidak ada data lokasi.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $locations->links('pagination::simple-bootstrap-5') }}
    </div>
</div>
@endsection
