@extends('layouts.app')

@section('title', 'Pengiriman')

@section('content')
<div class="card">
    <div class="card-header">
        <h3 class="card-title"><i class="fas fa-shipping-fast me-2"></i> Daftar Pengiriman</h3>
        @if(auth()->user()->hasRole(['admin', 'staff']))
        <a href="{{ route('deliveries.create') }}" class="btn btn-primary">
            <i class="fas fa-plus"></i> Buat Pengiriman
        </a>
        @endif
    </div>

    <!-- Filter -->
    <form action="{{ route('deliveries.index') }}" method="GET" class="d-flex gap-2 mb-2" style="padding: 0 0 1rem 0;">
        <select name="status" class="form-control" style="max-width: 180px;">
            <option value="">Semua Status</option>
            <option value="pending" {{ request('status') == 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="in_progress" {{ request('status') == 'in_progress' ? 'selected' : '' }}>Dalam Perjalanan</option>
            <option value="delivered" {{ request('status') == 'delivered' ? 'selected' : '' }}>Terkirim</option>
            <option value="cancelled" {{ request('status') == 'cancelled' ? 'selected' : '' }}>Dibatalkan</option>
        </select>
        <button type="submit" class="btn btn-info"><i class="fas fa-filter"></i></button>
        <a href="{{ route('deliveries.index') }}" class="btn btn-secondary"><i class="fas fa-times"></i></a>
    </form>

    <table class="table">
        <thead>
            <tr>
                <th>Kode</th>
                <th>Tanggal</th>
                <th>Asal</th>
                <th>Tujuan</th>
                <th>Driver</th>
                <th>Jarak</th>
                <th>Status</th>
                <th>Aksi</th>
            </tr>
        </thead>
        <tbody>
            @forelse($deliveries as $delivery)
            <tr>
                <td><strong>{{ $delivery->kode }}</strong></td>
                <td>{{ $delivery->tanggal->format('d/m/Y') }}</td>
                <td>{{ $delivery->origin->nama ?? '-' }}</td>
                <td>{{ $delivery->destination->nama ?? '-' }}</td>
                <td>{{ $delivery->driver->name ?? '-' }}</td>
                <td>
                    @if($delivery->total_jarak)
                        <span class="text-info">{{ $delivery->total_jarak }} km</span>
                    @else
                        -
                    @endif
                </td>
                <td>
                    <span class="badge badge-{{ $delivery->status_badge }}">
                        {{ ucfirst(str_replace('_', ' ', $delivery->status)) }}
                    </span>
                </td>
                <td>
                    <div class="d-flex gap-2">
                        <a href="{{ route('deliveries.show', $delivery) }}" class="btn btn-sm btn-info">
                            <i class="fas fa-eye"></i>
                        </a>
                        @if($delivery->status === 'pending' && auth()->user()->hasRole(['admin', 'staff']))
                        <a href="{{ route('deliveries.edit', $delivery) }}" class="btn btn-sm btn-warning">
                            <i class="fas fa-edit"></i>
                        </a>
                        <form action="{{ route('deliveries.destroy', $delivery) }}" method="POST" onsubmit="return confirm('Hapus pengiriman ini?')">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="btn btn-sm btn-danger">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                        @endif
                    </div>
                </td>
            </tr>
            @empty
            <tr>
                <td colspan="8" class="text-muted text-center">Tidak ada data pengiriman.</td>
            </tr>
            @endforelse
        </tbody>
    </table>

    <div class="pagination">
        {{ $deliveries->links('pagination::simple-bootstrap-5') }}
    </div>
</div>
@endsection
